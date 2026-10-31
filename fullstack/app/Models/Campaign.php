<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Campaign extends Model
{
    use HasFactory;

    /** Nama tabel basis data Bahasa Indonesia. */
    protected $table = 'kampanye';

    /** Atribut yang dilindungi dari mass assignment. * @var array<int, string> */
    protected $guarded = ['id'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'target_metrik' => 'decimal:2',
            'anggaran' => 'decimal:2',
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
        ];
    }

    /** Mutator dan Accessor kompatibilitas atribut. */
    public function setNameAttribute($value): void { $this->attributes['nama'] = $value; }
    public function getNameAttribute(): ?string { return $this->attributes['nama'] ?? null; }
    public function setBrandIdAttribute($value): void { $this->attributes['merek_id'] = $value; }
    public function getBrandIdAttribute(): ?int { return $this->attributes['merek_id'] ?? null; }
    public function setProductIdAttribute($value): void { $this->attributes['produk_id'] = $value; }
    public function getProductIdAttribute(): ?int { return $this->attributes['produk_id'] ?? null; }
    public function setPicIdAttribute($value): void { $this->attributes['penanggung_jawab_id'] = $value; }
    public function getPicIdAttribute(): ?int { return $this->attributes['penanggung_jawab_id'] ?? null; }
    public function setChannelAttribute($value): void { $this->attributes['kanal'] = $value; }
    public function getChannelAttribute(): ?string { return $this->attributes['kanal'] ?? null; }
    public function setObjectiveAttribute($value): void { $this->attributes['tujuan'] = $value; }
    public function getObjectiveAttribute(): ?string { return $this->attributes['tujuan'] ?? null; }
    public function setTargetMetricAttribute($value): void { $this->attributes['target_metrik'] = $value; }
    public function getTargetMetricAttribute(): ?string { return $this->attributes['target_metrik'] ?? null; }
    public function setBudgetAttribute($value): void { $this->attributes['anggaran'] = $value; }
    public function getBudgetAttribute(): mixed { return $this->anggaran; }
    public function setStartDateAttribute($value): void { $this->attributes['tanggal_mulai'] = $value; }
    public function getStartDateAttribute(): mixed { return $this->tanggal_mulai; }
    public function setEndDateAttribute($value): void { $this->attributes['tanggal_selesai'] = $value; }
    public function getEndDateAttribute(): mixed { return $this->tanggal_selesai; }
    public function setNotesAttribute($value): void { $this->attributes['catatan'] = $value; }
    public function getNotesAttribute(): ?string { return $this->attributes['catatan'] ?? null; }

    /** Relasi ke model Brand pemilik kampanye. */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'merek_id');
    }

    /** Relasi ke produk yang dikampanyekan. */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'produk_id');
    }

    /** Relasi ke pengguna penanggung jawab kampanye. */
    public function pic(): BelongsTo
    {
        return $this->belongsTo(User::class, 'penanggung_jawab_id');
    }

    /** Label human-readable untuk jalur pemasaran. */
    public function channelLabel(): string
    {
        return match ($this->kanal) {
            'outbound' => 'Jemput Bola',
            'ads' => 'Iklan',
            default => ucfirst((string) $this->kanal),
        };
    }

    /** Label human-readable untuk status kampanye. */
    public function statusLabel(): string
    {
        return match ($this->status) {
            'draft' => 'Draf',
            'running' => 'Berjalan',
            'paused' => 'Jeda',
            'completed' => 'Selesai',
            default => ucfirst((string) $this->status),
        };
    }

    /** Kelas styling badge status kampanye. */
    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'running' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
            'paused' => 'bg-amber-50 text-amber-700 border border-amber-200',
            'completed' => 'bg-blue-50 text-blue-700 border border-blue-200',
            default => 'bg-slate-100 text-slate-700 border border-slate-200',
        };
    }

    /** Memeriksa kelayakan kampanye untuk dijalankan ('running'). * @return array<int, string>*/
    public function missingRequirements(): array
    {
        $missing = [];

        if (empty(trim((string) $this->nama))) {
            $missing[] = 'Nama Kampanye';
        }

        if (! $this->merek_id) {
            $missing[] = 'Brand';
        }

        if (! $this->produk_id) {
            $missing[] = 'Produk';
        }

        if (! $this->tanggal_mulai) {
            $missing[] = 'Tanggal Mulai';
        }

        if (! $this->tanggal_selesai) {
            $missing[] = 'Tanggal Selesai';
        } elseif ($this->tanggal_mulai && $this->tanggal_selesai->lt($this->tanggal_mulai)) {
            $missing[] = 'Tanggal Selesai tidak boleh mendahului Tanggal Mulai';
        }

        if ($this->anggaran < 0) {
            $missing[] = 'Anggaran tidak boleh negatif';
        }

        return $missing;
    }

    /** Memeriksa apakah kampanye dapat diubah ke status 'running'. */
    public function canRun(): bool
    {
        return empty($this->missingRequirements());
    }

    /** Scope query untuk kampanye yang sedang berjalan. */
    public function scopeRunning(Builder $query): Builder
    {
        return $query->where('status', 'running');
    }
}
