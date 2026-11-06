<?php

namespace App\Http\Requests\Product;

use App\Models\Brand;
use App\Models\ProductType;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        if (! $user || ! $user->isActive()) {
            return false;
        }

        return $user->isSuperAdmin() || $user->hasRole(\App\Enums\Role::MANAJER_PEMASARAN);
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('faqs') && ! $this->has('faq')) {
            $this->merge(['faq' => $this->input('faqs')]);
        }
    }

    public function rules(): array
    {
        return [
            'brand_id' => ['required_without:merek_id', 'nullable', 'integer', 'exists:merek,id'],
            'merek_id' => ['required_without:brand_id', 'nullable', 'integer', 'exists:merek,id'],
            'product_type_id' => ['required', 'integer', 'exists:tipe_produk,id'],
            'owner_id' => ['nullable', 'integer', 'exists:users,id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'target_market' => ['nullable', 'string', 'max:1000'],
            'service_area' => ['nullable', 'string', 'max:255'],
            'terms_conditions' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['draft', 'active', 'paused', 'archived'])],
            'bahasa_aktif' => ['nullable', 'array'],
            'bahasa_aktif.*' => ['string', 'in:id,en,ar,zh,ja,ms'],
            'faq' => ['nullable', 'array'],
            'faq.*.question' => ['required_with:faq', 'string', 'max:255'],
            'faq.*.answer' => ['required_with:faq', 'string', 'max:1000'],
            'custom_fields' => ['nullable', 'array'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator) {
            $user = $this->user();

            // 1. Validasi hak akses brand
            $brandId = $this->merek_id ?? $this->brand_id;
            $brandKey = $this->has('merek_id') ? 'merek_id' : 'brand_id';
            if ($brandId) {
                $brand = Brand::find($brandId);
                if (! $brand || ! $brand->apakah_aktif) {
                    $validator->errors()->add($brandKey, 'Brand yang dipilih tidak aktif atau tidak ditemukan.');
                } elseif (! $user->canAccessBrand($brand)) {
                    $validator->errors()->add($brandKey, 'Anda tidak memiliki hak akses terhadap brand ini.');
                }
            }

            // 2. Validasi PIC / Owner
            if ($this->owner_id) {
                $owner = User::find($this->owner_id);
                if (! $owner || ! $owner->isActive()) {
                    $validator->errors()->add('owner_id', 'Penanggung jawab yang dipilih tidak aktif.');
                } elseif ($this->brand_id && ! $owner->canAccessBrand($this->brand_id)) {
                    $validator->errors()->add('owner_id', 'Penanggung jawab yang dipilih tidak memiliki akses ke brand ini.');
                }
            }

            // 3. Validasi status Aktif: semua field wajib harus lengkap
            if ($this->status === 'active') {
                if (empty(trim((string) $this->description))) {
                    $validator->errors()->add('description', 'Deskripsi produk wajib diisi sebelum produk dapat diaktifkan.');
                }

                if ($this->product_type_id) {
                    $productType = ProductType::with('fields')->find($this->product_type_id);
                    if ($productType) {
                        $customValues = (array) $this->input('custom_fields', []);
                        $allowedKeys = $productType->fields->pluck('field_key')->all();
                        $fieldsByKey = $productType->fields->keyBy('field_key');

                        // Tolak field dinamis yang tidak terdaftar (NS01)
                        foreach ($customValues as $key => $val) {
                            if (! in_array($key, $allowedKeys, true)) {
                                $validator->errors()->add("custom_fields.{$key}", "Field atribut '{$key}' tidak dikenal atau tidak diizinkan.");
                                continue;
                            }
                            $definition = $fieldsByKey->get($key);
                            if ($definition && $definition->input_type === 'select' && ! empty($val)) {
                                $opts = (array) ($definition->options ?? []);
                                if (! in_array($val, $opts, true)) {
                                    $validator->errors()->add("custom_fields.{$key}", "Nilai untuk '{$definition->name}' harus sesuai dengan opsi yang tersedia.");
                                }
                            }
                        }

                        foreach ($productType->fields as $field) {
                            if ($field->is_required) {
                                $val = $customValues[$field->field_key] ?? null;
                                if ($val === null || (is_string($val) && trim($val) === '') || (is_array($val) && empty($val))) {
                                    $validator->errors()->add("custom_fields.{$field->field_key}", "Field '{$field->name}' wajib diisi sebelum produk dapat diaktifkan.");
                                }
                            }
                        }
                    }
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'brand_id.required' => 'Brand pemilik produk wajib dipilih.',
            'product_type_id.required' => 'Tipe produk wajib dipilih.',
            'name.required' => 'Nama produk wajib diisi.',
            'status.required' => 'Status produk wajib ditentukan.',
        ];
    }
}
