<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BrandAsset extends Model
{
    use HasFactory;

    /** Nama tabel basis data Bahasa Indonesia. */
    protected $table = 'aset_merek';

    /** Kolom yang dapat diisi secara massal. */
    protected $fillable = [
        'merek_id',
        'tipe_produk_id',
        'produk_id',
        'nama_aset',
        'tipe_aset',
        'jalur_berkas',
        'kode_warna_hex',
        'muatan_aturan',
        'apakah_aktif',
        'dibuat_oleh_id',
    ];

    /** Format tipe data atribut. */
    protected function casts(): array
    {
        return [
            'muatan_aturan' => 'array',
            'apakah_aktif' => 'boolean',
        ];
    }

    /** Relasi ke model Brand pemilik aset. */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'merek_id');
    }

    /** Relasi ke tipe produk terkait jika ada. */
    public function productType(): BelongsTo
    {
        return $this->belongsTo(ProductType::class, 'tipe_produk_id');
    }

    /** Relasi ke spesifik produk terkait jika ada. */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'produk_id');
    }

    /** Relasi ke pengguna pembuat aset. */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh_id');
    }
}
