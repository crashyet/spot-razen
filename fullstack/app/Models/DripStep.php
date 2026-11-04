<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DripStep extends Model
{
    use HasFactory;

    /** Nama tabel basis data Bahasa Indonesia. */
    protected $table = 'langkah_drip';

    /** Kolom yang dilindungi dari mass assignment. */
    protected $guarded = ['id'];

    /** Format tipe data atribut model. */
    protected function casts(): array
    {
        return [
            'nomor_langkah' => 'integer',
            'jeda_hari' => 'integer',
            'jeda_jam' => 'integer',
            'apakah_aktif' => 'boolean',
        ];
    }

    /** Relasi ke induk kampanye drip. */
    public function campaign(): BelongsTo
    {
        return $this->belongsTo(DripCampaign::class, 'urutan_drip_id');
    }
}
