<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\SolutionProposal;
use App\Models\User;

class SolutionProposalPolicy
{
    /** Otorisasi melihat daftar proposal penawaran. */
    public function viewAny(User $user): bool
    {
        return $user->isActive() && $user->hasRole([
            Role::SUPER_ADMIN,
            Role::MANAJER_PEMASARAN,
            Role::STAF_CS_SALES,
            Role::STAF_RISET_DATA,
        ]);
    }

    /** Otorisasi melihat detail dokumen proposal. */
    public function view(User $user, SolutionProposal $proposal): bool
    {
        if (!$user->isActive() || !$user->canAccessBrand($proposal->brand_id)) {
            return false;
        }

        return $user->hasRole([
            Role::SUPER_ADMIN,
            Role::MANAJER_PEMASARAN,
            Role::STAF_CS_SALES,
            Role::STAF_RISET_DATA,
        ]);
    }

    /** Otorisasi membuat draf proposal baru. */
    public function create(User $user): bool
    {
        return $user->isActive() && $user->hasRole([
            Role::SUPER_ADMIN,
            Role::MANAJER_PEMASARAN,
            Role::STAF_CS_SALES,
        ]);
    }

    /** Otorisasi memperbarui draf proposal. */
    public function update(User $user, SolutionProposal $proposal): bool
    {
        if (!$user->isActive() || !$user->canAccessBrand($proposal->brand_id)) {
            return false;
        }

        // Proposal yang telah dikunci atau disetujui dilarang diedit langsung tanpa alur revisi
        if ($proposal->is_locked || in_array($proposal->status, ['approved', 'presented', 'accepted'])) {
            return false;
        }

        if ($user->isSuperAdmin() || $user->hasRole(Role::MANAJER_PEMASARAN)) {
            return true;
        }

        return $user->hasRole(Role::STAF_CS_SALES) && (
            $proposal->author_user_id === $user->id ||
            $proposal->assigned_user_id === $user->id
        );
    }

    /** Otorisasi mengajukan proposal untuk ditinjau manajer. */
    public function submit(User $user, SolutionProposal $proposal): bool
    {
        if (!$this->update($user, $proposal)) {
            return false;
        }

        return in_array($proposal->status, ['draft', 'revised', 'rejected']);
    }

    /** Otorisasi meninjau dan memberikan keputusan ulasan proposal (approve / revisi / reject). */
    public function review(User $user, SolutionProposal $proposal): bool
    {
        if (!$user->isActive() || !$user->canAccessBrand($proposal->brand_id)) {
            return false;
        }

        if ($proposal->status !== 'submitted') {
            return false;
        }

        return $user->isSuperAdmin() || $user->hasRole(Role::MANAJER_PEMASARAN);
    }

    /** Otorisasi mencatat proposal telah dipresentasikan kepada prospek. */
    public function present(User $user, SolutionProposal $proposal): bool
    {
        if (!$user->isActive() || !$user->canAccessBrand($proposal->brand_id)) {
            return false;
        }

        if ($proposal->status !== 'approved') {
            return false;
        }

        return $user->hasRole([
            Role::SUPER_ADMIN,
            Role::MANAJER_PEMASARAN,
            Role::STAF_CS_SALES,
        ]);
    }

    /** Otorisasi mencatat hasil penawaran (deal won / lost). */
    public function markResult(User $user, SolutionProposal $proposal): bool
    {
        if (!$user->isActive() || !$user->canAccessBrand($proposal->brand_id)) {
            return false;
        }

        if (!in_array($proposal->status, ['presented', 'approved'])) {
            return false;
        }

        return $user->hasRole([
            Role::SUPER_ADMIN,
            Role::MANAJER_PEMASARAN,
            Role::STAF_CS_SALES,
        ]);
    }
}
