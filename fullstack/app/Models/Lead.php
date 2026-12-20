<?php

namespace App\Models;

use App\Support\ContactNormalizer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Lead extends Model
{
    use HasFactory;

    /** Nama tabel basis data Bahasa Indonesia. */
    protected $table = 'prospek';

    /** Atribut yang dilindungi dari mass assignment. * @var array<int, string> */
    protected $guarded = ['id'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'skor' => 'integer',
            'atribut_khusus' => 'array',
            'first_touch_atribusi' => 'array',
            'apakah_digabung' => 'boolean',
            'is_whatsapp_valid' => 'boolean',
            'is_email_valid' => 'boolean',
            'waktu_ditugaskan' => 'datetime',
            'waktu_respons_pertama' => 'datetime',
        ];
    }

    /** Mutator dan Accessor kompatibilitas nama atribut. */
    public function setNameAttribute($value): void { $this->attributes['nama'] = $value; }
    public function getNameAttribute(): ?string { return $this->attributes['nama'] ?? null; }
    public function setNamaLengkapAttribute($value): void { $this->attributes['nama'] = $value; }
    public function getNamaLengkapAttribute(): ?string { return $this->attributes['nama'] ?? null; }
    public function setOrganisasiAttribute($value): void { $this->attributes['jabatan'] = $value; }
    public function getOrganisasiAttribute(): ?string { return $this->attributes['jabatan'] ?? null; }
    public function setBrandIdAttribute($value): void { $this->attributes['merek_id'] = $value; }
    public function getBrandIdAttribute(): ?int { return $this->attributes['merek_id'] ?? null; }
    public function setBusinessIdAttribute($value): void { $this->attributes['perusahaan_prospek_id'] = $value; }
    public function getBusinessIdAttribute(): ?int { return $this->attributes['perusahaan_prospek_id'] ?? null; }
    public function setProductIdAttribute($value): void { $this->attributes['produk_id'] = $value; }
    public function getProductIdAttribute(): ?int { return $this->attributes['produk_id'] ?? null; }
    public function setCampaignIdAttribute($value): void { $this->attributes['kampanye_id'] = $value; }
    public function getCampaignIdAttribute(): ?int { return $this->attributes['kampanye_id'] ?? null; }
    public function setPhoneAttribute($value): void { $this->attributes['telepon'] = $value; }
    public function getPhoneAttribute(): ?string { return $this->attributes['telepon'] ?? null; }
    public function setNormalizedPhoneAttribute($value): void { $this->attributes['telepon_ternormalisasi'] = $value; }
    public function getNormalizedPhoneAttribute(): ?string { return $this->attributes['telepon_ternormalisasi'] ?? null; }
    public function setJobTitleAttribute($value): void { $this->attributes['jabatan'] = $value; }
    public function getJobTitleAttribute(): ?string { return $this->attributes['jabatan'] ?? null; }
    public function setCityAttribute($value): void { $this->attributes['kota'] = $value; }
    public function getCityAttribute(): ?string { return $this->attributes['kota'] ?? null; }
    public function setAddressAttribute($value): void { $this->attributes['alamat'] = $value; }
    public function getAddressAttribute(): ?string { return $this->attributes['alamat'] ?? null; }
    public function setNotesAttribute($value): void { $this->attributes['catatan'] = $value; }
    public function getNotesAttribute(): ?string { return $this->attributes['catatan'] ?? null; }
    public function setCustomAttributesAttribute($value): void { $this->attributes['atribut_khusus'] = is_array($value) ? json_encode($value) : $value; }
    public function getCustomAttributesAttribute(): ?array { return $this->atribut_khusus; }
    public function setWhatsappConsentStatusAttribute($value): void { $this->attributes['status_persetujuan_whatsapp'] = $value; }
    public function getWhatsappConsentStatusAttribute(): ?string { return $this->attributes['status_persetujuan_whatsapp'] ?? 'unverified'; }
    public function setEmailConsentStatusAttribute($value): void { $this->attributes['status_persetujuan_email'] = $value; }
    public function getEmailConsentStatusAttribute(): ?string { return $this->attributes['status_persetujuan_email'] ?? 'unverified'; }
    public function setIsMergedAttribute($value): void { $this->attributes['apakah_digabung'] = (bool) $value; }
    public function getIsMergedAttribute(): bool { return (bool) ($this->attributes['apakah_digabung'] ?? false); }
    public function setMergedIntoLeadIdAttribute($value): void { $this->attributes['digabung_ke_prospek_id'] = $value; }
    public function getMergedIntoLeadIdAttribute(): ?int { return $this->attributes['digabung_ke_prospek_id'] ?? null; }
    public function setPublicIdAttribute($value): void { $this->attributes['id_publik'] = $value; }
    public function getPublicIdAttribute(): ?string { return $this->attributes['id_publik'] ?? null; }
    public function setCreatedByAttribute($value): void { $this->attributes['dibuat_oleh_id'] = $value; }
    public function getCreatedByAttribute(): ?int { return $this->attributes['dibuat_oleh_id'] ?? null; }

    /** Gunakan id_publik (UUID v4) untuk route model binding tanpa mengekspos ID numerik. */
    public function getRouteKeyName(): string
    {
        return 'id_publik';
    }

    /** Boot model untuk pembuatan UUID publik dan normalisasi kontak otomatis. */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Lead $lead) {
            if (empty($lead->id_publik)) {
                $lead->id_publik = (string) Str::uuid();
            }
        });

        static::saving(function (Lead $lead) {
            $lead->telepon_ternormalisasi = $lead->telepon ? ContactNormalizer::normalizePhone($lead->telepon) : null;
            if ($lead->email) {
                $lead->email = ContactNormalizer::normalizeEmail($lead->email);
            }
        });
    }

    /** Relasi ke model Brand pemilik data prospek. */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'merek_id');
    }

    /** Relasi ke profil perusahaan atau badan usaha. */
    public function business(): BelongsTo
    {
        return $this->belongsTo(LeadBusiness::class, 'perusahaan_prospek_id');
    }

    /** Relasi ke sumber perolehan prospek. */
    public function source(): BelongsTo
    {
        return $this->belongsTo(LeadSource::class, 'sumber_prospek_id');
    }

    /** Relasi ke buku besar riwayat persetujuan izin kontak (SG-06). */
    public function consents(): HasMany
    {
        return $this->hasMany(LeadConsent::class, 'prospek_id');
    }

    /** Relasi many-to-many ke model Segment statis atau dinamis. */
    public function segments(): BelongsToMany
    {
        return $this->belongsToMany(Segment::class, 'segmen_prospek', 'prospek_id', 'segmen_id');
    }

    /** Relasi ke dokumen riset prospek terbaru. */
    public function research(): HasOne
    {
        return $this->hasOne(ProspectResearch::class, 'prospek_id')->latestOfMany();
    }

    /** Relasi ke seluruh dokumen riset prospek. */
    public function researches(): HasMany
    {
        return $this->hasMany(ProspectResearch::class, 'prospek_id');
    }

    /** Relasi ke dokumen penawaran solusi produk. */
    public function solutionProposals(): HasMany
    {
        return $this->hasMany(SolutionProposal::class, 'prospek_id');
    }

    /** Relasi ke produk yang diminati prospek. */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'produk_id');
    }

    /** Relasi ke kampanye pemasaran asal prospek. */
    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class, 'kampanye_id');
    }

    /** Relasi ke staf CS/Sales yang ditugaskan menangani prospek (CS-03). */
    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ditugaskan_ke_id');
    }

    /** Alias Bahasa Indonesia relasi penugasan staf. */
    public function ditugaskanKe(): BelongsTo
    {
        return $this->assignedTo();
    }

    /** Relasi ke user pembuat data prospek. */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh_id');
    }

    /** Relasi ke riwayat asal perolehan data prospek (LD-07). */
    public function sources(): HasMany
    {
        return $this->hasMany(LeadSource::class, 'prospek_id');
    }

    /** Relasi ke entitas lead utama jika prospek ini telah digabung. */
    public function mergedIntoLead(): BelongsTo
    {
        return $this->belongsTo(Lead::class, 'digabung_ke_prospek_id');
    }

    /** Relasi ke catatan riwayat komunikasi prospek. */
    public function interactions(): HasMany
    {
        return $this->hasMany(ProspectInteraction::class, 'prospek_id')->latest('waktu_interaksi');
    }

    /** Relasi ke item prospek pada pipeline produk dinamis (CS-04). */
    public function pipelineItems(): HasMany
    {
        return $this->hasMany(ProductPipelineItem::class, 'prospek_id');
    }

    /** Relasi ke log konversi iklan server-side (AD-02). */
    public function conversionLogs(): HasMany
    {
        return $this->hasMany(AdConversionLog::class, 'prospek_id');
    }

    /** Relasi ke daftar pesanan yang terhubung ke prospek (S05). */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'prospek_id');
    }

    /** Memeriksa apakah prospek memenuhi syarat sah untuk dihubungi via WhatsApp. */
    public function isEligibleForWhatsapp(): bool
    {
        $status = strtolower((string) $this->whatsapp_consent_status);
        if ($this->is_merged || ! in_array($status, ['granted', 'diberikan'], true) || empty($this->normalized_phone)) {
            return false;
        }

        if ($this->is_whatsapp_valid === false) {
            return false;
        }

        return ! GlobalBlock::isBlocked('whatsapp', $this->normalized_phone);
    }

    /** Memeriksa apakah prospek memenuhi syarat sah untuk dihubungi via Email. */
    public function isEligibleForEmail(): bool
    {
        $status = strtolower((string) $this->email_consent_status);
        if ($this->is_merged || ! in_array($status, ['granted', 'diberikan'], true) || empty($this->email)) {
            return false;
        }

        if ($this->is_email_valid === false) {
            return false;
        }

        return ! GlobalBlock::isBlocked('email', $this->email);
    }

    /** Menghasilkan token berhenti berlangganan (unsubscribe) 1-klik yang aman dan terverifikasi (BC-04). */
    public function getUnsubscribeToken(): string
    {
        return substr(hash_hmac('sha256', "unsubscribe:{$this->id}:{$this->email}", (string) config('app.key')), 0, 32);
    }

    /** Menghasilkan URL berhenti berlangganan 1-klik publik (RFC 8058, BC-04). */
    public function getUnsubscribeUrlAttribute(): string
    {
        return route('email.unsubscribe.show', ['lead' => $this->id_publik ?: $this->id, 'token' => $this->getUnsubscribeToken()]);
    }
}
