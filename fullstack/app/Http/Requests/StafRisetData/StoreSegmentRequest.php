<?php

namespace App\Http\Requests\StafRisetData;

use Illuminate\Foundation\Http\FormRequest;

class StoreSegmentRequest extends FormRequest
{
    /** Otorisasi pembuatan dan pengubahan segmen. */
    public function authorize(): bool
    {
        $brandId = (int) ($this->input('merek_id') ?? $this->input('brand_id'));
        return $this->user() && $this->user()->canAccessBrand($brandId);
    }

    /** Aturan validasi pembuatan dan pengubahan segmen prospek (C14). */
    public function rules(): array
    {
        return [
            'brand_id' => ['required_without:merek_id', 'nullable', 'exists:merek,id'],
            'merek_id' => ['required_without:brand_id', 'nullable', 'exists:merek,id'],
            'name' => ['required', 'string', 'max:150'],
            'type' => ['required', 'in:dynamic,static'],
            'description' => ['nullable', 'string'],
            'lead_ids' => ['nullable', 'array'],
            'lead_ids.*' => ['integer', 'exists:prospek,id'],
            'filters' => ['nullable', 'array'],
            'filters.city' => ['nullable', 'string', 'max:100'],
            'filters.whatsapp_consent_status' => ['nullable', 'in:granted,revoked,unverified'],
            'filters.email_consent_status' => ['nullable', 'in:granted,revoked,unverified'],
            'filters.industry_category' => ['nullable', 'string', 'max:100'],
            'filters.scale' => ['nullable', 'in:micro,small,medium,enterprise'],
            'filters.campaign_id' => ['nullable', 'exists:kampanye,id'],
            'filters.product_id' => ['nullable', 'exists:produk,id'],
            'filters.lead_status' => ['nullable'],
            'filters.start_date' => ['nullable', 'date'],
            'filters.end_date' => ['nullable', 'date'],
        ];
    }
}
