<?php

namespace App\Services;

use App\Models\ProspectResearch;
use App\Models\ResearchScoringWeight;

class ResearchScoringService
{
    /**
     * Menghitung skor kecocokan (0-100) dan rincian faktor untuk dokumen riset.
     *
     * @return array{fit_score: float, scope_type: string, scope_id: int, version: int, breakdown: array}
     */
    public function calculate(ProspectResearch $research): array
    {
        // 1. Cari konfigurasi bobot aktif: utamakan brand scope, jika tidak ada gunakan global
        $brandConfig = ResearchScoringWeight::forScope('brand', $research->brand_id)
            ->active()
            ->orderBy('id')
            ->get();

        if ($brandConfig->isNotEmpty()) {
            $weights = $brandConfig;
            $scopeType = 'brand';
            $scopeId = $research->brand_id;
            $version = $brandConfig->first()->version;
        } else {
            $weights = ResearchScoringWeight::forScope('global', 0)
                ->active()
                ->orderBy('id')
                ->get();
            $scopeType = 'global';
            $scopeId = 0;
            $version = $weights->isNotEmpty() ? $weights->first()->version : 1;
        }

        // 2. Evaluasi jawaban dan temuan fakta per faktor
        $research->loadMissing(['answers.question', 'needs', 'sources', 'productRecommendations.product']);
        $answers = $research->answers;
        $needs = $research->needs;

        $breakdown = [];
        $totalFitScore = 0.0;

        // Default faktor jika tabel bobot belum diisi
        if ($weights->isEmpty()) {
            return [
                'fit_score' => 0.0,
                'scope_type' => 'global',
                'scope_id' => 0,
                'version' => 1,
                'breakdown' => [],
            ];
        }

        foreach ($weights as $weight) {
            $factorKey = $weight->factor_key;
            $weightPct = (float) $weight->weight_percentage;

            // Hitung nilai capaian faktor (0.0 - 100.0) berdasarkan jawaban kuesioner dan fakta
            $factorRawScore = $this->evaluateFactorScore($factorKey, $answers, $needs);
            $weightedScore = round(($factorRawScore * ($weightPct / 100.0)), 2);

            $breakdown[] = [
                'factor_key' => $factorKey,
                'factor_label' => $weight->factor_label,
                'weight_percentage' => $weightPct,
                'raw_score' => $factorRawScore,
                'weighted_score' => $weightedScore,
            ];

            $totalFitScore += $weightedScore;
        }

        $finalScore = min(100.0, max(0.0, round($totalFitScore, 2)));

        return [
            'fit_score' => $finalScore,
            'scope_type' => $scopeType,
            'scope_id' => $scopeId,
            'version' => $version,
            'breakdown' => $breakdown,
        ];
    }

    /**
     * Mengevaluasi skor mentah suatu faktor (0 - 100) berdasarkan jawaban dan kebutuhan.
     */
    protected function evaluateFactorScore(string $factorKey, $answers, $needs): float
    {
        // Cari jawaban kuesioner yang terikat ke faktor ini
        $matchedAnswers = $answers->filter(function ($ans) use ($factorKey) {
            return $ans->question && $ans->question->scoring_factor_key === $factorKey;
        });

        $scoreSum = 0;
        $count = 0;

        foreach ($matchedAnswers as $ans) {
            if ($ans->score_value !== null) {
                $scoreSum += (float) $ans->score_value;
                $count++;
            } elseif (!empty($ans->answer_text)) {
                // Skala default jika terisi teks
                $scoreSum += 75.0;
                $count++;
            }
        }

        // Tambahan nilai dari fakta terverifikasi
        $verifiedFacts = $needs->where('statement_type', 'fact')
            ->where('validation_status', 'verified');

        $bonusFact = min(20.0, $verifiedFacts->count() * 10.0);

        if ($count > 0) {
            $base = ($scoreSum / $count);
            return min(100.0, round($base + ($bonusFact * 0.2), 2));
        }

        // Jika tidak ada kuesioner khusus, gunakan rasio fakta terverifikasi
        if ($verifiedFacts->isNotEmpty()) {
            return min(100.0, 50.0 + ($verifiedFacts->count() * 15.0));
        }

        return 50.0; // Nilai netral awal
    }

    /**
     * Membuat snapshot immutable saat dokumen riset disetujui.
     */
    public function generateApprovalSnapshot(ProspectResearch $research): array
    {
        $research->loadMissing([
            'lead.business',
            'brand',
            'template.questions',
            'answers.question',
            'needs.sources',
            'sources',
            'productRecommendations.product',
            'analyst',
        ]);

        return [
            'snapshot_created_at' => now()->toIso8601String(),
            'research' => [
                'id' => $research->id,
                'research_number' => $research->research_number,
                'title' => $research->title,
                'research_date' => $research->research_date->toDateString(),
                'version' => $research->version,
                'fit_score' => (float) $research->fit_score,
                'scoring_scope' => [
                    'scope_type' => $research->scoring_scope_type,
                    'scope_id' => $research->scoring_scope_id,
                    'version' => $research->scoring_version,
                ],
                'scoring_breakdown' => $research->scoring_breakdown,
                'executive_summary' => $research->executive_summary,
            ],
            'lead' => [
                'id' => $research->lead->id,
                'name' => $research->lead->name,
                'job_title' => $research->lead->job_title,
                'company' => $research->lead->business ? $research->lead->business->name : null,
                'city' => $research->lead->city,
                'brand_name' => $research->brand->name,
            ],
            'template' => [
                'id' => $research->template->id,
                'code' => $research->template->code,
                'title' => $research->template->title,
            ],
            'answers' => $research->answers->map(function ($a) {
                return [
                    'question_id' => $a->question_id,
                    'section' => $a->question ? $a->question->section_name : '',
                    'question' => $a->question ? $a->question->question_text : '',
                    'answer' => $a->answer_text,
                    'score_value' => $a->score_value,
                ];
            })->values()->toArray(),
            'needs_and_facts' => $research->needs->map(function ($n) {
                return [
                    'id' => $n->id,
                    'statement_type' => $n->statement_type,
                    'category' => $n->category,
                    'statement' => $n->need_statement,
                    'priority' => $n->priority_level,
                    'confidence' => $n->confidence_level,
                    'validation_status' => $n->validation_status,
                    'evidence_summary' => $n->evidence_summary,
                ];
            })->values()->toArray(),
            'sources' => $research->sources->map(function ($s) {
                return [
                    'id' => $s->id,
                    'source_type' => $s->source_type,
                    'title' => $s->title,
                    'reference' => $s->url_or_reference,
                    'credibility' => $s->credibility_score,
                    'snippet' => $s->extracted_data_snippet,
                ];
            })->values()->toArray(),
            'recommendations' => $research->productRecommendations->where('is_active', true)->map(function ($r) {
                return [
                    'product_id' => $r->product_id,
                    'product_name' => $r->product ? $r->product->name : '',
                    'match_reason' => $r->match_reason,
                    'estimated_value' => (float) $r->estimated_value,
                    'priority' => $r->priority_score,
                ];
            })->values()->toArray(),
            'analyst' => [
                'id' => $research->analyst->id,
                'name' => $research->analyst->name,
                'email' => $research->analyst->email,
            ],
        ];
    }
}
