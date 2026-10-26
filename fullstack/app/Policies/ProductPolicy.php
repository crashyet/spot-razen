<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    /** Menentukan apakah pengguna dapat melihat daftar produk. */
    public function viewAny(User $user): bool
    {
        return $user->isActive() && $user->hasValidInternalRole();
    }

    /** Menentukan apakah pengguna dapat melihat detail produk tertentu (terisolasi per brand). */
    public function view(User $user, Product $product): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        return $user->canAccessBrand($product->brand_id);
    }

    /** Menentukan apakah pengguna dapat membuat produk baru. */
    public function create(User $user): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        return $user->isSuperAdmin() || $user->hasRole(Role::MANAJER_PEMASARAN);
    }

    /** Menentukan apakah pengguna dapat mengubah produk. */
    public function update(User $user, Product $product): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->hasRole(Role::MANAJER_PEMASARAN)) {
            return $user->canAccessBrand($product->brand_id);
        }

        return false;
    }

    /** Menentukan apakah pengguna dapat menghapus atau mengarsipkan produk. */
    public function delete(User $user, Product $product): bool
    {
        return $this->update($user, $product);
    }

    /** Menentukan apakah pengguna dapat mengelola tahapan pipeline produk (CS-04). */
    public function manageStages(User $user, Product $product): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->hasRole(Role::MANAJER_PEMASARAN)) {
            return $user->canAccessBrand($product->merek_id ?? $product->brand_id);
        }

        return false;
    }
}
