<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\BalasanCepat;
use App\Models\User;

class BalasanCepatPolicy
{
    /** Menentukan apakah pengguna dapat melihat daftar balasan cepat (S02, S15). */
    public function viewAny(User $user): bool
    {
        return $user->isActive() && $user->hasValidInternalRole();
    }

    /** Menentukan apakah pengguna dapat melihat template balasan cepat tertentu. */
    public function view(User $user, BalasanCepat $balasanCepat): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        return $balasanCepat->merek_id === null || $user->canAccessBrand($balasanCepat->merek_id);
    }

    /** Menentukan apakah pengguna dapat membuat balasan cepat baru. */
    public function create(User $user): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        return $user->isSuperAdmin() || $user->hasRole(Role::MANAJER_PEMASARAN) || $user->hasRole(Role::STAF_CS_SALES);
    }

    /** Menentukan apakah pengguna berhak mengelola template balasan cepat global (tanpa merek). */
    public function manageGlobal(User $user): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        return $user->isSuperAdmin() || $user->hasRole(Role::MANAJER_PEMASARAN);
    }

    /** Menentukan apakah pengguna dapat mengubah template balasan cepat. */
    public function update(User $user, BalasanCepat $balasanCepat): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        if ($user->isSuperAdmin()) {
            return true;
        }

        // Template global hanya dapat diubah oleh Super Admin atau Manajer Pemasaran
        if ($balasanCepat->merek_id === null) {
            return $this->manageGlobal($user);
        }

        // Template spesifik merek: staf harus memiliki wewenang pada merek tersebut
        if (! $user->canAccessBrand($balasanCepat->merek_id)) {
            return false;
        }

        return $user->hasRole(Role::MANAJER_PEMASARAN) || $balasanCepat->dibuat_oleh_id === $user->id;
    }

    /** Menentukan apakah pengguna dapat menghapus template balasan cepat. */
    public function delete(User $user, BalasanCepat $balasanCepat): bool
    {
        return $this->update($user, $balasanCepat);
    }
}

