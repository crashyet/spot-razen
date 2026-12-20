<?php

namespace App\Support;

use App\Models\AuditLog;
use App\Models\Lead;
use App\Models\LeadConsent;
use App\Models\LeadDuplicate;
use App\Models\LeadSource;
use App\Models\Order;
use App\Models\ProductPipelineItem;
use App\Models\ProspectInteraction;
use App\Models\ProspectResearch;
use App\Models\SolutionProposal;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DuplicateDetector
{
    /** Mendeteksi dan mencatat kandidat duplikat untuk suatu prospek baru/diperbarui (LD-08, C06). */
    public static function detectForLead(Lead $lead): void
    {
        if ($lead->apakah_digabung || $lead->is_merged) {
            return;
        }

        $merekId = $lead->merek_id ?? $lead->brand_id;
        $phone = $lead->telepon_ternormalisasi ?? $lead->normalized_phone;
        $email = $lead->email;
        $businessId = $lead->perusahaan_prospek_id ?? $lead->business_id;
        $name = $lead->nama ?? $lead->name;

        // Cegah lead tanpa identitas kontak dianggap menduplikasi seluruh prospek brand (C06)
        if (empty($phone) && empty($email) && (empty($businessId) || empty($name))) {
            return;
        }

        $query = Lead::where('merek_id', $merekId)
            ->where('id', '!=', $lead->id)
            ->where(function ($q) {
                $q->where('apakah_digabung', false)->orWhereNull('apakah_digabung');
            });

        $candidates = $query->where(function ($q) use ($phone, $email, $businessId, $name) {
            if (! empty($phone)) {
                $q->orWhere('telepon_ternormalisasi', $phone);
            }
            if (! empty($email)) {
                $q->orWhere('email', $email);
            }
            if (! empty($businessId) && ! empty($name)) {
                $q->orWhere(function ($sub) use ($businessId, $name) {
                    $sub->where('perusahaan_prospek_id', $businessId)->where('nama', $name);
                });
            }
        })->get();

        foreach ($candidates as $cand) {
            $firstId = min($lead->id, $cand->id);
            $secondId = max($lead->id, $cand->id);

            $reason = 'data_similar';
            $candPhone = $cand->telepon_ternormalisasi ?? $cand->normalized_phone;
            $candEmail = $cand->email;
            $candBusiness = $cand->perusahaan_prospek_id ?? $cand->business_id;
            $candName = $cand->nama ?? $cand->name;

            if (! empty($phone) && $phone === $candPhone) {
                $reason = 'same_whatsapp';
            } elseif (! empty($email) && $email === $candEmail) {
                $reason = 'same_email';
            } elseif ($businessId && $businessId === $candBusiness && $name === $candName) {
                $reason = 'same_name_company';
            }

            LeadDuplicate::firstOrCreate([
                'merek_id' => $merekId,
                'prospek_utama_id' => $firstId,
                'prospek_duplikat_id' => $secondId,
            ], [
                'alasan_kecocokan' => $reason,
                'status' => 'pending',
            ]);
        }
    }

    /** Menggabungkan dua prospek duplikat dengan snapshot pemulihan unmerge (LD-08, C05). */
    public static function merge(LeadDuplicate $duplicate, int $primaryLeadId, User $reviewer): void
    {
        if ($duplicate->status === 'merged') {
            return;
        }

        DB::transaction(function () use ($duplicate, $primaryLeadId, $reviewer) {
            $firstId = $duplicate->prospek_utama_id ?? $duplicate->lead_id;
            $secondId = $duplicate->prospek_duplikat_id ?? $duplicate->duplicate_lead_id;

            $leadA = Lead::findOrFail($firstId);
            $leadB = Lead::findOrFail($secondId);

            if (($leadA->merek_id ?? $leadA->brand_id) !== ($leadB->merek_id ?? $leadB->brand_id)) {
                throw new \DomainException('Tidak dapat menggabungkan prospek dari merek berbeda.');
            }

            $primary = ($primaryLeadId === $leadA->id) ? $leadA : $leadB;
            $secondary = ($primaryLeadId === $leadA->id) ? $leadB : $leadA;

            // Catat ID relasi yang dipindahkan dari prospek sekunder
            $movedSourceIds = $secondary->sources()->pluck('id')->toArray();
            $movedConsentIds = $secondary->consents()->pluck('id')->toArray();
            $movedInteractionIds = ProspectInteraction::where('prospek_id', $secondary->id)->pluck('id')->toArray();
            $movedResearchIds = ProspectResearch::where('prospek_id', $secondary->id)->pluck('id')->toArray();
            $movedProposalIds = SolutionProposal::where('prospek_id', $secondary->id)->pluck('id')->toArray();
            $movedPipelineItemIds = ProductPipelineItem::where('prospek_id', $secondary->id)->pluck('id')->toArray();
            $movedOrderIds = Order::where('prospek_id', $secondary->id)->pluck('id')->toArray();

            // Pindahkan segmen unik dari sekunder ke primer
            $primarySegmentIds = $primary->segments()->pluck('segmen.id')->toArray();
            $secondarySegmentIds = $secondary->segments()->pluck('segmen.id')->toArray();
            $attachedSegmentIds = array_values(array_diff($secondarySegmentIds, $primarySegmentIds));

            // Backfill atribut kosong pada prospek primer dari prospek sekunder
            $backfilledFields = [];
            $fillableKeys = ['email', 'telepon', 'jabatan', 'kota', 'alamat', 'perusahaan_prospek_id', 'produk_id', 'ditugaskan_ke_id'];
            foreach ($fillableKeys as $field) {
                if (empty($primary->{$field}) && ! empty($secondary->{$field})) {
                    $backfilledFields[$field] = $primary->{$field};
                    $primary->{$field} = $secondary->{$field};
                }
            }
            if (! empty($backfilledFields)) {
                $primary->save();
            }

            // Simpan snapshot keadaan lengkap sebelum penggabungan
            $snapshot = [
                'primary_lead_id' => $primary->id,
                'secondary_lead_id' => $secondary->id,
                'moved_source_ids' => $movedSourceIds,
                'moved_consent_ids' => $movedConsentIds,
                'moved_interaction_ids' => $movedInteractionIds,
                'moved_research_ids' => $movedResearchIds,
                'moved_proposal_ids' => $movedProposalIds,
                'moved_pipeline_item_ids' => $movedPipelineItemIds,
                'moved_order_ids' => $movedOrderIds,
                'attached_segment_ids' => $attachedSegmentIds,
                'backfilled_fields' => array_keys($backfilledFields),
                'secondary_data' => $secondary->toArray(),
            ];

            // Alihkan seluruh relasi prospek sekunder ke prospek primer (C05)
            if (! empty($movedSourceIds)) {
                LeadSource::whereIn('id', $movedSourceIds)->update(['prospek_id' => $primary->id]);
            }
            if (! empty($movedConsentIds)) {
                LeadConsent::whereIn('id', $movedConsentIds)->update(['prospek_id' => $primary->id]);

                // AK-03: Sinkronkan kolom snapshot izin pada prospek primer setelah penggabungan riwayat izin
                foreach (['whatsapp' => 'status_persetujuan_whatsapp', 'email' => 'status_persetujuan_email'] as $channel => $column) {
                    $latestConsent = LeadConsent::where('prospek_id', $primary->id)
                        ->where('kanal', $channel)
                        ->latest('diperoleh_pada')
                        ->latest('id')
                        ->first();
                    if ($latestConsent) {
                        $primary->{$column} = $latestConsent->status_persetujuan;
                    }
                }
                $primary->save();
            }
            if (! empty($movedInteractionIds)) {
                ProspectInteraction::whereIn('id', $movedInteractionIds)->update(['prospek_id' => $primary->id]);
            }
            if (! empty($movedResearchIds)) {
                ProspectResearch::whereIn('id', $movedResearchIds)->update(['prospek_id' => $primary->id]);
            }
            if (! empty($movedProposalIds)) {
                SolutionProposal::whereIn('id', $movedProposalIds)->update(['prospek_id' => $primary->id]);
            }
            if (! empty($movedPipelineItemIds)) {
                ProductPipelineItem::whereIn('id', $movedPipelineItemIds)->update(['prospek_id' => $primary->id]);
            }
            if (! empty($movedOrderIds)) {
                Order::whereIn('id', $movedOrderIds)->update(['prospek_id' => $primary->id]);
            }
            if (! empty($attachedSegmentIds)) {
                $primary->segments()->attach($attachedSegmentIds, ['ditambahkan_pada' => now()]);
            }

            // Tandai prospek sekunder sebagai merged
            $secondary->apakah_digabung = true;
            $secondary->digabung_ke_prospek_id = $primary->id;
            $secondary->save();

            // Perbarui catatan duplikat
            $duplicate->status = 'merged';
            $duplicate->cuplikan_data_penggabungan = $snapshot;
            $duplicate->digabung_pada = now();
            $duplicate->ditinjau_oleh_id = $reviewer->id;
            $duplicate->save();

            AuditLog::record(
                action: 'merge_lead',
                auditable: $primary,
                description: 'Penggabungan prospek duplikat (LD-08, C05)',
                newValues: ['merged_with_lead_id' => $secondary->id]
            );
        });
    }

    /** Membatalkan penggabungan prospek (unmerge) dalam batas waktu retensi 30 hari (LD-08, C05). */
    public static function unmerge(LeadDuplicate $duplicate, User $reviewer): void
    {
        DB::transaction(function () use ($duplicate, $reviewer) {
            $snapshot = $duplicate->cuplikan_data_penggabungan ?? $duplicate->merged_data_snapshot;
            if ($duplicate->status !== 'merged' || empty($snapshot)) {
                return;
            }

            $mergedAt = $duplicate->digabung_pada ?? $duplicate->merged_at;
            $isOver30Days = $mergedAt ? (abs(now()->diffInDays($mergedAt)) > 30) : false;
            if ($isOver30Days) {
                throw new \DomainException('Batas waktu pembatalan penggabungan 30 hari telah berakhir.');
            }

            $primaryId = $snapshot['primary_lead_id'];
            $secondaryId = $snapshot['secondary_lead_id'];

            // Kembalikan seluruh relasi ke prospek sekunder
            if (! empty($snapshot['moved_source_ids'])) {
                LeadSource::whereIn('id', $snapshot['moved_source_ids'])->update(['prospek_id' => $secondaryId]);
            }
            if (! empty($snapshot['moved_consent_ids'])) {
                LeadConsent::whereIn('id', $snapshot['moved_consent_ids'])->update(['prospek_id' => $secondaryId]);
            }
            if (! empty($snapshot['moved_interaction_ids'])) {
                ProspectInteraction::whereIn('id', $snapshot['moved_interaction_ids'])->update(['prospek_id' => $secondaryId]);
            }
            if (! empty($snapshot['moved_research_ids'])) {
                ProspectResearch::whereIn('id', $snapshot['moved_research_ids'])->update(['prospek_id' => $secondaryId]);
            }
            if (! empty($snapshot['moved_proposal_ids'])) {
                SolutionProposal::whereIn('id', $snapshot['moved_proposal_ids'])->update(['prospek_id' => $secondaryId]);
            }
            if (! empty($snapshot['moved_pipeline_item_ids'])) {
                ProductPipelineItem::whereIn('id', $snapshot['moved_pipeline_item_ids'])->update(['prospek_id' => $secondaryId]);
            }
            if (! empty($snapshot['moved_order_ids'])) {
                Order::whereIn('id', $snapshot['moved_order_ids'])->update(['prospek_id' => $secondaryId]);
            }

            $primary = Lead::find($primaryId);
            if ($primary && ! empty($snapshot['attached_segment_ids'])) {
                $primary->segments()->detach($snapshot['attached_segment_ids']);
            }

            // Kembalikan atribut backfill pada primer jika sekunder dipulihkan
            if ($primary && ! empty($snapshot['backfilled_fields'])) {
                foreach ($snapshot['backfilled_fields'] as $bfField) {
                    $primary->{$bfField} = null;
                }
                $primary->save();
            }

            $secondary = Lead::find($secondaryId);
            if ($secondary) {
                $secondary->apakah_digabung = false;
                $secondary->digabung_ke_prospek_id = null;
                $secondary->save();
            }

            $duplicate->status = 'pending';
            $duplicate->cuplikan_data_penggabungan = null;
            $duplicate->digabung_pada = null;
            $duplicate->ditinjau_oleh_id = $reviewer->id;
            $duplicate->save();

            if ($secondary) {
                AuditLog::record(
                    action: 'unmerge_lead',
                    auditable: $secondary,
                    description: 'Pembatalan penggabungan prospek duplikat (LD-08, C05)',
                    newValues: ['status' => 'restored']
                );
            }
        });
    }

    /** Menghitung skor kemiripan persentase (0-100) secara deterministik antara dua kandidat prospek duplikat (LD-08). */
    public static function computeSimilarityScore(?Lead $leadA, ?Lead $leadB, ?string $reason = null): int
    {
        if (! $leadA || ! $leadB) {
            return match ($reason) {
                'same_whatsapp', 'whatsapp_sama', 'telepon_sama' => 95,
                'same_email', 'email_sama' => 90,
                'same_name_company', 'nama_perusahaan_sama' => 85,
                default => 75,
            };
        }

        $score = 0;

        $phoneA = $leadA->telepon_ternormalisasi ?? $leadA->normalized_phone;
        $phoneB = $leadB->telepon_ternormalisasi ?? $leadB->normalized_phone;
        $phoneMatch = ! empty($phoneA) && $phoneA === $phoneB;

        $emailA = strtolower(trim((string) ($leadA->email ?? '')));
        $emailB = strtolower(trim((string) ($leadB->email ?? '')));
        $emailMatch = $emailA !== '' && $emailA === $emailB;

        $bizA = $leadA->perusahaan_prospek_id ?? $leadA->business_id;
        $bizB = $leadB->perusahaan_prospek_id ?? $leadB->business_id;
        $bizMatch = ! empty($bizA) && (int) $bizA === (int) $bizB;

        $nameA = strtolower(trim((string) ($leadA->nama ?? $leadA->name ?? '')));
        $nameB = strtolower(trim((string) ($leadB->nama ?? $leadB->name ?? '')));
        $namePct = 0.0;
        if ($nameA !== '' && $nameB !== '') {
            similar_text($nameA, $nameB, $namePct);
        }

        $cityA = strtolower(trim((string) ($leadA->kota ?? $leadA->city ?? '')));
        $cityB = strtolower(trim((string) ($leadB->kota ?? $leadB->city ?? '')));
        $cityMatch = $cityA !== '' && $cityA === $cityB;

        if ($phoneMatch) {
            $score += 55;
        }
        if ($emailMatch) {
            $score += 45;
        }
        if ($bizMatch) {
            $score += 20;
        }
        $score += (int) round(($namePct / 100) * 30);
        if ($cityMatch) {
            $score += 10;
        }

        if ($phoneMatch && $score < 92) {
            $score = 92 + (int) round(($namePct / 100) * 8);
        } elseif ($emailMatch && $score < 88) {
            $score = 88 + (int) round(($namePct / 100) * 10);
        } elseif ($bizMatch && $namePct >= 80 && $score < 82) {
            $score = 85;
        }

        return min(100, max(50, $score));
    }
}
