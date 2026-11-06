<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OutgoingWebhook extends Model
{
    use HasFactory;

    protected $table = 'webhook_keluar';

    protected $fillable = [
        'merek_id',
        'nama',
        'url_tujuan',
        'pemicu_event',
        'kunci_rahasia',
        'apakah_aktif',
        'terakhir_dipicu_pada',
        'respons_terakhir_status',
        'respons_terakhir_pesan',
    ];

    protected $casts = [
        'apakah_aktif' => 'boolean',
        'terakhir_dipicu_pada' => 'datetime',
        'respons_terakhir_status' => 'integer',
    ];

    public function merek(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'merek_id');
    }
}
