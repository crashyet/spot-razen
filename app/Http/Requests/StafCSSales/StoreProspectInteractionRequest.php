<?php

namespace App\Http\Requests\StafCSSales;

use App\Models\Lead;
use App\Models\ProspectInteraction;
use App\Models\SolutionProposal;
use Illuminate\Foundation\Http\FormRequest;

class StoreProspectInteractionRequest extends FormRequest
{
    /** Menentukan otorisasi pencatatan komunikasi prospek. */
    public function authorize(): bool
    {
        return $this->user() && $this->user()->can('create', ProspectInteraction::class);
    }

    /** Aturan validasi input interaksi komunikasi prospek. */
    public function rules(): array
    {
        return [
            'lead_id' => ['required', 'integer', 'exists:prospek,id'],
            'proposal_id' => ['nullable', 'integer', 'exists:proposal_solusi,id'],
            'interaction_type' => ['required', 'string', 'in:phone_call,meeting_offline,meeting_online,whatsapp_manual,email_manual,other'],
            'contact_person_name' => ['nullable', 'string', 'max:150'],
            'contact_person_role' => ['nullable', 'string', 'max:100'],
            'interaction_date' => ['required', 'date'],
            'summary' => ['required', 'string'],
            'prospect_sentiment' => ['required', 'string', 'in:very_positive,positive,neutral,hesitant,negative'],
            'next_action' => ['nullable', 'string', 'max:255'],
            'next_follow_up_date' => ['nullable', 'date', 'after_or_equal:today'],
            'is_completed' => ['nullable', 'boolean'],
        ];
    }

    /** Validasi keselarasan proposal dan kepatuhan blokir/izin komunikasi. */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $lead = Lead::find($this->lead_id);
            if (!$lead) {
                return;
            }

            $merekId = (int) $lead->merek_id;

            if (!$this->user()->canAccessBrand($merekId)) {
                $validator->errors()->add('lead_id', 'Akses Brand ditolak: Anda tidak memiliki wewenang pada prospek ini.');
            }

            if ($this->filled('proposal_id')) {
                $proposal = SolutionProposal::find($this->proposal_id);
                if ($proposal && ((int) $proposal->prospek_id !== (int) $lead->id || (int) $proposal->merek_id !== $merekId)) {
                    $validator->errors()->add('proposal_id', 'Proposal yang dipilih tidak cocok dengan prospek atau brand.');
                }
            }

            // Kepatuhan izin kontak khusus komunikasi WhatsApp
            if ($this->interaction_type === 'whatsapp_manual') {
                if ($lead->status_persetujuan_whatsapp !== 'granted') {
                    $validator->errors()->add('interaction_type', "Prospek belum memberikan izin komunikasi WhatsApp (Status Izin: {$lead->status_persetujuan_whatsapp}).");
                }
            }

            // Kepatuhan izin kontak khusus komunikasi Email
            if ($this->interaction_type === 'email_manual') {
                if ($lead->status_persetujuan_email !== 'granted') {
                    $validator->errors()->add('interaction_type', "Prospek belum memberikan izin komunikasi Email (Status Izin: {$lead->status_persetujuan_email}).");
                }
            }
        });
    }
}
