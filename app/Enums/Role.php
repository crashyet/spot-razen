<?php

namespace App\Enums;

enum Role: string
{
    case SUPER_ADMIN = 'super_admin';
    case MANAJER_PEMASARAN = 'manajer_pemasaran';
    case STAF_RISET_DATA = 'staf_riset_data';
    case STAF_CS_SALES = 'staf_cs_sales';
    case DESAINER_KONTEN = 'desainer_konten';

    /** Mendapatkan label human-readable untuk role. */
    public function label(): string
    {
        return match ($this) {
            self::SUPER_ADMIN => 'Super Admin',
            self::MANAJER_PEMASARAN => 'Manajer Pemasaran',
            self::STAF_RISET_DATA => 'Staf Riset dan Data',
            self::STAF_CS_SALES => 'Staf CS / Sales',
            self::DESAINER_KONTEN => 'Desainer / Konten',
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
