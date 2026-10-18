<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductType extends Model
{
    use HasFactory;

    /** Nama tabel basis data Bahasa Indonesia. */
    protected $table = 'tipe_produk';

    /** Atribut yang dilindungi dari mass assignment. * @var array<int, string> */
    protected $guarded = ['id'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'apakah_aktif' => 'boolean',
        ];
    }

    /** Mutator dan Accessor kompatibilitas. */
    public function setNameAttribute($value): void { $this->attributes['nama'] = $value; }
    public function getNameAttribute(): ?string { return $this->attributes['nama'] ?? null; }
    public function setDescriptionAttribute($value): void { $this->attributes['deskripsi'] = $value; }
    public function getDescriptionAttribute(): ?string { return $this->attributes['deskripsi'] ?? null; }
    public function setIsActiveAttribute($value): void { $this->attributes['apakah_aktif'] = (bool) $value; }
    public function getIsActiveAttribute(): bool { return (bool) ($this->attributes['apakah_aktif'] ?? false); }

    /** Relasi ke definisi field dinamis khusus tipe produk ini. */
    public function fields(): HasMany
    {
        return $this->hasMany(ProductTypeField::class, 'tipe_produk_id')->orderBy('urutan')->orderBy('id');
    }

    /** Relasi ke master produk yang menggunakan tipe ini. */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'tipe_produk_id');
    }

    /** Scope query untuk tipe produk yang aktif. */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('apakah_aktif', true);
    }
}
