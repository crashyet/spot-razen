<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommunityInvite extends Model
{
    use HasFactory;

    protected $table = 'undangan_komunitas';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'total_pendaftar' => 'integer',
            'apakah_aktif' => 'boolean',
        ];
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'merek_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'produk_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh_id');
    }

    public function getPublicUrlAttribute(): string
    {
        return route('undangan.show', $this->kode_unik);
    }

    public function getQrCodeUrlAttribute(): string
    {
        return 'https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=' . urlencode($this->public_url);
    }
}

