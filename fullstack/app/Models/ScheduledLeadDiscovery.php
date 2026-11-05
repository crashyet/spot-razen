<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScheduledLeadDiscovery extends Model
{
    use HasFactory;

    protected $table = 'jadwal_pencarian_lead';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'kuota_maksimal' => 'integer',
            'total_ditemukan' => 'integer',
            'apakah_aktif' => 'boolean',
            'terakhir_dijalankan_at' => 'datetime',
        ];
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'merek_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh_id');
    }

    /** Menentukan apakah jadwal sudah waktunya dieksekusi (LD-06). */
    public function isDue(): bool
    {
        if (!$this->apakah_aktif) {
            return false;
        }

        if (is_null($this->terakhir_dijalankan_at)) {
            return true;
        }

        $now = now();
        return match ($this->frekuensi) {
            'daily' => $this->terakhir_dijalankan_at->diffInHours($now) >= 23,
            'weekly' => $this->terakhir_dijalankan_at->diffInDays($now) >= 7,
            'monthly' => $this->terakhir_dijalankan_at->diffInDays($now) >= 28,
            default => true,
        };
    }
}

