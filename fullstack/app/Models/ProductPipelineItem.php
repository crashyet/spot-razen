<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductPipelineItem extends Model
{
    use HasFactory;

    /** Nama tabel basis data Bahasa Indonesia. */
    protected $table = 'prospek_tahapan_penjualan';

    /** Kolom yang dilindungi dari mass assignment. */
    protected $guarded = ['id'];

    /** Format tipe data atribut. */
    protected function casts(): array
    {
        return [
            'nilai_estimasi' => 'decimal:2',
            'waktu_pindah_tahap' => 'datetime',
        ];
    }

    /** Relasi ke model Prospek (Lead). */
    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class, 'prospek_id');
    }

    /** Relasi ke model Produk. */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'produk_id');
    }

    /** Relasi ke tahapan pipeline saat ini. */
    public function stage(): BelongsTo
    {
        return $this->belongsTo(ProductPipelineStage::class, 'tahapan_id');
    }

    /** Relasi ke staf penanggung jawab penanganan prospek. */
    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ditangani_oleh_id');
    }

    /** Relasi ke user yang terakhir memperbarui status. */
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diperbarui_oleh_id');
    }

    /** Accessor kompatibilitas catatan_alasan_kalah. */
    public function getCatatanAlasanKalahAttribute(): ?string
    {
        return $this->alasan_kalah;
    }

    public function setCatatanAlasanKalahAttribute(?string $value): void
    {
        $this->attributes['alasan_kalah'] = $value;
    }

    /** Accessor kompatibilitas masuk_tahapan_pada. */
    public function getMasukTahapanPadaAttribute()
    {
        return $this->waktu_pindah_tahap ?? $this->created_at;
    }

    public function setMasukTahapanPadaAttribute($value): void
    {
        $this->attributes['waktu_pindah_tahap'] = $value;
    }

    /** Label manusiawi untuk kategori alasan kalah. */
    public function getKategoriAlasanKalahLabelAttribute(): ?string
    {
        $labels = [
            'harga_tidak_sesuai' => 'Harga Tidak Sesuai',
            'memilih_kompetitor' => 'Memilih Kompetitor',
            'anggaran_belum_tersedia' => 'Anggaran Belum Tersedia',
            'kebutuhan_berubah' => 'Kebutuhan Berubah',
            'tidak_ada_respons' => 'Tidak Ada Respons',
            'lainnya' => 'Alasan Lainnya',
        ];

        return $labels[$this->kategori_alasan_kalah] ?? $this->kategori_alasan_kalah;
    }
}
