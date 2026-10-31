<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\Lead;
use App\Models\User;

class LeadPolicy
{
    /** Menentukan apakah pengguna dapat melihat daftar lead. */
    public function viewAny(User $user): bool
    {
        return $user->isActive() && $user->hasValidInternalRole();
    }

    /** Menentukan apakah pengguna dapat melihat detail lead tertentu (terisolasi per brand). */
    public function view(User $user, Lead $lead): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        return $user->canAccessBrand($lead->brand_id);
    }

    /** Menentukan apakah pengguna dapat membuat atau mengimpor lead baru. */
    public function create(User $user): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        return $user->isSuperAdmin() || $user->hasRole(Role::STAF_RISET_DATA);
    }

    /** Menentukan apakah pengguna dapat mengubah data lead. */
    public function update(User $user, Lead $lead): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->hasRole(Role::STAF_RISET_DATA) || $user->hasRole(Role::STAF_CS_SALES)) {
            return $user->canAccessBrand($lead->brand_id);
        }

        return false;
    }

    /** Menentukan apakah pengguna dapat menghapus lead. */
    public function delete(User $user, Lead $lead): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->hasRole(Role::STAF_RISET_DATA)) {
            return $user->canAccessBrand($lead->brand_id);
        }

        return false;
    }

    /** Menentukan apakah pengguna berhak menugaskan prospek (S01, S15). */
    public function assign(User $user, Lead $lead): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->hasRole(Role::MANAJER_PEMASARAN) || $user->hasRole(Role::STAF_CS_SALES)) {
            return $user->canAccessBrand($lead->merek_id);
        }

        return false;
    }

    /** Menentukan apakah pengguna berhak mengekspor data prospek (C15, S15). */
    public function export(User $user): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        return $user->isSuperAdmin() || $user->hasRole(Role::STAF_RISET_DATA);
    }
}
