<?php

namespace App\Http\Requests\Pipeline;

use Illuminate\Foundation\Http\FormRequest;

class StoreStageRequest extends FormRequest
{
    /** Menentukan apakah pengguna diotorisasi untuk menambah tahapan pipeline. */
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isActive();
    }

    /** Mempersiapkan dan menormalisasi input sebelum validasi. */
    protected function prepareForValidation(): void
    {
        $jenis = $this->input('jenis_tahap', $this->input('tipe_tahap', 'biasa'));
        if ($jenis === 'kustom') {
            $jenis = 'biasa';
        }

        $this->merge([
            'jenis_tahap' => $jenis,
            'warna' => $this->input('warna', $this->input('warna_hex', '#1D2F8C')),
        ]);
    }

    /** Aturan validasi penambahan tahapan kustom. * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string> */
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'warna' => ['nullable', 'string', 'max:30'],
            'warna_hex' => ['nullable', 'string', 'max:30'],
            'jenis_tahap' => ['required', 'string', 'in:biasa,menang,kalah'],
            'tipe_tahap' => ['nullable', 'string'],
            'aturan_perpindahan' => ['nullable', 'array'],
        ];
    }

    /** Pesan kesalahan validasi dalam Bahasa Indonesia. * @return array<string, string> */
    public function messages(): array
    {
        return [
            'nama.required' => 'Nama tahapan pipeline wajib diisi.',
            'nama.max' => 'Nama tahapan tidak boleh lebih dari 100 karakter.',
            'jenis_tahap.required' => 'Jenis tahapan wajib ditentukan.',
            'jenis_tahap.in' => 'Pilihan jenis tahapan tidak valid.',
        ];
    }
}
