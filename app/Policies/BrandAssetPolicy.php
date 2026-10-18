<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\BrandAsset;
use App\Models\User;

class BrandAssetPolicy
{
    /** Menentukan apakah pengguna dapat melihat daftar aset merek. */
    public function viewAny(User $user): bool
    {
        return $user->isActive() && $user->hasValidInternalRole();
    }

    /** Menentukan apakah pengguna dapat melihat detail aset merek tertentu. */
    public function view(User $user, BrandAsset $asset): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        return $user->canAccessBrand($asset->merek_id);
    }

    /** Menentukan apakah pengguna dapat mengunggah atau membuat aset merek baru. */
    public function create(User $user): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        return $user->isSuperAdmin() || $user->hasRole(Role::DESAINER_KONTEN);
    }

    /** Menentukan apakah pengguna dapat memperbarui metadata aset merek. */
    public function update(User $user, BrandAsset $asset): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->hasRole(Role::DESAINER_KONTEN)) {
            return $user->canAccessBrand($asset->merek_id);
        }

        return false;
    }

    /** Menentukan apakah pengguna dapat menghapus atau mengarsipkan aset merek. */
    public function delete(User $user, BrandAsset $asset): bool
    {
        return $this->update($user, $asset);
    }
}
