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

    /**
     * Validasi nomor telepon seluler Indonesia (format E.164: 628xxxxxxxxxx, panjang 10-15 digit).
     */
    public static function validateIndonesianPhone(?string $phone): bool
    {
        $normalized = self::normalizePhone($phone);
        if (empty($normalized)) {
            return false;
        }

        // Nomor seluler Indonesia harus diawali 628 dan panjang antara 10 sampai 15 digit
        return (bool) preg_match('/^628[1-9][0-9]{7,11}$/', $normalized);
    }

    /** Normalisasi alamat email menjadi lowercase dan bersih dari spasi. */
    public static function normalizeEmail(?string $email): ?string
    {
        if (empty($email)) {
            return null;
        }

        return strtolower(trim($email));
    }

    /**
     * Validasi format alamat email sesuai standar RFC 5322.
     */
    public static function validateEmailFormat(?string $email): bool
    {
        $normalized = self::normalizeEmail($email);
        if (empty($normalized)) {
            return false;
        }

        return (bool) filter_var($normalized, FILTER_VALIDATE_EMAIL);
    }

    /**
     * Validasi keberadaan domain dan MX record DNS untuk alamat email (SG-02).
     */
    public static function validateEmailMx(?string $email, bool $checkDns = true): bool
    {
        if (!self::validateEmailFormat($email)) {
            return false;
        }

        $parts = explode('@', self::normalizeEmail($email));
        $domain = $parts[1] ?? '';

        if (empty($domain)) {
            return false;
        }

        if (!$checkDns) {
            return true;
        }

        // Cek apakah fungsi checkdnsrr tersedia di lingkungan PHP ini
        if (function_exists('checkdnsrr')) {
            // Prioritaskan MX record, fallback ke A/AAAA record
            return checkdnsrr($domain, 'MX') || checkdnsrr($domain, 'A') || checkdnsrr($domain, 'AAAA');
        }

        return true;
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
