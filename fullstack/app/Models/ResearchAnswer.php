<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResearchAnswer extends Model
{
    use HasFactory;

    /** Nama tabel basis data Bahasa Indonesia. */
    protected $table = 'jawaban_riset';

    /** Kolom yang dilindungi dari pengisian massal. */
    protected $guarded = ['id'];

    /** Format tipe data atribut. */
    protected function casts(): array
    {
        return [
            'opsi_terpilih' => 'array',
            'nilai_skor' => 'decimal:2',
            'apakah_tidak_diketahui' => 'boolean',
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

    /** Mutator dwibahasa untuk question_id dan pertanyaan_template_riset_id. */
    public function setQuestionIdAttribute($value): void
    {
        $this->attributes['pertanyaan_template_riset_id'] = $value;
    }

    public function getQuestionIdAttribute()
    {
        return $this->attributes['pertanyaan_template_riset_id'] ?? null;
    }

    /** Mutator dwibahasa untuk template_id dan template_riset_id. */
    public function setTemplateIdAttribute($value): void
    {
        $this->attributes['template_riset_id'] = $value;
    }

    public function getTemplateIdAttribute()
    {
        return $this->attributes['template_riset_id'] ?? null;
    }

    /** Mutator dwibahasa untuk answer_text dan teks_jawaban. */
    public function setAnswerTextAttribute($value): void
    {
        $this->attributes['teks_jawaban'] = $value;
    }

    public function getAnswerTextAttribute()
    {
        return $this->attributes['teks_jawaban'] ?? null;
    }

    /** Mutator dwibahasa untuk selected_options dan opsi_terpilih. */
    public function setSelectedOptionsAttribute($value): void
    {
        $this->attributes['opsi_terpilih'] = is_array($value) ? json_encode($value) : $value;
    }

    public function getSelectedOptionsAttribute()
    {
        $val = $this->attributes['opsi_terpilih'] ?? null;
        return is_string($val) ? json_decode($val, true) : $val;
    }

    /** Mutator dwibahasa untuk score_value dan nilai_skor. */
    public function setScoreValueAttribute($value): void
    {
        $this->attributes['nilai_skor'] = $value;
    }

    public function getScoreValueAttribute()
    {
        return $this->attributes['nilai_skor'] ?? null;
    }

    /** Relasi dokumen riset induk. */
    public function prospectResearch(): BelongsTo
    {
        return $this->belongsTo(ProspectResearch::class, 'riset_prospek_id');
    }

    /** Relasi pertanyaan template yang dijawab. */
    public function question(): BelongsTo
    {
        return $this->belongsTo(ResearchTemplateQuestion::class, 'pertanyaan_template_riset_id');
    }

    /** Relasi template kuesioner. */
    public function template(): BelongsTo
    {
        return $this->belongsTo(ResearchTemplate::class, 'template_riset_id');
    }
}
