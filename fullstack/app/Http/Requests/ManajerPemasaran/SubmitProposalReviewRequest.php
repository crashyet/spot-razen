<?php

namespace App\Http\Requests\ManajerPemasaran;

use App\Models\SolutionProposal;
use Illuminate\Foundation\Http\FormRequest;

class SubmitProposalReviewRequest extends FormRequest
{
    /** Menentukan otorisasi review proposal oleh manajer. */
    public function authorize(): bool
    {
        $proposal = $this->route('proposal');
        if (!($proposal instanceof SolutionProposal)) {
            $proposal = SolutionProposal::find($proposal);
        }

        return $proposal && $this->user() && $this->user()->can('review', $proposal);
    }

    /** Aturan validasi input review keputusan proposal. */
    public function rules(): array
    {
        return [
            'action' => ['required', 'string', 'in:approved,request_revision,rejected'],
            'review_notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
