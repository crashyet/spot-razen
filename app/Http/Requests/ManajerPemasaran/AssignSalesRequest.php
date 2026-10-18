<?php

namespace App\Http\Requests\ManajerPemasaran;

use App\Models\SolutionProposal;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class AssignSalesRequest extends FormRequest
{
    /** Menentukan otorisasi penugasan sales. */
    public function authorize(): bool
    {
        $proposal = $this->route('proposal');
        if (!($proposal instanceof SolutionProposal)) {
            $proposal = SolutionProposal::find($proposal);
        }

        return $proposal && $this->user() && (
            $this->user()->isSuperAdmin() ||
            $this->user()->hasRole(\App\Enums\Role::MANAJER_PEMASARAN)
        ) && $this->user()->canAccessBrand($proposal->brand_id);
    }

    /** Aturan validasi penugasan sales. */
    public function rules(): array
    {
        return [
            'assigned_user_id' => ['required', 'integer', 'exists:users,id'],
        ];
    }

    /** Validasi keselarasan akses brand staf sales yang ditugaskan. */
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

            $user = User::find($this->assigned_user_id);
            if (!$user || !$user->isActive() || !$user->canAccessBrand($proposal->brand_id)) {
                $validator->errors()->add('assigned_user_id', 'Staf yang ditugaskan harus berstatus aktif dan memiliki wewenang pada Brand proposal ini.');
            }
        });
    }
}
