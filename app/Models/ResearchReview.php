<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResearchReview extends Model
{
    use HasFactory;

    /** Nama tabel basis data Bahasa Indonesia. */
    protected $table = 'peninjauan_riset';

    /** Kolom yang dilindungi dari pengisian massal. */
    protected $guarded = ['id'];

    /** Format tipe data atribut. */
    protected function casts(): array
    {
        return [
            'skor_kecocokan_saat_tinjau' => 'decimal:2',
            'versi_dokumen' => 'integer',
            'snapshot_persetujuan' => 'array',
        ];
    }

    /** Mutator dwibahasa untuk research_id dan riset_prospek_id. */
    public function setResearchIdAttribute($value): void
    {
        $this->attributes['riset_prospek_id'] = $value;
    }

    public function getResearchIdAttribute()
    {
        return $this->attributes['riset_prospek_id'] ?? null;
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

    /** Mutator dwibahasa untuk fit_score_at_review dan skor_kecocokan_saat_tinjau. */
    public function setFitScoreAtReviewAttribute($value): void
    {
        $this->attributes['skor_kecocokan_saat_tinjau'] = $value;
    }

    public function getFitScoreAtReviewAttribute()
    {
        return $this->attributes['skor_kecocokan_saat_tinjau'] ?? null;
    }

    /** Mutator dwibahasa untuk document_version dan versi_dokumen. */
    public function setDocumentVersionAttribute($value): void
    {
        $this->attributes['versi_dokumen'] = $value;
    }

    public function getDocumentVersionAttribute()
    {
        return $this->attributes['versi_dokumen'] ?? 1;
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

    /** Relasi dokumen riset induk. */
    public function prospectResearch(): BelongsTo
    {
        return $this->belongsTo(ProspectResearch::class, 'riset_prospek_id');
    }

    /** Relasi pengguna peninjau (manajer riset/pemasaran/super admin). */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'peninjau_user_id');
    }
}
