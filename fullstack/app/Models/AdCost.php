<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdCost extends Model
{
    use HasFactory;

    /** Nama tabel basis data. */
    protected $table = 'biaya_iklan';

    /** Atribut yang dapat diisi secara massal. */
    protected $guarded = ['id'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'biaya' => 'decimal:2',
            'impresi' => 'integer',
            'klik' => 'integer',
            'konversi' => 'integer',
            'cpl' => 'decimal:2',
            'metadata' => 'array',
        ];
    }

    /** Relasi ke model Merek (Brand). */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'merek_id');
    }

    /** Relasi ke model Kampanye internal (jika terpetakan). */
    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class, 'kampanye_id');
    }
}
