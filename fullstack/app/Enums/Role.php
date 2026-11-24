<?php

namespace App\Enums;

enum Role: string
{
    case SUPER_ADMIN = 'super_admin';
    case MANAJER_PEMASARAN = 'manajer_pemasaran';
    case STAF_RISET_DATA = 'staf_riset_data';
    case STAF_CS_SALES = 'staf_cs_sales';
    case DESAINER_KONTEN = 'desainer_konten';

    /** Mendapatkan label human-readable untuk role (dwibahasa ID/EN). */
    public function label(): string
    {
        return match ($this) {
            self::SUPER_ADMIN => __('dashboard.role.super_admin'),
            self::MANAJER_PEMASARAN => __('dashboard.role.manajer_pemasaran'),
            self::STAF_RISET_DATA => __('dashboard.role.staf_riset_data'),
            self::STAF_CS_SALES => __('dashboard.role.staf_cs_sales'),
            self::DESAINER_KONTEN => __('dashboard.role.desainer_konten'),
        };
    }

    /**
     * Mendapatkan semua nilai string identifier role yang valid.
     *
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /** Memeriksa apakah suatu nilai string role terdaftar. */
    public static function isValid(?string $value): bool
    {
        if ($value === null) {
            return false;
        }

        return self::tryFrom($value) !== null;
    }
}
