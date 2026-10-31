<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeadImportBatch extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'column_mapping' => 'array',
            'failed_details' => 'array',
            'total_rows' => 'integer',
            'processed_rows' => 'integer',
            'imported_rows' => 'integer',
            'skipped_rows' => 'integer',
            'failed_rows' => 'integer',
            'checkpoint_offset' => 'integer',
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
        ];
    }

    /** Relasi ke merek/brand pemilik batch impor. */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'merek_id');
    }

    /** Relasi ke merek (dwibahasa). */
    public function merek(): BelongsTo
    {
        return $this->brand();
    }

    /** Relasi ke pengguna staf yang mengunggah berkas. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** Memeriksa apakah batch telah selesai diproses. */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /** Memeriksa apakah batch sedang dieksekusi oleh worker. */
    public function isProcessing(): bool
    {
        return $this->status === 'processing';
    }

    /** Memeriksa apakah batch sedang dalam antrean. */
    public function isQueued(): bool
    {
        return $this->status === 'queued';
    }

    /** Memeriksa apakah batch mengalami kegagalan. */
    public function isFailed(): bool
    {
        return $this->status === 'failed';
    }

    /** Memeriksa apakah batch dapat dilanjutkan dari checkpoint. */
    public function canResume(): bool
    {
        if ($this->checkpoint_offset >= $this->total_rows) {
            return false;
        }

        if (in_array($this->status, ['failed', 'queued'], true)) {
            return true;
        }

        // Izinkan pemulihan jika status processing namun worker mati (> 10 menit tanpa aktivitas)
        return $this->status === 'processing' && $this->updated_at && $this->updated_at->diffInMinutes(now()) >= 10;
    }

    /** Menghitung persentase kemajuan pemrosesan batch. */
    public function progressPercent(): int
    {
        if ($this->total_rows <= 0) {
            return $this->isCompleted() ? 100 : 0;
        }

        return min(100, (int) round(($this->processed_rows / $this->total_rows) * 100));
    }
}

