<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AutomationRule extends Model
{
    use HasFactory;

    protected $table = 'aturan_otomasi';

    protected $fillable = [
        'merek_id',
        'nama',
        'deskripsi',
        'pemicu',
        'kondisi',
        'aksi',
        'apakah_aktif',
        'jumlah_dieksekusi',
        'dieksekusi_terakhir_pada',
    ];

    protected $casts = [
        'kondisi' => 'array',
        'aksi' => 'array',
        'apakah_aktif' => 'boolean',
        'jumlah_dieksekusi' => 'integer',
        'dieksekusi_terakhir_pada' => 'datetime',
    ];

    public function merek(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'merek_id');
    }
}
