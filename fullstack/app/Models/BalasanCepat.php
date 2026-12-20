<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BalasanCepat extends Model
{
    use HasFactory;

    /** Nama tabel basis data Bahasa Indonesia (CS-06). */
    protected $table = 'balasan_cepat';

    /** Atribut yang dilindungi dari mass assignment. * @var array<int, string> */
    protected $guarded = ['id'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'apakah_aktif' => 'boolean',
        ];
    }

    /** Accessor kompatibilitas untuk isi pesan dan pintasan (CS-07). */
    public function getKontenAttribute(): ?string
    {
        return $this->attributes['isi_pesan'] ?? null;
    }

    public function getPintasanAttribute(): ?string
    {
        return $this->attributes['kategori'] ?? null;
    }

    /** Relasi ke merek/brand pemilik balasan cepat jika khusus. */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'merek_id');
    }

    /** Relasi ke staf/user pembuat balasan cepat. */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh_id');
    }

    /** Scope untuk balasan cepat yang aktif dan dapat diakses user. */
    public function scopeAccessibleBy($query, User $user)
    {
        $query->where('apakah_aktif', true);

        if ($user->isSuperAdmin()) {
            return $query;
        }

        $accessibleBrandIds = $user->accessibleBrands()->pluck('merek.id')->all();

        return $query->where(function ($q) use ($accessibleBrandIds) {
            $q->whereNull('merek_id')
                ->orWhereIn('merek_id', $accessibleBrandIds);
        });
    }
}
