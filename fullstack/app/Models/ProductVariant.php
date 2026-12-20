<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariant extends Model
{
    use HasFactory;

    /** Nama tabel basis data Bahasa Indonesia. */
    protected $table = 'varian_produk';

    /** Menggunakan guarded id untuk kompatibilitas mass assignment dwibahasa. */
    protected $guarded = ['id'];

    /** Sertakan alias bahasa Inggris saat serialisasi JSON (PR-03). */
    protected $appends = ['name', 'price'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'berlaku_hingga' => 'date',
            'kuota' => 'integer',
            'apakah_kuota_tak_terbatas' => 'boolean',
        ];
    }

    /** Mutator dan Accessor dwibahasa. */
    public function setProductIdAttribute($value): void { $this->attributes['produk_id'] = $value; }
    public function getProductIdAttribute(): ?int { return $this->attributes['produk_id'] ?? null; }
    public function setNameAttribute($value): void { $this->attributes['nama'] = $value; }
    public function getNameAttribute(): ?string { return $this->attributes['nama'] ?? null; }
    public function setCodeAttribute($value): void { $this->attributes['kode'] = $value; }
    public function getCodeAttribute(): ?string { return $this->attributes['kode'] ?? null; }
    public function setSkuAttribute($value): void { $this->attributes['kode'] = $value; }
    public function getSkuAttribute(): ?string { return $this->attributes['kode'] ?? null; }
    public function setIsActiveAttribute($value): void { $this->attributes['status'] = $value ? 'available' : 'unavailable'; }
    public function getIsActiveAttribute(): bool { return $this->status === 'available'; }
    public function setPriceAttribute($value): void { $this->attributes['harga'] = $value; }
    public function getPriceAttribute() { return $this->attributes['harga'] ?? null; }
    public function setValidUntilAttribute($value): void { $this->attributes['berlaku_hingga'] = $value; }
    public function getValidUntilAttribute(): ?\Illuminate\Support\Carbon { return $this->berlaku_hingga; }
    public function setValidFromAttribute($value): void { /* Ditampung untuk kompatibilitas form tanpa kolom db */ }
    public function getValidFromAttribute(): ?\Illuminate\Support\Carbon { return null; }
    public function setTaxInfoAttribute($value): void { /* Ditampung untuk kompatibilitas form tanpa kolom db */ }
    public function getTaxInfoAttribute(): ?string { return null; }
    public function setQuotaAttribute($value): void
    {
        $this->attributes['kuota'] = ($value !== null && $value !== '') ? (int) $value : null;
        $this->attributes['apakah_kuota_tak_terbatas'] = ($this->attributes['kuota'] === null);
    }
    public function getQuotaAttribute(): ?int { return $this->attributes['kuota'] ?? null; }
    public function setIsUnlimitedQuotaAttribute($value): void { $this->attributes['apakah_kuota_tak_terbatas'] = (bool) $value; }
    public function getIsUnlimitedQuotaAttribute(): bool { return (bool) ($this->attributes['apakah_kuota_tak_terbatas'] ?? false); }
    public function setSpecialConditionsAttribute($value): void { $this->attributes['syarat_khusus'] = $value; }
    public function getSpecialConditionsAttribute(): ?string { return $this->attributes['syarat_khusus'] ?? null; }

    /** Relasi ke model Product. */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'produk_id');
    }

    /** Relasi ke pesanan yang memilih varian ini. */
    public function orders(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Order::class, 'varian_produk_id');
    }

    /** Memeriksa ketersediaan varian produk berdasarkan status dan kuota. */
    public function isAvailable(): bool
    {
        $status = $this->attributes['status'] ?? 'available';
        if ($status !== 'available') {
            return false;
        }

        $kuota = $this->attributes['kuota'] ?? null;
        if ($kuota !== null && (int) $kuota <= 0) {
            return false;
        }

        $today = now()->startOfDay();
        $berlaku = $this->attributes['berlaku_hingga'] ?? null;

        if ($berlaku && $today->gt(\Carbon\Carbon::parse($berlaku)->startOfDay())) {
            return false;
        }

        return true;
    }
}
