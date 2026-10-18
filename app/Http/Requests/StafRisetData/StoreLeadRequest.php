<?php

namespace App\Http\Requests\StafRisetData;

use App\Models\Campaign;
use App\Models\LeadBusiness;
use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreLeadRequest extends FormRequest
{
    /** Otorisasi pembuatan prospek/lead baru. */
    public function authorize(): bool
    {
        $brandId = (int) ($this->input('merek_id') ?: $this->input('brand_id'));

        return $this->user() && $this->user()->canAccessBrand($brandId);
    }

    /** Aturan validasi pembuatan prospek. */
    public function rules(): array
    {
        return [
            'brand_id' => ['required_without:merek_id', 'nullable', 'exists:merek,id'],
            'merek_id' => ['required_without:brand_id', 'nullable', 'exists:merek,id'],
            'business_id' => ['nullable', 'exists:perusahaan_prospek,id'],
            'product_id' => ['nullable', 'exists:produk,id'],
            'campaign_id' => ['nullable', 'exists:kampanye,id'],
            'name' => ['required', 'string', 'max:150'],
            'job_title' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'city' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            'source_type' => ['required', 'string', 'in:manual_input,campaign_inbound,public_directory,referral'],
            'legal_basis' => ['required', 'string', 'in:legitimate_interest,consent,contract,public_data'],
            'reference_name' => ['nullable', 'string', 'max:255'],
            'whatsapp_consent_status' => ['required', 'string', 'in:unverified,granted,revoked'],
            'email_consent_status' => ['required', 'string', 'in:unverified,granted,revoked'],
            'consent_evidence' => ['nullable', 'string'],
        ];
    }

    /** Validasi integritas multi-brand: memastikan bisnis, produk, dan kampanye berasal dari brand yang sama. */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                $brandId = (int) ($this->input('merek_id') ?: $this->input('brand_id'));

                if ($businessId = $this->input('business_id')) {
                    $business = LeadBusiness::find($businessId);
                    if ($business && (int) $business->merek_id !== $brandId) {
                        $validator->errors()->add('business_id', 'Perusahaan yang dipilih tidak terafiliasi dengan brand ini.');
                    }
                }

                if ($productId = $this->input('product_id')) {
                    $product = Product::find($productId);
                    if ($product && (int) $product->merek_id !== $brandId) {
                        $validator->errors()->add('product_id', 'Produk yang dipilih tidak terafiliasi dengan brand ini.');
                    }
                }

                if ($campaignId = $this->input('campaign_id')) {
                    $campaign = Campaign::find($campaignId);
                    if ($campaign && (int) $campaign->merek_id !== $brandId) {
                        $validator->errors()->add('campaign_id', 'Kampanye yang dipilih tidak terafiliasi dengan brand ini.');
                    }
                }
            },
        ];
    }
}
