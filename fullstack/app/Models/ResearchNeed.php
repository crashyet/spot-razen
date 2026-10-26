<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ResearchNeed extends Model
{
    use HasFactory;

    /** Nama tabel basis data Bahasa Indonesia. */
    protected $table = 'kebutuhan_riset';

    /** Kolom yang dilindungi dari pengisian massal. */
    protected $guarded = ['id'];

    /** Format tipe data atribut. */
    protected function casts(): array
    {
        return [
            'diubah_dari_asumsi_pada' => 'datetime',
            'diverifikasi_pada' => 'datetime',
        ];
    }

    /** Mutator dwibahasa untuk research_id dan riset_prospek_id. */
    public function setResearchIdAttribute($value): void
    {
        $this->attributes['riset_prospek_id'] = $value;
    }

    public function getResearchIdAttribute()
    {
        return $this->attributes['riset_prospek_id'] ?? null;
    }

    /** Mutator dwibahasa untuk statement_type dan tipe_pernyataan. */
    public function setStatementTypeAttribute($value): void
    {
        $this->attributes['tipe_pernyataan'] = $value;
    }

    public function getStatementTypeAttribute()
    {
        return $this->attributes['tipe_pernyataan'] ?? 'assumption';
    }

    /** Mutator dwibahasa untuk category dan kategori. */
    public function setCategoryAttribute($value): void
    {
        $this->attributes['kategori'] = $value;
    }

    public function getCategoryAttribute()
    {
        return $this->attributes['kategori'] ?? null;
    }

    /** Mutator dwibahasa untuk need_statement dan pernyataan_kebutuhan. */
    public function setNeedStatementAttribute($value): void
    {
        $this->attributes['pernyataan_kebutuhan'] = $value;
    }

    public function getNeedStatementAttribute()
    {
        return $this->attributes['pernyataan_kebutuhan'] ?? null;
    }

    /** Mutator dwibahasa untuk priority_level dan tingkat_prioritas. */
    public function setPriorityLevelAttribute($value): void
    {
        $this->attributes['tingkat_prioritas'] = $value;
    }

    public function getPriorityLevelAttribute()
    {
        return $this->attributes['tingkat_prioritas'] ?? 'medium';
    }

    /** Mutator dwibahasa untuk confidence_level dan tingkat_keyakinan. */
    public function setConfidenceLevelAttribute($value): void
    {
        $this->attributes['tingkat_keyakinan'] = $value;
    }

    public function getConfidenceLevelAttribute()
    {
        return $this->attributes['tingkat_keyakinan'] ?? 'medium';
    }

    /** Mutator dwibahasa untuk validation_status dan status_validasi. */
    public function setValidationStatusAttribute($value): void
    {
        $this->attributes['status_validasi'] = $value;
    }

    public function getValidationStatusAttribute()
    {
        return $this->attributes['status_validasi'] ?? 'unverified';
    }

    /** Mutator dwibahasa untuk evidence_summary dan ringkasan_bukti. */
    public function setEvidenceSummaryAttribute($value): void
    {
        $this->attributes['ringkasan_bukti'] = $value;
    }

    public function getEvidenceSummaryAttribute()
    {
        return $this->attributes['ringkasan_bukti'] ?? null;
    }

    /** Mutator dwibahasa untuk validation_notes dan catatan_validasi. */
    public function setValidationNotesAttribute($value): void
    {
        $this->attributes['catatan_validasi'] = $value;
    }

    public function getValidationNotesAttribute()
    {
        return $this->attributes['catatan_validasi'] ?? null;
    }

    /** Mutator dwibahasa untuk converted_from_assumption_at. */
    public function setConvertedFromAssumptionAtAttribute($value): void
    {
        $this->attributes['diubah_dari_asumsi_pada'] = $value;
    }

    public function getConvertedFromAssumptionAtAttribute()
    {
        return $this->attributes['diubah_dari_asumsi_pada'] ?? null;
    }

    /** Mutator dwibahasa untuk verified_at dan diverifikasi_pada. */
    public function setVerifiedAtAttribute($value): void
    {
        $this->attributes['diverifikasi_pada'] = $value;
    }

    public function getVerifiedAtAttribute()
    {
        return $this->attributes['diverifikasi_pada'] ?? null;
    }

    /** Mutator dwibahasa untuk verified_by dan diverifikasi_oleh_id. */
    public function setVerifiedByAttribute($value): void
    {
        $this->attributes['diverifikasi_oleh_id'] = $value;
    }

    public function getVerifiedByAttribute()
    {
        return $this->attributes['diverifikasi_oleh_id'] ?? null;
    }

    /** Relasi dokumen riset induk. */
    public function prospectResearch(): BelongsTo
    {
        return $this->belongsTo(ProspectResearch::class, 'riset_prospek_id');
    }

    /** Relasi verifikator bukti kebutuhan. */
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh_id');
    }

    /** Relasi sumber bukti pendukung kebutuhan/fakta ini. */
    public function sources(): HasMany
    {
        return $this->hasMany(ResearchSource::class, 'kebutuhan_riset_id');
    }

    /** Relasi rekomendasi produk yang merujuk kebutuhan ini. */
    public function productRecommendations(): HasMany
    {
        return $this->hasMany(ResearchProductRecommendation::class, 'kebutuhan_riset_id');
    }
}
