<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\GlobalBlock;
use App\Models\Lead;
use App\Models\LeadConsent;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class EmailUnsubscribeController extends Controller
{
    /** Menampilkan halaman konfirmasi berhenti berlangganan email publik (BC-04). */
    public function show(Lead $lead, string $token): View
    {
        if (! hash_equals($lead->getUnsubscribeToken(), $token)) {
            abort(403, 'Tautan berhenti berlangganan tidak sah atau telah kedaluwarsa.');
        }

        $isUnsubscribed = ($lead->status_persetujuan_email === 'dicabut' || GlobalBlock::isBlocked('email', $lead->email));

        return view('landing.unsubscribe', [
            'lead' => $lead,
            'token' => $token,
            'brand' => $lead->brand,
            'isUnsubscribed' => $isUnsubscribed,
        ]);
    }

    /** Memproses pencabutan izin email dan penambahan ke daftar blokir global (1-Klik Unsubscribe RFC 8058, BC-04). */
    public function unsubscribe(Request $request, Lead $lead, string $token): View|Response
    {
        if (! hash_equals($lead->getUnsubscribeToken(), $token)) {
            abort(403, 'Tautan berhenti berlangganan tidak sah atau telah kedaluwarsa.');
        }

        // 1. Cabut izin persetujuan email prospek
        $lead->update([
            'status_persetujuan_email' => 'dicabut',
        ]);

        // 2. Catat penarikan izin pada log persetujuan PDP (SG-06)
        LeadConsent::create([
            'prospek_id' => $lead->id,
            'merek_id' => $lead->merek_id,
            'kanal' => 'email',
            'status_persetujuan' => 'withdrawn',
            'waktu_persetujuan' => now(),
            'catatan' => 'Berhenti berlangganan melalui tautan 1-klik email (RFC 8058 / BC-04)',
        ]);

        // 3. Masukkan ke daftar blokir global email (SG-07, BC-07)
        if (! empty($lead->email)) {
            GlobalBlock::firstOrCreate([
                'tipe_blokir' => 'email',
                'nilai_pengenal' => strtolower(trim($lead->email)),
            ], [
                'alasan' => 'Permintaan berhenti berlangganan 1-klik email (BC-04)',
                'sumber' => 'unsubscribe_link',
            ]);
        }

        // 4. Catat pada Audit Log
        AuditLog::record(
            action: 'email_unsubscribe_1_click',
            auditable: $lead,
            description: "Prospek {$lead->nama} ({$lead->email}) berhasil berhenti berlangganan dari seluruh email pemasaran."
        );

        // Jika dipanggil oleh mail user agent RFC 8058 (One-Click POST)
        if ($request->wantsJson() || $request->input('List-Unsubscribe') === 'One-Click') {
            return response('Unsubscribed successfully', 200, [
                'Content-Type' => 'text/plain',
            ]);
        }

        return view('landing.unsubscribe', [
            'lead' => $lead,
            'token' => $token,
            'brand' => $lead->brand,
            'isUnsubscribed' => true,
            'justUnsubscribed' => true,
        ]);
    }
}
