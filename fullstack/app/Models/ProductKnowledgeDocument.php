<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductKnowledgeDocument extends Model
{
    use HasFactory;

    /** Nama tabel basis data. */
    protected $table = 'dokumen_pengetahuan_produk';

    /** Atribut yang dijaga dari penugasan massal. */
    protected $guarded = ['id'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'berlaku_hingga' => 'date',
            'terakhir_disinkronkan_pada' => 'datetime',
            'ukuran_berkas' => 'integer',
            'vektor_chunk_count' => 'integer',
        ];
    }

    /** Relasi ke Master Produk pemilik dokumen. */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'produk_id');
    }

    /** Relasi ke Brand pemilik produk. */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'merek_id');
    }

    /** Relasi ke staf pengunggah berkas. */
    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diunggah_oleh');
    }

    /** Memeriksa apakah dokumen telah berhasil diindeks ke Vector DB. */
    public function isIndexed(): bool
    {
        return $this->status_indeks === 'terindeks';
    }

    /** Memeriksa apakah pengindeksan dokumen gagal. */
    public function isFailed(): bool
    {
        return $this->status_indeks === 'gagal';
    }
}

