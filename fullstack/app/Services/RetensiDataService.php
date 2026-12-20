<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\KebijakanRetensi;
use App\Models\Lead;
use App\Models\PermintaanPenghapusanData;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class RetensiDataService
{
    /** Menghasilkan query dasar kandidat retensi untuk kebijakan tertentu. */
    public function getQueryKandidat(KebijakanRetensi $kebijakan): Builder
    {
        $batasWaktu = Carbon::now()->subDays($kebijakan->periode_hari);

        $query = Lead::query()
            ->where('created_at', '<', $batasWaktu)
            ->where(fn ($q) => $q->whereNull('updated_at')->orWhere('updated_at', '<', $batasWaktu));

        if ($kebijakan->merek_id) {
            $query->where('merek_id', $kebijakan->merek_id);
        }

        // Pengecualian proteksi bisnis: abaikan prospek yang memiliki proposal aktif atau interaksi baru
        return $query->whereDoesntHave('solutionProposals', fn ($q) => $q->whereIn('status', ['draft', 'submitted', 'approved', 'presented', 'accepted', 'won', 'revised']))
            ->whereDoesntHave('interactions', fn ($q) => $q->where('waktu_interaksi', '>=', $batasWaktu));
    }

    /** Menghasilkan pratinjau ringkasan kandidat retensi data. */
    public function pratinjauRetensi(KebijakanRetensi $kebijakan): array
    {
        $totalKandidat = $this->getQueryKandidat($kebijakan)->count();
        $contohKandidat = $this->getQueryKandidat($kebijakan)->with(['brand', 'business'])->limit(10)->get();
        $batasWaktu = Carbon::now()->subDays($kebijakan->periode_hari);
        $dikecualikan = Lead::where('created_at', '<', $batasWaktu)
            ->whereHas('solutionProposals', fn ($q) => $q->whereIn('status', ['draft', 'submitted', 'approved', 'presented', 'accepted', 'won', 'revised']))
            ->count();

        return [
            'total_kandidat' => $totalKandidat,
            'total_dikecualikan' => $dikecualikan,
            'kriteria' => "Tidak aktif > {$kebijakan->periode_hari} hari tanpa proposal aktif",
            'contoh_kandidat' => $contohKandidat,
        ];
    }

    /** Menjalankan eksekusi kebijakan retensi data secara aman dan terkontrol (S05, S06, S07). */
    public function eksekusiKebijakan(KebijakanRetensi $kebijakan, ?User $actor = null): array
    {
        if (! $kebijakan->apakah_aktif) {
            return ['status' => 'error', 'pesan' => 'Kebijakan retensi tidak aktif.'];
        }

        $kandidatIds = $this->getQueryKandidat($kebijakan)->pluck('id')->all();
        $berhasil = 0; $gagal = 0; $dilewati = 0; $kegagalanList = [];

        foreach (array_chunk($kandidatIds, 50) as $chunkIds) {
            foreach ($chunkIds as $id) {
                DB::beginTransaction();
                try {
                    $lead = Lead::find($id);
                    if (! $lead || ($kebijakan->tindakan === 'anonimkan' && str_starts_with((string) $lead->nama, 'Prospek Teranonymisasi #'))) {
                        DB::rollBack();
                        $dilewati++;
                        continue;
                    }
                    if ($kebijakan->tindakan === 'anonimkan' || $lead->orders()->exists()) {
                        $this->anonimkanLead($lead);
                    } else {
                        $this->hapusLeadAman($lead);
                    }
                    DB::commit();
                    $berhasil++;
                } catch (\Throwable $e) {
                    DB::rollBack();
                    $gagal++;
                    $kegagalanList[] = ['lead_id' => $id, 'alasan' => 'Gagal memproses data kandidat karena integritas relasi.'];
                }
            }
        }

        $kebijakan->update(['dieksekusi_terakhir_pada' => now()]);
        AuditLog::record('retention_execution', $kebijakan, "Eksekusi kebijakan retensi '{$kebijakan->nama}': {$berhasil} berhasil, {$gagal} gagal, {$dilewati} dilewati.", null, [
            'kebijakan_id' => $kebijakan->id, 'tindakan' => $kebijakan->tindakan, 'total_berhasil' => $berhasil, 'total_gagal' => $gagal, 'eksekutor_id' => $actor?->id,
        ]);

        return [
            'status' => $gagal === 0 ? 'success' : ($berhasil > 0 ? 'partial' : 'failed'),
            'total_kandidat' => count($kandidatIds), 'total_diproses' => $berhasil, 'total_berhasil' => $berhasil, 'total_gagal' => $gagal, 'total_dilewati' => $dilewati,
            'tindakan' => $kebijakan->tindakan, 'rincian_kegagalan' => $kegagalanList,
        ];
    }

    /** Menganonimkan seluruh PII prospek tanpa merusak relasi finansial (S05, S06, S20). */
    public function anonimkanLead(Lead $lead): void
    {
        $lead->update([
            'nama' => "Prospek Teranonymisasi #{$lead->id}",
            'telepon' => null, 'telepon_ternormalisasi' => null,
            'email' => "anonymized_{$lead->id}@smart.service",
            'alamat' => null, 'kota' => null, 'provinsi' => null, 'jabatan' => null,
            'catatan' => 'Data identitas disamarkan sesuai kebijakan retensi data.',
            'atribut_khusus' => null, 'digabung_ke_prospek_id' => null,
        ]);

        $lead->interactions()->update(['ringkasan' => '[Riwayat interaksi dianonimkan]', 'catatan' => '[Konten dibersihkan sesuai retensi]']);
        $lead->consents()->update(['url_sumber' => null]);

        foreach ($lead->orders as $order) {
            $meta = $order->metadata ?? [];
            if (isset($meta['pemesan_snapshot'])) {
                $meta['pemesan_snapshot']['nama'] = 'Pelanggan Teranonymisasi';
                $meta['pemesan_snapshot']['email'] = "anonymized_{$lead->id}@smart.service";
                $meta['pemesan_snapshot']['telepon'] = '628000000000';
                $order->update(['metadata' => $meta]);
            }
        }
    }

    /** Menghapus prospek secara aman dengan membersihkan relasi terkait (S05, S07, S20). */
    public function hapusLeadAman(Lead $lead): void
    {
        if ($lead->solutionProposals()->exists() || $lead->researches()->exists() || $lead->orders()->exists()) {
            $this->anonimkanLead($lead);
            return;
        }

        $lead->interactions()->delete();
        $lead->consents()->delete();
        $lead->pipelineItems()->delete();
        $lead->delete();
    }

    /** Mencatat pengajuan permohonan penghapusan data / Hak untuk Dilupakan PDP (S20). */
    public function ajukanPermintaan(array $data, ?User $actor = null): PermintaanPenghapusanData
    {
        $merekId = (int) $data['merek_id'];
        $email = !empty($data['email']) ? strtolower(trim($data['email'])) : null;
        $telepon = !empty($data['telepon']) ? trim($data['telepon']) : null;

        $lead = Lead::where('merek_id', $merekId)->where(function ($q) use ($email, $telepon) {
            if ($email) $q->where('email', $email);
            if ($telepon) $q->orWhere('telepon', $telepon)->orWhere('telepon_ternormalisasi', $telepon);
        })->first();

        $hasFinancial = $lead ? $lead->orders()->exists() : false;

        $permintaan = PermintaanPenghapusanData::create([
            'nomor_tiket' => PermintaanPenghapusanData::generateTicketNumber(),
            'prospek_id' => $lead?->id, 'merek_id' => $merekId,
            'nama_pemohon' => $data['nama'], 'email_pemohon' => $email, 'telepon_pemohon' => $telepon,
            'alasan_penghapusan' => $data['alasan'] ?? null, 'status' => 'diajukan',
            'apakah_ada_transaksi_finansial' => $hasFinancial, 'diajukan_oleh_id' => $actor?->id,
        ]);

        AuditLog::record('deletion_request_submitted', $permintaan, "Permintaan penghapusan data diajukan dengan tiket {$permintaan->nomor_tiket}.", null, [
            'nomor_tiket' => $permintaan->nomor_tiket, 'has_financial' => $hasFinancial,
        ]);

        return $permintaan;
    }

    /** Memverifikasi identitas pemohon penghapusan data (S20). */
    public function verifikasiIdentitas(PermintaanPenghapusanData $permintaan, bool $valid, ?string $catatan, User $actor): void
    {
        $permintaan->update([
            'status' => $valid ? 'diverifikasi' : 'ditolak',
            'apakah_identitas_terverifikasi' => $valid,
            'catatan_peninjau' => $catatan,
            'ditinjau_oleh_id' => $actor->id,
        ]);

        AuditLog::record($valid ? 'deletion_request_verified' : 'deletion_request_rejected', $permintaan, "Permintaan penghapusan {$permintaan->nomor_tiket} " . ($valid ? 'berhasil diverifikasi.' : 'ditolak.'), null, [
            'status' => $permintaan->status, 'catatan' => $catatan,
        ]);
    }

    /** Menyetujui dan mengeksekusi penghapusan data tanpa merusak transaksi finansial (S20). */
    public function eksekusiPermintaan(PermintaanPenghapusanData $permintaan, string $tindakan, User $actor): array
    {
        if (! in_array($permintaan->status, ['diverifikasi', 'disetujui'], true)) {
            return ['status' => 'error', 'pesan' => 'Permintaan belum diverifikasi identitasnya.'];
        }

        // S20: Jika ada pesanan/pembayaran finansial, wajib dialihkan ke anonimkan demi kewajiban retensi pajak/finansial!
        if ($permintaan->apakah_ada_transaksi_finansial) {
            $tindakan = 'anonimkan';
        }

        $lead = $permintaan->lead;
        if (! $lead) {
            $permintaan->update(['status' => 'selesai', 'tindakan_disetujui' => $tindakan, 'dieksekusi_pada' => now(), 'ditinjau_oleh_id' => $actor->id]);
            return ['status' => 'success', 'pesan' => 'Data prospek sasaran sudah tidak ada di sistem.'];
        }

        DB::beginTransaction();
        try {
            // SG-09 / UU PDP: Tambahkan kontak ke daftar blokir global sebelum penghapusan/anonimisasi agar tidak dihubungi kembali
            $phoneToBlock = $lead->telepon_ternormalisasi ?: $lead->telepon;
            $emailToBlock = $lead->email;
            if (!empty($phoneToBlock)) {
                try {
                    \App\Models\GlobalBlock::recordGlobalUnsubscribe('whatsapp', $phoneToBlock, "Penghapusan data UU PDP ({$permintaan->nomor_tiket})", 'pdp_deletion', $actor);
                } catch (\Throwable $e) {
                    // Lanjutkan bila format nomor tidak standar
                }
            }
            if (!empty($emailToBlock)) {
                try {
                    \App\Models\GlobalBlock::recordGlobalUnsubscribe('email', $emailToBlock, "Penghapusan data UU PDP ({$permintaan->nomor_tiket})", 'pdp_deletion', $actor);
                } catch (\Throwable $e) {
                    // Lanjutkan bila format email tidak standar
                }
            }

            if ($tindakan === 'anonimkan') {
                $this->anonimkanLead($lead);
            } else {
                $this->hapusLeadAman($lead);
            }

            $permintaan->update([
                'status' => 'selesai', 'tindakan_disetujui' => $tindakan,
                'disetujui_pada' => now(), 'dieksekusi_pada' => now(), 'ditinjau_oleh_id' => $actor->id,
            ]);

            DB::commit();
            AuditLog::record('deletion_request_executed', $permintaan, "Permintaan penghapusan data {$permintaan->nomor_tiket} dieksekusi dengan tindakan '{$tindakan}'.", null, [
                'tindakan' => $tindakan, 'lead_id' => $lead->id,
            ]);

            return ['status' => 'success', 'pesan' => "Permintaan berhasil dieksekusi dengan tindakan {$tindakan}."];
        } catch (\Throwable $e) {
            DB::rollBack();
            return ['status' => 'error', 'pesan' => 'Gagal mengeksekusi penghapusan data: ' . $e->getMessage()];
        }
    }
}
