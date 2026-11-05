<?php

namespace App\Models;

use App\Support\ContactNormalizer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeadDiscoveryCandidate extends Model
{
    use HasFactory;

    protected $table = 'calon_prospek_pencarian';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'rating' => 'float',
            'total_ulasan' => 'integer',
            'koordinat' => 'array',
        ];
    }

    protected static function boot(): void
    {
        parent::boot();

        static::saving(function (LeadDiscoveryCandidate $candidate) {
            if ($candidate->telepon && empty($candidate->telepon_ternormalisasi)) {
                $candidate->telepon_ternormalisasi = ContactNormalizer::normalizePhone($candidate->telepon);
            }
        });
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'merek_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh_id');
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class, 'prospek_id');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeImported($query)
    {
        return $query->where('status', 'imported');
    }

    public function scopeIgnored($query)
    {
        return $query->where('status', 'ignored');
    }
}

