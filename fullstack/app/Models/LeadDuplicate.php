<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeadDuplicate extends Model
{
    use HasFactory;

    /** Nama tabel basis data Bahasa Indonesia. */
    protected $table = 'duplikat_prospek';

    /** Menggunakan guarded id untuk kompatibilitas mass assignment dwibahasa. */
    protected $guarded = ['id'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'cuplikan_data_penggabungan' => 'array',
            'digabung_pada' => 'datetime',
            'bisa_dibatalkan_hingga' => 'datetime',
        ];
    }

    /** Mutator dan Accessor dwibahasa. */
    public function setBrandIdAttribute($value): void
    {
        $this->attributes['merek_id'] = $value;
    }

    public function getBrandIdAttribute()
    {
        return $this->attributes['merek_id'] ?? null;
    }

    public function setLeadIdAttribute($value): void
    {
        $this->attributes['prospek_utama_id'] = $value;
    }

    public function getLeadIdAttribute()
    {
        return $this->attributes['prospek_utama_id'] ?? null;
    }

    public function setDuplicateLeadIdAttribute($value): void
    {
        $this->attributes['prospek_duplikat_id'] = $value;
    }

    public function getDuplicateLeadIdAttribute()
    {
        return $this->attributes['prospek_duplikat_id'] ?? null;
    }

    public function setReviewedByAttribute($value): void
    {
        $this->attributes['ditinjau_oleh_id'] = $value;
    }

    public function getReviewedByAttribute()
    {
        return $this->attributes['ditinjau_oleh_id'] ?? null;
    }

    public function setSimilarityReasonAttribute($value): void
    {
        $this->attributes['alasan_kecocokan'] = $value;
    }

    public function getSimilarityReasonAttribute()
    {
        return $this->attributes['alasan_kecocokan'] ?? null;
    }

    public function setMergedDataSnapshotAttribute($value): void
    {
        $this->attributes['cuplikan_data_penggabungan'] = is_array($value) ? json_encode($value) : $value;
    }

    public function getMergedDataSnapshotAttribute()
    {
        $val = $this->attributes['cuplikan_data_penggabungan'] ?? null;
        return is_string($val) ? json_decode($val, true) : $val;
    }

    public function setMergedAtAttribute($value): void
    {
        $this->attributes['digabung_pada'] = $value;
    }

    public function getMergedAtAttribute()
    {
        return $this->attributes['digabung_pada'] ?? null;
    }

    public function setNotesAttribute($value): void
    {
        $this->attributes['catatan'] = $value;
    }

    public function getNotesAttribute()
    {
        return $this->attributes['catatan'] ?? null;
    }

    /** Relasi ke model Brand pemilik data. */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'merek_id');
    }

    /** Relasi ke lead utama / pertama. */
    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class, 'prospek_utama_id');
    }

    /** Relasi ke lead kedua dalam pasangan kandidat. */
    public function duplicateLead(): BelongsTo
    {
        return $this->belongsTo(Lead::class, 'prospek_duplikat_id');
    }

    /** Relasi ke user peninjau pasangan duplikat. */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ditinjau_oleh_id');
    }

    /** Accessor skor kemiripan prospek (0-100%) untuk tampilan daftar duplikat & dashboard (LD-08). */
    public function getSimilarityScoreAttribute(): int
    {
        if (isset($this->attributes['skor_kemiripan']) && is_numeric($this->attributes['skor_kemiripan'])) {
            return (int) $this->attributes['skor_kemiripan'];
        }

        $leadA = $this->relationLoaded('lead') ? $this->getRelation('lead') : $this->lead()->first();
        $leadB = $this->relationLoaded('duplicateLead') ? $this->getRelation('duplicateLead') : $this->duplicateLead()->first();

        return \App\Support\DuplicateDetector::computeSimilarityScore($leadA, $leadB, $this->alasan_kecocokan);
    }

    public function getSkorKemiripanAttribute(): int
    {
        return $this->similarity_score;
    }

    /** Label deskriptif untuk alasan kecocokan duplikat prospek. */
    public function similarityReasonLabel(): string
    {
        $reason = $this->alasan_kecocokan ?? $this->similarity_reason ?? '';
        return match ($reason) {
            'same_whatsapp', 'whatsapp_sama', 'telepon_sama' => 'Nomor WhatsApp Sama',
            'same_email', 'email_sama' => 'Alamat Email Sama',
            'same_name_company', 'nama_perusahaan_sama' => 'Nama & Perusahaan Sama',
            default => !empty($reason) ? ucwords(str_replace('_', ' ', (string)$reason)) : 'Kandidat Duplikat',
        };
    }
}
