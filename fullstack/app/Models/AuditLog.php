<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AuditLog extends Model
{
    /** Nama tabel basis data Bahasa Indonesia. */
    protected $table = 'log_audit';

    /** Menonaktifkan updated_at karena audit log bersifat append-only. */
    const UPDATED_AT = null;

    /** Atribut yang dijaga dari mass assignment. */
    protected $guarded = ['id'];

    /** Konversi tipe data atribut. */
    protected function casts(): array
    {
        return [
            'nilai_lama' => 'array',
            'nilai_baru' => 'array',
            'created_at' => 'datetime',
        ];
    }

    /** Proteksi tingkat aplikasi: Audit Log bersifat append-only. */
    protected static function booted(): void
    {
        static::updating(function () {
            throw new \RuntimeException('Audit logs bersifat append-only dan tidak boleh diubah.');
        });

        static::deleting(function () {
            throw new \RuntimeException('Audit logs bersifat append-only dan tidak boleh dihapus.');
        });
    }

    /** Relasi ke pengguna yang melakukan tindakan. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** Relasi polimorfik ke objek sasaran tindakan. */
    public function auditable(): MorphTo
    {
        return $this->morphTo('auditable', 'tipe_entitas', 'id_entitas');
    }

    /** Mencatat entri audit log baru secara aman dengan sanitasi data sensitif rekursif (S11, S12). */
    public static function record(
        string $action,
        ?Model $auditable = null,
        ?string $description = null,
        ?array $oldValues = null,
        ?array $newValues = null
    ): self {
        /** @var User|null $user */
        $user = Auth::user();

        return static::create([
            'user_id' => $user?->id,
            'nama_pengguna' => $user?->name ?? 'Sistem',
            'peran_pengguna' => $user?->role ?? null,
            'tindakan' => $action,
            'tipe_entitas' => $auditable ? get_class($auditable) : null,
            'id_entitas' => $auditable?->getKey(),
            'deskripsi' => $description,
            'nilai_lama' => static::sanitizeValues($oldValues),
            'nilai_baru' => static::sanitizeValues($newValues),
            'alamat_ip' => Request::ip(),
            'peramban' => Request::userAgent(),
            'created_at' => now(),
        ]);
    }

    /** Accessor dan Mutator dwibahasa kompatibilitas. */
    public function getActionAttribute(): ?string { return $this->attributes['tindakan'] ?? null; }
    public function getUserNameAttribute(): ?string { return $this->attributes['nama_pengguna'] ?? null; }
    public function getUserRoleAttribute(): ?string { return $this->attributes['peran_pengguna'] ?? null; }
    public function getAuditableTypeAttribute(): ?string { return $this->attributes['tipe_entitas'] ?? null; }
    public function getAuditableIdAttribute(): ?int { return $this->attributes['id_entitas'] ?? null; }
    public function getDescriptionAttribute(): ?string { return $this->attributes['deskripsi'] ?? null; }
    public function getOldValuesAttribute(): ?array { return $this->nilai_lama; }
    public function getNewValuesAttribute(): ?array { return $this->nilai_baru; }
    public function getIpAddressAttribute(): ?string { return $this->attributes['alamat_ip'] ?? null; }
    public function getUserAgentAttribute(): ?string { return $this->attributes['peramban'] ?? null; }
    public function getFormattedCreatedAtAttribute(): string { return \App\Support\TimezoneHelper::formatWib($this->created_at); }

    /**
     * Menyaring atribut rahasia secara rekursif hingga nested JSON (S12).
     *
     * @param  array<string, mixed>|null  $values
     * @return array<string, mixed>|null
     */
    public static function sanitizeValues(?array $values, int $depth = 0): ?array
    {
        if ($values === null) {
            return null;
        }

        $sanitized = [];
        $keyPattern = '/(password|secret|token|recovery|otp|credential|kredensial|auth|api_key|idempotenc|cvv|pin|kunci|private_key|bearer)/i';
        $valPattern = '/(Bearer\s+[A-Za-z0-9_\-\.]+|ey[A-Za-z0-9_-]{10,}\.[A-Za-z0-9_-]{10,}\.[A-Za-z0-9_-]+|-----BEGIN [A-Z ]*PRIVATE KEY-----|(mysql|postgres|pgsql|mongodb):\/\/[^:]+:[^@]+@)/i';
        $rootStripped = ['password', 'password_confirmation', 'remember_token', 'secret_api_key'];

        foreach ($values as $key => $val) {
            if ($depth === 0 && is_string($key) && in_array(strtolower($key), $rootStripped, true)) {
                continue;
            }

            if (is_string($key) && preg_match($keyPattern, $key)) {
                $sanitized[$key] = '[TERLINDUNGI]';
                continue;
            }

            if (is_array($val)) {
                $sanitized[$key] = static::sanitizeValues($val, $depth + 1);
            } elseif (is_string($val) && preg_match($valPattern, $val)) {
                $sanitized[$key] = '[TERLINDUNGI]';
            } else {
                $sanitized[$key] = $val;
            }
        }

        return $sanitized;
    }

    /** Mendapatkan label aktivitas yang mudah dipahami dalam Bahasa Indonesia / Inggris. */
    public function actionLabel(): string
    {
        $tindakan = $this->tindakan ?? $this->action ?? '';
        $normalized = strtolower(trim((string) $tindakan));

        if ($normalized === 'auth login success' || $normalized === 'auth_login_success' || $normalized === 'auth.login.success' || $normalized === 'login_success') {
            return __('dashboard.audit.login_success');
        }

        return match ($tindakan) {
            'create_brand' => __('dashboard.audit.create_brand'),
            'update_brand' => __('dashboard.audit.update_brand'),
            'toggle_brand_status' => __('dashboard.audit.toggle_brand_status'),
            'create_user' => __('dashboard.audit.create_user'),
            'update_user' => __('dashboard.audit.update_user'),
            'toggle_user_status' => __('dashboard.audit.toggle_user_status'),
            'provision_super_admin' => __('dashboard.audit.provision_super_admin'),
            'two_factor_verified' => __('dashboard.audit.two_factor_verified'),
            'two_factor_enabled' => __('dashboard.audit.two_factor_enabled'),
            'two_factor_disabled' => __('dashboard.audit.two_factor_disabled'),
            'deletion_request_submitted' => __('dashboard.audit.deletion_request_submitted'),
            'deletion_request_verified' => __('dashboard.audit.deletion_request_verified'),
            'deletion_request_rejected' => __('dashboard.audit.deletion_request_rejected'),
            'deletion_request_executed' => __('dashboard.audit.deletion_request_executed'),
            'template_approved' => __('dashboard.audit.template_approved'),
            'template_rejected' => __('dashboard.audit.template_rejected'),
            'template_published' => __('dashboard.audit.template_published'),
            'template_unpublished' => __('dashboard.audit.template_unpublished'),
            'login' => __('dashboard.audit.login'),
            'logout' => __('dashboard.audit.logout'),
            default => ucwords(str_replace(['_', '-'], ' ', (string) $tindakan)),
        };
    }

    /** Mendapatkan label objek atau modul entitas yang diaudit. */
    public function objectLabel(): string
    {
        $tipe = $this->tipe_entitas ?? $this->auditable_type ?? null;
        if ($tipe) {
            return match (class_basename($tipe)) {
                'Brand' => __('dashboard.audit.obj_brand'),
                'User' => __('dashboard.audit.obj_user'),
                'Role' => __('dashboard.audit.obj_role'),
                'ProductType' => __('dashboard.audit.obj_product_type'),
                'Product' => __('dashboard.audit.obj_product'),
                'ProductVariant' => __('dashboard.audit.obj_product_variant'),
                'Campaign' => __('dashboard.audit.obj_campaign'),
                'LeadBusiness' => __('dashboard.audit.obj_lead_business'),
                'Lead' => __('dashboard.audit.obj_lead'),
                'Segment' => __('dashboard.audit.obj_segment'),
                'MarketingTemplate' => __('dashboard.audit.obj_marketing_template'),
                'PermintaanPenghapusanData' => __('dashboard.audit.obj_deletion_request'),
                'KebijakanRetensi' => __('dashboard.audit.obj_retention_policy'),
                default => class_basename($tipe),
            };
        }

        $tindakan = $this->tindakan ?? $this->action ?? '';
        return match (true) {
            str_contains($tindakan, 'two_factor') => __('dashboard.audit.obj_2fa'),
            str_contains($tindakan, 'deletion') => 'Penghapusan Data PDP',
            str_contains($tindakan, 'template') => 'Template Pemasaran',
            str_contains($tindakan, 'segment') => 'Segmen Prospek',
            str_contains($tindakan, 'brand') => 'Brand',
            str_contains($tindakan, 'user') => 'Pengguna',
            default => 'Sistem',
        };
    }

    /** Menghasilkan daftar perbandingan nilai sebelum dan sesudah secara terstruktur dan aman. */
    public function formattedDiff(): array
    {
        $old = (array) ($this->nilai_lama ?? $this->old_values ?? []);
        $new = (array) ($this->nilai_baru ?? $this->new_values ?? []);
        $keys = array_unique(array_merge(array_keys($old), array_keys($new)));
        $diff = [];
        $labels = [
            'is_active' => 'Status Aktif',
            'apakah_aktif' => 'Status Aktif',
            'name' => 'Nama',
            'nama' => 'Nama',
            'role' => 'Peran',
            'peran' => 'Peran',
            'email' => 'Email',
            'phone' => 'Nomor Telepon',
            'password' => 'Kata Sandi',
            'status' => 'Status',
        ];

        foreach ($keys as $key) {
            $oldVal = $old[$key] ?? null;
            $newVal = $new[$key] ?? null;
            if ($oldVal === $newVal) continue;

            $diff[] = [
                'field' => $key,
                'label' => $labels[$key] ?? ucwords(str_replace('_', ' ', $key)),
                'old' => is_array($oldVal) ? json_encode($oldVal) : (string) ($oldVal ?? '—'),
                'new' => is_array($newVal) ? json_encode($newVal) : (string) ($newVal ?? '—'),
            ];
        }

        return $diff;
    }
}
