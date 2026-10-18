<?php

namespace App\Http\Requests\SuperAdmin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreResearchScoringWeightRequest extends FormRequest
{
    /** Menentukan apakah pengguna diizinkan mengelola bobot penilaian. */
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isSuperAdmin();
    }

    /** Aturan validasi set bobot penilaian skor kecocokan. */
    public function rules(): array
    {
        return [
            'scope_type' => ['required', 'in:global,brand'],
            'brand_id' => [
                'nullable',
                'required_if:scope_type,brand',
                'integer',
                Rule::exists('merek', 'id'),
            ],
            'factors' => ['required', 'array', 'min:1'],
            'factors.*.factor_key' => ['required', 'string', 'max:50'],
            'factors.*.factor_label' => ['required', 'string', 'max:100'],
            'factors.*.weight_percentage' => ['required', 'numeric', 'min:0.01', 'max:100'],
            'factors.*.description' => ['nullable', 'string', 'max:255'],
        ];
    }

    /** Memastikan total bobot tepat 100% dan tidak ada duplikasi faktor. */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($this->filled('factors') && is_array($this->factors)) {
                $total = 0.0;
                $keys = [];

                foreach ($this->factors as $index => $factor) {
                    $key = $factor['factor_key'] ?? '';
                    if (in_array($key, $keys, true)) {
                        $validator->errors()->add("factors.{$index}.factor_key", "Kunci faktor '{$key}' terduplikasi dalam satu set konfigurasi.");
                    }
                    $keys[] = $key;
                    $total += (float) ($factor['weight_percentage'] ?? 0);
                }

                if (abs($total - 100.0) > 0.01) {
                    $validator->errors()->add('factors', "Total persentase bobot harus tepat 100.00% (saat ini terhitung {$total}%).");
                }
            }
        });
    }

    /** Pesan kesalahan kustom berbahasa Indonesia. */
    public function messages(): array
    {
        return [
            'scope_type.required' => 'Cakupan konfigurasi wajib dipilih.',
            'brand_id.required_if' => 'Brand wajib dipilih jika cakupan adalah brand.',
            'factors.required' => 'Daftar faktor penilaian wajib diisi.',
            'factors.min' => 'Minimal harus terdapat 1 faktor penilaian.',
            'factors.*.factor_key.required' => 'Kunci identifikasi faktor wajib diisi.',
            'factors.*.factor_label.required' => 'Label faktor wajib diisi.',
            'factors.*.weight_percentage.required' => 'Persentase bobot wajib diisi.',
        ];
    }
}
