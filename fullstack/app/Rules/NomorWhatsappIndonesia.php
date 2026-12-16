<?php

namespace App\Rules;

use App\Support\ContactNormalizer;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/** Validasi nomor seluler Indonesia yang layak dipakai WhatsApp (SG-02, LP-03). */
class NomorWhatsappIndonesia implements ValidationRule
{
    /** Menolak nomor yang tidak berpola 08xx/628xx dengan panjang wajar. */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || ! ContactNormalizer::validateIndonesianPhone($value)) {
            $fail('Nomor WhatsApp tidak valid. Gunakan format 08xx atau 628xx (10–15 digit).');
        }
    }
}
