<?php

namespace App\Http\Requests\DesainerKonten;

use App\Models\BrandAsset;
use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBrandAssetRequest extends FormRequest
{
    /** Menentukan apakah pengguna diotorisasi untuk membuat permintaan ini. */
    public function authorize(): bool
    {
        return $this->user()?->can('create', BrandAsset::class) ?? false;
    }

    /** Aturan validasi pembuatan aset merek baru. */
    public function rules(): array
    {
        $accessibleBrandIds = $this->user()?->accessibleBrands()->pluck('merek.id')->all() ?? [];

        return [
            'merek_id' => [
                'required',
                'integer',
                Rule::in($accessibleBrandIds),
            ],
            'tipe_produk_id' => ['nullable', 'integer', 'exists:tipe_produk,id'],
            'produk_id' => [
                'nullable',
                'integer',
                Rule::exists('produk', 'id')->where(function ($query) {
                    $query->where('merek_id', $this->input('merek_id'));
                }),
            ],
            'nama_aset' => ['required', 'string', 'max:150'],
            'tipe_aset' => ['required', 'string', Rule::in(['logo', 'palet_warna', 'tipografi', 'panduan_merek', 'aturan_klaim'])],
            'berkas' => [
                Rule::requiredIf(fn () => in_array($this->input('tipe_aset'), ['logo', 'tipografi', 'panduan_merek'])),
                'nullable',
                'file',
                'max:10240', // Maksimal 10MB
                'mimes:jpg,jpeg,png,webp,svg,pdf,ttf,otf,woff,woff2',
                'mimetypes:image/jpeg,image/png,image/webp,image/svg+xml,application/pdf,font/ttf,font/otf,font/woff,font/woff2,application/x-font-ttf,application/x-font-opentype,application/font-woff',
            ],
            'kode_warna_hex' => [
                Rule::requiredIf(fn () => $this->input('tipe_aset') === 'palet_warna'),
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
            'merek_id.required' => 'Merek wajib dipilih.',
            'merek_id.in' => 'Anda tidak memiliki hak akses terhadap merek yang dipilih.',
            'nama_aset.required' => 'Nama aset wajib diisi.',
            'tipe_aset.required' => 'Jenis aset wajib ditentukan.',
            'tipe_aset.in' => 'Jenis aset yang dipilih tidak valid.',
            'berkas.required' => 'Berkas aset wajib diunggah untuk tipe aset ini.',
            'berkas.max' => 'Ukuran berkas aset tidak boleh melebihi 10MB.',
            'berkas.mimes' => 'Format berkas harus berupa JPG, PNG, WEBP, SVG, PDF, atau font (TTF/OTF/WOFF).',
            'kode_warna_hex.required' => 'Kode warna heksadesimal wajib diisi untuk jenis palet warna.',
            'kode_warna_hex.regex' => 'Format kode warna harus diawali tanda # diikuti 3 atau 6 digit hex (contoh: #1D2F8C).',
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
}
