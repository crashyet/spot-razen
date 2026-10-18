<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SolutionProposalReview extends Model
{
    use HasFactory;

    /** Menonaktifkan updated_at karena rekam review bersifat append-only. */
    const UPDATED_AT = null;

    /** Nama tabel basis data Bahasa Indonesia. */
    protected $table = 'peninjauan_proposal';

    /** Kolom yang dilindungi dari pengisian massal. */
    protected $guarded = ['id'];

    /** Format tipe data atribut. */
    protected function casts(): array
    {
        return [
            'versi_proposal' => 'integer',
            'snapshot_persetujuan' => 'array',
            'created_at' => 'datetime',
        ];
    }

    /** Mutator dwibahasa untuk proposal_id dan proposal_solusi_id. */
    public function setProposalIdAttribute($value): void
    {
        $this->attributes['proposal_solusi_id'] = $value;
    }

    public function getProposalIdAttribute()
    {
        return $this->attributes['proposal_solusi_id'] ?? null;
    }

    /** Mutator dwibahasa untuk brand_id dan merek_id. */
    public function setBrandIdAttribute($value): void
    {
        $this->attributes['merek_id'] = $value;
    }

    public function getBrandIdAttribute()
    {
        return $this->attributes['merek_id'] ?? null;
    }

    /** Mutator dwibahasa untuk reviewer_user_id dan peninjau_user_id. */
    public function setReviewerUserIdAttribute($value): void
    {
        $this->attributes['peninjau_user_id'] = $value;
    }

    public function getReviewerUserIdAttribute()
    {
        return $this->attributes['peninjau_user_id'] ?? null;
    }

    /** Mutator dwibahasa untuk action dan tindakan. */
    public function setActionAttribute($value): void
    {
        $this->attributes['tindakan'] = $value;
    }

    public function getActionAttribute()
    {
        return $this->attributes['tindakan'] ?? null;
    }

    /** Mutator dwibahasa untuk review_notes dan catatan_peninjauan. */
    public function setReviewNotesAttribute($value): void
    {
        $this->attributes['catatan_peninjauan'] = $value;
    }

    public function getReviewNotesAttribute()
    {
        return $this->attributes['catatan_peninjauan'] ?? null;
    }

    /** Mutator dwibahasa untuk proposal_version dan versi_proposal. */
    public function setProposalVersionAttribute($value): void
    {
        $this->attributes['versi_proposal'] = $value;
    }

    public function getProposalVersionAttribute()
    {
        return $this->attributes['versi_proposal'] ?? 1;
    }

    /** Mutator dwibahasa untuk approved_snapshot dan snapshot_persetujuan. */
    public function setApprovedSnapshotAttribute($value): void
    {
        $this->attributes['snapshot_persetujuan'] = is_array($value) ? json_encode($value) : $value;
    }

    public function getApprovedSnapshotAttribute()
    {
        $val = $this->attributes['snapshot_persetujuan'] ?? null;
        return is_string($val) ? json_decode($val, true) : $val;
    }

    /** Relasi dokumen proposal induk. */
    public function proposal(): BelongsTo
    {
        return $this->belongsTo(SolutionProposal::class, 'proposal_solusi_id');
    }

    /** Relasi brand pemilik. */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'merek_id');
    }

    /** Relasi manajer reviewer. */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'peninjau_user_id');
    }
}
