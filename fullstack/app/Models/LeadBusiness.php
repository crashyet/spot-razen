<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LeadBusiness extends Model
{
    use HasFactory;

    /** Nama tabel basis data Bahasa Indonesia. */
    protected $table = 'perusahaan_prospek';

    /** Atribut yang dilindungi dari mass assignment. * @var array<int, string> */
    protected $guarded = ['id'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'atribut_khusus' => 'array',
            'data_pengayaan' => 'array',
            'bidang_manual' => 'array',
        ];
    }

    /** Boot method untuk normalisasi nomor telepon dan slug otomatis. */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (LeadBusiness $business) {
            if (empty($business->slug) && ! empty($business->nama)) {
                $business->slug = \Illuminate\Support\Str::slug($business->nama) . '-' . \Illuminate\Support\Str::random(6);
            }
        });

        static::saving(function (LeadBusiness $business) {
            $business->telepon_ternormalisasi = $business->telepon ? \App\Support\ContactNormalizer::normalizePhone($business->telepon) : null;
        });
    }

    /** Mutator dan Accessor kompatibilitas atribut. */
    public function setNameAttribute($value): void { $this->attributes['nama'] = $value; }
    public function getNameAttribute(): ?string { return $this->attributes['nama'] ?? null; }
    public function setBrandIdAttribute($value): void { $this->attributes['merek_id'] = $value; }
    public function getBrandIdAttribute(): ?int { return $this->attributes['merek_id'] ?? null; }
    public function setCreatedByAttribute($value): void { $this->attributes['dibuat_oleh_id'] = $value; }
    public function getCreatedByAttribute(): ?int { return $this->attributes['dibuat_oleh_id'] ?? null; }
    public function setIndustryCategoryAttribute($value): void { $this->attributes['kategori_industri'] = $value; }
    public function getIndustryCategoryAttribute(): ?string { return $this->attributes['kategori_industri'] ?? null; }
    public function setScaleAttribute($value): void { $this->attributes['skala'] = $value; }
    public function getScaleAttribute(): ?string { return $this->attributes['skala'] ?? null; }
    public function setPhoneAttribute($value): void { $this->attributes['telepon'] = $value; }
    public function getPhoneAttribute(): ?string { return $this->attributes['telepon'] ?? null; }
    public function setNormalizedPhoneAttribute($value): void { $this->attributes['telepon_ternormalisasi'] = $value; }
    public function getNormalizedPhoneAttribute(): ?string { return $this->attributes['telepon_ternormalisasi'] ?? null; }
    public function setWebsiteAttribute($value): void { $this->attributes['situs_web'] = $value; }
    public function getWebsiteAttribute(): ?string { return $this->attributes['situs_web'] ?? null; }
    public function setCityAttribute($value): void { $this->attributes['kota'] = $value; }
    public function getCityAttribute(): ?string { return $this->attributes['kota'] ?? null; }
    public function setAddressAttribute($value): void { $this->attributes['alamat'] = $value; }
    public function getAddressAttribute(): ?string { return $this->attributes['alamat'] ?? null; }
    public function setCustomAttributesAttribute($value): void { $this->attributes['atribut_khusus'] = is_array($value) ? json_encode($value) : $value; }
    public function getCustomAttributesAttribute(): ?array { return $this->atribut_khusus; }

    /** Relasi ke model Brand pemilik profil perusahaan. */
    public function brand(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Brand::class, 'merek_id');
    }

    /** Relasi ke pembuat record pengguna. */
    public function creator(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh_id');
    }

    /** Relasi ke kontak person atau lead yang bernaung di bawah perusahaan ini. */
    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class, 'perusahaan_prospek_id');
    }

    /** Label skala perusahaan yang ramah pengguna. */
    public function scaleLabel(): string
    {
        return match ($this->skala) {
            'mikro', 'micro' => 'Mikro',
            'kecil', 'small' => 'Kecil',
            'menengah', 'medium' => 'Menengah',
            'besar', 'large', 'enterprise' => 'Besar / Korporasi',
            default => $this->skala ? ucfirst((string) $this->skala) : 'Belum Ditentukan',
        };
    }

    /** Memeriksa apakah suatu bidang telah diisi secara manual oleh staf (SG-03). */
    public function isManuallyFilled(string $field): bool
    {
        $manualFields = (array) ($this->bidang_manual ?? []);
        return in_array($field, $manualFields, true);
    }

    /** Menandai bidang sebagai diisi manual agar tidak tertimpa pengayaan otomatis (SG-03). */
    public function markFieldAsManual(string $field): void
    {
        $manualFields = (array) ($this->bidang_manual ?? []);
        if (!in_array($field, $manualFields, true)) {
            $manualFields[] = $field;
            $this->bidang_manual = $manualFields;
        }
    }
}
