<?php

namespace App\Http\Requests\StafRisetData;

use Illuminate\Foundation\Http\FormRequest;

class StoreLeadConsentRequest extends FormRequest
{
    /** Otorisasi pencatatan status persetujuan atau penolakan kontak. */
    public function authorize(): bool
    {
        $lead = $this->route('lead');

        return $lead && $this->user() && $this->user()->canAccessBrand($lead->brand_id);
    }

    /** Aturan validasi pencatatan persetujuan izin kontak. */
    public function rules(): array
    {
        return [
            'channel' => ['required', 'in:whatsapp,email'],
            'status' => ['required', 'in:granted,revoked'],
            'source' => ['required', 'string', 'max:100'],
            'evidence' => ['nullable', 'string'],
        ];
    }
}
