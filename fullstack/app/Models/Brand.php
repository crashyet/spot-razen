<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Brand extends Model
{
    use HasFactory;

    /** Nama tabel basis data Bahasa Indonesia. */
    protected $table = 'merek';

    /** @var array<int, string> */
    protected $fillable = [
        'nama',
        'slug',
        'nama_perusahaan',
        'jalur_logo',
        'warna_utama',
        'nomor_whatsapp',
        'email_pengirim',
        'domain',
        'apakah_aktif',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'apakah_aktif' => 'boolean',
        ];
    }

    /** Mutator kompatibilitas atribut. */
    public function setNameAttribute($value): void { $this->attributes['nama'] = $value; }
    public function getNameAttribute(): ?string { return $this->attributes['nama'] ?? null; }
    public function setCompanyNameAttribute($value): void { $this->attributes['nama_perusahaan'] = $value; }
    public function getCompanyNameAttribute(): ?string { return $this->attributes['nama_perusahaan'] ?? null; }
    public function setPrimaryColorAttribute($value): void { $this->attributes['warna_utama'] = $value; }
    public function getPrimaryColorAttribute(): ?string { return $this->attributes['warna_utama'] ?? null; }
    public function setWhatsappNumberAttribute($value): void { $this->attributes['nomor_whatsapp'] = $value; }
    public function getWhatsappNumberAttribute(): ?string { return $this->attributes['nomor_whatsapp'] ?? null; }
    public function setSenderEmailAttribute($value): void { $this->attributes['email_pengirim'] = $value; }
    public function getSenderEmailAttribute(): ?string { return $this->attributes['email_pengirim'] ?? null; }
    public function setLogoPathAttribute($value): void { $this->attributes['jalur_logo'] = $value; }
    public function getLogoPathAttribute(): ?string { return $this->attributes['jalur_logo'] ?? null; }
    public function setIsActiveAttribute($value): void { $this->attributes['apakah_aktif'] = (bool) $value; }
    public function getIsActiveAttribute(): bool { return (bool) ($this->attributes['apakah_aktif'] ?? false); }

    /** Relasi many-to-many ke model User melalui tabel pivot merek_pengguna. */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'merek_pengguna', 'merek_id', 'user_id')->withTimestamps();
    }

    /** Relasi ke model Product. */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'merek_id');
    }

    /** Relasi ke model Campaign. */
    public function campaigns(): HasMany
    {
        return $this->hasMany(Campaign::class, 'merek_id');
    }

    /** Relasi ke profil perusahaan / entitas bisnis prospek. */
    public function leadBusinesses(): HasMany
    {
        return $this->hasMany(LeadBusiness::class, 'merek_id');
    }

    /** Relasi ke data kontak prospek / leads. */
    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class, 'merek_id');
    }

    /** Relasi ke segmen prospek brand. */
    public function segments(): HasMany
    {
        return $this->hasMany(Segment::class, 'merek_id');
    }

    /** Relasi ke pesanan pelanggan pada brand ini. */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'merek_id');
    }

    /** Relasi ke aset merek. */
    public function brandAssets(): HasMany
    {
        return $this->hasMany(BrandAsset::class, 'merek_id');
    }

    /** Scope query untuk hanya brand yang aktif. */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('apakah_aktif', true);
    }
}
