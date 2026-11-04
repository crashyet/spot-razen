<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DripParticipant extends Model
{
    use HasFactory;

    /** Nama tabel basis data Bahasa Indonesia. */
    protected $table = 'peserta_drip';

    /** Kolom yang dilindungi dari mass assignment. */
    protected $guarded = ['id'];

    /** Format tipe data atribut model. */
    protected function casts(): array
    {
        return [
            'langkah_saat_ini' => 'integer',
            'jadwal_eksekusi_berikutnya' => 'datetime',
            'terdaftar_pada' => 'datetime',
            'terakhir_dikirim_pada' => 'datetime',
            'selesai_pada' => 'datetime',
        ];
    }

    /** Relasi ke induk urutan drip. */
    public function campaign(): BelongsTo
    {
        return $this->belongsTo(DripCampaign::class, 'urutan_drip_id');
    }

    /** Relasi ke data prospek terdaftar. */
    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class, 'prospek_id');
    }

    /** Relasi ke dokumen proposal terkait jika alur pemicu dari proposal. */
    public function proposal(): BelongsTo
    {
        return $this->belongsTo(SolutionProposal::class, 'proposal_solusi_id');
    }
}
