<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\Product;
use App\Models\ProductPipelineItem;
use App\Models\User;

class PipelinePolicy
{
    /** Menentukan apakah pengguna berwenang melihat papan kanban pipeline produk. */
    public function view(User $user, Product $product): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        if (! in_array($user->role, [Role::MANAJER_PEMASARAN->value, Role::STAF_CS_SALES->value, Role::SUPER_ADMIN->value], true)) {
            return false;
        }

        return $user->canAccessBrand($product->merek_id);
    }

    /** Menentukan apakah pengguna berwenang mengelola tahapan pipeline produk. */
    public function manageStages(User $user, Product $product): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        if (! in_array($user->role, [Role::MANAJER_PEMASARAN->value, Role::SUPER_ADMIN->value], true)) {
            return false;
        }

        return $user->canAccessBrand($product->merek_id);
    }

    /** Menentukan apakah pengguna berwenang memindahkan prospek pada pipeline produk. */
    public function moveItem(User $user, ProductPipelineItem $item): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        if (! in_array($user->role, [Role::MANAJER_PEMASARAN->value, Role::STAF_CS_SALES->value, Role::SUPER_ADMIN->value], true)) {
            return false;
        }

        return $user->canAccessBrand($item->product->merek_id);
    }
}
