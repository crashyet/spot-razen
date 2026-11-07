<?php

namespace App\Http\Requests\DesainerKonten;

use App\Models\MarketingTemplate;
use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GenerateAiLandingDraftRequest extends FormRequest
{
    /** Menentukan apakah pengguna berwenang membuat permintaan pembuatan draf AI. */
    public function authorize(): bool
    {
        $user = $this->user();
        if (! $user || ! $user->can('create', MarketingTemplate::class)) {
            return false;
        }

        $brandId = (int) $this->input('merek_id');
        if (! $user->canAccessBrand($brandId)) {
            return false;
        }

        return true;
    }

    /**
     * Aturan validasi untuk pembuatan draf otomatis LP-01.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $brandId = (int) $this->input('merek_id');

        return [
            'merek_id' => ['required', 'integer', 'exists:merek,id'],
            'produk_id' => [
                'required',
                'integer',
                Rule::exists('produk', 'id')->where('merek_id', $brandId),
            ],
            'preset_id' => ['required', 'string', 'max:50'],
            'kampanye_id' => [
                'nullable',
                'integer',
                Rule::exists('kampanye', 'id')->where('merek_id', $brandId),
            ],
        ];
    }

    /**
     * Pesan kustom untuk kegagalan validasi.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'merek_id.required' => 'Merek wajib dipilih.',
            'produk_id.required' => 'Produk sasaran wajib dipilih untuk menyusun landing page.',
            'produk_id.exists' => 'Produk yang dipilih tidak valid atau tidak terdaftar pada merek yang dipilih.',
            'preset_id.required' => 'Preset tipe template wajib dipilih.',
            'kampanye_id.exists' => 'Kampanye yang dipilih tidak terdaftar pada merek terkait.',
        ];
    }
}

