<?php

namespace App\Http\Requests\StafCSSales;

use App\Models\Lead;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ProspectResearch;
use App\Models\ResearchNeed;
use App\Models\SolutionProposal;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class StoreSolutionProposalRequest extends FormRequest
{
    /** Menentukan otorisasi pembuatan proposal penawaran. */
    public function authorize(): bool
    {
        return $this->user() && $this->user()->can('create', SolutionProposal::class);
    }

    /** Aturan validasi input pembuatan proposal baru. */
    public function rules(): array
    {
        return [
            'lead_id' => ['required', 'integer', 'exists:prospek,id'],
            'research_id' => ['required', 'integer', 'exists:riset_prospek,id'],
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

    /** Validasi lanjutan keselarasan lead, riset, produk, dan brand. */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $lead = Lead::find($this->lead_id);
            if (!$lead) {
                return;
            }

            $merekId = (int) $lead->merek_id;

            if (!$this->user()->canAccessBrand($merekId)) {
                $validator->errors()->add('lead_id', 'Akses Brand ditolak: Anda tidak memiliki wewenang pada Brand prospek ini.');
            }

            $research = ProspectResearch::find($this->research_id);
            if ($research) {
                if ((int) $research->merek_id !== $merekId) {
                    $validator->errors()->add('research_id', 'Dokumen riset bukan milik Brand prospek yang bersangkutan.');
                }
                if ((int) $research->prospek_id !== (int) $lead->id) {
                    $validator->errors()->add('research_id', 'Dokumen riset tidak ditujukan untuk prospek ini.');
                }
                if ($research->status !== 'approved' || !$research->is_locked) {
                    $validator->errors()->add('research_id', 'Hanya dokumen riset yang telah disetujui dan terkunci yang sah diajukan penawaran.');
                }
            }

            if ($this->filled('assigned_user_id')) {
                $assignedUser = User::find($this->assigned_user_id);
                if (!$assignedUser || !$assignedUser->isActive() || !$assignedUser->canAccessBrand($merekId)) {
                    $validator->errors()->add('assigned_user_id', 'Staf sales yang ditugaskan harus berstatus aktif dan memiliki wewenang pada Brand terkait.');
                }
            }

            if (is_array($this->items)) {
                foreach ($this->items as $idx => $item) {
                    $product = Product::find($item['product_id'] ?? null);
                    if ($product) {
                        if ((int) $product->merek_id !== $merekId) {
                            $validator->errors()->add("items.{$idx}.product_id", "Produk '{$product->nama}' bukan bagian dari Brand yang sama.");
                        }
                        if (!in_array($product->status, ['active', 'published'])) {
                            $validator->errors()->add("items.{$idx}.product_id", "Produk '{$product->nama}' tidak aktif/terbit untuk penawaran.");
                        }
                    }

                    if (!empty($item['product_variant_id'])) {
                        $variant = ProductVariant::find($item['product_variant_id']);
                        if ($variant && (int) $variant->produk_id != ($item['product_id'] ?? null)) {
                            $validator->errors()->add("items.{$idx}.product_variant_id", "Varian produk tidak cocok dengan produk induk yang dipilih.");
                        }
                    }

                    if (!empty($item['need_id']) && $research) {
                        $need = ResearchNeed::find($item['need_id']);
                        if ($need && (int) $need->riset_prospek_id !== (int) $research->id) {
                            $validator->errors()->add("items.{$idx}.need_id", "Temuan kebutuhan tidak berasal dari riset prospek ini.");
                        }
                    }
                }
            }
        });
    }
}
