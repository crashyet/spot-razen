<?php

namespace App\Http\Requests\StafRisetData;

use App\Models\Lead;
use App\Models\ResearchTemplate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProspectResearchRequest extends FormRequest
{
    /** Menentukan apakah pengguna diizinkan membuat permintaan ini. */
    public function authorize(): bool
    {
        return $this->user() && $this->user()->can('create', \App\Models\ProspectResearch::class);
    }

    /** Aturan validasi pembuatan dokumen riset prospek baru. */
    public function rules(): array
    {
        return [
            'lead_id' => [
                'required',
                'integer',
                Rule::exists('prospek', 'id'),
            ],
            'template_id' => [
                'required',
                'integer',
                Rule::exists('template_riset', 'id')->where('apakah_aktif', true),
            ],
            'title' => ['required', 'string', 'max:200'],
            'research_date' => ['required', 'date'],
            'executive_summary' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ];
    }

    /** Menambahkan validasi tambahan untuk kesesuaian brand dan aksesibilitas template. */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($this->filled('lead_id')) {
                $lead = Lead::find($this->lead_id);
                if (!$lead) {
                    return;
                }

                // Periksa hak akses pengguna ke brand lead
                if (!$this->user()->canAccessBrand($lead->brand_id)) {
                    $validator->errors()->add('lead_id', 'Anda tidak memiliki hak akses ke Brand dari prospek yang dipilih.');
                }

                // Periksa kesesuaian template dengan brand lead
                if ($this->filled('template_id')) {
                    $template = ResearchTemplate::find($this->template_id);
                    if ($template && $template->scope_type === 'brand' && $template->brand_id !== $lead->brand_id) {
                        $validator->errors()->add('template_id', 'Template khusus ini bukan milik Brand prospek yang bersangkutan.');
                    }
                }
            }
        });
    }

    /** Pesan kesalahan kustom berbahasa Indonesia. */
    public function messages(): array
    {
        return [
            'lead_id.required' => 'Prospek lead wajib dipilih.',
            'lead_id.exists' => 'Prospek lead yang dipilih tidak valid.',
            'template_id.required' => 'Template riset wajib dipilih.',
            'template_id.exists' => 'Template riset tidak ditemukan atau sedang nonaktif.',
            'title.required' => 'Judul riset wajib diisi.',
            'title.max' => 'Judul riset maksimal 200 karakter.',
            'research_date.required' => 'Tanggal riset wajib diisi.',
            'research_date.date' => 'Format tanggal riset tidak valid.',
        ];
    }
}
