<?php

namespace App\Console\Commands;

use App\Mail\LaporanKinerjaTerjadwalMail;
use App\Models\AuditLog;
use App\Models\User;
use App\Services\AnalitikManajerialService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class KirimLaporanTerjadwalCommand extends Command
{
    /** Nama dan signature perintah konsol artisan (DB-07). */
    protected $signature = 'report:send-scheduled 
                            {--periode=mingguan : Periode laporan analitik (harian, mingguan, bulanan)}
                            {--email= : Kirim ke alamat email penerima spesifik}';

    /** Deskripsi perintah konsol. */
    protected $description = 'Mengirimkan laporan kinerja bisnis dan analitik pemasaran otomatis via email (DB-07)';

    /** Eksekusi perintah pengiriman laporan analitik terjadwal. */
    public function handle(AnalitikManajerialService $analitikService): int
    {
        $periode = strtolower((string) ($this->option('periode') ?: 'mingguan'));
        $targetEmail = $this->option('email');

        $this->info("Menyiapkan laporan terjadwal periode: {$periode}...");

        $mulai = match ($periode) {
            'harian' => now()->subDay()->startOfDay(),
            'bulanan' => now()->subDays(30)->startOfDay(),
            default => now()->subDays(7)->startOfDay(),
        };
        $selesai = now()->endOfDay();

        $filters = [
            'tanggal_mulai' => $mulai->toDateString(),
            'tanggal_akhir' => $selesai->toDateString(),
        ];

        // Tentukan daftar penerima laporan
        if (!empty($targetEmail)) {
            $recipients = User::where('email', $targetEmail)->get();
            if ($recipients->isEmpty()) {
                $customUser = new User([
                    'name' => 'Manajer Penerima Laporan',
                    'email' => $targetEmail,
                    'role' => 'manajer_pemasaran',
                    'is_active' => true,
                ]);
                $recipients = collect([$customUser]);
            }
        } else {
            $recipients = User::where('is_active', true)
                ->whereIn('role', ['super_admin', 'manajer_pemasaran'])
                ->get();
        }

        if ($recipients->isEmpty()) {
            $this->warn("Tidak ditemukan penerima email aktif untuk laporan.");
            return self::SUCCESS;
        }

        $sentCount = 0;

        foreach ($recipients as $recipient) {
            $this->line("Memproses analitik untuk: {$recipient->email}...");

            $ringkasan = $analitikService->getRingkasanEksekutif($recipient, $filters);
            $kinerjaCS = $analitikService->getLaporanKinerjaCS($recipient, $filters);
            $biayaLayanan = $analitikService->getBiayaPenggunaanLayanan($recipient, $filters);
            $atribusi = $analitikService->getLaporanAtribusiMultiTouch($recipient, $filters);

            // Susun isi berkas CSV lampiran
            $csvLines = [];
            $csvLines[] = '"Kategori","Indikator","Nilai"';
            $csvLines[] = sprintf('"Ringkasan Eksekutif","Total Prospek Masuk","%s"', $ringkasan['total_prospek'] ?? 0);
            $csvLines[] = sprintf('"Ringkasan Eksekutif","Prospek Terkualifikasi","%s"', $ringkasan['prospek_terkualifikasi'] ?? 0);
            $csvLines[] = sprintf('"Ringkasan Eksekutif","Prospek Menang (Won)","%s"', $ringkasan['prospek_menang'] ?? 0);
            $csvLines[] = sprintf('"Ringkasan Eksekutif","Tingkat Konversi","%s%%"', $ringkasan['tingkat_konversi'] ?? 0);
            $csvLines[] = sprintf('"Ringkasan Eksekutif","Realisasi Omzet Penjualan (Riil)","Rp %s"', number_format($ringkasan['pendapatan_riil'] ?? 0, 0, ',', '.'));
            $csvLines[] = sprintf('"Ringkasan Eksekutif","Biaya Kampanye","Rp %s"', number_format($ringkasan['biaya_kampanye'] ?? 0, 0, ',', '.'));
            $csvLines[] = sprintf('"Ringkasan Eksekutif","CPL","Rp %s"', number_format($ringkasan['cpl'] ?? 0, 0, ',', '.'));
            $csvLines[] = sprintf('"Ringkasan Eksekutif","CAC","Rp %s"', number_format($ringkasan['cac'] ?? 0, 0, ',', '.'));
            $csvLines[] = sprintf('"Ringkasan Eksekutif","ROAS","%sx"', $ringkasan['roas'] ?? 0);

            // Baris Biaya Layanan
            $csvLines[] = sprintf('"Biaya Operasional","Total Pesan WhatsApp","%s"', $biayaLayanan['whatsapp']['total_pesan_terkirim'] ?? 0);
            $csvLines[] = sprintf('"Biaya Operasional","Biaya WhatsApp (IDR)","%s"', $biayaLayanan['whatsapp']['estimasi_biaya_format'] ?? 'Rp 0');
            $csvLines[] = sprintf('"Biaya Operasional","Total Token AI","%s"', $biayaLayanan['ai']['total_token'] ?? 0);
            $csvLines[] = sprintf('"Biaya Operasional","Biaya AI (IDR)","%s"', $biayaLayanan['ai']['biaya_idr_format'] ?? 'Rp 0');

            // Baris Atribusi Multi-Touch (DB-08)
            foreach ($atribusi['komparasi'] ?? [] as $komp) {
                $csvLines[] = sprintf(
                    '"Atribusi Kanal: %s","First-Touch / Last-Touch / Linear","%s lead (%s) | %s lead (%s) | %s lead (%s)"',
                    str_replace('"', '""', $komp['kanal']),
                    $komp['first_touch']['konversi'],
                    $komp['first_touch']['nilai_format'],
                    $komp['last_touch']['konversi'],
                    $komp['last_touch']['nilai_format'],
                    $komp['linear']['konversi'],
                    $komp['linear']['nilai_format']
                );
            }

            $csvContent = implode("\n", $csvLines);
            $csvFilename = 'laporan-kinerja-' . $periode . '-' . now()->format('Ymd-His') . '.csv';

            try {
                Mail::to($recipient->email)->send(
                    new LaporanKinerjaTerjadwalMail(
                        recipient: $recipient,
                        periode: $periode,
                        ringkasan: $ringkasan,
                        kinerjaCS: $kinerjaCS,
                        biayaLayanan: $biayaLayanan,
                        atribusi: $atribusi,
                        csvContent: $csvContent,
                        csvFilename: $csvFilename
                    )
                );
                $sentCount++;
                $this->info("✓ Laporan terkirim ke: {$recipient->email}");
            } catch (\Throwable $e) {
                $this->error("Gagal mengirim laporan ke {$recipient->email}: " . $e->getMessage());
            }
        }

        AuditLog::record(
            action: 'kirim_laporan_terjadwal',
            auditable: null,
            description: "Mengirimkan laporan terjadwal otomatis periode '{$periode}' ke {$sentCount} penerima (DB-07)"
        );

        $this->info("Selesai. Total {$sentCount} laporan berhasil dikirim.");
        return self::SUCCESS;
    }
}
