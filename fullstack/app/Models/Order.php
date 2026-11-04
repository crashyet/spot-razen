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
            'jatuh_tempo_pada' => 'datetime',
            'pengingat_terakhir_pada' => 'datetime',
            'jumlah_pengingat' => 'integer',
        ];
    }

    /** Mutator dwibahasa untuk nomor pesanan. */
    public function setOrderNumberAttribute($value): void { $this->attributes['nomor_pesanan'] = $value; }
    public function getOrderNumberAttribute(): ?string { return $this->attributes['nomor_pesanan'] ?? null; }

    /** Mutator dwibahasa untuk kunci idempotensi transaksi (R06). */
    public function setIdempotencyKeyAttribute($value): void { $this->attributes['kunci_idempotensi'] = $value; }
    public function getIdempotencyKeyAttribute(): ?string { return $this->attributes['kunci_idempotensi'] ?? null; }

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

    /** Relasi ke dokumen proposal solusi jika transaksi berasal dari penawaran B2B. */
    public function proposal(): BelongsTo
    {
        return $this->belongsTo(SolutionProposal::class, 'proposal_solusi_id');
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

    /** Helper tautan portal pembayaran pesanan. */
    public function getPaymentUrlAttribute(): string
    {
        $latestPayment = $this->latestPayment;
        if ($latestPayment && !empty($latestPayment->tautan_pembayaran)) {
            return $latestPayment->tautan_pembayaran;
        }

        return url("/pesanan/{$this->nomor_pesanan}/bayar");
    }

    /** Mendapatkan token akses berentropi tinggi untuk proteksi akses publik (R05). */
    public function getAccessToken(): ?string
    {
        return $this->metadata['token_akses'] ?? null;
    }

    /** Memeriksa apakah masa berlaku token akses telah kedaluwarsa (R05). */
    public function isTokenExpired(): bool
    {
        $expiry = $this->metadata['token_kedaluwarsa'] ?? null;
        return $expiry ? now()->gt(\Carbon\Carbon::parse($expiry)) : false;
    }

    /** Memverifikasi kesesuaian token akses publik dengan aman dari timing attack (R05). */
    public function hasValidAccessToken(?string $providedToken): bool
    {
        $stored = $this->getAccessToken();
        if (!$stored || !$providedToken || $this->isTokenExpired()) {
            return false;
        }
        return hash_equals($stored, $providedToken);
    }

    /** Menyamarkan nama pemesan untuk meminimalkan data pribadi di halaman publik (R05). */
    public function maskedCustomerName(): string
    {
        $name = trim((string) ($this->metadata['pemesan_snapshot']['nama'] ?? $this->lead?->nama ?? '-'));
        if ($name === '-' || empty($name)) {
            return '-';
        }

        $parts = explode(' ', $name);
        $maskedParts = [];
        foreach ($parts as $idx => $part) {
            $len = mb_strlen($part);
            if ($len <= 2) {
                $maskedParts[] = $part;
            } elseif ($idx === 0) {
                $maskedParts[] = mb_substr($part, 0, 3) . str_repeat('*', max(1, $len - 3));
            } else {
                $maskedParts[] = mb_substr($part, 0, 1) . str_repeat('*', max(2, $len - 1));
            }
        }
        return implode(' ', $maskedParts);
    }

    /** Menyamarkan nomor telepon pemesan untuk perlindungan privasi publik (R05). */
    public function maskedCustomerPhone(): string
    {
        $phone = trim((string) ($this->metadata['pemesan_snapshot']['telepon'] ?? $this->lead?->telepon ?? '-'));
        $len = strlen($phone);
        if ($len < 8) {
            return $phone;
        }
        return substr($phone, 0, 4) . '****' . substr($phone, -4);
    }

    /** Scope pesanan yang sudah dibayar lunas. */
    public function scopePaid(Builder $query): Builder
    {
        return $query->where('status', 'dibayar');
    }

    /** Scope pesanan yang menunggu pembayaran. */
    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'menunggu_pembayaran');
    }
}
