<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\LeadBusiness;
use App\Models\User;

class LeadBusinessPolicy
{
    /** Menentukan apakah pengguna dapat melihat daftar perusahaan. */
    public function viewAny(User $user): bool
    {
        return $user->isActive() && $user->hasValidInternalRole();
    }

    /** Menentukan apakah pengguna dapat melihat profil perusahaan tertentu (terisolasi per brand). */
    public function view(User $user, LeadBusiness $business): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        return $user->canAccessBrand($business->brand_id);
    }

    /** Menentukan apakah pengguna dapat mendaftarkan perusahaan baru. */
    public function create(User $user): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        return $user->isSuperAdmin() || $user->hasRole(Role::STAF_RISET_DATA);
    }

    /** Menentukan apakah pengguna dapat memperbarui data perusahaan. */
    public function update(User $user, LeadBusiness $business): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->hasRole(Role::STAF_RISET_DATA)) {
            return $user->canAccessBrand($business->brand_id);
        }

        return false;
    }

    /** Menentukan apakah pengguna dapat menghapus perusahaan. */
    public function delete(User $user, LeadBusiness $business): bool
    {
        return $this->update($user, $business);
    }
}
