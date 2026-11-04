<?php

namespace App\Models;

use App\Support\ContactNormalizer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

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
    public function setIdentifierAttribute($value): void { $this->attributes['nilai_pengenal'] = ContactNormalizer::normalizePhone($value) ?: (ContactNormalizer::normalizeEmail($value) ?: $value); }
    public function getIdentifierAttribute(): ?string { return $this->attributes['nilai_pengenal'] ?? null; }
    public function setNilaiPengenalAttribute($value): void { $this->attributes['nilai_pengenal'] = ContactNormalizer::normalizePhone($value) ?: (ContactNormalizer::normalizeEmail($value) ?: $value); }
    public function getNilaiPengenalAttribute(): ?string { return $this->attributes['nilai_pengenal'] ?? null; }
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

            if (static::where('tipe_blokir', 'email')->where('nilai_pengenal', $normalizedEmail)->exists()) {
                return true;
            }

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

    /** Mencatat pemblokiran global (global unsubscribe) secara atomik lintas brand dan merevokasi izin kontak seluruh prospek terkait (S14). */
    public static function recordGlobalUnsubscribe(string $type, string $rawIdentifier, ?string $reason = null, ?string $source = 'global_unsubscribe', ?User $actor = null): self
    {
        $cleanType = ($type === 'phone') ? 'whatsapp' : $type;
        $normalized = match ($cleanType) {
            'whatsapp' => ContactNormalizer::normalizePhone($rawIdentifier),
            'email' => ContactNormalizer::normalizeEmail($rawIdentifier),
            'domain' => ContactNormalizer::normalizeDomain($rawIdentifier),
            default => trim($rawIdentifier),
        };

        if (empty($normalized)) {
            throw new \InvalidArgumentException('Format pengenal kontak tidak valid untuk pemblokiran global.');
        }

        return DB::transaction(function () use ($cleanType, $normalized, $reason, $source, $actor) {
            /** @var self $block */
            $block = static::updateOrCreate(
                ['tipe_blokir' => $cleanType, 'nilai_pengenal' => $normalized],
                [
                    'alasan' => $reason ?: 'Pencabutan global izin kontak pelanggan',
                    'sumber' => $source ?: 'global_unsubscribe',
                    'dibuat_oleh_id' => $actor?->id,
                ]
            );

            // Revokasi izin secara atomik pada seluruh prospek di semua brand (S14)
            if ($cleanType === 'whatsapp') {
                $leads = Lead::where('telepon_ternormalisasi', $normalized)->get();
                foreach ($leads as $lead) {
                    $lead->whatsapp_consent_status = 'revoked';
                    $lead->save();

                    LeadConsent::create([
                        'merek_id' => $lead->merek_id,
                        'prospek_id' => $lead->id,
                        'dicatat_oleh_id' => $actor?->id,
                        'kanal' => 'whatsapp',
                        'status_persetujuan' => 'revoked',
                        'url_sumber' => $source ?: 'global_unsubscribe',
                        'teks_persetujuan' => 'Pencabutan otomatis via Core Global Unsubscribe: ' . ($reason ?: 'Permintaan henti kontak'),
                        'diperoleh_pada' => now(),
                    ]);
                }
            } elseif ($cleanType === 'email') {
                $leads = Lead::where('email_ternormalisasi', $normalized)
                    ->orWhere('email', $normalized)
                    ->get();
                foreach ($leads as $lead) {
                    $lead->email_consent_status = 'revoked';
                    $lead->save();

                    LeadConsent::create([
                        'merek_id' => $lead->merek_id,
                        'prospek_id' => $lead->id,
                        'dicatat_oleh_id' => $actor?->id,
                        'kanal' => 'email',
                        'status_persetujuan' => 'revoked',
                        'url_sumber' => $source ?: 'global_unsubscribe',
                        'teks_persetujuan' => 'Pencabutan otomatis via Core Global Unsubscribe: ' . ($reason ?: 'Permintaan henti kontak'),
                        'diperoleh_pada' => now(),
                    ]);
                }
            }

            AuditLog::record(
                action: 'record_global_unsubscribe',
                auditable: $block,
                description: "Pencatatan pemblokiran global {$cleanType} dan revokasi izin atomik lintas brand",
                newValues: ['type' => $cleanType, 'identifier_masked' => self::maskIdentifier($cleanType, $normalized)]
            );

            return $block;
        });
    }

    /** Helper masking identifier untuk audit log agar tidak membocorkan PII (S14). */
    public static function maskIdentifier(string $type, string $value): string
    {
        if ($type === 'whatsapp' || $type === 'phone') {
            return strlen($value) > 6 ? substr($value, 0, 4) . '****' . substr($value, -2) : '****';
        }
        if ($type === 'email' && str_contains($value, '@')) {
            [$name, $domain] = explode('@', $value, 2);
            $maskedName = strlen($name) > 2 ? substr($name, 0, 2) . '***' : '*';
            return $maskedName . '@' . $domain;
        }
        return substr($value, 0, 3) . '***';
    }
}
