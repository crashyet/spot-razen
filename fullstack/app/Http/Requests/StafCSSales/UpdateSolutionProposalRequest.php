<?php

namespace App\Http\Requests\StafCSSales;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ResearchNeed;
use App\Models\SolutionProposal;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSolutionProposalRequest extends FormRequest
{
    /** Menentukan otorisasi pembaruan proposal penawaran. */
    public function authorize(): bool
    {
        $proposal = $this->route('proposal');
        if (!($proposal instanceof SolutionProposal)) {
            $proposal = SolutionProposal::find($proposal);
        }

        return $proposal && $this->user() && $this->user()->can('update', $proposal);
    }

    /** Aturan validasi input pembaruan proposal. */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'proposal_date' => ['required', 'date'],
            'valid_until' => ['required', 'date', 'after_or_equal:proposal_date'],
            'assigned_user_id' => ['nullable', 'integer', 'exists:users,id'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'tax_percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'tax_amount' => ['nullable', 'numeric', 'min:0'],
            'executive_summary' => ['nullable', 'string'],
            'terms_and_conditions' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:produk,id'],
            'items.*.product_variant_id' => ['nullable', 'integer', 'exists:varian_produk,id'],
            'items.*.need_id' => ['nullable', 'integer', 'exists:kebutuhan_riset,id'],
            'items.*.solution_description' => ['required', 'string'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            'items.*.discount_percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ];
    }

    /** Validasi keselarasan item dengan brand proposal. */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $proposal = $this->route('proposal');
            if (!($proposal instanceof SolutionProposal)) {
                $proposal = SolutionProposal::find($proposal);
            }

            if (!$proposal) {
                return;
            }

            $merekId = (int) $proposal->merek_id;

            if ($this->filled('assigned_user_id')) {
                $assignedUser = User::find($this->assigned_user_id);
                if (!$assignedUser || !$assignedUser->isActive() || !$assignedUser->canAccessBrand($merekId)) {
                    $validator->errors()->add('assigned_user_id', 'Staf sales yang ditugaskan harus berstatus aktif dan memiliki akses ke Brand terkait.');
                }
            }

            if (is_array($this->items)) {
                foreach ($this->items as $idx => $item) {
                    $product = Product::find($item['product_id'] ?? null);
                    if ($product && (int) $product->merek_id !== $merekId) {
                        $validator->errors()->add("items.{$idx}.product_id", "Produk '{$product->nama}' bukan bagian dari Brand proposal ini.");
                    }

                    if (!empty($item['product_variant_id'])) {
                        $variant = ProductVariant::find($item['product_variant_id']);
                        if ($variant && (int) $variant->produk_id != ($item['product_id'] ?? null)) {
                            $validator->errors()->add("items.{$idx}.product_variant_id", "Varian produk tidak cocok dengan produk induk.");
                        }
                    }

                    if (!empty($item['need_id'])) {
                        $need = ResearchNeed::find($item['need_id']);
                        if ($need && (int) $need->riset_prospek_id !== (int) $proposal->riset_prospek_id) {
                            $validator->errors()->add("items.{$idx}.need_id", "Kebutuhan yang dipilih tidak berasal dari riset prospek proposal ini.");
                        }
                    }
                }
            }
        });
    }
}
