<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DripCampaign extends Model
{
    use HasFactory;

    /** Nama tabel basis data Bahasa Indonesia. */
    protected $table = 'urutan_drip';

    /** Kolom yang dilindungi dari mass assignment. */
    protected $guarded = ['id'];

    /** Format tipe data atribut model. */
    protected function casts(): array
    {
        return [
            'apakah_aktif' => 'boolean',
        ];
    }

    /** Relasi ke Brand pemilik alur drip. */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'merek_id');
    }

    /** Relasi ke langkah-langkah urutan pesan berkala. */
    public function steps(): HasMany
    {
        return $this->hasMany(DripStep::class, 'urutan_drip_id')->orderBy('nomor_langkah', 'asc');
    }

    /** Relasi ke peserta / prospek yang terdaftar dalam alur drip. */
    public function participants(): HasMany
    {
        return $this->hasMany(DripParticipant::class, 'urutan_drip_id');
    }
}
