<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LandingPageSpeedReport extends Model
{
    use HasFactory;

    /** Peninjauan kecepatan bersifat append-only tanpa updated_at. */
    const UPDATED_AT = null;

    /** Nama tabel basis data Bahasa Indonesia. */
    protected $table = 'laporan_kecepatan_landing_page';

    /** Kolom yang dapat diisi secara massal. */
    protected $fillable = [
        'template_pemasaran_id',
        'versi',
        'url_diuji',
        'skor_kecepatan',
        'waktu_lcp',
        'waktu_fcp',
        'waktu_ttfb',
        'total_ukuran_kb',
        'status',
        'jaringan_uji',
        'metode_pengukuran',
        'audit_rincian',
        'peringatan',
    ];

    /** Format tipe data atribut model. */
    protected function casts(): array
    {
        return [
            'skor_kecepatan' => 'integer',
            'waktu_lcp' => 'float',
            'waktu_fcp' => 'float',
            'waktu_ttfb' => 'float',
            'total_ukuran_kb' => 'float',
            'audit_rincian' => 'array',
            'peringatan' => 'array',
        ];
    }

    /** Relasi ke template pemasaran yang diuji. */
    public function template(): BelongsTo
    {
        return $this->belongsTo(MarketingTemplate::class, 'template_pemasaran_id');
    }

    /** Menentukan apakah performa LCP memenuhi target SRS di bawah 2.5 detik pada jaringan seluler. */
    public function apakahLolosLcp(): bool
    {
        return $this->waktu_lcp !== null && $this->waktu_lcp < 2.50 && $this->status === 'lolos';
    }
}

