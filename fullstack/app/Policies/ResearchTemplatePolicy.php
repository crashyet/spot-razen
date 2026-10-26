<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\ResearchTemplate;
use App\Models\User;

class ResearchTemplatePolicy
{
    /** Otorisasi melihat daftar template riset. */
    public function viewAny(User $user): bool
    {
        return $user->isActive() && $user->hasRole([
            Role::SUPER_ADMIN,
            Role::MANAJER_PEMASARAN,
            Role::STAF_RISET_DATA,
        ]);
    }

    /** Otorisasi melihat detail template. */
    public function view(User $user, ResearchTemplate $template): bool
    {
        if (!$user->isActive()) {
            return false;
        }

        if ($user->isSuperAdmin()) {
            return true;
        }

        // Template brand hanya dapat dilihat oleh user yang memiliki akses ke brand tersebut
        if ($template->scope_type === 'brand' && $template->brand_id) {
            return $user->canAccessBrand($template->brand_id);
        }

        return true;
    }

    /** Otorisasi membuat template riset baru. */
    public function create(User $user): bool
    {
        return $user->isActive() && $user->isSuperAdmin();
    }

    /** Otorisasi memperbarui template riset. */
    public function update(User $user, ResearchTemplate $template): bool
    {
        return $user->isActive() && $user->isSuperAdmin();
    }

    /** Otorisasi menghapus template riset. */
    public function delete(User $user, ResearchTemplate $template): bool
    {
        if (!$user->isActive() || !$user->isSuperAdmin()) {
            return false;
        }

        // Template yang sudah digunakan oleh riset tidak boleh dihapus
        return !$template->prospectResearches()->exists();
    }
}
