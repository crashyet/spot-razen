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

        return $user->isSuperAdmin() || $user->hasRole(Role::DESAINER_KONTEN);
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

        if ($user->hasRole(Role::DESAINER_KONTEN)) {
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
