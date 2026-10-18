<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\ProductVariant;
use App\Models\User;

class ProductVariantPolicy
{
    /** Menentukan apakah pengguna dapat melihat varian produk. */
    public function view(User $user, ProductVariant $variant): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        return $user->canAccessBrand($variant->product->brand_id);
    }

    /** Menentukan apakah pengguna dapat membuat varian untuk suatu produk. */
    public function create(User $user, \App\Models\Product $product): bool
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

    /** Menentukan apakah pengguna dapat mengubah varian produk. */
    public function update(User $user, ProductVariant $variant): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->hasRole(Role::MANAJER_PEMASARAN)) {
            return $user->canAccessBrand($variant->product->brand_id);
        }

        return false;
    }

    /** Menentukan apakah pengguna dapat menghapus varian produk. */
    public function delete(User $user, ProductVariant $variant): bool
    {
        return $this->update($user, $variant);
    }
}
