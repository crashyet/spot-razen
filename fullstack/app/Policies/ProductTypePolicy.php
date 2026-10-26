<?php

namespace App\Policies;

use App\Models\ProductType;
use App\Models\User;

class ProductTypePolicy
{
    /** Pengguna internal aktif dapat melihat daftar tipe produk untuk keperluan formulir. */
    public function viewAny(User $user): bool
    {
        return $user->isActive() && $user->hasValidInternalRole();
    }

    /** Pengguna internal aktif dapat melihat detail tipe produk. */
    public function view(User $user, ProductType $productType): bool
    {
        return $user->isActive() && $user->hasValidInternalRole();
    }

    /** Otorisasi pembuatan tipe produk baru khusus Super Admin. */
    public function create(User $user): bool
    {
        return $user->isSuperAdmin() && $user->isActive();
    }

    /** Hanya Super Admin yang dapat mengubah tipe produk dan field dinamisnya. */
    public function update(User $user, ProductType $productType): bool
    {
        return $user->isSuperAdmin() && $user->isActive();
    }

    /** Hanya Super Admin yang dapat menghapus tipe produk. */
    public function delete(User $user, ProductType $productType): bool
    {
        return $user->isSuperAdmin() && $user->isActive();
    }
}
