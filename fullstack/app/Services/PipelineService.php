<?php

namespace App\Services;

use App\Models\Lead;
use App\Models\Product;
use App\Models\ProductPipelineItem;
use App\Models\ProductPipelineStage;
use App\Models\ProspectInteraction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use DomainException;
use InvalidArgumentException;

class PipelineService
{
    /** Mengambil data tahapan dan kartu prospek pipeline untuk produk tertentu (read-only, C19). */
    public function getPipelineData(Product $product, ?User $user = null): array
    {
        $stages = $product->pipelineStages()->orderBy('urutan')->get();
        if ($stages->isEmpty()) {
            $stages = $product->ensureDefaultPipelineStages();
        }

        $itemsQuery = ProductPipelineItem::with(['lead.business', 'handler', 'stage'])
            ->where('produk_id', $product->id);

        $items = $itemsQuery->get();

        $groupedItems = [];
        foreach ($stages as $stage) {
            $stageItems = $items->where('tahapan_id', $stage->id)->values();
            $groupedItems[$stage->id] = $stageItems;
            $stage->setRelation('items', $stageItems);
            $stage->setRelation('pipelineItems', $stageItems);
        }

        return [
            'stages' => $stages,
            'groupedItems' => $groupedItems,
            'totalItems' => $items->count(),
            'totalValue' => $items->sum('nilai_estimasi') ?? 0,
        ];
    }

    /** Memindahkan prospek ke tahap baru dengan validasi alasan kalah dan pencatatan audit. */
    public function moveStage(ProductPipelineItem $item, ProductPipelineStage $targetStage, User $user, array $data = []): ProductPipelineItem
    {
        if ((int) $targetStage->produk_id !== (int) $item->produk_id) {
            throw new InvalidArgumentException('Tahap tujuan bukan bagian dari pipeline produk ini.');
        }

        if ($targetStage->requiresLossReason()) {
            if (empty($data['kategori_alasan_kalah'])) {
                throw new InvalidArgumentException('Kategori alasan kalah wajib diisi untuk tahap ini.');
            }
        }

        return DB::transaction(function () use ($item, $targetStage, $user, $data) {
            $oldStage = $item->stage;
            $oldStageName = $oldStage ? $oldStage->nama : 'Awal';

            $updateData = [
                'tahapan_id' => $targetStage->id,
                'diperbarui_oleh_id' => $user->id,
                'waktu_pindah_tahap' => now(),
            ];

            if ($targetStage->isLost()) {
                $updateData['kategori_alasan_kalah'] = $data['kategori_alasan_kalah'];
                $updateData['alasan_kalah'] = $data['alasan_kalah'] ?? ($data['catatan_alasan_kalah'] ?? null);
            } else {
                $updateData['kategori_alasan_kalah'] = null;
                $updateData['alasan_kalah'] = null;
            }

            if (isset($data['nilai_estimasi'])) {
                $updateData['nilai_estimasi'] = $data['nilai_estimasi'];
            }

            if (isset($data['catatan'])) {
                $updateData['catatan'] = $data['catatan'];
            }

            $item->update($updateData);

            // Pencatatan histori ke tabel interaksi prospek (CS-08)
            $catatanAudit = $targetStage->isLost()
                ? 'Alasan Kalah: ' . ucwords(str_replace('_', ' ', (string) $updateData['kategori_alasan_kalah'])) . ($updateData['alasan_kalah'] ? ' (' . $updateData['alasan_kalah'] . ')' : '')
                : ($data['catatan'] ?? null);

            ProspectInteraction::create([
                'prospek_id' => $item->prospek_id,
                'merek_id' => $item->product->merek_id,
                'user_id' => $user->id,
                'tipe_interaksi' => 'perubahan_tahap_pipeline',
                'ringkasan' => "Pindah tahap dari {$oldStageName} ke {$targetStage->nama} ({$item->product->nama})",
                'catatan' => $catatanAudit,
                'waktu_interaksi' => now(),
                'apakah_selesai' => true,
                'status' => 'completed',
            ]);

            // Sinkronisasi status global pada model Lead jika sesuai
            $this->sinkronisasiStatusLead($item->lead, $targetStage);

            return $item->fresh(['stage', 'lead.business', 'handler']);
        });
    }

    /** Menambahkan tahapan kustom baru tanpa coding (CS-04). */
    public function createCustomStage(Product $product, array $validated): ProductPipelineStage
    {
        $maxUrutan = (int) $product->pipelineStages()->max('urutan');
        $nama = trim((string) $validated['nama']);
        $slug = Str::slug($nama) . '-' . uniqid();

        return $product->pipelineStages()->create([
            'nama' => $nama,
            'slug' => $slug,
            'urutan' => $maxUrutan + 1,
            'warna' => $validated['warna'] ?? '#1D2F8C',
            'jenis_tahap' => $validated['jenis_tahap'] ?? 'biasa',
            'apakah_aktif' => true,
            'aturan_perpindahan' => $validated['aturan_perpindahan'] ?? null,
            'pemicu_aksi' => $validated['pemicu_aksi'] ?? null,
        ]);
    }

    /** Memperbarui konfigurasi tahapan pipeline produk. */
    public function updateStage(ProductPipelineStage $stage, array $validated): ProductPipelineStage
    {
        $stage->update([
            'nama' => trim((string) $validated['nama']),
            'warna' => $validated['warna'] ?? $stage->warna,
            'jenis_tahap' => $validated['jenis_tahap'] ?? $stage->jenis_tahap,
            'apakah_aktif' => (bool) ($validated['apakah_aktif'] ?? $stage->apakah_aktif),
            'aturan_perpindahan' => $validated['aturan_perpindahan'] ?? $stage->aturan_perpindahan,
        ]);

        return $stage;
    }

    /** Menghapus tahapan dengan proteksi data prospek yang masih ada (C04). */
    public function deleteStage(ProductPipelineStage $stage, ?ProductPipelineStage $fallbackStage = null): bool
    {
        return DB::transaction(function () use ($stage, $fallbackStage) {
            $itemCount = $stage->pipelineItems()->lockForUpdate()->count();

            if ($itemCount > 0) {
                if (! $fallbackStage || (int) $fallbackStage->id === (int) $stage->id) {
                    throw new InvalidArgumentException("Tahap '{$stage->nama}' masih memiliki {$itemCount} prospek. Pilih tahap pemindahan terlebih dahulu.");
                }

                if ((int) $fallbackStage->produk_id !== (int) $stage->produk_id) {
                    throw new DomainException('Tahap pemindahan harus berada pada produk yang sama.');
                }

                $stage->pipelineItems()->update(['tahapan_id' => $fallbackStage->id]);
            } elseif ($fallbackStage && (int) $fallbackStage->produk_id !== (int) $stage->produk_id) {
                throw new DomainException('Tahap pemindahan harus berada pada produk yang sama.');
            }

            $productId = $stage->produk_id;
            $deleted = (bool) $stage->delete();

            // Rasionalkan kembali urutan setelah penghapusan
            $stages = ProductPipelineStage::where('produk_id', $productId)->orderBy('urutan')->get();
            foreach ($stages as $idx => $s) {
                $s->update(['urutan' => $idx + 1]);
            }

            return $deleted;
        });
    }

    /** Mengatur ulang urutan tahapan pipeline produk. */
    public function reorderStages(Product $product, array $orderedStageIds): void
    {
        foreach ($orderedStageIds as $index => $stageId) {
            ProductPipelineStage::where('produk_id', $product->id)
                ->where('id', $stageId)
                ->update(['urutan' => $index + 1]);
        }
    }

    /** Memastikan prospek terhubung otomatis masuk ke tahap pertama jika belum memiliki kartu. */
    private function sinkronisasiProspekProduk(Product $product): void
    {
        $firstStage = $product->pipelineStages()->orderBy('urutan')->first();
        if (! $firstStage) {
            return;
        }

        $existingProspekIds = ProductPipelineItem::where('produk_id', $product->id)
            ->pluck('prospek_id')
            ->all();

        $unassignedLeads = Lead::where('produk_id', $product->id)
            ->whereNotIn('id', $existingProspekIds)
            ->limit(50)
            ->get();

        foreach ($unassignedLeads as $lead) {
            ProductPipelineItem::create([
                'prospek_id' => $lead->id,
                'produk_id' => $product->id,
                'tahapan_id' => $firstStage->id,
                'nilai_estimasi' => null,
                'waktu_pindah_tahap' => now(),
            ]);
        }
    }

    /** Sinkronisasi status ringkas pada model Lead secara aman tanpa merusak status produk lain. */
    private function sinkronisasiStatusLead(Lead $lead, ProductPipelineStage $targetStage): void
    {
        if ($targetStage->isWon()) {
            $lead->update(['status' => 'won']);
            return;
        }

        if ($targetStage->isLost()) {
            // Periksa seluruh kartu tahapan prospek pada produk lain
            $otherItems = ProductPipelineItem::with('stage')
                ->where('prospek_id', $lead->id)
                ->where('produk_id', '!=', $targetStage->produk_id)
                ->get();

            // Jika prospek sudah menang pada produk lain, pertahankan status won
            $hasWonOther = $otherItems->contains(fn ($item) => $item->stage?->isWon());
            if ($hasWonOther) {
                return;
            }

            // Jika prospek masih aktif berjalan di produk lain (belum kalah), jangan ubah ke lost
            $hasActiveOther = $otherItems->contains(fn ($item) => ! $item->stage?->isLost());
            if ($hasActiveOther) {
                return;
            }

            // Hanya jika tidak ada produk lain yang aktif atau menang, set status lost
            $lead->update(['status' => 'lost']);
        }
    }
}
