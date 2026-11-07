<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\MarketingTemplate;
use App\Models\Product;
use App\Models\User;

class MarketingTemplatePolicy
{
    /** Menentukan apakah pengguna dapat melihat daftar template pemasaran. */
    public function viewAny(User $user): bool
    {
        return $user->isActive() && $user->hasValidInternalRole();
    }

    /** Menentukan apakah pengguna dapat melihat detail template pemasaran tertentu. */
    public function view(User $user, MarketingTemplate $template): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        return $user->canAccessBrand($template->merek_id);
    }

    /** Menentukan apakah pengguna dapat membuat template pemasaran baru. */
    public function create(User $user): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        return $user->isSuperAdmin()
            || $user->hasRole(Role::DESAINER_KONTEN)
            || $user->hasRole(Role::MANAJER_PEMASARAN);
    }

    /** Menentukan apakah pengguna dapat memperbarui template pemasaran. */
    public function update(User $user, MarketingTemplate $template): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->hasRole(Role::DESAINER_KONTEN) || ($user->hasRole(Role::MANAJER_PEMASARAN) && $template->status === 'draft')) {
            return $user->canAccessBrand($template->merek_id);
        }

        return false;
    }

    /** Menentukan apakah pengguna dapat menghapus template pemasaran. */
    public function delete(User $user, MarketingTemplate $template): bool
    {
        return $this->update($user, $template);
    }

    /** Menentukan apakah pengguna dapat mengajukan template untuk peninjauan. */
    public function submit(User $user, MarketingTemplate $template): bool
    {
        return $this->update($user, $template);
    }

    /** Menentukan apakah pengguna berwenang meninjau atau menyetujui template (U08: Pisahkan edit vs review). */
    public function review(User $user, MarketingTemplate $template): bool
    {
        if (! $user->isActive() || ! $user->canAccessBrand($template->merek_id)) {
            return false;
        }

        if ($user->isSuperAdmin()) {
            return true;
        }

        // U08: Manajer Pemasaran berwenang meninjau, namun dilarang self-approval jika pembuat sama
        if ($user->hasRole(Role::MANAJER_PEMASARAN)) {
            return (int) $user->id !== (int) $template->dibuat_oleh_id;
        }

        return false;
    }

    /** Menentukan apakah pengguna berwenang menyetujui template pemasaran (U08). */
    public function approve(User $user, MarketingTemplate $template): bool
    {
        return $this->review($user, $template);
    }

    /** Menentukan apakah pengguna berwenang menolak template pemasaran (U08). */
    public function reject(User $user, MarketingTemplate $template): bool
    {
        return $this->review($user, $template);
    }

    /** Menentukan apakah pengguna berwenang mempublikasikan template ke landing page (R07). */
    public function publish(User $user, MarketingTemplate $template): bool
    {
        if (! $user->isActive() || ! $user->canAccessBrand($template->merek_id)) {
            return false;
        }

        return $user->isSuperAdmin() || $user->hasRole(Role::MANAJER_PEMASARAN);
    }

    /** Menentukan apakah pengguna berwenang menarik publikasi template (R07). */
    public function unpublish(User $user, MarketingTemplate $template): bool
    {
        return $this->publish($user, $template);
    }

    /** Menentukan apakah pengguna dapat memulihkan versi historis template. */
    public function restoreVersion(User $user, MarketingTemplate $template): bool
    {
        return $this->update($user, $template);
    }

    /** Menentukan apakah pengguna berwenang memberikan pengecualian kepatuhan klaim (MP-08). */
    public function grantException(User $user, MarketingTemplate $template): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        // MP-08: Dispensasi hanya boleh diberikan oleh pemilik produk yang sah dan tercatat.
        // Jika template tidak memiliki produk, atau data pemilik produk belum mencukupi, akses ditolak.
        if (! $template->produk_id) {
            return false;
        }

        $product = $template->product ?? Product::find($template->produk_id);
        if (! $product || ! $product->pemilik_id) {
            return false;
        }

        // Pengguna harus merupakan pemilik sah produk tersebut dan memiliki akses ke merek produk
        if ((int) $user->id !== (int) $product->pemilik_id) {
            return false;
        }

        return $user->canAccessBrand($template->merek_id);
    }
}
