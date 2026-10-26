<?php

namespace App\Http\Requests\SuperAdmin;

use App\Support\ContactNormalizer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreGlobalBlockRequest extends FormRequest
{
    /** Hanya Super Admin yang berwenang menambahkan entri blokir global. */
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isActive() && $this->user()->isSuperAdmin();
    }

    /** Aturan validasi penambahan pemblokiran global. */
    public function rules(): array
    {
        return [
            'type' => ['required', 'in:whatsapp,email,domain'],
            'identifier' => ['required', 'string', 'max:255'],
            'reason' => ['nullable', 'string'],
            'source' => ['nullable', 'string', 'max:100'],
        ];
    }

    /** Menyiapkan data sebelum validasi (normalisasi identifier). */
    protected function prepareForValidation(): void
    {
        $type = $this->input('type');
        $raw = $this->input('identifier');

        $normalized = match ($type) {
            'whatsapp' => ContactNormalizer::normalizePhone($raw),
            'email' => ContactNormalizer::normalizeEmail($raw),
            'domain' => ContactNormalizer::normalizeDomain($raw),
            default => trim((string) $raw),
        };

        $this->merge([
            'identifier' => $normalized ?? $raw,
        ]);
    }
}
