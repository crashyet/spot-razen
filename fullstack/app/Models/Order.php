<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory;

    /** Nama tabel basis data Bahasa Indonesia. */
    protected $table = 'pesanan';

    /** Kolom yang dilindungi dari mass assignment. */
    protected $guarded = ['id'];

    /** Format tipe data atribut model. */
    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'total_harga' => 'decimal:2',
            'metadata' => 'array',
            'dibayar_pada' => 'datetime',
        ];
    }

    /** Mutator dwibahasa untuk nomor pesanan. */
    public function setOrderNumberAttribute($value): void { $this->attributes['nomor_pesanan'] = $value; }
    public function getOrderNumberAttribute(): ?string { return $this->attributes['nomor_pesanan'] ?? null; }

    /** Mutator dwibahasa untuk total harga. */
    public function setTotalAmountAttribute($value): void { $this->attributes['total_harga'] = $value; }
    public function getTotalAmountAttribute(): ?float { return isset($this->attributes['total_harga']) ? (float) $this->attributes['total_harga'] : null; }

    /** Relasi ke merek unit usaha. */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'merek_id');
    }

    /** Relasi ke data prospek / customer. */
    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class, 'prospek_id');
    }

    /** Relasi ke produk yang dipesan. */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'produk_id');
    }

    /** Relasi ke varian spesifik produk. */
    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'varian_produk_id');
    }

    /** Relasi ke kampanye pemasaran sumber transaksi. */
    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class, 'kampanye_id');
    }

    /** Relasi riwayat pembayaran pesanan. */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'pesanan_id');
    }

    /** Pembayaran aktif / terakhir dari pesanan. */
    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class, 'pesanan_id')->latestOfMany();
    }

    /** Helper generator nomor pesanan berurutan per hari. */
    public static function generateOrderNumber(): string
    {
        $prefix = 'ORD-' . date('Ymd');
        $random = strtoupper(bin2hex(random_bytes(3)));
        return "{$prefix}-{$random}";
    }

    /** Scope pesanan yang sudah dibayar lunas. */
    public function scopePaid(Builder $query): Builder
    {
        return $query->where('status', 'dibayar');
    }
}
