<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResearchProductRecommendation extends Model
{
    use HasFactory;

    /** Nama tabel basis data Bahasa Indonesia. */
    protected $table = 'rekomendasi_produk_riset';

    /** Kolom yang dilindungi dari pengisian massal. */
    protected $guarded = ['id'];

    /** Format tipe data atribut. */
    protected function casts(): array
    {
        return [
            'estimasi_nilai' => 'decimal:2',
            'skor_prioritas' => 'integer',
            'apakah_aktif' => 'boolean',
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

    /** Mutator dwibahasa untuk brand_id dan merek_id. */
    public function setBrandIdAttribute($value): void
    {
        $this->attributes['merek_id'] = $value;
    }

    public function getBrandIdAttribute()
    {
        return $this->attributes['merek_id'] ?? null;
    }

    /** Mutator dwibahasa untuk product_id dan produk_id. */
    public function setProductIdAttribute($value): void
    {
        $this->attributes['produk_id'] = $value;
    }

    public function getProductIdAttribute()
    {
        return $this->attributes['produk_id'] ?? null;
    }

    /** Mutator dwibahasa untuk need_id dan kebutuhan_riset_id. */
    public function setNeedIdAttribute($value): void
    {
        $this->attributes['kebutuhan_riset_id'] = $value;
    }

    public function getNeedIdAttribute()
    {
        return $this->attributes['kebutuhan_riset_id'] ?? null;
    }

    /** Mutator dwibahasa untuk match_reason dan alasan_kecocokan. */
    public function setMatchReasonAttribute($value): void
    {
        $this->attributes['alasan_kecocokan'] = $value;
    }

    public function getMatchReasonAttribute()
    {
        return $this->attributes['alasan_kecocokan'] ?? null;
    }

    /** Mutator dwibahasa untuk estimated_value dan estimasi_nilai. */
    public function setEstimatedValueAttribute($value): void
    {
        $this->attributes['estimasi_nilai'] = $value;
    }

    public function getEstimatedValueAttribute()
    {
        return $this->attributes['estimasi_nilai'] ?? null;
    }

    /** Mutator dwibahasa untuk priority_score dan skor_prioritas. */
    public function setPriorityScoreAttribute($value): void
    {
        $this->attributes['skor_prioritas'] = $value;
    }

    public function getPriorityScoreAttribute()
    {
        return $this->attributes['skor_prioritas'] ?? 1;
    }

    /** Mutator dwibahasa untuk is_active dan apakah_aktif. */
    public function setIsActiveAttribute($value): void
    {
        $this->attributes['apakah_aktif'] = (bool) $value;
    }

    public function getIsActiveAttribute(): bool
    {
        return (bool) ($this->attributes['apakah_aktif'] ?? true);
    }

    /** Relasi dokumen riset induk. */
    public function prospectResearch(): BelongsTo
    {
        return $this->belongsTo(ProspectResearch::class, 'riset_prospek_id');
    }

    /** Relasi brand pemilik produk dan riset. */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'merek_id');
    }

    /** Relasi produk yang direkomendasikan. */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'produk_id');
    }

    /** Relasi kebutuhan yang dijawab oleh rekomendasi ini. */
    public function need(): BelongsTo
    {
        return $this->belongsTo(ResearchNeed::class, 'kebutuhan_riset_id');
    }

    /** Scope penyaring rekomendasi aktif. */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('apakah_aktif', true);
    }
}
