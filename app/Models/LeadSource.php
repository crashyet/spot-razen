<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LeadSource extends Model
{
    use HasFactory;

    /** Nama tabel basis data Bahasa Indonesia. */
    protected $table = 'sumber_prospek';

    /** Menggunakan guarded id untuk kompatibilitas mass assignment dwibahasa. */
    protected $guarded = ['id'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'tanggal_ambil' => 'datetime',
        ];
    }

    /** Mutator dan Accessor kompatibilitas dwibahasa. */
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

    public function setCampaignIdAttribute($value): void
    {
        $this->attributes['kampanye_id'] = $value;
    }

    public function getCampaignIdAttribute()
    {
        return $this->attributes['kampanye_id'] ?? null;
    }

    public function setRecordedByAttribute($value): void
    {
        $this->attributes['dibuat_oleh_id'] = $value;
    }

    public function getRecordedByAttribute()
    {
        return $this->attributes['dibuat_oleh_id'] ?? null;
    }

    public function setSourceTypeAttribute($value): void
    {
        $this->attributes['tipe_sumber'] = $value;
    }

    public function getSourceTypeAttribute()
    {
        return $this->attributes['tipe_sumber'] ?? null;
    }

    public function setReferenceNameAttribute($value): void
    {
        $this->attributes['nama'] = $value ?: 'Sumber Prospek';
        $this->attributes['pengenal_sumber'] = $value;
    }

    public function getReferenceNameAttribute()
    {
        return $this->attributes['pengenal_sumber'] ?? $this->attributes['nama'] ?? null;
    }

    public function setLegalBasisAttribute($value): void
    {
        $this->attributes['dasar_hukum'] = $value;
    }

    public function getLegalBasisAttribute()
    {
        return $this->attributes['dasar_hukum'] ?? null;
    }

    public function setNotesAttribute($value): void
    {
        $this->attributes['catatan'] = $value;
    }

    public function getNotesAttribute()
    {
        return $this->attributes['catatan'] ?? null;
    }

    public function setAcquiredAtAttribute($value): void
    {
        $this->attributes['tanggal_ambil'] = $value;
    }

    public function getAcquiredAtAttribute()
    {
        return $this->attributes['tanggal_ambil'] ?? null;
    }

    /** Relasi ke model Brand pemilik sumber prospek. */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'merek_id');
    }

    /** Relasi ke pengguna yang mencatat sumber perolehan prospek. */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh_id');
    }

    /** Relasi ke user pencatat asal data (alias recorder). */
    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh_id');
    }

    /** Relasi ke model Lead penerima atribusi sumber. */
    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class, 'prospek_id');
    }

    /** Relasi ke model Campaign pemasaran asal. */
    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class, 'kampanye_id');
    }

    /** Relasi ke prospek yang diperoleh dari sumber ini. */
    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class, 'sumber_prospek_id');
    }
}
