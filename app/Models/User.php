<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /** @var array<string, mixed> */
    protected $attributes = [
        'is_active' => true,
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /** Relasi many-to-many ke model Brand melalui tabel pivot merek_pengguna. */
    public function brands(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Brand::class, 'merek_pengguna', 'user_id', 'merek_id')->withTimestamps();
    }

    /** Memeriksa apakah pengguna berstatus aktif. */
    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }

    /** Memeriksa apakah pengguna memiliki role Super Admin. */
    public function isSuperAdmin(): bool
    {
        return $this->hasRole(\App\Enums\Role::SUPER_ADMIN);
    }

    /** Memeriksa apakah pengguna merupakan Super Admin aktif terakhir pada sistem. */
    public function isLastActiveSuperAdmin(): bool
    {
        if (! $this->isSuperAdmin() || ! $this->isActive()) {
            return false;
        }

        return static::where('role', \App\Enums\Role::SUPER_ADMIN->value)
            ->where('is_active', true)
            ->count() <= 1;
    }

    /** Memeriksa izin akses pengguna ke brand tertentu. */
    public function canAccessBrand(\App\Models\Brand|int|string $brand): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        if (! $this->isActive()) {
            return false;
        }

        $query = $this->brands()->where('merek.apakah_aktif', true);

        if ($brand instanceof Brand) {
            return $query->where('merek.id', $brand->id)->exists();
        }

        if (is_numeric($brand)) {
            return $query->where('merek.id', (int) $brand)->exists();
        }

        return $query->where('merek.slug', (string) $brand)->exists();
    }

    /** @return \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Eloquent\Relations\BelongsToMany */
    public function accessibleBrands()
    {
        if ($this->isSuperAdmin()) {
            return Brand::query();
        }

        return $this->brands()->where('merek.apakah_aktif', true);
    }

    /** Memeriksa kecocokan role pengguna. */
    public function hasRole(string|array|\App\Enums\Role $roles): bool
    {
        if (empty($this->role)) {
            return false;
        }

        if ($roles instanceof \App\Enums\Role) {
            return $this->role === $roles->value;
        }

        if (is_string($roles)) {
            return $this->role === $roles;
        }

        $roleValues = array_map(
            fn ($role) => $role instanceof \App\Enums\Role ? $role->value : (string) $role,
            (array) $roles
        );

        return in_array($this->role, $roleValues, true);
    }

    /** Alias untuk hasRole yang mendukung multi-role. */
    public function hasAnyRole(string|array|\App\Enums\Role $roles): bool
    {
        return $this->hasRole($roles);
    }

    /** Memeriksa apakah pengguna memiliki salah satu dari lima role internal yang valid. */
    public function hasValidInternalRole(): bool
    {
        return \App\Enums\Role::isValid($this->role);
    }

    /** Mengembalikan instance enum Role jika role valid. */
    public function roleEnum(): ?\App\Enums\Role
    {
        return \App\Enums\Role::tryFrom((string) $this->role);
    }

    /** Relasi ke prospek yang ditugaskan ke pengguna ini (CS-03). */
    public function assignedLeads(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Lead::class, 'ditugaskan_ke_id');
    }
}
