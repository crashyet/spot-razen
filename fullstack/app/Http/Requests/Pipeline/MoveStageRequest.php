<?php

namespace App\Http\Requests\Pipeline;

use App\Models\ProductPipelineStage;
use Illuminate\Foundation\Http\FormRequest;

class MoveStageRequest extends FormRequest
{
    /** Menentukan apakah pengguna diotorisasi untuk memindahkan prospek ini. */
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isActive();
    }

    /** Mempersiapkan input sebelum validasi. */
    protected function prepareForValidation(): void
    {
        if ($this->has('catatan_alasan_kalah') && ! $this->has('alasan_kalah')) {
            $this->merge([
                'alasan_kalah' => $this->input('catatan_alasan_kalah'),
            ]);
        }
    }

    /** Aturan validasi pemindahan tahapan prospek. * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string> */
    public function rules(): array
    {
        return [
            'tahapan_id' => ['required', 'integer', 'exists:tahapan_penjualan_produk,id'],
            'nilai_estimasi' => ['nullable', 'numeric', 'min:0'],
            'catatan' => ['nullable', 'string', 'max:1000'],
            'kategori_alasan_kalah' => ['nullable', 'string', 'in:harga_tidak_sesuai,memilih_kompetitor,anggaran_belum_ada,anggaran_belum_tersedia,kebutuhan_berubah,tidak_ada_respons,lainnya'],
            'alasan_kalah' => ['nullable', 'string', 'max:1000'],
            'catatan_alasan_kalah' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /** Pesan kesalahan validasi dalam Bahasa Indonesia. * @return array<string, string> */
    public function messages(): array
    {
        return [
            'tahapan_id.required' => 'Tahapan tujuan wajib dipilih.',
            'tahapan_id.exists' => 'Tahapan tujuan tidak valid atau tidak ditemukan.',
            'kategori_alasan_kalah.in' => 'Kategori alasan kalah yang dipilih tidak valid.',
        ];
    }

    /** Validasi kondisional lanjutan untuk kewajiban alasan kalah (CS-04). */
    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            $stageId = $this->input('tahapan_id');
            if ($stageId) {
                $targetStage = ProductPipelineStage::find($stageId);
                if ($targetStage && $targetStage->requiresLossReason()) {
                    if (! $this->filled('kategori_alasan_kalah')) {
                        $v->errors()->add(
                            'kategori_alasan_kalah',
                            'Kategori alasan kalah wajib dipilih ketika memindahkan prospek ke tahap Kalah.'
                        );
                    }
                }
            }
        });
    }
}
