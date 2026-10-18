<?php

namespace App\Http\Requests\Campaign;

use App\Models\Brand;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreCampaignRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        if (! $user || ! $user->isActive()) {
            return false;
        }

        return $user->isSuperAdmin() || $user->hasRole(\App\Enums\Role::MANAJER_PEMASARAN);
    }

    public function rules(): array
    {
        return [
            'brand_id' => ['required_without:merek_id', 'nullable', 'integer', 'exists:merek,id'],
            'merek_id' => ['required_without:brand_id', 'nullable', 'integer', 'exists:merek,id'],
            'product_id' => ['required_without:produk_id', 'nullable', 'integer', 'exists:produk,id'],
            'produk_id' => ['required_without:product_id', 'nullable', 'integer', 'exists:produk,id'],
            'pic_id' => ['nullable', 'integer', 'exists:users,id'],
            'name' => ['required', 'string', 'max:150'],
            'channel' => ['required', Rule::in(['outbound', 'ads'])],
            'objective' => ['nullable', 'string', 'max:1000'],
            'target_metric' => ['required', 'numeric', 'min:0'],
            'budget' => ['required', 'numeric', 'min:0'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'status' => ['required', Rule::in(['draft', 'running', 'paused', 'completed'])],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator) {
            $user = $this->user();
            $brandId = (int) ($this->input('merek_id') ?: $this->input('brand_id'));
            $productId = (int) ($this->input('produk_id') ?: $this->input('product_id'));

            // 1. Validasi hak akses brand
            if ($brandId) {
                $brand = Brand::find($brandId);
                if (! $brand || ! $brand->apakah_aktif) {
                    $validator->errors()->add('brand_id', 'Brand yang dipilih tidak aktif atau tidak ditemukan.');
                } elseif (! $user->canAccessBrand($brand)) {
                    $validator->errors()->add('brand_id', 'Anda tidak memiliki hak akses terhadap brand ini.');
                }
            }

            // 2. Validasi keterikatan produk dengan brand yang sama (Pencegahan anomali antar-brand)
            if ($brandId && $productId) {
                $product = Product::find($productId);
                if (! $product) {
                    $validator->errors()->add('product_id', 'Produk tidak ditemukan.');
                } elseif ($product->merek_id != $brandId) {
                    $validator->errors()->add('product_id', 'Produk yang dipilih tidak berada di bawah naungan brand yang dipilih.');
                }
            }

            // 3. Validasi PIC
            if ($this->pic_id) {
                $pic = User::find($this->pic_id);
                if (! $pic || ! $pic->isActive()) {
                    $validator->errors()->add('pic_id', 'Penanggung jawab yang dipilih tidak aktif.');
                } elseif ($this->brand_id && ! $pic->canAccessBrand($this->brand_id)) {
                    $validator->errors()->add('pic_id', 'Penanggung jawab yang dipilih tidak memiliki akses ke brand ini.');
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'brand_id.required' => 'Brand wajib dipilih.',
            'product_id.required' => 'Produk wajib dipilih.',
            'name.required' => 'Nama kampanye wajib diisi.',
            'channel.required' => 'Jalur pemasaran wajib dipilih.',
            'channel.in' => 'Jalur pemasaran harus berupa Jemput Bola (outbound) atau Iklan (ads).',
            'budget.required' => 'Anggaran kampanye wajib diisi.',
            'budget.min' => 'Anggaran kampanye tidak boleh bernilai negatif.',
            'target_metric.min' => 'Target angka tidak boleh bernilai negatif.',
            'start_date.required' => 'Tanggal mulai kampanye wajib diisi.',
            'end_date.required' => 'Tanggal selesai kampanye wajib diisi.',
            'end_date.after_or_equal' => 'Tanggal selesai tidak boleh mendahului tanggal mulai.',
        ];
    }
}
