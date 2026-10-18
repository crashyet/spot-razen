<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ResearchTemplateQuestion extends Model
{
    use HasFactory;

    /** Nama tabel basis data Bahasa Indonesia. */
    protected $table = 'pertanyaan_template_riset';

    /** Kolom yang dilindungi dari pengisian massal. */
    protected $guarded = ['id'];

    /** Format tipe data atribut. */
    protected function casts(): array
    {
        return [
            'opsi' => 'array',
            'kontribusi_bobot' => 'decimal:2',
            'apakah_wajib' => 'boolean',
            'apakah_aktif' => 'boolean',
            'urutan' => 'integer',
        ];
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

    /** Mutator dwibahasa untuk section_name dan nama_seksi. */
    public function setSectionNameAttribute($value): void
    {
        $this->attributes['nama_seksi'] = $value;
    }

    public function getSectionNameAttribute()
    {
        return $this->attributes['nama_seksi'] ?? null;
    }

    /** Mutator dwibahasa untuk question_text dan teks_pertanyaan. */
    public function setQuestionTextAttribute($value): void
    {
        $this->attributes['teks_pertanyaan'] = $value;
    }

    public function getQuestionTextAttribute()
    {
        return $this->attributes['teks_pertanyaan'] ?? null;
    }

    /** Mutator dwibahasa untuk field_type dan tipe_bidang. */
    public function setFieldTypeAttribute($value): void
    {
        $this->attributes['tipe_bidang'] = $value;
    }

    public function getFieldTypeAttribute()
    {
        return $this->attributes['tipe_bidang'] ?? 'text';
    }

    /** Mutator dwibahasa untuk options dan opsi. */
    public function setOptionsAttribute($value): void
    {
        $this->attributes['opsi'] = is_array($value) ? json_encode($value) : $value;
    }

    public function getOptionsAttribute()
    {
        $val = $this->attributes['opsi'] ?? null;
        return is_string($val) ? json_decode($val, true) : $val;
    }

    /** Mutator dwibahasa untuk scoring_factor_key dan kunci_faktor_skor. */
    public function setScoringFactorKeyAttribute($value): void
    {
        $this->attributes['kunci_faktor_skor'] = $value;
    }

    public function getScoringFactorKeyAttribute()
    {
        return $this->attributes['kunci_faktor_skor'] ?? null;
    }

    /** Mutator dwibahasa untuk weight_contribution dan kontribusi_bobot. */
    public function setWeightContributionAttribute($value): void
    {
        $this->attributes['kontribusi_bobot'] = $value;
    }

    public function getWeightContributionAttribute()
    {
        return $this->attributes['kontribusi_bobot'] ?? 0;
    }

    /** Mutator dwibahasa untuk is_mandatory dan apakah_wajib. */
    public function setIsMandatoryAttribute($value): void
    {
        $this->attributes['apakah_wajib'] = (bool) $value;
    }

    public function getIsMandatoryAttribute(): bool
    {
        return (bool) ($this->attributes['apakah_wajib'] ?? true);
    }

    /** Mutator dwibahasa untuk order_index dan urutan. */
    public function setOrderIndexAttribute($value): void
    {
        $this->attributes['urutan'] = $value;
    }

    public function getOrderIndexAttribute()
    {
        return $this->attributes['urutan'] ?? 0;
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

    /** Relasi template riset induk. */
    public function template(): BelongsTo
    {
        return $this->belongsTo(ResearchTemplate::class, 'template_riset_id');
    }

    /** Relasi jawaban-jawaban riset yang merujuk pertanyaan ini. */
    public function answers(): HasMany
    {
        return $this->hasMany(ResearchAnswer::class, 'pertanyaan_template_riset_id');
    }

    /** Scope penyaring pertanyaan aktif. */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('apakah_aktif', true);
    }
}
