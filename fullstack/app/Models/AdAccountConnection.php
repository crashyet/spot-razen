<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdAccountConnection extends Model
{
    use HasFactory;

    /** Nama tabel basis data. */
    protected $table = 'koneksi_akun_iklan';

    /** Atribut yang dapat diisi secara massal. */
    protected $guarded = ['id'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'token_kedaluwarsa_pada' => 'datetime',
            'metadata' => 'array',
        ];
    }

    /** Relasi ke model Merek (Brand) pemilik akun. */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'merek_id');
    }
}
