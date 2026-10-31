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
            str_contains($raw, 'chat') || str_contains($raw, 'permintaan') || str_contains($raw, 'user') => 'user_request',
            str_contains($raw, 'telepon') || str_contains($raw, 'call') || str_contains($raw, 'cs') => 'customer_service_call',
            str_contains($raw, 'form') || str_contains($raw, 'web') => 'explicit_form',
            str_contains($raw, 'kontrak') || str_contains($raw, 'surat') => 'written_contract',
            str_contains($raw, 'unsubscribe') || str_contains($raw, 'link') || str_contains($raw, 'henti') => 'unsubscribe_link',
            str_contains($raw, 'manual') => 'manual_verified',
            default => $raw,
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
            'evidence' => ['required_if:status,granted', 'nullable', 'string', 'min:10', 'max:1000'],
        ];
    }

    /** Pesan kustom validasi bukti izin kontak. */
    public function messages(): array
    {
        return [
            'evidence.required_if' => 'Bukti persetujuan sah (teks izin, klausul persetujuan, atau referensi tertulis) wajib disertakan saat memberikan status granted.',
            'evidence.min' => 'Bukti persetujuan harus memuat keterangan jelas minimal 10 karakter.',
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
                // S13: Menolak bukti palsu, dummy, atau teks pengujian
                $evidence = strtolower(trim((string) $this->input('evidence')));
                $blacklisted = ['dummy', 'test1', 'testing', 'palsu', 'asdfg', 'admin', 'contoh', 'sample', 'fake', 'null'];
                foreach ($blacklisted as $bad) {
                    if (str_contains($evidence, $bad)) {
                        $validator->errors()->add('evidence', 'Bukti persetujuan tidak boleh berupa teks pengujian atau kata semu dummy.');
                        break;
                    }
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
