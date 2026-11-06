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
            'apakah_ab_test' => 'boolean',
            'rasio_varian_a' => 'integer',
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

    /**
     * Menghitung dan membandingkan metrik performa Varian A vs Varian B (BC-10).
     */
    public function hitungMetrikAb(): array
    {
        if (!$this->apakah_ab_test) {
            return [];
        }

        $varianA = [
            'nama' => 'Varian A',
            'subjek' => $this->subjek_a ?: 'Subjek Default',
            'pesan_snippet' => mb_substr($this->pesan_a ?: $this->pesan, 0, 100),
            'total_target' => $this->recipients()->where('varian_ab', 'A')->count(),
            'terkirim' => $this->recipients()->where('varian_ab', 'A')->where('status', 'terkirim')->count(),
            'gagal' => $this->recipients()->where('varian_ab', 'A')->where('status', 'gagal')->count(),
            'dibalas' => $this->recipients()->where('varian_ab', 'A')->where('apakah_dibalas', true)->count(),
        ];
        $varianA['tingkat_balasan'] = $varianA['terkirim'] > 0
            ? round(($varianA['dibalas'] / $varianA['terkirim']) * 100, 2)
            : 0.0;

        $varianB = [
            'nama' => 'Varian B',
            'subjek' => $this->subjek_b ?: 'Subjek Variasi',
            'pesan_snippet' => mb_substr($this->pesan_b ?: '', 0, 100),
            'total_target' => $this->recipients()->where('varian_ab', 'B')->count(),
            'terkirim' => $this->recipients()->where('varian_ab', 'B')->where('status', 'terkirim')->count(),
            'gagal' => $this->recipients()->where('varian_ab', 'B')->where('status', 'gagal')->count(),
            'dibalas' => $this->recipients()->where('varian_ab', 'B')->where('apakah_dibalas', true)->count(),
        ];
        $varianB['tingkat_balasan'] = $varianB['terkirim'] > 0
            ? round(($varianB['dibalas'] / $varianB['terkirim']) * 100, 2)
            : 0.0;

        $pemenang = $this->varian_pemenang;
        if (!$pemenang && ($varianA['terkirim'] >= 5 || $varianB['terkirim'] >= 5)) {
            if ($varianA['tingkat_balasan'] > $varianB['tingkat_balasan']) {
                $pemenang = 'A';
            } elseif ($varianB['tingkat_balasan'] > $varianA['tingkat_balasan']) {
                $pemenang = 'B';
            }
        }

        return [
            'is_ab_test' => true,
            'varian_a' => $varianA,
            'varian_b' => $varianB,
            'pemenang' => $pemenang,
            'selisih_konversi' => abs($varianA['tingkat_balasan'] - $varianB['tingkat_balasan']),
        ];
    }
}
