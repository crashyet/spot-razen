<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    /** Nama tabel basis data Bahasa Indonesia. */
    protected $table = 'produk';

    /** Atribut yang dilindungi dari mass assignment. * @var array<int, string> */
    protected $guarded = ['id'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'faq' => 'array',
            'jalur_media' => 'array',
            'nilai_bidang_kustom' => 'array',
            'bahasa_aktif' => 'array',
        ];
    }

    /** Mutator dan Accessor kompatibilitas atribut. */
    public function getBahasaAktifAttribute($value): array
    {
        if (is_array($value)) return !empty($value) ? $value : ['id'];
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            return (is_array($decoded) && !empty($decoded)) ? $decoded : (array_filter(array_map('trim', explode(',', $value))) ?: ['id']);
        }
        return ['id'];
    }

    public function setBahasaAktifAttribute($value): void
    {
        if (is_array($value)) {
            $this->attributes['bahasa_aktif'] = json_encode(array_values(array_unique(array_filter($value))));
        } elseif (is_string($value)) {
            $parts = array_values(array_unique(array_filter(array_map('trim', explode(',', $value)))));
            $this->attributes['bahasa_aktif'] = json_encode($parts ?: ['id']);
        } else {
            $this->attributes['bahasa_aktif'] = json_encode(['id']);
        }
    }
    public function setNameAttribute($value): void { $this->attributes['nama'] = $value; } public function getNameAttribute(): ?string { return $this->attributes['nama'] ?? null; }
    public function setBrandIdAttribute($value): void { $this->attributes['merek_id'] = $value; } public function getBrandIdAttribute(): ?int { return $this->attributes['merek_id'] ?? null; }
    public function setProductTypeIdAttribute($value): void { $this->attributes['tipe_produk_id'] = $value; } public function getProductTypeIdAttribute(): ?int { return $this->attributes['tipe_produk_id'] ?? null; }
    public function setOwnerIdAttribute($value): void { $this->attributes['pemilik_id'] = $value; } public function getOwnerIdAttribute(): ?int { return $this->attributes['pemilik_id'] ?? null; }
    public function setDescriptionAttribute($value): void { $this->attributes['deskripsi'] = $value; } public function getDescriptionAttribute(): ?string { return $this->attributes['deskripsi'] ?? null; }
    public function setTargetMarketAttribute($value): void { $this->attributes['target_pasar'] = $value; } public function getTargetMarketAttribute(): ?string { return $this->attributes['target_pasar'] ?? null; }
    public function setServiceAreaAttribute($value): void { $this->attributes['wilayah_layanan'] = $value; } public function getServiceAreaAttribute(): ?string { return $this->attributes['wilayah_layanan'] ?? null; }
    public function setTermsAndConditionsAttribute($value): void { $this->attributes['syarat_ketentuan'] = $value; } public function getTermsAndConditionsAttribute(): ?string { return $this->attributes['syarat_ketentuan'] ?? null; }
    public function setTermsConditionsAttribute($value): void { $this->setTermsAndConditionsAttribute($value); } public function getTermsConditionsAttribute(): ?string { return $this->getTermsAndConditionsAttribute(); }
    public function setIsActiveAttribute($value): void { $this->attributes['status'] = $value ? 'active' : 'draft'; } public function getIsActiveAttribute(): bool { return $this->status === 'active'; }
    public function getApakahAktifAttribute(): bool { return $this->status === 'active'; } public function setStatusAttribute($value): void { $this->attributes['status'] = ($value === 'published') ? 'active' : $value; }
    public function setMediaPathAttribute($value): void { $this->attributes['jalur_media'] = $value; } public function getMediaPathAttribute(): ?array { return $this->jalur_media; }
    public function setCustomFieldValuesAttribute($value): void { $this->attributes['nilai_bidang_kustom'] = is_array($value) ? json_encode($value) : $value; } public function getCustomFieldValuesAttribute(): ?array { return $this->nilai_bidang_kustom; }
    public function setCustomFieldsAttribute($value): void { $this->setCustomFieldValuesAttribute($value); } public function getCustomFieldsAttribute(): ?array { return $this->getCustomFieldValuesAttribute(); }

    /** URL gambar produk resmi atau aset kategori lokal terverifikasi. */
    public function getImageUrlAttribute(): ?string
    {
        if (!empty($this->jalur_media) && is_array($this->jalur_media)) {
            $first = reset($this->jalur_media);
            if (!empty($first)) {
                return $first;
            }
        }
        $candidate = 'images/landing/produk/' . $this->slug . '.jpg';
        if (file_exists(public_path($candidate))) {
            return $candidate;
        }
        return null;
    }

    /** Estimasi harga mulai dari varian produk aktif termurah. */
    public function getBasePriceAttribute(): ?float
    {
        return ($this->relationLoaded('variants') && $this->variants->isNotEmpty()) ? (float) $this->variants->min('harga') : null;
    }

    /** Rentang harga minimum dari varian produk. */
    public function getVariantsMinPriceAttribute(): ?float
    {
        if (array_key_exists('variants_min_price', $this->attributes)) {
            return $this->attributes['variants_min_price'] !== null ? (float) $this->attributes['variants_min_price'] : null;
        }
        if ($this->relationLoaded('variants') && $this->variants->isNotEmpty()) {
            $valid = $this->variants->pluck('harga')->filter(fn ($p) => $p !== null && (float) $p > 0);
            return $valid->isNotEmpty() ? (float) $valid->min() : null;
        }
        return null;
    }

    /** Rentang harga maksimum dari varian produk. */
    public function getVariantsMaxPriceAttribute(): ?float
    {
        if (array_key_exists('variants_max_price', $this->attributes)) {
            return $this->attributes['variants_max_price'] !== null ? (float) $this->attributes['variants_max_price'] : null;
        }
        if ($this->relationLoaded('variants') && $this->variants->isNotEmpty()) {
            $valid = $this->variants->pluck('harga')->filter(fn ($p) => $p !== null && (float) $p > 0);
            return $valid->isNotEmpty() ? (float) $valid->max() : null;
        }
        return null;
    }

    /** Daftar FAQ resmi produk (MP-04) dari basis data atau template pemasaran resmi. */
    public function getFaqListAttribute(): array
    {
        if (!empty($this->faq) && is_array($this->faq)) {
            return $this->faq;
        }
        $template = MarketingTemplate::where('produk_id', $this->id)->whereNotNull('item_faq')->first();
        return ($template && is_array($template->item_faq)) ? $template->item_faq : [];
    }

    /** Relasi ke model Brand pemilik produk. */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'merek_id');
    }

    /** Relasi ke tipe produk dinamis. */
    public function productType(): BelongsTo
    {
        return $this->belongsTo(ProductType::class, 'tipe_produk_id');
    }

    /** Relasi ke pengguna internal sebagai penanggung jawab/pemilik produk. */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pemilik_id');
    }

    /** Relasi ke varian atau paket produk. */
    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class, 'produk_id');
    }

    /** Relasi ke pesanan pelanggan yang membeli produk ini. */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'produk_id');
    }

    /** Relasi ke kampanye pemasaran yang terhubung ke produk ini. */
    public function campaigns(): HasMany
    {
        return $this->hasMany(Campaign::class, 'produk_id');
    }

    /** Status pembantu produk. */
    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isPaused(): bool
    {
        return $this->status === 'paused';
    }

    public function isArchived(): bool
    {
        return $this->status === 'archived';
    }

    /** Label status produk yang mudah dibaca. */
    public function statusLabel(): string
    {
        return match ($this->status) {
            'active' => 'Aktif',
            'draft' => 'Draf',
            'paused' => 'Jeda',
            'archived' => 'Arsip',
            default => ucfirst((string) $this->status),
        };
    }

    /** Kelas styling badge status produk. */
    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'active' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
            'paused' => 'bg-amber-50 text-amber-700 border border-amber-200',
            'archived' => 'bg-slate-100 text-slate-700 border border-slate-200',
            default => 'bg-slate-100 text-slate-700 border border-slate-200',
        };
    }

    /** Scope query untuk produk aktif. */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /** @return array<int, string> Memeriksa field wajib yang belum diisi sebelum aktivasi produk. */
    public function missingRequiredFields(): array
    {
        $missing = [];

        if (empty(trim((string) $this->nama))) {
            $missing[] = 'Nama Produk';
        }

        if (empty(trim((string) $this->deskripsi))) {
            $missing[] = 'Deskripsi Produk';
        }

        if (! $this->merek_id) {
            $missing[] = 'Brand Pemilik';
        }

        if (! $this->tipe_produk_id) {
            $missing[] = 'Tipe Produk';
        }

        // Periksa seluruh field dinamis bertipe wajib pada tipe produk terkait
        $this->loadMissing('productType.fields');
        if ($this->productType) {
            $values = (array) ($this->nilai_bidang_kustom ?? []);
            foreach ($this->productType->fields as $field) {
                if ($field->apakah_wajib) {
                    $val = $values[$field->kunci_bidang] ?? null;
                    if ($val === null || (is_string($val) && trim($val) === '') || (is_array($val) && empty($val))) {
                        $missing[] = "Field Dinamis: {$field->nama}";
                    }
                }
            }
        }

        return $missing;
    }

    /** Memeriksa apakah produk memenuhi syarat untuk diaktifkan. */
    public function canBeActivated(): bool
    {
        return empty($this->missingRequiredFields());
    }

    /** Relasi ke tahapan pipeline dinamis produk (CS-04). */
    public function pipelineStages(): HasMany
    {
        return $this->hasMany(ProductPipelineStage::class, 'produk_id')->orderBy('urutan');
    }

    /** Relasi ke item prospek pada pipeline produk ini. */
    public function pipelineItems(): HasMany
    {
        return $this->hasMany(ProductPipelineItem::class, 'produk_id');
    }

    /** Relasi ke dokumen basis pengetahuan produk untuk RAG Chatbot (MP-04, CB-01). */
    public function knowledgeDocuments(): HasMany
    {
        return $this->hasMany(ProductKnowledgeDocument::class, 'produk_id');
    }

    /** Memastikan tahapan awal standar tersedia untuk produk ini. */
    public function ensureDefaultPipelineStages(): Collection
    {
        $existing = $this->pipelineStages()->get();
        if ($existing->isNotEmpty()) {
            return $existing;
        }

        $defaults = [
            ['nama' => 'Baru', 'slug' => 'baru', 'urutan' => 1, 'warna' => '#1D2F8C', 'jenis_tahap' => 'biasa'],
            ['nama' => 'Terkualifikasi', 'slug' => 'terkualifikasi', 'urutan' => 2, 'warna' => '#2563EB', 'jenis_tahap' => 'biasa'],
            ['nama' => 'Presentasi Proposal', 'slug' => 'proposal', 'urutan' => 3, 'warna' => '#7C3AED', 'jenis_tahap' => 'biasa'],
            ['nama' => 'Negosiasi', 'slug' => 'negosiasi', 'urutan' => 4, 'warna' => '#D97706', 'jenis_tahap' => 'biasa'],
            ['nama' => 'Menang', 'slug' => 'menang', 'urutan' => 5, 'warna' => '#059669', 'jenis_tahap' => 'menang'],
            ['nama' => 'Kalah', 'slug' => 'kalah', 'urutan' => 6, 'warna' => '#DC2626', 'jenis_tahap' => 'kalah', 'aturan_perpindahan' => ['wajib_alasan_kalah' => true]],
        ];

        foreach ($defaults as $item) {
            $this->pipelineStages()->create($item);
        }

        return $this->pipelineStages()->get();
    }
}
