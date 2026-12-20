<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProspectInteraction extends Model
{
    use HasFactory;

    /** Nama tabel basis data Bahasa Indonesia. */
    protected $table = 'interaksi_prospek';

    /** Kolom yang dilindungi dari pengisian massal. */
    protected $guarded = ['id'];

    /** Format tipe data atribut. */
    protected function casts(): array
    {
        return [
            'waktu_interaksi' => 'datetime',
            'tanggal_tindak_lanjut' => 'date',
            'apakah_selesai' => 'boolean',
            'metadata' => 'array',
        ];
    }

    /** Mutator dwibahasa untuk prospek_id dan lead_id. */
    public function setLeadIdAttribute($value): void
    {
        $this->attributes['prospek_id'] = $value;
    }

    public function getLeadIdAttribute()
    {
        return $this->attributes['prospek_id'] ?? null;
    }

    /** Mutator dwibahasa untuk merek_id dan brand_id. */
    public function setBrandIdAttribute($value): void
    {
        $this->attributes['merek_id'] = $value;
    }

    public function getBrandIdAttribute()
    {
        return $this->attributes['merek_id'] ?? null;
    }

    /** Mutator dwibahasa untuk proposal_id. */
    public function setProposalIdAttribute($value): void
    {
        $this->attributes['proposal_solusi_id'] = $value;
    }

    public function getProposalIdAttribute()
    {
        return $this->attributes['proposal_solusi_id'] ?? null;
    }

    /** Mutator dwibahasa untuk interaction_type. */
    public function setInteractionTypeAttribute($value): void
    {
        $this->attributes['tipe_interaksi'] = $value;
    }

    public function getInteractionTypeAttribute()
    {
        return $this->attributes['tipe_interaksi'] ?? null;
    }

    /** Mutator dwibahasa untuk contact_person_name. */
    public function setContactPersonNameAttribute($value): void
    {
        $this->attributes['nama_kontak'] = $value;
    }

    public function getContactPersonNameAttribute()
    {
        return $this->attributes['nama_kontak'] ?? null;
    }

    /** Mutator dwibahasa untuk contact_person_role. */
    public function setContactPersonRoleAttribute($value): void
    {
        $this->attributes['jabatan_kontak'] = $value;
    }

    public function getContactPersonRoleAttribute()
    {
        return $this->attributes['jabatan_kontak'] ?? null;
    }

    /** Mutator dwibahasa untuk interaction_date. */
    public function setInteractionDateAttribute($value): void
    {
        $this->attributes['waktu_interaksi'] = $value;
    }

    public function getInteractionDateAttribute(): ?\Illuminate\Support\Carbon
    {
        return $this->waktu_interaksi;
    }

    /** Mutator dwibahasa untuk summary. */
    public function setSummaryAttribute($value): void
    {
        $this->attributes['ringkasan'] = $value;
    }

    public function getSummaryAttribute()
    {
        return $this->attributes['ringkasan'] ?? null;
    }

    /** Mutator dwibahasa untuk prospect_sentiment. */
    public function setProspectSentimentAttribute($value): void
    {
        $this->attributes['sentimen_prospek'] = $value;
    }

    public function getProspectSentimentAttribute()
    {
        return $this->attributes['sentimen_prospek'] ?? 'neutral';
    }

    /** Mutator dwibahasa untuk next_action. */
    public function setNextActionAttribute($value): void
    {
        $this->attributes['tindak_lanjut'] = $value;
    }

    public function getNextActionAttribute()
    {
        return $this->attributes['tindak_lanjut'] ?? null;
    }

    /** Mutator dwibahasa untuk next_follow_up_date. */
    public function setNextFollowUpDateAttribute($value): void
    {
        $this->attributes['tanggal_tindak_lanjut'] = $value;
    }

    public function getNextFollowUpDateAttribute(): ?\Illuminate\Support\Carbon
    {
        return $this->tanggal_tindak_lanjut;
    }

    /** Mutator dwibahasa untuk is_completed. */
    public function setIsCompletedAttribute($value): void
    {
        $this->attributes['apakah_selesai'] = (bool) $value;
    }

    public function getIsCompletedAttribute(): bool
    {
        return (bool) ($this->attributes['apakah_selesai'] ?? true);
    }

    /** Relasi ke merek unit bisnis. */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'merek_id');
    }

    /** Relasi ke data kontak prospek sasaran interaksi. */
    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class, 'prospek_id');
    }

    /** Relasi ke staf pelaksana interaksi. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** Relasi ke proposal solusi yang dibahas. */
    public function proposal(): BelongsTo
    {
        return $this->belongsTo(SolutionProposal::class, 'proposal_solusi_id');
    }

    /** Scope penyaring berdasarkan brand. */
    public function scopeForBrand(Builder $query, int $brandId): Builder
    {
        return $query->where('merek_id', $brandId);
    }

    /** Scope filter komunikasi yang memerlukan tindak lanjut berikutnya. */
    public function scopePendingFollowUp(Builder $query): Builder
    {
        return $query->whereNotNull('tanggal_tindak_lanjut')
            ->where('apakah_selesai', false)
            ->whereDate('tanggal_tindak_lanjut', '>=', now()->toDateString());
    }
}
