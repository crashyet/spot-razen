<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProspectResearch extends Model
{
    use HasFactory;

    /** Nama tabel basis data Bahasa Indonesia. */
    protected $table = 'riset_prospek';

    /** Kolom yang dilindungi dari pengisian massal. */
    protected $guarded = ['id'];

    /** Format tipe data atribut. */
    protected function casts(): array
    {
        return [
            'tanggal_riset' => 'date',
            'diajukan_pada' => 'datetime',
            'disetujui_pada' => 'datetime',
            'apakah_dikunci' => 'boolean',
            'versi' => 'integer',
            'skor_kecocokan' => 'decimal:2',
            'versi_skor' => 'integer',
            'id_cakupan_skor' => 'integer',
            'rincian_skor' => 'array',
            'snapshot_template' => 'array',
            'apakah_disunting_manusia' => 'boolean',
        ];
    }

    /** Mutator dwibahasa untuk brand_id dan merek_id. */
    public function setBrandIdAttribute($value): void
    {
        $this->attributes['merek_id'] = $value;
    }

    public function getBrandIdAttribute()
    {
        return $this->attributes['merek_id'] ?? null;
    }

    /** Mutator dwibahasa untuk lead_id dan prospek_id. */
    public function setLeadIdAttribute($value): void
    {
        $this->attributes['prospek_id'] = $value;
    }

    public function getLeadIdAttribute()
    {
        return $this->attributes['prospek_id'] ?? null;
    }

    /** Mutator dwibahasa untuk template_id dan template_riset_id. */
    public function setTemplateIdAttribute($value): void
    {
        $this->attributes['template_riset_id'] = $value;
    }

    public function getTemplateIdAttribute()
    {
        return $this->attributes['template_riset_id'] ?? null;
    }

    /** Mutator dwibahasa untuk research_number dan nomor_riset. */
    public function setResearchNumberAttribute($value): void
    {
        $this->attributes['nomor_riset'] = $value;
    }

    public function getResearchNumberAttribute()
    {
        return $this->attributes['nomor_riset'] ?? null;
    }

    /** Mutator dwibahasa untuk title dan judul. */
    public function setTitleAttribute($value): void
    {
        $this->attributes['judul'] = $value;
    }

    public function getTitleAttribute()
    {
        return $this->attributes['judul'] ?? null;
    }

    /** Mutator dwibahasa untuk research_date dan tanggal_riset. */
    public function setResearchDateAttribute($value): void
    {
        $this->attributes['tanggal_riset'] = $value;
    }

    public function getResearchDateAttribute()
    {
        $val = $this->attributes['tanggal_riset'] ?? null;
        return $val ? $this->asDate($val) : null;
    }

    /** Mutator dwibahasa untuk analyst_user_id. */
    public function setAnalystUserIdAttribute($value): void
    {
        $this->attributes['analis_user_id'] = $value;
    }

    public function getAnalystUserIdAttribute()
    {
        return $this->attributes['analis_user_id'] ?? null;
    }

    /** Mutator dwibahasa untuk version dan versi. */
    public function setVersionAttribute($value): void
    {
        $this->attributes['versi'] = $value;
    }

    public function getVersionAttribute()
    {
        return $this->attributes['versi'] ?? 1;
    }

    /** Mutator dwibahasa untuk is_locked dan apakah_dikunci. */
    public function setIsLockedAttribute($value): void
    {
        $this->attributes['apakah_dikunci'] = (bool) $value;
    }

    public function getIsLockedAttribute(): bool
    {
        return (bool) ($this->attributes['apakah_dikunci'] ?? false);
    }

    /** Mutator dwibahasa untuk fit_score dan skor_kecocokan. */
    public function setFitScoreAttribute($value): void
    {
        $this->attributes['skor_kecocokan'] = $value;
    }

    public function getFitScoreAttribute()
    {
        return $this->attributes['skor_kecocokan'] ?? null;
    }

    /** Mutator dwibahasa untuk scoring_scope_type dan tipe_cakupan_skor. */
    public function setScoringScopeTypeAttribute($value): void
    {
        $this->attributes['tipe_cakupan_skor'] = $value;
    }

    public function getScoringScopeTypeAttribute()
    {
        return $this->attributes['tipe_cakupan_skor'] ?? 'global';
    }

    /** Mutator dwibahasa untuk scoring_scope_id dan id_cakupan_skor. */
    public function setScoringScopeIdAttribute($value): void
    {
        $this->attributes['id_cakupan_skor'] = $value;
    }

    public function getScoringScopeIdAttribute()
    {
        return $this->attributes['id_cakupan_skor'] ?? 0;
    }

    /** Mutator dwibahasa untuk scoring_version dan versi_skor. */
    public function setScoringVersionAttribute($value): void
    {
        $this->attributes['versi_skor'] = $value;
    }

    public function getScoringVersionAttribute()
    {
        return $this->attributes['versi_skor'] ?? 1;
    }

    /** Mutator dwibahasa untuk scoring_breakdown dan rincian_skor. */
    public function setScoringBreakdownAttribute($value): void
    {
        $this->attributes['rincian_skor'] = is_array($value) ? json_encode($value) : $value;
    }

    public function getScoringBreakdownAttribute()
    {
        $val = $this->attributes['rincian_skor'] ?? null;
        return is_string($val) ? json_decode($val, true) : $val;
    }

    /** Mutator dwibahasa untuk executive_summary dan ringkasan_eksekutif. */
    public function setExecutiveSummaryAttribute($value): void
    {
        $this->attributes['ringkasan_eksekutif'] = $value;
    }

    public function getExecutiveSummaryAttribute()
    {
        return $this->attributes['ringkasan_eksekutif'] ?? null;
    }

    /** Mutator dwibahasa untuk notes dan catatan. */
    public function setNotesAttribute($value): void
    {
        $this->attributes['catatan'] = $value;
    }

    public function getNotesAttribute()
    {
        return $this->attributes['catatan'] ?? null;
    }

    /** Mutator dwibahasa untuk template_snapshot dan snapshot_template. */
    public function setTemplateSnapshotAttribute($value): void
    {
        $this->attributes['snapshot_template'] = is_array($value) ? json_encode($value) : $value;
    }

    public function getTemplateSnapshotAttribute()
    {
        $val = $this->attributes['snapshot_template'] ?? null;
        return is_string($val) ? json_decode($val, true) : $val;
    }

    /** Mutator dwibahasa untuk submitted_at dan diajukan_pada. */
    public function setSubmittedAtAttribute($value): void
    {
        $this->attributes['diajukan_pada'] = $value;
    }

    public function getSubmittedAtAttribute()
    {
        $val = $this->attributes['diajukan_pada'] ?? null;
        return $val ? $this->asDateTime($val) : null;
    }

    /** Mutator dwibahasa untuk approved_at dan disetujui_pada. */
    public function setApprovedAtAttribute($value): void
    {
        $this->attributes['disetujui_pada'] = $value;
    }

    public function getApprovedAtAttribute()
    {
        $val = $this->attributes['disetujui_pada'] ?? null;
        return $val ? $this->asDateTime($val) : null;
    }

    /** Relasi merek pemilik dokumen riset. */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'merek_id');
    }

    /** Relasi lead prospek yang diteliti. */
    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class, 'prospek_id');
    }

    /** Relasi template kuesioner riset. */
    public function template(): BelongsTo
    {
        return $this->belongsTo(ResearchTemplate::class, 'template_riset_id');
    }

    /** Relasi analis staf riset yang bertanggung jawab. */
    public function analyst(): BelongsTo
    {
        return $this->belongsTo(User::class, 'analis_user_id');
    }

    /** Relasi analis yang terakhir menyunting dokumen riset. */
    public function lastEditor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'terakhir_disunting_oleh_id');
    }

    /** Relasi seluruh jawaban kuesioner riset. */
    public function answers(): HasMany
    {
        return $this->hasMany(ResearchAnswer::class, 'riset_prospek_id');
    }

    /** Relasi daftar kebutuhan dan fakta prospek. */
    public function needs(): HasMany
    {
        return $this->hasMany(ResearchNeed::class, 'riset_prospek_id');
    }

    /** Relasi daftar sumber referensi dan bukti data. */
    public function sources(): HasMany
    {
        return $this->hasMany(ResearchSource::class, 'riset_prospek_id');
    }

    /** Relasi rekomendasi produk untuk prospek ini. */
    public function productRecommendations(): HasMany
    {
        return $this->hasMany(ResearchProductRecommendation::class, 'riset_prospek_id');
    }

    /** Relasi riwayat review dan persetujuan riset. */
    public function reviews(): HasMany
    {
        return $this->hasMany(ResearchReview::class, 'riset_prospek_id')->latest();
    }

    /** Relasi ke dokumen penawaran solusi yang disusun dari riset ini. */
    public function solutionProposals(): HasMany
    {
        return $this->hasMany(SolutionProposal::class, 'riset_prospek_id');
    }

    /** Memeriksa apakah dokumen riset dapat diedit oleh analis. */
    public function isEditable(): bool
    {
        return !$this->is_locked && in_array($this->status, ['draft', 'rejected', 'revision_requested']);
    }

    /** Scope penyaring berdasarkan brand. */
    public function scopeForBrand(Builder $query, int $brandId): Builder
    {
        return $query->where('merek_id', $brandId);
    }

    /** Scope penyaring berdasarkan status. */
    public function scopeStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    /** Sinkronisasi jawaban kuesioner template. */
    public function syncAnswers(array $answers): void
    {
        foreach ($answers as $ans) {
            ResearchAnswer::updateOrCreate(
                [
                    'riset_prospek_id' => $this->id,
                    'pertanyaan_template_riset_id' => $ans['question_id'] ?? $ans['pertanyaan_template_riset_id'],
                ],
                [
                    'template_riset_id' => $this->template_riset_id,
                    'teks_jawaban' => $ans['answer_text'] ?? $ans['teks_jawaban'] ?? null,
                    'nilai_skor' => isset($ans['score_value']) && $ans['score_value'] !== '' ? $ans['score_value'] : ($ans['nilai_skor'] ?? null),
                ]
            );
        }
    }

    /** Sinkronisasi temuan kebutuhan dan fakta prospek. */
    public function syncNeeds(array $needs, int $userId): void
    {
        foreach ($needs as $needData) {
            $statement = $needData['need_statement'] ?? $needData['pernyataan_kebutuhan'] ?? null;
            if (empty($statement)) {
                continue;
            }

            $validationStatus = $needData['validation_status'] ?? $needData['status_validasi'] ?? 'unverified';
            $isVerified = $validationStatus === 'verified';

            ResearchNeed::updateOrCreate(
                ['id' => $needData['id'] ?? null, 'riset_prospek_id' => $this->id],
                [
                    'kategori' => $needData['category'] ?? $needData['kategori'],
                    'tipe_pernyataan' => $needData['statement_type'] ?? $needData['tipe_pernyataan'],
                    'pernyataan_kebutuhan' => $statement,
                    'tingkat_prioritas' => $needData['priority_level'] ?? $needData['tingkat_prioritas'] ?? 'medium',
                    'tingkat_keyakinan' => $needData['confidence_level'] ?? $needData['tingkat_keyakinan'] ?? 'medium',
                    'status_validasi' => $validationStatus,
                    'ringkasan_bukti' => $needData['evidence_summary'] ?? $needData['ringkasan_bukti'] ?? null,
                    'catatan_validasi' => $needData['validation_notes'] ?? $needData['catatan_validasi'] ?? null,
                    'diverifikasi_pada' => $isVerified ? now() : null,
                    'diverifikasi_oleh_id' => $isVerified ? $userId : null,
                ]
            );
        }
    }

    /** Sinkronisasi sumber referensi dan bukti data. */
    public function syncSources(array $sources): void
    {
        foreach ($sources as $srcData) {
            $title = $srcData['title'] ?? $srcData['judul'] ?? null;
            $url = $srcData['url_or_reference'] ?? $srcData['url_atau_referensi'] ?? null;
            if (empty($title) || empty($url)) {
                continue;
            }

            ResearchSource::updateOrCreate(
                ['id' => $srcData['id'] ?? null, 'riset_prospek_id' => $this->id],
                [
                    'kebutuhan_riset_id' => !empty($srcData['need_id']) ? $srcData['need_id'] : ($srcData['kebutuhan_riset_id'] ?? null),
                    'tipe_sumber' => $srcData['source_type'] ?? $srcData['tipe_sumber'],
                    'judul' => $title,
                    'url_atau_referensi' => $url,
                    'tanggal_publikasi' => $srcData['publication_date'] ?? $srcData['tanggal_publikasi'] ?? null,
                    'tanggal_diambil' => $srcData['retrieval_date'] ?? $srcData['tanggal_diambil'] ?? now()->toDateString(),
                    'cuplikan_data_ekstraksi' => $srcData['extracted_data_snippet'] ?? $srcData['cuplikan_data_ekstraksi'] ?? '',
                    'skor_kredibilitas' => $srcData['credibility_score'] ?? $srcData['skor_kredibilitas'] ?? 'high',
                ]
            );
        }
    }

    /** Sinkronisasi rekomendasi produk aktif brand. */
    public function syncRecommendations(array $recommendations): void
    {
        foreach ($recommendations as $recData) {
            $productId = $recData['product_id'] ?? $recData['produk_id'] ?? null;
            $matchReason = $recData['match_reason'] ?? $recData['alasan_kecocokan'] ?? null;
            if (empty($productId) || empty($matchReason)) {
                continue;
            }

            ResearchProductRecommendation::updateOrCreate(
                ['id' => $recData['id'] ?? null, 'riset_prospek_id' => $this->id],
                [
                    'merek_id' => $this->merek_id,
                    'produk_id' => $productId,
                    'kebutuhan_riset_id' => !empty($recData['need_id']) ? $recData['need_id'] : ($recData['kebutuhan_riset_id'] ?? null),
                    'alasan_kecocokan' => $matchReason,
                    'estimasi_nilai' => $recData['estimated_value'] ?? $recData['estimasi_nilai'] ?? null,
                    'skor_prioritas' => $recData['priority_score'] ?? $recData['skor_prioritas'] ?? 1,
                    'apakah_aktif' => isset($recData['is_active']) ? (bool) $recData['is_active'] : ($recData['apakah_aktif'] ?? true),
                ]
            );
        }
    }
}
