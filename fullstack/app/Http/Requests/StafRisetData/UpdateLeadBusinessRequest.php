<?php

namespace App\Http\Requests\StafRisetData;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLeadBusinessRequest extends FormRequest
{
    /** Otorisasi pembaruan profil perusahaan. */
    public function authorize(): bool
    {
        $business = $this->route('perusahaan') ?? $this->route('lead_business');

        return $business && $this->user() && $this->user()->canAccessBrand($business->brand_id);
    }

    /** Aturan validasi pembaruan profil perusahaan. */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'industry_category' => ['required', 'string', 'max:100'],
            'scale' => ['nullable', 'in:micro,small,medium,enterprise'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'website' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string'],
        ];
    }
}
