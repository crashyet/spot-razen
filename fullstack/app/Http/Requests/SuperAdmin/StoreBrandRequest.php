<?php

namespace App\Http\Requests\SuperAdmin;

use Illuminate\Foundation\Http\FormRequest;

class StoreBrandRequest extends FormRequest
{
    /** Menentukan otorisasi permintaan. */
    public function authorize(): bool
    {
        return $this->user()?->isSuperAdmin() && $this->user()?->isActive();
    }

    /** Aturan validasi pembuatan brand baru. */
    public function rules(): array
    {
        return [
            'name' => ['required_without:nama', 'nullable', 'string', 'max:100'],
            'nama' => ['required_without:name', 'nullable', 'string', 'max:100'],
            'company_name' => ['nullable', 'string', 'max:150'],
            'nama_perusahaan' => ['nullable', 'string', 'max:150'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
            'primary_color' => ['nullable', 'string', 'max:20'],
            'warna_utama' => ['nullable', 'string', 'max:20'],
            'whatsapp_number' => ['nullable', 'string', 'max:30'],
            'nomor_whatsapp' => ['nullable', 'string', 'max:30'],
            'sender_email' => ['nullable', 'email', 'max:100'],
            'email_pengirim' => ['nullable', 'email', 'max:100'],
            'domain' => ['nullable', 'string', 'max:100'],
            'is_active' => ['nullable'],
            'apakah_aktif' => ['nullable'],
            'user_ids' => ['nullable', 'array'],
            'user_ids.*' => ['exists:users,id'],
        ];
    }

    /** Pesan validasi dalam Bahasa Indonesia. */
    public function messages(): array
    {
        return [
            'name.required_without' => 'Nama brand wajib diisi.',
            'nama.required_without' => 'Nama brand wajib diisi.',
            'name.max' => 'Nama brand maksimal 100 karakter.',
            'nama.max' => 'Nama brand maksimal 100 karakter.',
            'company_name.max' => 'Nama perusahaan maksimal 150 karakter.',
            'nama_perusahaan.max' => 'Nama perusahaan maksimal 150 karakter.',
            'logo.image' => 'Berkas logo harus berupa gambar valid.',
            'logo.mimes' => 'Format logo yang diizinkan: PNG, JPG, JPEG, WEBP, atau SVG.',
            'logo.max' => 'Ukuran berkas logo maksimal 2 MB.',
            'sender_email.email' => 'Format email pengirim tidak valid.',
            'email_pengirim.email' => 'Format email pengirim tidak valid.',
            'user_ids.*.exists' => 'Pengguna yang dipilih tidak terdaftar di sistem.',
        ];
    }
}
