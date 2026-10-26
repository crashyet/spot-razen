<?php

namespace App\Policies;

use App\Models\GlobalBlock;
use App\Models\User;

class GlobalBlockPolicy
{
    /** Hanya Super Admin aktif yang dapat melihat daftar blokir global. */
    public function viewAny(User $user): bool
    {
        return $user->isActive() && $user->isSuperAdmin();
    }

    /** Hanya Super Admin aktif yang dapat melihat detail blokir global. */
    public function view(User $user, GlobalBlock $block): bool
    {
        return $user->isActive() && $user->isSuperAdmin();
    }

    /** Hanya Super Admin aktif yang dapat menambahkan entri blokir global baru. */
    public function create(User $user): bool
    {
        return $user->isActive() && $user->isSuperAdmin();
    }

    /** Hanya Super Admin aktif yang dapat mengubah atau menghapus entri blokir global. */
    public function update(User $user, GlobalBlock $block): bool
    {
        return $user->isActive() && $user->isSuperAdmin();
    }

    /** Hanya Super Admin aktif yang dapat menghapus entri blokir global. */
    public function delete(User $user, GlobalBlock $block): bool
    {
        return $user->isActive() && $user->isSuperAdmin();
    }
}
