<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Segment extends Model
{
    use HasFactory;

    /** Nama tabel basis data Bahasa Indonesia. */
    protected $table = 'segmen';

    /** Menggunakan guarded id untuk kompatibilitas mass assignment dwibahasa. */
    protected $guarded = ['id'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'kriteria_filter' => 'array',
            'jumlah_anggota' => 'integer',
            'apakah_aktif' => 'boolean',
        ];
    }

    /** Mutator dan Accessor dwibahasa. */
    public function setNameAttribute($value): void { $this->attributes['nama'] = $value; }
    public function getNameAttribute(): ?string { return $this->attributes['nama'] ?? null; }
    public function setBrandIdAttribute($value): void { $this->attributes['merek_id'] = $value; }
    public function getBrandIdAttribute(): ?int { return $this->attributes['merek_id'] ?? null; }
    public function setCreatedByAttribute($value): void { $this->attributes['dibuat_oleh_id'] = $value; }
    public function getCreatedByAttribute(): ?int { return $this->attributes['dibuat_oleh_id'] ?? null; }
    public function setTypeAttribute($value): void { $this->attributes['tipe'] = $value; }
    public function getTypeAttribute(): ?string { return $this->attributes['tipe'] ?? null; }
    public function setDescriptionAttribute($value): void { $this->attributes['deskripsi'] = $value; }
    public function getDescriptionAttribute(): ?string { return $this->attributes['deskripsi'] ?? null; }
    public function setFiltersAttribute($value): void { $this->attributes['kriteria_filter'] = is_array($value) ? json_encode($value) : $value; }
    public function getFiltersAttribute()
    {
        $val = $this->attributes['kriteria_filter'] ?? null;
        return is_string($val) ? json_decode($val, true) : $val;
    }
    public function setIsActiveAttribute($value): void { $this->attributes['apakah_aktif'] = (bool) $value; }
    public function getIsActiveAttribute(): bool { return (bool) ($this->attributes['apakah_aktif'] ?? true); }

    /** Relasi ke model Brand pemilik segmen. */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'merek_id');
    }

    /** Relasi ke user pembuat segmen. */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh_id');
    }

    /** Relasi ke anggota lead statis. */
    public function leads(): BelongsToMany
    {
        return $this->belongsToMany(Lead::class, 'segmen_prospek', 'segmen_id', 'prospek_id')
            ->withPivot('ditambahkan_pada')
            ->withTimestamps();
    }

    /** Menghitung ulang dan memperbarui jumlah anggota segmen aktif. */
    public function recalculateCount(): int
    {
        $count = $this->buildQuery()->count();
        $this->update(['jumlah_anggota' => $count]);
        return $count;
    }

    /** Membangun query Eloquent untuk segmen dinamis dan statis secara aman (C14). */
    public function buildQuery(): Builder
    {
        if ($this->tipe === 'static' || $this->type === 'static') {
            return $this->leads()->where(function ($q) {
                $q->where('prospek.apakah_digabung', false)->orWhereNull('prospek.apakah_digabung');
            })->getQuery();
        }

        $query = Lead::query()
            ->where('merek_id', $this->merek_id)
            ->where(function ($q) {
                $q->where('apakah_digabung', false)->orWhereNull('apakah_digabung');
            });

        $filters = is_array($this->kriteria_filter) ? $this->kriteria_filter : (is_array($this->filters) ? $this->filters : []);

        if (! empty($filters['city']) || ! empty($filters['kota'])) {
            $query->where('kota', $filters['city'] ?? $filters['kota']);
        }

        if (! empty($filters['whatsapp_consent_status']) || ! empty($filters['status_persetujuan_whatsapp'])) {
            $query->where('status_persetujuan_whatsapp', $filters['whatsapp_consent_status'] ?? $filters['status_persetujuan_whatsapp']);
        }

        if (! empty($filters['email_consent_status']) || ! empty($filters['status_persetujuan_email'])) {
            $query->where('status_persetujuan_email', $filters['email_consent_status'] ?? $filters['status_persetujuan_email']);
        }

        if (! empty($filters['campaign_id']) || ! empty($filters['kampanye_id'])) {
            $query->where('kampanye_id', $filters['campaign_id'] ?? $filters['kampanye_id']);
        }

        if (! empty($filters['product_id']) || ! empty($filters['produk_id'])) {
            $query->where('produk_id', $filters['product_id'] ?? $filters['produk_id']);
        }

        $status = $filters['lead_status'] ?? $filters['status'] ?? null;
        if (! empty($status)) {
            if (is_array($status)) {
                $query->whereIn('status', $status);
            } else {
                $query->where('status', $status);
            }
        }

        $startDate = $filters['start_date'] ?? $filters['tanggal_mulai'] ?? null;
        if (! empty($startDate)) {
            $query->whereDate('dibuat_pada', '>=', $startDate);
        }

        $endDate = $filters['end_date'] ?? $filters['tanggal_akhir'] ?? null;
        if (! empty($endDate)) {
            $query->whereDate('dibuat_pada', '<=', $endDate);
        }

        $industryCategory = $filters['industry_category'] ?? $filters['kategori_industri'] ?? null;
        $scale = $filters['scale'] ?? $filters['skala'] ?? null;

        if (! empty($industryCategory) || ! empty($scale)) {
            $query->whereHas('business', function (Builder $b) use ($industryCategory, $scale) {
                if (! empty($industryCategory)) {
                    $b->where('kategori_industri', $industryCategory);
                }
                if (! empty($scale)) {
                    $b->where('skala', $scale);
                }
            });
        }

        return $query;
    }
}
