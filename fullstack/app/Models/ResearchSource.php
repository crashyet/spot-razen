<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResearchSource extends Model
{
    use HasFactory;

    /** Nama tabel basis data Bahasa Indonesia. */
    protected $table = 'sumber_fakta_riset';

    /** Kolom yang dilindungi dari pengisian massal. */
    protected $guarded = ['id'];

    /** Format tipe data atribut. */
    protected function casts(): array
    {
        return [
            'tanggal_publikasi' => 'date',
            'tanggal_diambil' => 'date',
            'apakah_rusak' => 'boolean',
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

    /** Mutator dwibahasa untuk need_id dan kebutuhan_riset_id. */
    public function setNeedIdAttribute($value): void
    {
        $this->attributes['kebutuhan_riset_id'] = $value;
    }

    public function getNeedIdAttribute()
    {
        return $this->attributes['kebutuhan_riset_id'] ?? null;
    }

    /** Mutator dwibahasa untuk source_type dan tipe_sumber. */
    public function setSourceTypeAttribute($value): void
    {
        $this->attributes['tipe_sumber'] = $value;
    }

    public function getSourceTypeAttribute()
    {
        return $this->attributes['tipe_sumber'] ?? 'other';
    }

    /** Mutator dwibahasa untuk title dan judul. */
    public function setTitleAttribute($value): void
    {
        $this->attributes['judul'] = $value;
    }

    public function getTitleAttribute()
    {
        return $this->attributes['judul'] ?? null;
    }

    /** Mutator dwibahasa untuk url_or_reference dan url_atau_referensi. */
    public function setUrlOrReferenceAttribute($value): void
    {
        $this->attributes['url_atau_referensi'] = $value;
    }

    public function getUrlOrReferenceAttribute()
    {
        return $this->attributes['url_atau_referensi'] ?? null;
    }

    /** Mutator dwibahasa untuk publication_date dan tanggal_publikasi. */
    public function setPublicationDateAttribute($value): void
    {
        $this->attributes['tanggal_publikasi'] = $value;
    }

    public function getPublicationDateAttribute()
    {
        return $this->attributes['tanggal_publikasi'] ?? null;
    }

    /** Mutator dwibahasa untuk retrieval_date dan tanggal_diambil. */
    public function setRetrievalDateAttribute($value): void
    {
        $this->attributes['tanggal_diambil'] = $value;
    }

    public function getRetrievalDateAttribute()
    {
        return $this->attributes['tanggal_diambil'] ?? null;
    }

    /** Mutator dwibahasa untuk extracted_data_snippet dan cuplikan_data_ekstraksi. */
    public function setExtractedDataSnippetAttribute($value): void
    {
        $this->attributes['cuplikan_data_ekstraksi'] = $value;
    }

    public function getExtractedDataSnippetAttribute()
    {
        return $this->attributes['cuplikan_data_ekstraksi'] ?? null;
    }

    /** Mutator dwibahasa untuk credibility_score dan skor_kredibilitas. */
    public function setCredibilityScoreAttribute($value): void
    {
        $this->attributes['skor_kredibilitas'] = $value;
    }

    public function getCredibilityScoreAttribute()
    {
        return $this->attributes['skor_kredibilitas'] ?? 'high';
    }

    /** Mutator dwibahasa untuk notes dan catatan. */
    public function setNotesAttribute($value): void
    {
        $this->attributes['catatan'] = $value;
    }

    public function getNotesAttribute()
    {
        return $this->attributes['catatan'] ?? null;
    }

    /** Relasi dokumen riset induk. */
    public function prospectResearch(): BelongsTo
    {
        return $this->belongsTo(ProspectResearch::class, 'riset_prospek_id');
    }

    /** Relasi kebutuhan spesifik yang dibuktikan oleh sumber ini. */
    public function need(): BelongsTo
    {
        return $this->belongsTo(ResearchNeed::class, 'kebutuhan_riset_id');
    }
}
