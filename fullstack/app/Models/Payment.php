<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    /** Nama tabel basis data Bahasa Indonesia. */
    protected $table = 'pembayaran';

    /** Kolom yang dilindungi dari mass assignment. */
    protected $guarded = ['id'];

    /** Format tipe data atribut model. */
    protected function casts(): array
    {
        return [
            'jumlah' => 'decimal:2',
            'data_callback' => 'array',
            'waktu_dibayar' => 'datetime',
        ];
    }

    /** Mutator dwibahasa untuk nomor transaksi. */
    public function setTransactionNumberAttribute($value): void { $this->attributes['nomor_transaksi'] = $value; }
    public function getTransactionNumberAttribute(): ?string { return $this->attributes['nomor_transaksi'] ?? null; }

    /** Mutator dwibahasa untuk tautan pembayaran. */
    public function setPaymentUrlAttribute($value): void { $this->attributes['tautan_pembayaran'] = $value; }
    public function getPaymentUrlAttribute(): ?string { return $this->attributes['tautan_pembayaran'] ?? null; }

    /** Relasi ke pesanan induk. */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'pesanan_id');
    }

    /** Helper generator kode transaksi pembayaran unik. */
    public static function generateTransactionNumber(): string
    {
        return 'PAY-' . date('YmdHis') . '-' . strtoupper(bin2hex(random_bytes(2)));
    }

    /** Scope pembayaran berhasil. */
    public function scopeSuccessful(Builder $query): Builder
    {
        return $query->where('status', 'sukses');
    }
}
