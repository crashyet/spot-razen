<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\ProspectInteraction;
use App\Models\User;

class ProspectInteractionPolicy
{
    /** Otorisasi melihat daftar log interaksi. */
    public function viewAny(User $user): bool
    {
        return $user->isActive() && $user->hasRole([
            Role::SUPER_ADMIN,
            Role::MANAJER_PEMASARAN,
            Role::STAF_CS_SALES,
            Role::STAF_RISET_DATA,
        ]);
    }

    /** Otorisasi melihat detail log interaksi. */
    public function view(User $user, ProspectInteraction $interaction): bool
    {
        if (!$user->isActive() || !$user->canAccessBrand($interaction->brand_id)) {
            return false;
        }

        return $user->hasRole([
            Role::SUPER_ADMIN,
            Role::MANAJER_PEMASARAN,
            Role::STAF_CS_SALES,
            Role::STAF_RISET_DATA,
        ]);
    }

    /** Otorisasi mencatat komunikasi interaksi baru. */
    public function create(User $user): bool
    {
        return $user->isActive() && $user->hasRole([
            Role::SUPER_ADMIN,
            Role::MANAJER_PEMASARAN,
            Role::STAF_CS_SALES,
        ]);
    }

    /** Otorisasi memperbarui catatan interaksi atau status tindak lanjut. */
    public function update(User $user, ProspectInteraction $interaction): bool
    {
        if (!$user->isActive() || !$user->canAccessBrand($interaction->brand_id)) {
            return false;
        }

        if ($user->isSuperAdmin() || $user->hasRole(Role::MANAJER_PEMASARAN)) {
            return true;
        }

        return $user->hasRole(Role::STAF_CS_SALES) && $interaction->user_id === $user->id;
    }
}
