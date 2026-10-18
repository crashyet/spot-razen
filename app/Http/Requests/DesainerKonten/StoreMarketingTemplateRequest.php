<?php

namespace App\Http\Requests\DesainerKonten;

use App\Models\MarketingTemplate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMarketingTemplateRequest extends FormRequest
{
    /** Menentukan apakah pengguna diotorisasi untuk membuat template. */
    public function authorize(): bool
    {
        return $this->user()?->can('create', MarketingTemplate::class) ?? false;
    }

    /** Aturan validasi pembuatan template pemasaran baru. */
    public function rules(): array
    {
        $accessibleBrandIds = $this->user()?->accessibleBrands()->pluck('merek.id')->all() ?? [];
        $merekId = $this->input('merek_id');

        return [
            'merek_id' => [
                'required',
                'integer',
                Rule::in($accessibleBrandIds),
            ],
            'produk_id' => [
                'nullable',
                'integer',
                Rule::exists('produk', 'id')->where(function ($query) use ($merekId) {
                    $query->where('merek_id', $merekId);
                }),
            ],
            'kampanye_id' => [
                'nullable',
                'integer',
                Rule::exists('kampanye', 'id')->where(function ($query) use ($merekId) {
                    $query->where('merek_id', $merekId);
                }),
            ],
            'kategori' => [
                'required',
                'string',
                Rule::in(['landing_page', 'seksi_proposal', 'naskah_pesan', 'faq']),
            ],
            'judul' => ['required', 'string', 'max:200'],
            'tajuk_utama' => ['nullable', 'string', 'max:255'],
            'isi_konten' => ['required', 'string'],
            'ajakan_bertindak' => ['nullable', 'string', 'max:150'],
            'susunan_blok' => ['nullable', 'array'],
            'susunan_blok.*.tipe' => ['required_with:susunan_blok', 'string', Rule::in(['hero', 'manfaat', 'galeri', 'testimoni', 'harga', 'faq', 'hitung_mundur', 'cta'])],
            'susunan_blok.*.judul' => ['nullable', 'string', 'max:150'],
            'susunan_blok.*.konten' => ['nullable', 'string'],
            'item_faq' => ['nullable', 'array'],
            'item_faq.*.pertanyaan' => ['required_with:item_faq', 'string', 'max:255'],
            'item_faq.*.jawaban' => ['required_with:item_faq', 'string'],
        ];
    }

    /** Pesan kesalahan validasi dalam Bahasa Indonesia. */
    public function messages(): array
    {
        return [
            'merek_id.required' => 'Merek wajib dipilih.',
            'merek_id.in' => 'Anda tidak memiliki akses terhadap merek yang dipilih.',
            'produk_id.exists' => 'Produk yang dipilih tidak valid untuk merek ini.',
            'kampanye_id.exists' => 'Kampanye yang dipilih tidak valid untuk merek ini.',
            'kategori.required' => 'Kategori template wajib dipilih.',
            'kategori.in' => 'Kategori template yang dipilih tidak valid.',
            'judul.required' => 'Judul template wajib diisi.',
            'isi_konten.required' => 'Konten utama template wajib diisi.',
        ];
    }
}
