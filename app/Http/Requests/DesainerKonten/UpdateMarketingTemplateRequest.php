<?php

namespace App\Http\Requests\DesainerKonten;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMarketingTemplateRequest extends FormRequest
{
    /** Menentukan apakah pengguna diotorisasi untuk memperbarui template ini. */
    public function authorize(): bool
    {
        $template = $this->getTemplateModel();

        return $template ? ($this->user()?->can('update', $template) ?? false) : false;
    }

    /** Aturan validasi pembaruan template pemasaran. */
    public function rules(): array
    {
        $template = $this->getTemplateModel();
        $merekId = $template?->merek_id;

        return [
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
            'catatan_perubahan' => ['nullable', 'string', 'max:500'],
        ];
    }

    /** Pesan kesalahan validasi dalam Bahasa Indonesia. */
    public function messages(): array
    {
        return [
            'judul.required' => 'Judul template wajib diisi.',
            'isi_konten.required' => 'Konten utama template wajib diisi.',
            'produk_id.exists' => 'Produk yang dipilih tidak valid untuk merek ini.',
            'kampanye_id.exists' => 'Kampanye yang dipilih tidak valid untuk merek ini.',
        ];
    }

    /** Mengambil model MarketingTemplate dari rute. */
    private function getTemplateModel(): ?\App\Models\MarketingTemplate
    {
        $template = $this->route('template') ?? $this->route('template_pemasaran') ?? $this->route('marketing_template');

        if ($template instanceof \App\Models\MarketingTemplate) {
            return $template;
        }

        if (is_string($template)) {
            return \App\Models\MarketingTemplate::where('id_publik', $template)->orWhere('id', $template)->first();
        }

        return null;
    }
}
