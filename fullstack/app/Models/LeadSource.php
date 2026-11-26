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
        $val = $this->tanggal_ambil ?? $this->attributes['tanggal_ambil'] ?? null;
        if (! $val) {
            return null;
        }

        return $val instanceof \Carbon\CarbonInterface ? $val : \Carbon\Carbon::parse($val);
    }

    /** Label tipe perolehan sumber prospek yang ramah pengguna. */
    public function sourceTypeLabel(): string
    {
        $type = (string) ($this->source_type ?? $this->attributes['tipe_sumber'] ?? '');

        return match ($type) {
            'google_places', 'serper', 'places_api' => 'Google Maps / Places API',
            'manual_input', 'manual' => app()->getLocale() === 'en' ? 'Manual Input' : 'Input Manual Staf Riset',
            'campaign_inbound', 'direct_form', 'inbound' => app()->getLocale() === 'en' ? 'Inbound Campaign Form' : 'Inbound Form Kampanye',
            'public_directory', 'public_web' => app()->getLocale() === 'en' ? 'Public Business Directory' : 'Direktori Bisnis Publik',
            'referral' => app()->getLocale() === 'en' ? 'Referral / Business Meeting' : 'Referral / Pertemuan Bisnis',
            'file_import', 'csv_import', 'import_csv', 'import_excel', 'import', 'excel_import' => app()->getLocale() === 'en' ? 'File Import (CSV/Excel)' : 'Impor Berkas (CSV/Excel)',
            'landing_page', 'website_form', 'form' => app()->getLocale() === 'en' ? 'Website / Landing Page' : 'Landing Page / Formulir Web',
            'event' => app()->getLocale() === 'en' ? 'Event / Exhibition' : 'Pameran / Acara',
            'webhook' => 'Webhook Eksternal',
            default => $type ? ucwords(str_replace('_', ' ', $type)) : (app()->getLocale() === 'en' ? 'Other Source' : 'Sumber Prospek'),
        };
    }

    /** Label dasar hukum perolehan sumber prospek (UU PDP). */
    public function legalBasisLabel(): string
    {
        $basis = (string) ($this->legal_basis ?? $this->attributes['dasar_hukum'] ?? '');

        return match ($basis) {
            'public_business_data', 'public_data' => app()->getLocale() === 'en' ? 'Open Official Business Directory' : 'Data Terbuka Direktori Bisnis Resmi',
            'legitimate_interest' => app()->getLocale() === 'en' ? 'Legitimate Business Interest' : 'Kepentingan Bisnis Sah (Legitimate Interest)',
            'consent', 'opt_in' => app()->getLocale() === 'en' ? 'Explicit Contact Consent' : 'Persetujuan Eksplisit Kontak (Consent)',
            'contract' => app()->getLocale() === 'en' ? 'Pre-contract / Cooperation Offer' : 'Pra-Kontrak / Penawaran Kerjasama',
            'legal_obligation' => app()->getLocale() === 'en' ? 'Legal Obligation' : 'Kewajiban Hukum',
            'public_interest' => app()->getLocale() === 'en' ? 'Public Interest' : 'Kepentingan Publik',
            default => $basis ? ucwords(str_replace('_', ' ', $basis)) : (app()->getLocale() === 'en' ? 'Unspecified' : 'Tidak Ditentukan'),
        };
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
