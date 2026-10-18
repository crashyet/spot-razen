<?php

namespace App\Models;

use App\Support\ContactNormalizer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GlobalBlock extends Model
{
    use HasFactory;

    /** Nama tabel basis data Bahasa Indonesia. */
    protected $table = 'daftar_blokir_global';

    /** Atribut yang dilindungi dari mass assignment. * @var array<int, string> */
    protected $guarded = ['id'];

    /** Mutator dan Accessor kompatibilitas. */
    public function setTypeAttribute($value): void { $this->attributes['tipe_blokir'] = $value; }
    public function getTypeAttribute(): ?string { return $this->attributes['tipe_blokir'] ?? null; }
    public function setIdentifierAttribute($value): void { $this->attributes['nilai_pengenal'] = $value; }
    public function getIdentifierAttribute(): ?string { return $this->attributes['nilai_pengenal'] ?? null; }
    public function setReasonAttribute($value): void { $this->attributes['alasan'] = $value; }
    public function getReasonAttribute(): ?string { return $this->attributes['alasan'] ?? null; }
    public function setSourceAttribute($value): void { $this->attributes['sumber'] = $value; }
    public function getSourceAttribute(): ?string { return $this->attributes['sumber'] ?? null; }
    public function setCreatedByAttribute($value): void { $this->attributes['dibuat_oleh_id'] = $value; }
    public function getCreatedByAttribute(): ?int { return $this->attributes['dibuat_oleh_id'] ?? null; }

    /** Relasi ke user pengelola blokir. */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh_id');
    }

    /** Memeriksa apakah kontak masuk dalam daftar pemblokiran global lintas brand (SG-07). */
    public static function isBlocked(string $type, ?string $identifier): bool
    {
        if (empty($identifier)) {
            return false;
        }

        if ($type === 'whatsapp' || $type === 'phone') {
            $normalized = ContactNormalizer::normalizePhone($identifier);
            if (! $normalized) {
                return false;
            }

            return static::whereIn('tipe_blokir', ['whatsapp', 'phone'])->where('nilai_pengenal', $normalized)->exists();
        }

        if ($type === 'email') {
            $normalizedEmail = ContactNormalizer::normalizeEmail($identifier);
            if (! $normalizedEmail) {
                return false;
            }

            // Periksa pemblokiran langsung alamat email
            if (static::where('tipe_blokir', 'email')->where('nilai_pengenal', $normalizedEmail)->exists()) {
                return true;
            }

            // Periksa juga apakah seluruh domain email masuk daftar blokir
            $domain = substr(strrchr($normalizedEmail, '@'), 1);
            if ($domain && static::where('tipe_blokir', 'domain')->where('nilai_pengenal', $domain)->exists()) {
                return true;
            }

            return false;
        }

        if ($type === 'domain') {
            $normalizedDomain = ContactNormalizer::normalizeDomain($identifier);
            if (! $normalizedDomain) {
                return false;
            }

            return static::where('tipe_blokir', 'domain')->where('nilai_pengenal', $normalizedDomain)->exists();
        }

        return false;
    }
}
