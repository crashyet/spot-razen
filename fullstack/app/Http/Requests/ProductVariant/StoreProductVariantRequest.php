<?php

namespace App\Http\Requests\ProductVariant;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductVariantRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        if (! $user || ! $user->isActive()) {
            return false;
        }

        $product = $this->route('produk') ?? $this->route('product');
        if (! $product instanceof Product) {
            $product = Product::where('slug', $product)->orWhere('id', $product)->first();
        }

        if (! $product) {
            return false;
        }

        return $user->can('create', [ProductVariant::class, $product]);
    }

    public function rules(): array
    {
        $product = $this->route('produk') ?? $this->route('product');
        $productId = $product instanceof Product ? $product->id : $product;

        return [
            'name' => ['required', 'string', 'max:150'],
            'sku' => [
                'required',
                'string',
                'max:50',
                Rule::unique('varian_produk', 'kode')->where(fn ($query) => $query->where('produk_id', $productId)),
            ],
            'price' => ['required', 'numeric', 'min:0'],
            'valid_from' => ['nullable', 'date'],
            'valid_until' => ['nullable', 'date', 'after_or_equal:valid_from'],
            'quota' => ['nullable', 'integer', 'min:0'],
            'special_conditions' => ['nullable', 'string', 'max:1000'],
            'tax_info' => ['nullable', 'string', 'max:255'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama varian wajib diisi.',
            'sku.required' => 'Kode varian (SKU) wajib diisi.',
            'sku.unique' => 'Kode varian (SKU) ini sudah digunakan pada produk ini.',
            'price.required' => 'Harga varian wajib diisi.',
            'price.min' => 'Harga tidak boleh negatif.',
            'valid_until.after_or_equal' => 'Tanggal akhir masa berlaku tidak boleh mendahului tanggal mulai.',
            'quota.min' => 'Kuota tidak boleh bernilai negatif.',
        ];
    }
}
