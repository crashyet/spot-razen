<?php

namespace App\Policies;

use App\Models\Brand;
use App\Models\User;

class BrandPolicy
{
    /** Menentukan apakah pengguna dapat melihat daftar brand. */
    public function viewAny(User $user): bool
    {
        return $user->isActive() && $user->hasValidInternalRole();
    }

    /** Menentukan izin melihat detail data brand tertentu. */
    public function view(User $user, Brand $brand): bool
    {
        return $user->canAccessBrand($brand);
    }

    /** Menentukan apakah pengguna dapat membuat brand baru (khusus Super Admin). */
    public function create(User $user): bool
    {
        return $user->isSuperAdmin() && $user->isActive();
    }

    /** Menentukan apakah pengguna dapat mengubah data brand (khusus Super Admin). */
    public function update(User $user, Brand $brand): bool
    {
        return $user->isSuperAdmin() && $user->isActive();
    }

    /** Menentukan apakah pengguna dapat menghapus atau menonaktifkan brand (khusus Super Admin). */
    public function delete(User $user, Brand $brand): bool
    {
        return $user->isSuperAdmin() && $user->isActive();
    }

    /** Menentukan apakah pengguna dapat mengelola hak akses anggota brand (khusus Super Admin). */
    public function manageAccess(User $user, Brand $brand): bool
    {
        return $user->isSuperAdmin() && $user->isActive();
    }
}
