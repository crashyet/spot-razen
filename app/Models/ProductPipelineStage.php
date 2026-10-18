<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductPipelineStage extends Model
{
    use HasFactory;

    /** Nama tabel basis data Bahasa Indonesia. */
    protected $table = 'tahapan_penjualan_produk';

    /** Kolom yang dilindungi dari mass assignment. */
    protected $guarded = ['id'];

    /** Format tipe data atribut. */
    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
            'apakah_aktif' => 'boolean',
            'aturan_perpindahan' => 'array',
            'pemicu_aksi' => 'array',
        ];
    }

    /** Relasi ke model Produk pemilik konfigurasi pipeline. */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'produk_id');
    }

    /** Relasi ke seluruh item prospek pada tahapan ini. */
    public function pipelineItems(): HasMany
    {
        return $this->hasMany(ProductPipelineItem::class, 'tahapan_id');
    }

    /** Alias kompatibilitas relasi item tahapan. */
    public function items(): HasMany
    {
        return $this->pipelineItems();
    }

    /** Memeriksa apakah tahap ini merupakan tahap akhir Menang (Won). */
    public function isWon(): bool
    {
        return $this->jenis_tahap === 'menang';
    }

    /** Memeriksa apakah tahap ini merupakan tahap akhir Kalah (Lost). */
    public function isLost(): bool
    {
        return $this->jenis_tahap === 'kalah';
    }

    /** Memeriksa apakah tahap ini mewajibkan pengisian alasan kalah. */
    public function requiresLossReason(): bool
    {
        return $this->isLost() || (bool) ($this->aturan_perpindahan['wajib_alasan_kalah'] ?? false);
    }

    /** Accessor warna indikator hex. */
    public function getWarnaHexAttribute(): string
    {
        return $this->warna ?? '#1D2F8C';
    }

    /** Accessor tipe atau jenis tahapan. */
    public function getTipeTahapAttribute(): string
    {
        return $this->jenis_tahap ?? 'biasa';
    }

    /** Accessor kunci tahap untuk pencocokan programatik. */
    public function getKunciTahapAttribute(): string
    {
        return $this->slug ?? \Illuminate\Support\Str::slug($this->nama);
    }
}
