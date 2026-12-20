<?php

namespace App\Http\Requests\StafRisetData;

use Illuminate\Foundation\Http\FormRequest;

class StoreLeadConsentRequest extends FormRequest
{
    /** Otorisasi pencatatan status persetujuan atau penolakan kontak. */
    public function authorize(): bool
    {
        $lead = $this->route('lead');

        return $lead && $this->user() && $this->user()->canAccessBrand($lead->brand_id);
    }

    /** Menyiapkan data sebelum validasi (normalisasi label sumber). */
    protected function prepareForValidation(): void
    {
        $raw = strtolower(trim((string) $this->input('source')));

        $resolved = match (true) {
            $raw === '' => '',
            in_array($raw, ['explicit_form', 'written_contract', 'customer_service_call', 'paper_form', 'digital_signature', 'user_request', 'unsubscribe_link', 'manual_verified', 'website', 'chat', 'telepon'], true) => $raw,
            str_contains($raw, 'chat') || str_contains($raw, 'wa') || str_contains($raw, 'whatsapp') || str_contains($raw, 'permintaan') || str_contains($raw, 'user') => 'user_request',
            str_contains($raw, 'telepon') || str_contains($raw, 'telp') || str_contains($raw, 'call') || str_contains($raw, 'cs') => 'customer_service_call',
            str_contains($raw, 'form') || str_contains($raw, 'web') || str_contains($raw, 'landing') || str_contains($raw, 'email') => 'explicit_form',
            str_contains($raw, 'kontrak') || str_contains($raw, 'surat') || str_contains($raw, 'mou') || str_contains($raw, 'proposal') => 'written_contract',
            str_contains($raw, 'unsubscribe') || str_contains($raw, 'link') || str_contains($raw, 'henti') || str_contains($raw, 'stop') => 'unsubscribe_link',
            default => 'manual_verified',
        };

        $this->merge(['source' => $resolved]);
    }

    /** Aturan validasi pencatatan persetujuan izin kontak (S13, S14). */
    public function rules(): array
    {
        return [
            'channel' => ['required', 'in:whatsapp,email'],
            'status' => ['required', 'in:granted,revoked,unverified'],
            'source' => ['required', 'string', 'in:explicit_form,written_contract,customer_service_call,paper_form,digital_signature,user_request,unsubscribe_link,manual_verified,website,chat,telepon'],
            'clause_version' => ['nullable', 'string', 'max:50'],
            'evidence' => ['required_if:status,granted', 'nullable', 'string', 'min:5', 'max:1000'],
        ];
    }

    /** Pesan kustom validasi bukti izin kontak. */
    public function messages(): array
    {
        return [
            'evidence.required_if' => 'Bukti persetujuan sah (teks izin, klausul persetujuan, atau referensi tertulis) wajib disertakan saat memberikan status Diizinkan.',
            'evidence.min' => 'Bukti persetujuan harus memuat keterangan jelas minimal 5 karakter.',
            'source.in' => 'Sumber persetujuan harus berasal dari kanal perolehan yang sah.',
        ];
    }

    /** Validasi keselarasan izin dengan daftar blokir global dan pencegahan bukti dummy (S13, S14). */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $lead = $this->route('lead');
            if (!$lead) {
                return;
            }

            if ($this->input('status') === 'granted') {
                // S13: Menolak bukti kosong atau teks acak/palsu yang jelas tidak valid
                $evidence = strtolower(trim((string) $this->input('evidence')));
                $exactInvalid = ['dummy', 'asdfg', 'asdf', 'fake', 'null', 'palsu', '-', 'n/a', 'test'];
                if (in_array($evidence, $exactInvalid, true)) {
                    $validator->errors()->add('evidence', 'Bukti persetujuan harus berupa keterangan referensi yang jelas, bukan kata acak atau placeholder.');
                }

                // S14: Cegah pemberian izin baru jika kontak masuk daftar blokir global
                $channel = $this->input('channel');
                $identifier = ($channel === 'whatsapp')
                    ? ($lead->telepon_ternormalisasi ?: $lead->phone)
                    : ($lead->email_ternormalisasi ?: $lead->email);

                if (\App\Models\GlobalBlock::isBlocked($channel, $identifier)) {
                    $validator->errors()->add('status', 'Kontak ini berada dalam daftar blokir global (global unsubscribe). Hapus pemblokiran global terlebih dahulu sebelum memberikan izin kontak baru.');
                }
            }
        });
    }
}
