<?php

namespace App\Http\Requests\Pipeline;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStageRequest extends FormRequest
{
    /** Menentukan apakah pengguna diotorisasi untuk memperbarui tahapan pipeline. */
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isActive();
    }

    /** Aturan validasi pembaruan konfigurasi tahapan. * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string> */
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'warna' => ['nullable', 'string', 'max:30'],
            'jenis_tahap' => ['required', 'string', 'in:biasa,menang,kalah'],
            'apakah_aktif' => ['nullable', 'boolean'],
            'aturan_perpindahan' => ['nullable', 'array'],
        ];
    }

    /** Pesan kesalahan validasi dalam Bahasa Indonesia. * @return array<string, string> */
    public function messages(): array
    {
        return [
            'nama.required' => 'Nama tahapan pipeline wajib diisi.',
            'jenis_tahap.required' => 'Jenis tahapan wajib ditentukan.',
            'jenis_tahap.in' => 'Pilihan jenis tahapan tidak valid.',
        ];
    }
}
