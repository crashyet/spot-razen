<?php

namespace App\Support;

class ContactNormalizer
{
    /** Normalisasi nomor telepon ke format standar Indonesia (diawali 62). */
    public static function normalizePhone(?string $phone): ?string
    {
        if (empty($phone)) {
            return null;
        }

        // Hapus karakter non-digit selain tanda plus di awal
        $clean = preg_replace('/[^\d+]/', '', trim($phone));
        if (str_starts_with($clean, '+')) {
            $clean = substr($clean, 1);
        }

        if (str_starts_with($clean, '0')) {
            $clean = '62' . substr($clean, 1);
        }

        return $clean !== '' ? $clean : null;
    }

    /** Normalisasi alamat email menjadi lowercase dan bersih dari spasi. */
    public static function normalizeEmail(?string $email): ?string
    {
        if (empty($email)) {
            return null;
        }

        return strtolower(trim($email));
    }

    /** Normalisasi nama domain menjadi lowercase tanpa skema protokol atau subdomain www. */
    public static function normalizeDomain(?string $domain): ?string
    {
        if (empty($domain)) {
            return null;
        }

        $clean = strtolower(trim($domain));
        $clean = preg_replace('#^https?://#', '', $clean);
        $clean = preg_replace('#^www\.#', '', $clean);
        $clean = explode('/', $clean)[0];

        return $clean !== '' ? $clean : null;
    }
}
