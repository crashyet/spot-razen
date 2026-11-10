<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenilaianKualitasPercakapan extends Model
{
    use HasFactory;

    /** Nama tabel basis data. */
    protected $table = 'penilaian_kualitas_percakapan';

    /** Atribut yang dapat diisi massal. */
    protected $fillable = [
        'merek_id',
        'prospek_id',
        'interaksi_id',
        'staf_id',
        'penilai_id',
        'tipe_subjek',
        'skor_kecepatan',
        'skor_ketepatan',
        'skor_nada',
        'skor_kepatuhan_klaim',
        'skor_akhir',
        'status_pembinaan',
        'catatan_pembinaan',
        'daftar_periksa',
        'dibantu_ai',
    ];

    /** Casting tipe data atribut model. */
    protected $casts = [
        'skor_kecepatan' => 'integer',
        'skor_ketepatan' => 'integer',
        'skor_nada' => 'integer',
        'skor_kepatuhan_klaim' => 'integer',
        'skor_akhir' => 'integer',
        'daftar_periksa' => 'array',
        'dibantu_ai' => 'boolean',
    ];

    /** Relasi ke merek pemilik data. */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'merek_id');
    }

    /** Relasi ke prospek pelanggan terkait. */
    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class, 'prospek_id');
    }

    /** Relasi ke interaksi riwayat percakapan. */
    public function interaction(): BelongsTo
    {
        return $this->belongsTo(ProspectInteraction::class, 'interaksi_id');
    }

    /** Relasi ke staf CS yang dinilai. */
    public function staff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'staf_id');
    }

    /** Relasi ke manajer penilai. */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'penilai_id');
    }

    /** Menghitung rata-rata skor akhir dan status pembinaan otomatis. */
    public static function hitungSkorAkhir(int $kecepatan, int $ketepatan, int $nada, int $kepatuhan): array
    {
        $skor = (int) round(($kecepatan + $ketepatan + $nada + $kepatuhan) / 4);
        $status = match (true) {
            $skor >= 85 => 'sangat_baik',
            $skor >= 70 => 'baik',
            default => 'perlu_pembinaan',
        };

        return ['skor_akhir' => $skor, 'status_pembinaan' => $status];
    }
}
