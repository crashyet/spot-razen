<?php

namespace App\Http\Requests\SuperAdmin;

use App\Enums\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUserRequest extends FormRequest
{
    /** Menentukan otorisasi permintaan. */
    public function authorize(): bool
    {
        return $this->user()?->isSuperAdmin() && $this->user()?->isActive();
    }

    /**
     * Aturan validasi pembuatan pengguna baru.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'string', Rule::in(Role::values())],
            'is_active' => ['nullable', 'boolean'],
            'brand_ids' => ['nullable', 'array'],
            'brand_ids.*' => ['exists:merek,id'],
        ];
    }

    /**
     * Pesan validasi dalam Bahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email sudah terdaftar di sistem.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'role.required' => 'Role pengguna wajib dipilih.',
            'role.in' => 'Role yang dipilih tidak valid dalam sistem Smart Service.',
            'brand_ids.*.exists' => 'Brand yang dipilih tidak ditemukan dalam sistem.',
        ];
    }
}
