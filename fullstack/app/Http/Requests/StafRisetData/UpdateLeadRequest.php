<?php

namespace App\Http\Requests\StafRisetData;

use App\Models\Campaign;
use App\Models\LeadBusiness;
use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateLeadRequest extends FormRequest
{
    /** Otorisasi pembaruan data prospek. */
    public function authorize(): bool
    {
        $lead = $this->route('lead');

        return $lead && $this->user() && $this->user()->canAccessBrand($lead->brand_id);
    }

    /** Aturan validasi pembaruan data prospek. */
    public function rules(): array
    {
        return [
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
        ];
    }

    /** Validasi integritas multi-brand pada update. */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                $lead = $this->route('lead');
                if (! $lead) {
                    return;
                }

                $brandId = (int) $lead->merek_id;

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
