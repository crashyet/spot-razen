<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Segment;
use App\Models\SolutionProposal;
use App\Models\SolutionProposalItem;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ProposalMassalService
{
    /** Menghasilkan draf proposal massal untuk seluruh prospek memenuhi syarat dalam segmen (PR-09, C08, C09). */
    public function generateForSegment(Segment $segment, array $payload, User $actor): array
    {
        if (!$actor->canAccessBrand($segment->brand ?? $segment->merek_id)) {
            abort(403, 'Anda tidak memiliki hak akses ke merek segmen ini.');
        }

        $judulAwalan = trim($payload['title'] ?? $payload['judul_awalan'] ?? 'Proposal Penawaran Solusi Produk');
        $notes = $payload['notes'] ?? $payload['catatan'] ?? null;
        $berlakuHingga = !empty($payload['berlaku_hingga'])
            ? $payload['berlaku_hingga']
            : now()->addDays((int) ($payload['valid_days'] ?? 30))->toDateString();

        // Parameter apakah proposal wajib memiliki item produk sebelum dibuat (default: true untuk integritas bisnis C08/C09)
        $requireItems = array_key_exists('require_items', $payload) ? (bool) $payload['require_items'] : true;

        // Gunakan buildQuery() untuk mendukung segmen dinamis dan statis tanpa prospek digabung (C08)
        $leads = $segment->buildQuery()
            ->where('prospek.merek_id', $segment->merek_id)
            ->where(function ($q) {
                $q->where('prospek.apakah_digabung', false)->orWhereNull('prospek.apakah_digabung');
            })
            ->with(['research' => fn ($q) => $q->where('status', 'approved')->with('productRecommendations.product')])
            ->get();

        $berhasil = 0;
        $dilewati = 0;
        $createdIds = [];
        $kegagalan = [];

        foreach ($leads as $lead) {
            // Hindari duplikasi: lewati prospek yang sudah memiliki proposal aktif
            $hasActiveProposal = SolutionProposal::where('prospek_id', $lead->id)
                ->whereIn('status', ['draft', 'submitted', 'approved', 'presented', 'accepted', 'revised'])
                ->exists();

            if ($hasActiveProposal) {
                $dilewati++;
                $kegagalan[] = ['lead_id' => $lead->id, 'nama' => $lead->nama, 'alasan' => 'Sudah memiliki proposal aktif'];
                continue;
            }

            $approvedResearch = $lead->research;
            if (! $approvedResearch || $approvedResearch->status !== 'approved') {
                $dilewati++;
                $kegagalan[] = ['lead_id' => $lead->id, 'nama' => $lead->nama, 'alasan' => 'Belum memiliki riset yang disetujui'];
                continue;
            }

            // Validasi rekomendasi produk aktif resmi milik brand terkait (C17)
            $validRecommendations = collect($approvedResearch->productRecommendations ?? [])
                ->filter(fn ($rec) => $rec->product && $rec->product->status === 'active' && (int)$rec->product->merek_id === (int)$segment->merek_id);

            // Proposal tidak dibuat kosong ketika item wajib disyaratkan belum tersedia (C08/C09)
            if ($requireItems && $validRecommendations->isEmpty()) {
                $dilewati++;
                $kegagalan[] = ['lead_id' => $lead->id, 'nama' => $lead->nama, 'alasan' => 'Riset tidak memiliki rekomendasi produk aktif'];
                continue;
            }

            try {
                $proposal = DB::transaction(function () use ($segment, $lead, $approvedResearch, $validRecommendations, $judulAwalan, $berlakuHingga, $notes, $actor) {
                    $nomorProposal = 'PROP-' . date('Ym') . '-' . strtoupper(Str::random(6));

                    $record = SolutionProposal::create([
                        'merek_id' => $segment->merek_id,
                        'prospek_id' => $lead->id,
                        'riset_id' => $approvedResearch->id,
                        'nomor_proposal' => $nomorProposal,
                        'judul' => "{$judulAwalan} - {$lead->nama}",
                        'versi' => 1,
                        'status' => 'draft',
                        'penulis_user_id' => $actor->id,
                        'staf_sales_id' => $lead->ditugaskan_ke_id ?? ($actor->role === 'staf_cs_sales' ? $actor->id : null),
                        'tanggal_proposal' => now()->toDateString(),
                        'berlaku_hingga' => $berlakuHingga,
                        'ringkasan_eksekutif' => $notes ?: "Proposal penawaran solusi disusun untuk prospek {$lead->nama}.",
                        'snapshot_riset' => [
                            'research_id' => $approvedResearch->id,
                            'title' => $approvedResearch->title,
                        ],
                    ]);

                    $orderIndex = 1;
                    foreach ($validRecommendations as $rec) {
                        $prod = $rec->product;
                        $unitPrice = (float) ($prod->harga ?? 0);
                        SolutionProposalItem::create([
                            'proposal_id' => $record->id,
                            'merek_id' => $segment->merek_id,
                            'product_id' => $prod->id,
                            'need_id' => $rec->need_id,
                            'solution_description' => $rec->match_reason ?? 'Rekomendasi solusi dari riset prospek',
                            'quantity' => 1,
                            'unit_price' => $unitPrice,
                            'discount_percentage' => 0,
                            'subtotal' => $unitPrice,
                            'order_index' => $orderIndex++,
                        ]);
                    }
                    $record->recalculateTotals();

                    AuditLog::record(
                        action: 'bulk_create_proposal',
                        auditable: $record,
                        description: "Pembuatan draf proposal massal {$record->proposal_number} untuk segmen {$segment->name}.",
                        newValues: [
                            'proposal_id' => $record->id,
                            'segmen_id' => $segment->id,
                            'lead_id' => $lead->id,
                        ]
                    );

                    return $record;
                });

                $berhasil++;
                $createdIds[] = $proposal->id;
            } catch (\Throwable $e) {
                Log::warning('Gagal buat proposal massal lead ' . $lead->id . ': ' . $e->getMessage());
                $dilewati++;
                $kegagalan[] = ['lead_id' => $lead->id, 'nama' => $lead->nama, 'alasan' => 'Kendala sistem saat pembuatan draf'];
            }
        }

        return [
            'total_anggota' => $leads->count(),
            'berhasil' => $berhasil,
            'dilewati' => $dilewati,
            'proposal_ids' => $createdIds,
            'kegagalan' => $kegagalan,
        ];
    }
}
