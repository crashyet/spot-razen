<?php

namespace App\Http\Requests\StafRisetData;

use App\Models\Brand;
use Illuminate\Foundation\Http\FormRequest;

class StoreLeadBusinessRequest extends FormRequest
{
    /** Otorisasi permintaan pembuatan profil perusahaan. */
    public function authorize(): bool
    {
        $brandId = (int) ($this->input('merek_id') ?: $this->input('brand_id'));

        return $this->user() && $this->user()->canAccessBrand($brandId);
    }

    /** Aturan validasi pendaftaran profil perusahaan. */
    public function rules(): array
    {
        return [
            'brand_id' => ['required_without:merek_id', 'nullable', 'exists:merek,id'],
            'merek_id' => ['required_without:brand_id', 'nullable', 'exists:merek,id'],
            'name' => ['required_without:nama', 'nullable', 'string', 'max:150'],
            'nama' => ['required_without:name', 'nullable', 'string', 'max:150'],
            'industry_category' => ['required_without:kategori_industri', 'nullable', 'string', 'max:100'],
            'kategori_industri' => ['required_without:industry_category', 'nullable', 'string', 'max:100'],
            'scale' => ['nullable', 'string', 'max:50'],
            'skala' => ['nullable', 'string', 'max:50'],
            'phone' => ['nullable', 'string', 'max:30'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'website' => ['nullable', 'string', 'max:255'],
            'situs_web' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'kota' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string'],
            'alamat' => ['nullable', 'string'],
        ];
    }
}
