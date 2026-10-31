<?php

namespace App\Http\Requests\DesainerKonten;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBrandAssetRequest extends FormRequest
{
    /** Menentukan apakah pengguna diotorisasi untuk memperbarui aset ini. */
    public function authorize(): bool
    {
        $asset = $this->resolveBrandAsset();

        return $asset ? ($this->user()?->can('update', $asset) ?? false) : false;
    }

    /** Aturan validasi pembaruan metadata aset merek. */
    public function rules(): array
    {
        $asset = $this->resolveBrandAsset();
        $merekId = $asset?->merek_id ?? $this->input('merek_id');

        return [
            'tipe_produk_id' => ['nullable', 'integer', 'exists:tipe_produk,id'],
            'produk_id' => [
                'nullable',
                'integer',
                Rule::exists('produk', 'id')->where(function ($query) use ($merekId) {
                    $query->where('merek_id', $merekId);
                }),
            ],
            'nama_aset' => ['required', 'string', 'max:150'],
            'berkas' => [
                'nullable',
                'file',
                'max:10240',
                'mimes:jpg,jpeg,png,webp,svg,pdf,ttf,otf,woff,woff2',
                'mimetypes:image/jpeg,image/png,image/webp,image/svg+xml,application/pdf,font/ttf,font/otf,font/woff,font/woff2,application/x-font-ttf,application/x-font-opentype,application/font-woff',
            ],
            'kode_warna_hex' => [
                'nullable',
                'string',
                'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/',
            ],
            'muatan_aturan' => ['nullable', 'array'],
            'muatan_aturan.klaim_terlarang' => ['nullable', 'string'],
            'muatan_aturan.teks_wajib' => ['nullable', 'string'],
            'muatan_aturan.nomor_izin' => ['nullable', 'string', 'max:100'],
            'apakah_aktif' => ['nullable', 'boolean'],
        ];
    }

    /** Pesan kesalahan kustom dalam Bahasa Indonesia. */
    public function messages(): array
    {
        return [
            'nama_aset.required' => 'Nama aset wajib diisi.',
            'berkas.max' => 'Ukuran berkas aset tidak boleh melebihi 10MB.',
            'berkas.mimes' => 'Format berkas harus berupa JPG, PNG, WEBP, SVG, PDF, atau font (TTF/OTF/WOFF).',
            'kode_warna_hex.regex' => 'Format kode warna harus diawali tanda # diikuti 3 atau 6 digit hex.',
            'produk_id.exists' => 'Produk yang dipilih tidak sesuai dengan merek terkait.',
        ];
    }

    /** Validasi tambahan untuk sanitasi keamanan SVG (MP-07). */
    public function withValidator(\Illuminate\Validation\Validator $validator): void
    {
        $validator->after(function ($validator) {
            if ($this->hasFile('berkas')) {
                $file = $this->file('berkas');
                $ext = strtolower($file->getClientOriginalExtension());
                if ($ext === 'svg') {
                    $content = file_get_contents($file->getRealPath());
                    if (preg_match('/<script|onload|onerror|onclick|alert|javascript:/i', $content)) {
                        $validator->errors()->add('berkas', 'Berkas SVG terindikasi mengandung skrip berbahaya yang dilarang.');
                    }
                }
            }
        });
    }

    /** Resolusi model BrandAsset dari berbagai alternatif nama route parameter. */
    protected function resolveBrandAsset(): ?\App\Models\BrandAsset
    {
        $asset = $this->route('asset') ?? $this->route('aset_merek') ?? $this->route('brand_asset');
        if (! $asset instanceof \App\Models\BrandAsset && $asset) {
            $asset = \App\Models\BrandAsset::find($asset);
        }

        return $asset instanceof \App\Models\BrandAsset ? $asset : null;
    }
}
