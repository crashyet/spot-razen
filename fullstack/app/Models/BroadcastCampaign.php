<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BroadcastCampaign extends Model
{
    use HasFactory;

    /** Nama tabel basis data Bahasa Indonesia. */
    protected $table = 'kampanye_broadcast';

    /** Atribut yang dapat diisi massal. */
    protected $guarded = ['id'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'jadwal_kirim' => 'datetime',
            'dimulai_pada' => 'datetime',
            'selesai_pada' => 'datetime',
            'kuota_harian' => 'integer',
            'jeda_min_detik' => 'integer',
            'jeda_maks_detik' => 'integer',
            'ambang_gagal_persen' => 'decimal:2',
            'total_target' => 'integer',
            'total_lolos_filter' => 'integer',
            'total_ditolak_filter' => 'integer',
            'total_terkirim' => 'integer',
            'total_gagal' => 'integer',
        ];
    }

    /** Relasi ke model Brand pemilik kampanye broadcast. */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'merek_id');
    }

    /** Relasi ke Segmen sasaran. */
    public function segment(): BelongsTo
    {
        return $this->belongsTo(Segment::class, 'segmen_id');
    }

    /** Relasi ke Template Pemasaran (jika berbasis template terverifikasi). */
    public function template(): BelongsTo
    {
        return $this->belongsTo(MarketingTemplate::class, 'template_pemasaran_id');
    }

    /** Relasi ke pengguna pembuat kampanye. */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh_id');
    }

    /** Relasi ke daftar penerima broadcast. */
    public function recipients(): HasMany
    {
        return $this->hasMany(BroadcastRecipient::class, 'kampanye_broadcast_id');
    }

    /** Menghitung rasio kegagalan pesan saat ini (persen). */
    public function getTingkatKegagalanAttribute(): float
    {
        $totalDiproses = $this->total_terkirim + $this->total_gagal;
        if ($totalDiproses === 0) {
            return 0.0;
        }

        return round(($this->total_gagal / $totalDiproses) * 100, 2);
    }

    /** Memeriksa apakah sirkuit pemutus (circuit breaker) telah terpicu. */
    public function isCircuitBreakerTriggered(): bool
    {
        return $this->status === 'dihentikan_circuit_breaker';
    }

    /** Memeriksa apakah kampanye sedang aktif berjalan. */
    public function isRunning(): bool
    {
        return $this->status === 'berjalan';
    }

    /** Memeriksa apakah kampanye sedang dijeda. */
    public function isPaused(): bool
    {
        return $this->status === 'dijeda';
    }
}
