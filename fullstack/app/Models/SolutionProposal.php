<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class SolutionProposal extends Model
{
    use HasFactory;

    /** Nama tabel basis data Bahasa Indonesia. */
    protected $table = 'proposal_solusi';

    /** Kolom yang dilindungi dari pengisian massal. */
    protected $guarded = ['id'];

    /** Format tipe data atribut. */
    protected function casts(): array
    {
        return [
            'tanggal_proposal' => 'date',
            'berlaku_hingga' => 'date',
            'diajukan_pada' => 'datetime',
            'disetujui_pada' => 'datetime',
            'dipresentasikan_pada' => 'datetime',
            'apakah_dikunci' => 'boolean',
            'versi' => 'integer',
            'subtotal' => 'decimal:2',
            'jumlah_diskon' => 'decimal:2',
            'jumlah_pajak' => 'decimal:2',
            'total_harga' => 'decimal:2',
            'persentase_dp' => 'decimal:2',
            'jumlah_dilihat' => 'integer',
            'dibuka_pertama_kali_pada' => 'datetime',
            'dibuka_terakhir_pada' => 'datetime',
            'disetujui_klien_pada' => 'datetime',
            'snapshot_riset' => 'array',
            'muatan_seksi' => 'array',
        ];
    }

    /** Gunakan id_publik untuk route model binding. */
    public function getRouteKeyName(): string
    {
        return 'id_publik';
    }

    /** Boot method untuk set id_publik otomatis. */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (SolutionProposal $proposal) {
            if (empty($proposal->id_publik)) {
                $proposal->id_publik = (string) Str::uuid();
            }
        });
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

    /** Mutator dwibahasa untuk lead_id dan prospek_id. */
    public function setLeadIdAttribute($value): void
    {
        $this->attributes['prospek_id'] = $value;
    }

    public function getLeadIdAttribute()
    {
        return $this->attributes['prospek_id'] ?? null;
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

    /** Mutator dwibahasa untuk proposal_number dan nomor_proposal. */
    public function setProposalNumberAttribute($value): void
    {
        $this->attributes['nomor_proposal'] = $value;
    }

    public function getProposalNumberAttribute()
    {
        return $this->attributes['nomor_proposal'] ?? null;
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

    /** Mutator dwibahasa untuk version dan versi. */
    public function setVersionAttribute($value): void
    {
        $this->attributes['versi'] = $value;
    }

    public function getVersionAttribute()
    {
        return $this->attributes['versi'] ?? 1;
    }

    /** Mutator dwibahasa untuk assigned_user_id dan staf_sales_id. */
    public function setAssignedUserIdAttribute($value): void
    {
        $this->attributes['staf_sales_id'] = $value;
    }

    public function getAssignedUserIdAttribute()
    {
        return $this->attributes['staf_sales_id'] ?? null;
    }

    /** Mutator dwibahasa untuk author_user_id dan penulis_user_id. */
    public function setAuthorUserIdAttribute($value): void
    {
        $this->attributes['penulis_user_id'] = $value;
    }

    public function getAuthorUserIdAttribute()
    {
        return $this->attributes['penulis_user_id'] ?? null;
    }

    /** Mutator dwibahasa untuk total_estimated_value dan subtotal. */
    public function setTotalEstimatedValueAttribute($value): void
    {
        $this->attributes['subtotal'] = $value;
    }

    public function getTotalEstimatedValueAttribute()
    {
        return $this->attributes['subtotal'] ?? 0.00;
    }

    /** Mutator dwibahasa untuk discount_amount dan jumlah_diskon. */
    public function setDiscountAmountAttribute($value): void
    {
        $this->attributes['jumlah_diskon'] = $value;
    }

    public function getDiscountAmountAttribute()
    {
        return $this->attributes['jumlah_diskon'] ?? 0.00;
    }

    /** Mutator dwibahasa untuk tax_amount dan jumlah_pajak (PR-03). */
    public function setTaxAmountAttribute($value): void
    {
        $this->attributes['jumlah_pajak'] = $value;
    }

    public function getTaxAmountAttribute()
    {
        return $this->attributes['jumlah_pajak'] ?? 0.00;
    }

    /** Mendapatkan persentase pajak (PPN) proposal dari metadata atau kalkulasi rasio pajak. */
    public function getTaxPercentageAttribute(): float
    {
        $sections = is_array($this->muatan_seksi) ? $this->muatan_seksi : [];
        if (isset($sections['tax_percentage']) && is_numeric($sections['tax_percentage'])) {
            return round((float) $sections['tax_percentage'], 2);
        }

        $taxableBase = max(0, (float) $this->subtotal - (float) $this->jumlah_diskon);
        if ($taxableBase > 0 && (float) $this->jumlah_pajak > 0) {
            return round(((float) $this->jumlah_pajak / $taxableBase) * 100, 2);
        }

        return 0.0;
    }

    /** Mutator dwibahasa untuk final_offered_value dan total_harga. */
    public function setFinalOfferedValueAttribute($value): void
    {
        $this->attributes['total_harga'] = $value;
    }

    public function getFinalOfferedValueAttribute()
    {
        return $this->attributes['total_harga'] ?? 0.00;
    }

    /** Mutator dwibahasa untuk proposal_date dan tanggal_proposal. */
    public function setProposalDateAttribute($value): void
    {
        $this->attributes['tanggal_proposal'] = $value;
    }

    public function getProposalDateAttribute()
    {
        $val = $this->attributes['tanggal_proposal'] ?? null;
        return $val ? $this->asDate($val) : null;
    }

    /** Mutator dwibahasa untuk valid_until dan berlaku_hingga. */
    public function setValidUntilAttribute($value): void
    {
        $this->attributes['berlaku_hingga'] = $value;
    }

    public function getValidUntilAttribute()
    {
        $val = $this->attributes['berlaku_hingga'] ?? null;
        return $val ? $this->asDate($val) : null;
    }

    /** Mutator dwibahasa untuk executive_summary dan ringkasan_eksekutif. */
    public function setExecutiveSummaryAttribute($value): void
    {
        $this->attributes['ringkasan_eksekutif'] = $value;
    }

    public function getExecutiveSummaryAttribute()
    {
        return $this->attributes['ringkasan_eksekutif'] ?? null;
    }

    /** Mutator dwibahasa untuk terms_and_conditions dan syarat_dan_ketentuan. */
    public function setTermsAndConditionsAttribute($value): void
    {
        $this->attributes['syarat_dan_ketentuan'] = $value;
    }

    public function getTermsAndConditionsAttribute()
    {
        return $this->attributes['syarat_dan_ketentuan'] ?? null;
    }

    /** Mutator dwibahasa untuk is_locked dan apakah_dikunci. */
    public function setIsLockedAttribute($value): void
    {
        $this->attributes['apakah_dikunci'] = (bool) $value;
    }

    public function getIsLockedAttribute(): bool
    {
        return (bool) ($this->attributes['apakah_dikunci'] ?? false);
    }

    /** Mutator dwibahasa untuk research_snapshot dan snapshot_riset. */
    public function setResearchSnapshotAttribute($value): void
    {
        $this->attributes['snapshot_riset'] = is_array($value) ? json_encode($value) : $value;
    }

    public function getResearchSnapshotAttribute()
    {
        $val = $this->attributes['snapshot_riset'] ?? null;
        return is_string($val) ? json_decode($val, true) : $val;
    }

    /** Mutator dwibahasa untuk submitted_at dan diajukan_pada. */
    public function setSubmittedAtAttribute($value): void
    {
        $this->attributes['diajukan_pada'] = $value;
    }

    public function getSubmittedAtAttribute()
    {
        $val = $this->attributes['diajukan_pada'] ?? null;
        return $val ? $this->asDateTime($val) : null;
    }

    /** Mutator dwibahasa untuk approved_at dan disetujui_pada. */
    public function setApprovedAtAttribute($value): void
    {
        $this->attributes['disetujui_pada'] = $value;
    }

    public function getApprovedAtAttribute()
    {
        $val = $this->attributes['disetujui_pada'] ?? null;
        return $val ? $this->asDateTime($val) : null;
    }

    /** Mutator dwibahasa untuk presented_at dan dipresentasikan_pada. */
    public function setPresentedAtAttribute($value): void
    {
        $this->attributes['dipresentasikan_pada'] = $value;
    }

    public function getPresentedAtAttribute()
    {
        $val = $this->attributes['dipresentasikan_pada'] ?? null;
        return $val ? $this->asDateTime($val) : null;
    }

    /** Relasi ke model Brand pemilik proposal. */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'merek_id');
    }

    /** Relasi ke data kontak prospek penerima proposal. */
    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class, 'prospek_id');
    }

    /** Relasi ke dokumen riset prospek pendukung proposal. */
    public function research(): BelongsTo
    {
        return $this->belongsTo(ProspectResearch::class, 'riset_prospek_id');
    }

    /** Relasi ke staf sales pembuat proposal. */
    public function salesRep(): BelongsTo
    {
        return $this->belongsTo(User::class, 'staf_sales_id');
    }

    /** Relasi staf sales yang ditugaskan. */
    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'staf_sales_id');
    }

    /** Alias relasi staf sales yang ditugaskan untuk kompatibilitas view & controller. */
    public function assignedSales(): BelongsTo
    {
        return $this->belongsTo(User::class, 'staf_sales_id');
    }

    /** Relasi penulis proposal. */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'penulis_user_id');
    }

    /** Relasi ke item rincian penawaran harga. */
    public function items(): HasMany
    {
        return $this->hasMany(SolutionProposalItem::class, 'proposal_solusi_id');
    }

    /** Relasi ke catatan peninjauan proposal manajer pemasaran. */
    public function reviews(): HasMany
    {
        return $this->hasMany(SolutionProposalReview::class, 'proposal_solusi_id')->latest();
    }

    /** Relasi ke interaksi komunikasi proposal. */
    public function interactions(): HasMany
    {
        return $this->hasMany(ProspectInteraction::class, 'proposal_solusi_id');
    }

    /** Relasi ke pesanan / invoice pembayaran proposal. */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'proposal_solusi_id');
    }

    /** Mendapatkan nominal uang muka (DP) berdasarkan persentase yang ditentukan. */
    public function hitungNominalDp(): float
    {
        $pct = (float) ($this->persentase_dp ?: 30.00);
        $total = (float) $this->total_harga;
        return round(($total * $pct) / 100);
    }

    /** Mendapatkan tautan publik resmi untuk dilihat klien (/p/{token}). */
    public function getPublicUrl(): string
    {
        return url("/p/{$this->id_publik}");
    }

    /** Scope penyaring proposal berdasarkan brand. */
    public function scopeForBrand(Builder $query, int $brandId): Builder
    {
        return $query->where('merek_id', $brandId);
    }

    /** Scope penyaring proposal berdasarkan status. */
    public function scopeStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    /** Mutator dwibahasa untuk total_original_value dan subtotal. */
    public function setTotalOriginalValueAttribute($value): void
    {
        $this->attributes['subtotal'] = $value;
    }

    public function getTotalOriginalValueAttribute()
    {
        return $this->attributes['subtotal'] ?? 0.00;
    }

    /** Memeriksa apakah proposal sudah disetujui dan sah dibuka/dicetak pada portal klien (PR-05, PR-06). */
    public function isApprovedForClient(): bool
    {
        return in_array($this->status, ['approved', 'presented', 'accepted', 'won'], true);
    }

    /** Menghitung ulang total subtotal, pajak (PPN), dan nilai penawaran akhir secara server-side (PR-03). */
    public function recalculateTotals(?float $taxPercentage = null, ?float $explicitTaxAmount = null): void
    {
        $totalEstimated = (float) $this->items()->sum('subtotal');
        $discount = (float) $this->discount_amount;
        $afterDiscount = max(0, $totalEstimated - $discount);

        $sections = is_array($this->muatan_seksi) ? $this->muatan_seksi : [];
        if ($taxPercentage !== null) {
            $pct = min(100, max(0, $taxPercentage));
            $taxAmount = round(($afterDiscount * $pct) / 100, 2);
            $sections['tax_percentage'] = $pct;
        } elseif ($explicitTaxAmount !== null) {
            $taxAmount = round(max(0, $explicitTaxAmount), 2);
            $sections['tax_percentage'] = $afterDiscount > 0 ? round(($taxAmount / $afterDiscount) * 100, 2) : 0.0;
        } else {
            $pct = isset($sections['tax_percentage']) && is_numeric($sections['tax_percentage'])
                ? min(100, max(0, (float) $sections['tax_percentage']))
                : 0.0;
            $taxAmount = $pct > 0
                ? round(($afterDiscount * $pct) / 100, 2)
                : round(max(0, (float) ($this->jumlah_pajak ?? 0)), 2);
        }

        $finalValue = round($afterDiscount + $taxAmount, 2);

        $this->update([
            'subtotal' => $totalEstimated,
            'jumlah_pajak' => $taxAmount,
            'total_harga' => $finalValue,
            'muatan_seksi' => $sections,
        ]);
    }
}
