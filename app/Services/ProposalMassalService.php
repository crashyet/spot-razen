<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Segment;
use App\Models\SolutionProposal;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ProposalMassalService
{
    /** Menghasilkan draf proposal massal untuk seluruh prospek memenuhi syarat dalam segmen (PR-09). */
    public function generateForSegment(Segment $segment, array $payload, User $actor): array
    {
        // Validasi hak akses brand
        if (!$actor->canAccessBrand($segment->brand)) {
            abort(403, 'Anda tidak memiliki hak akses ke merek segmen ini.');
        }

        $judulAwalan = trim($payload['judul_awalan'] ?? 'Proposal Penawaran Solusi');
        $berlakuHingga = $payload['berlaku_hingga'] ?? now()->addDays(14)->toDateString();

        // Ambil prospek dalam segmen yang tidak terblokir dan tidak digabung
        $leads = $segment->leads()
            ->where('prospek.merek_id', $segment->merek_id)
            ->where('prospek.apakah_digabung', false)
            ->with(['research' => fn ($q) => $q->where('status', 'approved')])
            ->get();

        $berhasil = 0;
        $dilewati = 0;
        $createdIds = [];

        foreach ($leads as $lead) {
            // Hindari duplikasi: lewati prospek yang sudah memiliki proposal aktif
            $hasActiveProposal = SolutionProposal::where('lead_id', $lead->id)
                ->whereIn('status', ['draft', 'submitted', 'approved', 'presented', 'accepted', 'revised'])
                ->exists();

            if ($hasActiveProposal) {
                $dilewati++;
                continue;
            }

            // Validasi: prospek harus memiliki riset yang telah disetujui
            $approvedResearch = $lead->research;
            if (! $approvedResearch || $approvedResearch->status !== 'approved') {
                $dilewati++;
                continue;
            }

            try {
                $proposal = DB::transaction(function () use ($segment, $lead, $approvedResearch, $judulAwalan, $berlakuHingga, $actor) {
                    $nomorProposal = 'PROP-' . date('Ym') . '-' . strtoupper(\Illuminate\Support\Str::random(6));

                    $record = SolutionProposal::create([
                        'merek_id' => $segment->merek_id,
                        'lead_id' => $lead->id,
                        'research_id' => $approvedResearch?->id,
                        'proposal_number' => $nomorProposal,
                        'title' => "{$judulAwalan} - {$lead->name}",
                        'version' => 1,
                        'status' => 'draft',
                        'author_user_id' => $actor->id,
                        'assigned_user_id' => $lead->ditugaskan_ke_id ?? ($actor->role === 'staf_cs_sales' ? $actor->id : null),
                        'proposal_date' => now()->toDateString(),
                        'valid_until' => $berlakuHingga,
                        'executive_summary' => "Proposal penawaran solusi disusun untuk prospek {$lead->name}.",
                        'snapshot_riset' => $approvedResearch ? [
                            'research_id' => $approvedResearch->id,
                            'title' => $approvedResearch->title,
                        ] : null,
                    ]);

                    AuditLog::record(
                        action: 'bulk_create_proposal',
                        auditable: $record,
                        description: "Pembuatan draf proposal massal {$record->proposal_number} untuk segmen {$segment->nama}.",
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
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::warning('Gagal buat proposal massal lead ' . $lead->id . ': ' . $e->getMessage());
                $dilewati++;
            }
        }

        return [
            'total_anggota' => $leads->count(),
            'berhasil' => $berhasil,
            'dilewati' => $dilewati,
            'proposal_ids' => $createdIds,
        ];
    }
}
