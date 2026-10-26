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

    /** Atribut yang dijaga dari mass assignment. * @var array<int, string>*/
    protected $guarded = ['id'];

    /** Konversi tipe data atribut. * @return array<string, string>*/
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

    /** Relasi polimorfik ke objek yang menjadi sasaran tindakan. */
    public function auditable(): MorphTo
    {
        return $this->morphTo('auditable', 'tipe_entitas', 'id_entitas');
    }

    /**
     * Mencatat entri audit log baru secara aman dengan penyaringan data sensitif.
     *
     * @param  array<string, mixed>|null  $oldValues
     * @param  array<string, mixed>|null  $newValues
     */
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

    /** Accessor dan Mutator kompatibilitas. */
    public function getActionAttribute(): ?string { return $this->attributes['tindakan'] ?? null; }
    public function setActionAttribute($value): void { $this->attributes['tindakan'] = $value; }
    public function getUserNameAttribute(): ?string { return $this->attributes['nama_pengguna'] ?? null; }
    public function setUserNameAttribute($value): void { $this->attributes['nama_pengguna'] = $value; }
    public function getUserRoleAttribute(): ?string { return $this->attributes['peran_pengguna'] ?? null; }
    public function setUserRoleAttribute($value): void { $this->attributes['peran_pengguna'] = $value; }
    public function getAuditableTypeAttribute(): ?string { return $this->attributes['tipe_entitas'] ?? null; }
    public function setAuditableTypeAttribute($value): void { $this->attributes['tipe_entitas'] = $value; }
    public function getAuditableIdAttribute(): ?int { return $this->attributes['id_entitas'] ?? null; }
    public function setAuditableIdAttribute($value): void { $this->attributes['id_entitas'] = $value; }
    public function getDescriptionAttribute(): ?string { return $this->attributes['deskripsi'] ?? null; }
    public function setDescriptionAttribute($value): void { $this->attributes['deskripsi'] = $value; }
    public function getOldValuesAttribute(): ?array { return $this->nilai_lama; }
    public function getNewValuesAttribute(): ?array { return $this->nilai_baru; }
    public function getIpAddressAttribute(): ?string { return $this->attributes['alamat_ip'] ?? null; }
    public function getUserAgentAttribute(): ?string { return $this->attributes['peramban'] ?? null; }

    /**
     * Menyaring atribut rahasia agar tidak pernah tersimpan di audit log.
     *
     * @param  array<string, mixed>|null  $values
     * @return array<string, mixed>|null
     */
    protected static function sanitizeValues(?array $values): ?array
    {
        if ($values === null) {
            return null;
        }

        $sensitiveKeys = ['password', 'password_confirmation', 'remember_token', 'token', '_token'];

        foreach ($sensitiveKeys as $key) {
            unset($values[$key]);
        }

        return $values;
    }

    /** Mendapatkan label aktivitas yang mudah dipahami dalam Bahasa Indonesia. */
    public function actionLabel(): string
    {
        $tindakan = $this->tindakan ?? $this->action ?? '';

        return match ($tindakan) {
            'create_brand' => 'Brand Dibuat',
            'update_brand' => 'Brand Diperbarui',
            'toggle_brand_status' => 'Status Brand Diubah',
            'create_user' => 'Pengguna Dibuat',
            'update_user' => 'Pengguna Diperbarui',
            'toggle_user_status' => 'Status Pengguna Diubah',
            'provision_super_admin' => 'Akun Super Admin Dibuat',
            'create_product_type' => 'Tipe Produk Ditambahkan',
            'update_product_type' => 'Tipe Produk Diperbarui',
            'toggle_product_type_status' => 'Status Tipe Produk Diubah',
            'create_product' => 'Produk Dibuat',
            'update_product' => 'Produk Diperbarui',
            'transition_product_status' => 'Status Produk Diubah',
            'create_variant' => 'Varian Produk Ditambahkan',
            'update_variant' => 'Varian Produk Diperbarui',
            'delete_variant' => 'Varian Produk Dihapus',
            'create_campaign' => 'Kampanye Dibuat',
            'update_campaign' => 'Kampanye Diperbarui',
            'transition_campaign_status' => 'Status Kampanye Diubah',
            'create_lead_business' => 'Perusahaan Prospek Dibuat',
            'update_lead_business' => 'Perusahaan Prospek Diperbarui',
            'create_lead' => 'Prospek Dibuat',
            'update_lead' => 'Prospek Diperbarui',
            'delete_lead' => 'Prospek Dihapus',
            'record_lead_consent' => 'Persetujuan Kontak Dicatat',
            'merge_lead_duplicate' => 'Penggabungan Duplikat Prospek',
            'unmerge_lead_duplicate' => 'Pembatalan Penggabungan Duplikat',
            'create_segment' => 'Segmen Prospek Dibuat',
            'update_segment' => 'Segmen Prospek Diperbarui',
            'create_global_block' => 'Daftar Blokir Ditambahkan',
            'delete_global_block' => 'Daftar Blokir Dihapus',
            'login' => 'Masuk Sistem',
            'logout' => 'Keluar Sistem',
            default => ucwords(str_replace(['_', '-'], ' ', (string) $tindakan)),
        };
    }

    /** Mendapatkan label objek atau modul entitas yang diaudit. */
    public function objectLabel(): string
    {
        $tipe = $this->tipe_entitas ?? $this->auditable_type ?? null;
        if ($tipe) {
            $class = class_basename($tipe);
            return match ($class) {
                'Brand' => 'Brand',
                'User' => 'Pengguna',
                'ProductType' => 'Tipe Produk',
                'Product' => 'Produk',
                'ProductVariant' => 'Varian Produk',
                'Campaign' => 'Kampanye',
                'LeadBusiness' => 'Perusahaan Prospek',
                'Lead' => 'Prospek',
                'LeadConsent' => 'Persetujuan Kontak',
                'LeadDuplicate' => 'Duplikat Prospek',
                'Segment' => 'Segmen Prospek',
                'GlobalBlock' => 'Daftar Blokir Global',
                default => $class,
            };
        }

        $tindakan = $this->tindakan ?? $this->action ?? '';
        return match (true) {
            str_contains($tindakan, 'brand') => 'Brand',
            str_contains($tindakan, 'user') => 'Pengguna',
            str_contains($tindakan, 'product_type') => 'Tipe Produk',
            str_contains($tindakan, 'variant') => 'Varian Produk',
            str_contains($tindakan, 'product') => 'Produk',
            str_contains($tindakan, 'campaign') => 'Kampanye',
            str_contains($tindakan, 'lead_business') => 'Perusahaan Prospek',
            str_contains($tindakan, 'lead') => 'Prospek',
            str_contains($tindakan, 'segment') => 'Segmen Prospek',
            str_contains($tindakan, 'block') => 'Daftar Blokir Global',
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

        $fieldLabels = [
            'name' => 'Nama',
            'company_name' => 'Nama Perusahaan',
            'slug' => 'Slug',
            'primary_color' => 'Warna Utama',
            'whatsapp_number' => 'Nomor WhatsApp',
            'sender_email' => 'Email Pengirim',
            'email' => 'Email',
            'domain' => 'Domain Web',
            'role' => 'Role Pengguna',
            'is_active' => 'Status Aktif',
            'status' => 'Status',
            'description' => 'Deskripsi',
            'price' => 'Harga',
            'sku' => 'SKU',
            'quota' => 'Kuota',
            'channel' => 'Saluran Pemasaran',
            'start_date' => 'Tanggal Mulai',
            'end_date' => 'Tanggal Selesai',
            'budget' => 'Anggaran',
            'target_metric' => 'Target Capaian',
            'objective' => 'Tujuan',
            'terms_conditions' => 'Syarat & Ketentuan',
            'target_market' => 'Target Pasar',
            'service_area' => 'Wilayah Layanan',
        ];

        foreach ($keys as $key) {
            $oldVal = $old[$key] ?? null;
            $newVal = $new[$key] ?? null;

            if ($oldVal === $newVal) {
                continue;
            }

            $diff[] = [
                'field' => $key,
                'label' => $fieldLabels[$key] ?? ucwords(str_replace('_', ' ', $key)),
                'old' => $this->formatDiffValue($key, $oldVal),
                'new' => $this->formatDiffValue($key, $newVal),
            ];
        }

        return $diff;
    }

    /** Mengonversi nilai mentah diff menjadi teks yang ramah pengguna. */
    protected function formatDiffValue(string $key, mixed $val): string
    {
        if ($val === null) {
            return '—';
        }

        if (is_bool($val) || $key === 'is_active') {
            return $val ? 'Aktif' : 'Nonaktif';
        }

        if ($key === 'status') {
            return match ($val) {
                'draft' => 'Draf',
                'active' => 'Aktif',
                'paused' => 'Dijeda',
                'running' => 'Berjalan',
                'archived' => 'Diarsipkan',
                'completed' => 'Selesai',
                default => (string) $val,
            };
        }

        if ($key === 'role') {
            return \App\Enums\Role::tryFrom((string) $val)?->label() ?? (string) $val;
        }

        if ($key === 'channel') {
            return match ($val) {
                'outbound' => 'Jemput Bola (Outbound)',
                'ads' => 'Iklan Berbayar (Ads)',
                default => (string) $val,
            };
        }

        if (is_array($val)) {
            return count($val) > 0 ? count($val) . ' item terkonfigurasi' : '—';
        }

        return (string) $val;
    }
}
