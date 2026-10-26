<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductTypeField extends Model
{
    use HasFactory;

    /** Nama tabel basis data Bahasa Indonesia. */
    protected $table = 'bidang_tipe_produk';

    /** Menggunakan guarded id untuk kompatibilitas mass assignment dwibahasa. */
    protected $guarded = ['id'];

    /** Konversi tipe data atribut. */
    protected function casts(): array
    {
        return [
            'apakah_wajib' => 'boolean',
            'urutan' => 'integer',
            'pilihan' => 'array',
            'tujuan_penggunaan' => 'array',
        ];
    }

    /** Mutator dan Accessor kompatibilitas dwibahasa. */
    public function setProductTypeIdAttribute($value): void { $this->attributes['tipe_produk_id'] = $value; }
    public function getProductTypeIdAttribute(): ?int { return $this->attributes['tipe_produk_id'] ?? null; }
    public function setNameAttribute($value): void { $this->attributes['nama'] = $value; }
    public function getNameAttribute(): ?string { return $this->attributes['nama'] ?? null; }
    public function setFieldKeyAttribute($value): void { $this->attributes['kunci_bidang'] = $value; }
    public function getFieldKeyAttribute(): ?string { return $this->attributes['kunci_bidang'] ?? null; }
    public function setInputTypeAttribute($value): void { $this->attributes['tipe_input'] = $value; }
    public function getInputTypeAttribute(): ?string { return $this->attributes['tipe_input'] ?? null; }
    public function setIsRequiredAttribute($value): void { $this->attributes['apakah_wajib'] = (bool) $value; }
    public function getIsRequiredAttribute(): bool { return (bool) ($this->attributes['apakah_wajib'] ?? false); }
    public function setSortOrderAttribute($value): void { $this->attributes['urutan'] = $value; }
    public function getSortOrderAttribute(): ?int { return $this->attributes['urutan'] ?? null; }
    public function setOptionsAttribute($value): void { $this->attributes['pilihan'] = is_array($value) ? json_encode($value) : $value; }
    public function getOptionsAttribute()
    {
        $val = $this->attributes['pilihan'] ?? null;
        return is_string($val) ? json_decode($val, true) : $val;
    }
    public function setUsagePurposesAttribute($value): void { $this->attributes['tujuan_penggunaan'] = is_array($value) ? json_encode($value) : $value; }
    public function getUsagePurposesAttribute()
    {
        $val = $this->attributes['tujuan_penggunaan'] ?? null;
        return is_string($val) ? json_decode($val, true) : $val;
    }
    public function setUsageTargetsAttribute($value): void { $this->setUsagePurposesAttribute($value); }
    public function getUsageTargetsAttribute() { return $this->getUsagePurposesAttribute(); }

    /** Relasi ke model ProductType pemilik definisi field. */
    public function productType(): BelongsTo
    {
        return $this->belongsTo(ProductType::class, 'tipe_produk_id');
    }
}
