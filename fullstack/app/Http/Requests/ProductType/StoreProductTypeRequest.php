<?php

namespace App\Http\Requests\ProductType;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoreProductTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isSuperAdmin() && $this->user()?->isActive();
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100', 'unique:tipe_produk,nama'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['boolean'],
            'fields' => ['nullable', 'array'],
            'fields.*.name' => ['required_with:fields', 'string', 'max:100'],
            'fields.*.field_key' => ['required_with:fields', 'string', 'max:60', 'regex:/^[a-z0-9_]+$/'],
            'fields.*.input_type' => ['required_with:fields', Rule::in(['text', 'number', 'date', 'select', 'textarea', 'file'])],
            'fields.*.is_required' => ['nullable', 'boolean'],
            'fields.*.sort_order' => ['nullable', 'integer'],
            'fields.*.options' => ['nullable', 'string'], // Dipisah koma atau newline, dikonversi di controller
            'fields.*.usage_purposes' => ['nullable', 'array'],
            'fields.*.usage_purposes.*' => [Rule::in(['profil_produk', 'landing_page', 'proposal', 'kualifikasi_chatbot', 'kualifikasi_lead'])],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama tipe produk wajib diisi.',
            'name.unique' => 'Nama tipe produk sudah digunakan.',
            'fields.*.name.required_with' => 'Label nama field wajib diisi.',
            'fields.*.field_key.required_with' => 'Key field wajib diisi.',
            'fields.*.field_key.regex' => 'Key field hanya boleh berupa huruf kecil, angka, dan underscore (_).',
            'fields.*.input_type.in' => 'Tipe input field tidak valid.',
        ];
    }
}
