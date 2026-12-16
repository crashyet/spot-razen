<?php

namespace App\Http\Requests\StafRisetData;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProspectResearchRequest extends FormRequest
{
    /** Menentukan apakah pengguna diizinkan memperbarui dokumen riset ini. */
    public function authorize(): bool
    {
        $research = $this->route('riset');
        if (! $research instanceof \App\Models\ProspectResearch) {
            $research = \App\Models\ProspectResearch::find($research);
        }

        return $research && $this->user() && $this->user()->can('update', $research);
    }

    /** Membuang baris temuan kosong dan mengisi prioritas bawaan sebelum validasi. */
    protected function prepareForValidation(): void
    {
        $saring = fn (string $key, string $wajib) => array_values(array_filter(
            (array) $this->input($key, []),
            fn ($row) => is_array($row) && (filled($row[$wajib] ?? null) || filled($row['id'] ?? null))
        ));

        $needs = array_map(fn ($row) => $row + ['priority_level' => 'medium'], $saring('needs', 'need_statement'));

        $this->merge([
            'needs' => $needs,
            'sources' => $saring('sources', 'title'),
            'recommendations' => $saring('recommendations', 'product_id'),
        ]);
    }

    /** Aturan validasi pembaruan draf riset prospek. */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'research_date' => ['required', 'date'],
            'executive_summary' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],

            // Jawaban kuesioner
            'answers' => ['nullable', 'array'],
            'answers.*.question_id' => ['required_with:answers', 'integer'],
            'answers.*.answer_text' => ['nullable', 'string'],
            'answers.*.score_value' => ['nullable', 'numeric', 'min:0', 'max:100'],

            // Kebutuhan dan Fakta
            'needs' => ['nullable', 'array'],
            'needs.*.id' => ['nullable', 'integer'],
            'needs.*.category' => ['required_with:needs', 'string', 'max:50'],
            'needs.*.statement_type' => ['required_with:needs', 'in:fact,assumption'],
            'needs.*.need_statement' => ['required_with:needs', 'string'],
            'needs.*.priority_level' => ['required_with:needs', 'in:low,medium,high,critical'],
            'needs.*.confidence_level' => ['required_with:needs', 'in:low,medium,high'],
            'needs.*.validation_status' => ['required_with:needs', 'in:unverified,verified,disproved'],
            'needs.*.evidence_summary' => ['nullable', 'string'],
            'needs.*.validation_notes' => ['nullable', 'string'],

            // Sumber data dan bukti
            'sources' => ['nullable', 'array'],
            'sources.*.id' => ['nullable', 'integer'],
            'sources.*.need_id' => ['nullable', 'integer'],
            'sources.*.source_type' => ['required_with:sources', 'in:official_website,social_media,annual_report,news_press,direct_interview,regulatory_filing,other'],
            'sources.*.title' => ['required_with:sources', 'string', 'max:200'],
            'sources.*.url_or_reference' => ['required_with:sources', 'string', 'max:500'],
            'sources.*.publication_date' => ['nullable', 'date'],
            'sources.*.retrieval_date' => ['required_with:sources', 'date'],
            'sources.*.extracted_data_snippet' => ['required_with:sources', 'string'],
            'sources.*.credibility_score' => ['required_with:sources', 'in:high,medium,low'],

            // Rekomendasi produk
            'recommendations' => ['nullable', 'array'],
            'recommendations.*.id' => ['nullable', 'integer'],
            'recommendations.*.product_id' => ['required_with:recommendations', 'integer'],
            'recommendations.*.need_id' => ['nullable', 'integer'],
            'recommendations.*.match_reason' => ['required_with:recommendations', 'string'],
            'recommendations.*.estimated_value' => ['nullable', 'numeric', 'min:0'],
            'recommendations.*.priority_score' => ['nullable', 'integer', 'min:1'],
            'recommendations.*.is_active' => ['nullable', 'boolean'],
        ];
    }

    /** Validasi kesesuaian brand produk rekomendasi. */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $research = $this->route('riset');
            if (! $research instanceof \App\Models\ProspectResearch) {
                $research = \App\Models\ProspectResearch::find($research);
            }
            if (! $research) {
                return;
            }

            if ($this->filled('recommendations')) {
                foreach ($this->recommendations as $index => $rec) {
                    if (!empty($rec['product_id'])) {
                        $product = Product::find($rec['product_id']);
                        if (!$product || $product->brand_id !== $research->brand_id || $product->status !== 'active') {
                            $validator->errors()->add(
                                "recommendations.{$index}.product_id",
                                "Produk rekomendasi harus berstatus aktif dan terdaftar pada Brand yang sama dengan prospek ({$research->brand->name})."
                            );
                        }
                    }
                }
            }
        });
    }

    /** Pesan kesalahan kustom berbahasa Indonesia. */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul riset wajib diisi.',
            'research_date.required' => 'Tanggal riset wajib diisi.',
            'needs.*.need_statement.required_with' => 'Pernyataan kebutuhan/fakta wajib diisi.',
            'sources.*.title.required_with' => 'Judul sumber bukti wajib diisi.',
            'sources.*.url_or_reference.required_with' => 'Tautan atau referensi sitasi sumber wajib diisi.',
            'recommendations.*.product_id.required_with' => 'Produk rekomendasi wajib dipilih.',
            'recommendations.*.match_reason.required_with' => 'Alasan kecocokan produk wajib diisi.',
        ];
    }
}
