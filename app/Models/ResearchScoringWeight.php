<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResearchScoringWeight extends Model
{
    use HasFactory;

    /** Nama tabel basis data Bahasa Indonesia. */
    protected $table = 'bobot_skor_riset';

    /** Kolom yang dilindungi dari pengisian massal. */
    protected $guarded = ['id'];

    /** Format tipe data atribut. */
    protected function casts(): array
    {
        return [
            'bobot' => 'decimal:2',
            'apakah_aktif' => 'boolean',
            'versi' => 'integer',
            'id_cakupan' => 'integer',
        ];
    }

    /** Mutator dwibahasa untuk scope_type dan tipe_cakupan. */
    public function setScopeTypeAttribute($value): void
    {
        $this->attributes['tipe_cakupan'] = $value;
    }

    public function getScopeTypeAttribute()
    {
        return $this->attributes['tipe_cakupan'] ?? 'global';
    }

    /** Mutator dwibahasa untuk scope_id dan id_cakupan. */
    public function setScopeIdAttribute($value): void
    {
        $this->attributes['id_cakupan'] = $value;
    }

    public function getScopeIdAttribute()
    {
        return $this->attributes['id_cakupan'] ?? 0;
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

    /** Mutator dwibahasa untuk version dan versi. */
    public function setVersionAttribute($value): void
    {
        $this->attributes['versi'] = $value;
    }

    public function getVersionAttribute()
    {
        return $this->attributes['versi'] ?? 1;
    }

    /** Mutator dwibahasa untuk factor_key dan kunci_faktor. */
    public function setFactorKeyAttribute($value): void
    {
        $this->attributes['kunci_faktor'] = $value;
    }

    public function getFactorKeyAttribute()
    {
        return $this->attributes['kunci_faktor'] ?? null;
    }

    /** Mutator dwibahasa untuk factor_label dan label_faktor. */
    public function setFactorLabelAttribute($value): void
    {
        $this->attributes['label_faktor'] = $value;
    }

    public function getFactorLabelAttribute()
    {
        return $this->attributes['label_faktor'] ?? null;
    }

    /** Mutator dwibahasa untuk weight_percentage dan bobot. */
    public function setWeightPercentageAttribute($value): void
    {
        $this->attributes['bobot'] = $value;
    }

    public function getWeightPercentageAttribute()
    {
        return $this->attributes['bobot'] ?? 0;
    }

    /** Mutator dwibahasa untuk description dan deskripsi. */
    public function setDescriptionAttribute($value): void
    {
        $this->attributes['deskripsi'] = $value;
    }

    public function getDescriptionAttribute()
    {
        return $this->attributes['deskripsi'] ?? null;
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

    /** Mutator dwibahasa untuk created_by dan dibuat_oleh_id. */
    public function setCreatedByAttribute($value): void
    {
        $this->attributes['dibuat_oleh_id'] = $value;
    }

    public function getCreatedByAttribute()
    {
        return $this->attributes['dibuat_oleh_id'] ?? null;
    }

    /** Relasi brand pemilik konfigurasi khusus. */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'merek_id');
    }

    /** Relasi pengguna pembuat konfigurasi bobot. */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh_id');
    }

    /** Scope penyaring konfigurasi aktif. */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('apakah_aktif', true);
    }

    /** Scope penyaring berdasarkan cakupan global atau brand tertentu. */
    public function scopeForScope(Builder $query, string $scopeType, int $scopeId, ?int $version = null): Builder
    {
        $query->where('tipe_cakupan', $scopeType)->where('id_cakupan', $scopeId);

        if ($version !== null) {
            $query->where('versi', $version);
        } else {
            $latestVersion = (clone $query)->max('versi') ?? 1;
            $query->where('versi', $latestVersion);
        }

        return $query;
    }
}
