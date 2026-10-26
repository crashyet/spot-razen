<?php

namespace App\Http\Requests\SuperAdmin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreResearchTemplateRequest extends FormRequest
{
    /** Menentukan apakah pengguna diizinkan membuat template riset. */
    public function authorize(): bool
    {
        return $this->user() && $this->user()->can('create', \App\Models\ResearchTemplate::class);
    }

    /** Aturan validasi pembuatan template riset. */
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
            'code' => ['required', 'string', 'max:50', 'unique:template_riset,kode'],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'target_industry' => ['nullable', 'string', 'max:100'],
            'is_active' => ['nullable', 'boolean'],

            // Pertanyaan template
            'questions' => ['nullable', 'array'],
            'questions.*.section_name' => ['required_with:questions', 'string', 'max:100'],
            'questions.*.question_text' => ['required_with:questions', 'string'],
            'questions.*.field_type' => ['required_with:questions', 'in:text,textarea,select,radio,checkbox,number'],
            'questions.*.options' => ['nullable', 'string'], // Dipisahkan koma atau baris baru
            'questions.*.scoring_factor_key' => ['nullable', 'string', 'max:50'],
            'questions.*.weight_contribution' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'questions.*.is_mandatory' => ['nullable', 'boolean'],
        ];
    }

    /** Pesan kesalahan kustom berbahasa Indonesia. */
    public function messages(): array
    {
        return [
            'scope_type.required' => 'Cakupan template wajib dipilih (global atau brand).',
            'brand_id.required_if' => 'Brand wajib dipilih jika cakupan template adalah brand.',
            'code.required' => 'Kode template wajib diisi.',
            'code.unique' => 'Kode template sudah digunakan.',
            'title.required' => 'Judul template wajib diisi.',
            'questions.*.section_name.required_with' => 'Nama kelompok/seksi pertanyaan wajib diisi.',
            'questions.*.question_text.required_with' => 'Teks pertanyaan wajib diisi.',
        ];
    }
}
