<?php

namespace App\Http\Requests\Landing;

use App\Rules\NomorWhatsappIndonesia;
use Illuminate\Foundation\Http\FormRequest;

/** Validasi pesan dari widget chat web publik (CB-01, AK-03). */
class KirimChatWebRequest extends FormRequest
{
    /** Formulir publik boleh diakses siapa saja. */
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'telepon' => ['required', 'string', 'max:25', new NomorWhatsappIndonesia()],
            'pesan' => ['required', 'string', 'max:1000'],
            'produk' => ['nullable', 'string', 'max:150'],
            'halaman' => ['nullable', 'string', 'max:255'],
            'persetujuan_pdp' => ['required', 'accepted'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'nama.required' => 'Nama wajib diisi.',
            'telepon.required' => 'Nomor WhatsApp wajib diisi.',
            'pesan.required' => 'Pesan tidak boleh kosong.',
            'persetujuan_pdp.required' => 'Persetujuan kebijakan privasi wajib dicentang.',
            'persetujuan_pdp.accepted' => 'Persetujuan kebijakan privasi wajib dicentang.',
        ];
    }
}
