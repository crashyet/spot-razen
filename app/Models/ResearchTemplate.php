<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ResearchTemplate extends Model
{
    use HasFactory;

    /** Nama tabel basis data Bahasa Indonesia. */
    protected $table = 'template_riset';

    /** Kolom yang dilindungi dari pengisian massal. */
    protected $guarded = ['id'];

    /** Format tipe data atribut. */
    protected function casts(): array
    {
        return [
            'apakah_aktif' => 'boolean',
            'versi' => 'integer',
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

    /** Mutator dwibahasa untuk scope_type dan tipe_cakupan. */
    public function setScopeTypeAttribute($value): void
    {
        $this->attributes['tipe_cakupan'] = $value;
    }

    public function getScopeTypeAttribute()
    {
        return $this->attributes['tipe_cakupan'] ?? 'global';
    }

    /** Mutator dwibahasa untuk code dan kode. */
    public function setCodeAttribute($value): void
    {
        $this->attributes['kode'] = $value;
    }

    public function getCodeAttribute()
    {
        return $this->attributes['kode'] ?? null;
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

    /** Mutator dwibahasa untuk description dan deskripsi. */
    public function setDescriptionAttribute($value): void
    {
        $this->attributes['deskripsi'] = $value;
    }

    public function getDescriptionAttribute()
    {
        return $this->attributes['deskripsi'] ?? null;
    }

    /** Mutator dwibahasa untuk target_industry dan nama_industri. */
    public function setTargetIndustryAttribute($value): void
    {
        $this->attributes['nama_industri'] = $value;
    }

    public function getTargetIndustryAttribute()
    {
        return $this->attributes['nama_industri'] ?? null;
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

    /** Relasi merek pemilik template riset. */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'merek_id');
    }

    /** Relasi pengguna pembuat template. */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh_id');
    }

    /** Relasi daftar pertanyaan dalam template riset. */
    public function questions(): HasMany
    {
        return $this->hasMany(ResearchTemplateQuestion::class, 'template_riset_id')->orderBy('urutan');
    }

    /** Relasi dokumen riset yang menggunakan template ini. */
    public function prospectResearches(): HasMany
    {
        return $this->hasMany(ProspectResearch::class, 'template_riset_id');
    }

    /** Scope penyaring template aktif. */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('apakah_aktif', true);
    }
}
