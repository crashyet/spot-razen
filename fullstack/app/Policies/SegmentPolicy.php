<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\Segment;
use App\Models\User;

class SegmentPolicy
{
    /** Menentukan apakah pengguna dapat melihat daftar segmen. */
    public function viewAny(User $user): bool
    {
        return $user->isActive() && (
            $user->isSuperAdmin() ||
            $user->hasRole(Role::STAF_RISET_DATA) ||
            $user->hasRole(Role::MANAJER_PEMASARAN)
        );
    }

    /** Menentukan apakah pengguna dapat melihat detail segmen tertentu (terisolasi per brand). */
    public function view(User $user, Segment $segment): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        return $user->canAccessBrand($segment->brand_id);
    }

    /** Menentukan apakah pengguna dapat membuat segmen baru. */
    public function create(User $user): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        return $user->isSuperAdmin() ||
            $user->hasRole(Role::STAF_RISET_DATA) ||
            $user->hasRole(Role::MANAJER_PEMASARAN);
    }

    /** Menentukan apakah pengguna dapat mengubah konfigurasi segmen. */
    public function update(User $user, Segment $segment): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->hasRole(Role::STAF_RISET_DATA) || $user->hasRole(Role::MANAJER_PEMASARAN)) {
            return $user->canAccessBrand($segment->brand_id);
        }

        return false;
    }

    /** Menentukan apakah pengguna dapat menghapus segmen. */
    public function delete(User $user, Segment $segment): bool
    {
        return $this->update($user, $segment);
    }

    /** Menentukan apakah pengguna dapat mengekspor data anggota segmen (C15). */
    public function export(User $user, Segment $segment): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->hasRole(Role::MANAJER_PEMASARAN) || $user->hasRole(Role::STAF_RISET_DATA)) {
            return $user->canAccessBrand($segment->brand_id);
        }

        return false;
    }
}
