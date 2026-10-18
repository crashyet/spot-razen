<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\ProspectResearch;
use App\Models\User;

class ProspectResearchPolicy
{
    /** Otorisasi melihat daftar riset prospek. */
    public function viewAny(User $user): bool
    {
        return $user->isActive() && $user->hasRole([
            Role::SUPER_ADMIN,
            Role::MANAJER_PEMASARAN,
            Role::STAF_RISET_DATA,
        ]);
    }

    /** Otorisasi melihat detail dokumen riset. */
    public function view(User $user, ProspectResearch $research): bool
    {
        if (!$user->isActive() || !$user->canAccessBrand($research->brand_id)) {
            return false;
        }

        return $user->hasRole([
            Role::SUPER_ADMIN,
            Role::MANAJER_PEMASARAN,
            Role::STAF_RISET_DATA,
            Role::STAF_CS_SALES,
        ]);
    }

    /** Otorisasi membuat dokumen riset prospek baru. */
    public function create(User $user): bool
    {
        return $user->isActive() && $user->hasRole([
            Role::SUPER_ADMIN,
            Role::STAF_RISET_DATA,
        ]);
    }

    /** Otorisasi memperbarui draf dokumen riset. */
    public function update(User $user, ProspectResearch $research): bool
    {
        if (!$user->isActive() || !$user->canAccessBrand($research->brand_id)) {
            return false;
        }

        // Riset yang telah disetujui atau terkunci tidak dapat diedit
        if ($research->is_locked || in_array($research->status, ['approved', 'archived'])) {
            return false;
        }

        if ($user->isSuperAdmin()) {
            return true;
        }

        // Staf riset hanya dapat mengubah draf atau riset yang diminta revisi miliknya
        return $user->hasRole(Role::STAF_RISET_DATA) &&
            ($research->analyst_user_id === $user->id || $research->status === 'draft' || $research->status === 'rejected');
    }

    /** Otorisasi mengajukan dokumen riset untuk ditinjau manajer. */
    public function submit(User $user, ProspectResearch $research): bool
    {
        if (!$this->update($user, $research)) {
            return false;
        }

        return in_array($research->status, ['draft', 'rejected']);
    }

    /** Otorisasi meninjau dan memberikan keputusan ulasan (approve / request revision / reject). */
    public function review(User $user, ProspectResearch $research): bool
    {
        if (!$user->isActive() || !$user->canAccessBrand($research->brand_id)) {
            return false;
        }

        return $user->hasRole([
            Role::SUPER_ADMIN,
            Role::MANAJER_PEMASARAN,
        ]) && $research->status === 'submitted';
    }

    /** Otorisasi menghapus dokumen riset. */
    public function delete(User $user, ProspectResearch $research): bool
    {
        if (!$user->isActive() || !$user->canAccessBrand($research->brand_id)) {
            return false;
        }

        // Dokumen yang telah disetujui, terkunci, atau memiliki riwayat ulasan tidak boleh dihapus
        if ($research->is_locked || $research->status === 'approved' || $research->reviews()->exists()) {
            return false;
        }

        return $user->isSuperAdmin() || ($user->hasRole(Role::STAF_RISET_DATA) && $research->status === 'draft');
    }
}
