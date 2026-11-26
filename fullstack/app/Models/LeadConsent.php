<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeadConsent extends Model
{
    use HasFactory;

    /** Nama tabel basis data Bahasa Indonesia. */
    protected $table = 'persetujuan_prospek';

    /** Menggunakan guarded id untuk kompatibilitas mass assignment dwibahasa. */
    protected $guarded = ['id'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'diperoleh_pada' => 'datetime',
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
        $this->attributes['prospek_id'] = $value;
    }

    public function getLeadIdAttribute()
    {
        return $this->attributes['prospek_id'] ?? null;
    }

    public function setRecordedByAttribute($value): void
    {
        $this->attributes['dicatat_oleh_id'] = $value;
    }

    public function getRecordedByAttribute()
    {
        return $this->attributes['dicatat_oleh_id'] ?? null;
    }

    public function setChannelAttribute($value): void
    {
        $this->attributes['kanal'] = $value;
    }

    public function getChannelAttribute()
    {
        return $this->attributes['kanal'] ?? null;
    }

    public function setStatusAttribute($value): void
    {
        $this->attributes['status_persetujuan'] = $value;
    }

    public function getStatusAttribute()
    {
        return $this->attributes['status_persetujuan'] ?? null;
    }

    public function setSourceAttribute($value): void
    {
        $this->attributes['url_sumber'] = $value;
    }

    public function getSourceAttribute()
    {
        return $this->attributes['url_sumber'] ?? null;
    }

    public function setEvidenceAttribute($value): void
    {
        $this->attributes['teks_persetujuan'] = $value;
    }

    public function getEvidenceAttribute()
    {
        return $this->attributes['teks_persetujuan'] ?? null;
    }

    public function setEffectiveAtAttribute($value): void
    {
        $this->attributes['diperoleh_pada'] = $value;
    }

    public function getEffectiveAtAttribute()
    {
        $val = $this->diperoleh_pada ?? $this->attributes['diperoleh_pada'] ?? null;
        if (! $val) {
            return null;
        }

        return $val instanceof \Carbon\CarbonInterface ? $val : \Carbon\Carbon::parse($val);
    }

    /** Relasi ke model Brand pemilik data. */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'merek_id');
    }

    /** Relasi ke model Lead penerima izin. */
    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class, 'prospek_id');
    }

    /** Relasi ke user pencatat bukti persetujuan atau penolakan. */
    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dicatat_oleh_id');
    }
}
