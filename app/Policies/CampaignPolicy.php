<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\Campaign;
use App\Models\User;

class CampaignPolicy
{
    /** Menentukan apakah pengguna dapat melihat daftar kampanye. */
    public function viewAny(User $user): bool
    {
        return $user->isActive() && $user->hasValidInternalRole();
    }

    /** Menentukan apakah pengguna dapat melihat detail kampanye tertentu (terisolasi per brand). */
    public function view(User $user, Campaign $campaign): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        return $user->canAccessBrand($campaign->brand_id);
    }

    /** Menentukan apakah pengguna dapat membuat kampanye baru. */
    public function create(User $user): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        return $user->isSuperAdmin() || $user->hasRole(Role::MANAJER_PEMASARAN);
    }

    /** Menentukan apakah pengguna dapat mengubah kampanye. */
    public function update(User $user, Campaign $campaign): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->hasRole(Role::MANAJER_PEMASARAN)) {
            return $user->canAccessBrand($campaign->brand_id);
        }

        return false;
    }

    /** Menentukan apakah pengguna dapat menghapus kampanye. */
    public function delete(User $user, Campaign $campaign): bool
    {
        return $this->update($user, $campaign);
    }
}
