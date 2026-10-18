<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SolutionProposalItem extends Model
{
    use HasFactory;

    /** Nama tabel basis data Bahasa Indonesia. */
    protected $table = 'item_proposal_solusi';

    /** Kolom yang dilindungi dari pengisian massal. */
    protected $guarded = ['id'];

    /** Format tipe data atribut. */
    protected function casts(): array
    {
        return [
            'kuantitas' => 'integer',
            'harga_satuan' => 'decimal:2',
            'persentase_diskon' => 'decimal:2',
            'persentase_pajak' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'total_harga' => 'decimal:2',
            'urutan' => 'integer',
        ];
    }

    /** Mutator dwibahasa untuk proposal_id dan proposal_solusi_id. */
    public function setProposalIdAttribute($value): void
    {
        $this->attributes['proposal_solusi_id'] = $value;
    }

    public function getProposalIdAttribute()
    {
        return $this->attributes['proposal_solusi_id'] ?? null;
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

    /** Mutator dwibahasa untuk product_id dan produk_id. */
    public function setProductIdAttribute($value): void
    {
        $this->attributes['produk_id'] = $value;
    }

    public function getProductIdAttribute()
    {
        return $this->attributes['produk_id'] ?? null;
    }

    /** Mutator dwibahasa untuk product_variant_id dan varian_produk_id. */
    public function setProductVariantIdAttribute($value): void
    {
        $this->attributes['varian_produk_id'] = $value;
    }

    public function getProductVariantIdAttribute()
    {
        return $this->attributes['varian_produk_id'] ?? null;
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

    /** Mutator dwibahasa untuk solution_description dan deskripsi_solusi. */
    public function setSolutionDescriptionAttribute($value): void
    {
        $this->attributes['deskripsi_solusi'] = $value;
    }

    public function getSolutionDescriptionAttribute()
    {
        return $this->attributes['deskripsi_solusi'] ?? null;
    }

    /** Mutator dwibahasa untuk quantity dan kuantitas. */
    public function setQuantityAttribute($value): void
    {
        $this->attributes['kuantitas'] = $value;
    }

    public function getQuantityAttribute()
    {
        return $this->attributes['kuantitas'] ?? 1;
    }

    /** Mutator dwibahasa untuk unit_price dan harga_satuan. */
    public function setUnitPriceAttribute($value): void
    {
        $this->attributes['harga_satuan'] = $value;
    }

    public function getUnitPriceAttribute()
    {
        return $this->attributes['harga_satuan'] ?? 0.00;
    }

    /** Mutator dwibahasa untuk discount_percentage dan persentase_diskon. */
    public function setDiscountPercentageAttribute($value): void
    {
        $this->attributes['persentase_diskon'] = $value;
    }

    public function getDiscountPercentageAttribute()
    {
        return $this->attributes['persentase_diskon'] ?? 0.00;
    }

    /** Mutator dwibahasa untuk order_index dan urutan. */
    public function setOrderIndexAttribute($value): void
    {
        $this->attributes['urutan'] = $value;
    }

    public function getOrderIndexAttribute()
    {
        return $this->attributes['urutan'] ?? 1;
    }

    /** Relasi ke dokumen proposal induk. */
    public function proposal(): BelongsTo
    {
        return $this->belongsTo(SolutionProposal::class, 'proposal_solusi_id');
    }

    /** Relasi brand pemilik. */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'merek_id');
    }

    /** Relasi master produk. */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'produk_id');
    }

    /** Relasi varian produk. */
    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'varian_produk_id');
    }

    /** Relasi kebutuhan spesifik yang diselesaikan. */
    public function need(): BelongsTo
    {
        return $this->belongsTo(ResearchNeed::class, 'kebutuhan_riset_id');
    }

    /** Menghitung subtotal item secara deterministik server-side. */
    public static function calculateSubtotal(int $quantity, float $unitPrice, float $discountPercentage): float
    {
        $gross = $quantity * $unitPrice;
        $discountAmount = ($gross * min(100, max(0, $discountPercentage))) / 100;
        return round(max(0, $gross - $discountAmount), 2);
    }
}
