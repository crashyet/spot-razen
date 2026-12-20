<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdConversionLog extends Model
{
    use HasFactory;

    /** Nama tabel basis data. */
    protected $table = 'log_konversi_iklan';

    /** Atribut yang dapat diisi secara massal. */
    protected $guarded = ['id'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'apakah_uji' => 'boolean',
            'nilai_konversi' => 'decimal:2',
            'jumlah_percobaan' => 'integer',
            'respons_api' => 'array',
            'waktu_konversi' => 'datetime',
        ];
    }

    /** Relasi ke Prospek pemilik konversi. */
    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class, 'prospek_id');
    }

    /** Relasi ke model Merek (Brand). */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'merek_id');
    }
}
