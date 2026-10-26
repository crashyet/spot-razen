<?php

namespace App\Http\Requests\ManajerPemasaran;

use Illuminate\Foundation\Http\FormRequest;

class SubmitResearchReviewRequest extends FormRequest
{
    /** Menentukan apakah pengguna diizinkan melakukan review riset ini. */
    public function authorize(): bool
    {
        $research = $this->route('riset');
        if (! $research instanceof \App\Models\ProspectResearch) {
            $research = \App\Models\ProspectResearch::find($research);
        }

        return $research && $this->user() && $this->user()->can('review', $research);
    }

    /** Aturan validasi keputusan review riset. */
    public function rules(): array
    {
        return [
            'action' => ['required', 'in:approved,request_revision,rejected'],
            'review_notes' => ['required_if:action,request_revision,rejected', 'nullable', 'string', 'max:2000'],
        ];
    }

    /** Pesan kesalahan kustom berbahasa Indonesia. */
    public function messages(): array
    {
        return [
            'action.required' => 'Tindakan keputusan review wajib dipilih.',
            'action.in' => 'Pilihan keputusan review tidak valid.',
            'review_notes.required_if' => 'Catatan ulasan wajib diisi jika meminta revisi atau menolak riset.',
        ];
    }
}
