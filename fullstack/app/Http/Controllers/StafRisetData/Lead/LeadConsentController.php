<?php

namespace App\Http\Controllers\StafRisetData\Lead;

use App\Http\Controllers\Controller;
use App\Http\Requests\StafRisetData\StoreLeadConsentRequest;
use App\Models\AuditLog;
use App\Models\Lead;
use App\Models\LeadConsent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class LeadConsentController extends Controller
{
    /** Mencatat riwayat persetujuan atau penolakan izin kontak baru dengan timestamp server tepercaya (S13). */
    public function store(StoreLeadConsentRequest $request, Lead $lead): RedirectResponse
    {
        $this->authorize('update', $lead);

        $validated = $request->validated();
        $user = $request->user();

        DB::transaction(function () use ($lead, $validated, $user) {
            $evidence = $validated['evidence'] ?? null;
            if (!empty($validated['clause_version'])) {
                $evidence = "[Klausul: {$validated['clause_version']}] " . ($evidence ?: '');
            }

            // S13: Catat ke buku besar izin dengan server timestamp kini (now())
            LeadConsent::create([
                'lead_id' => $lead->id,
                'merek_id' => $lead->brand_id,
                'recorded_by' => $user->id,
                'channel' => $validated['channel'],
                'status' => $validated['status'],
                'source' => $validated['source'],
                'evidence' => $evidence,
                'effective_at' => now(),
            ]);

            // Perbarui snapshot izin pada entitas prospek utama
            if ($validated['channel'] === 'whatsapp') {
                $lead->whatsapp_consent_status = $validated['status'];
            } elseif ($validated['channel'] === 'email') {
                $lead->email_consent_status = $validated['status'];
            }
            $lead->save();

            AuditLog::record(
                action: 'record_lead_consent',
                auditable: $lead,
                description: 'Pencatatan riwayat izin kontak',
                newValues: ['channel' => $validated['channel'], 'status' => $validated['status']]
            );
        });

        return back()->with('status', "Status izin kontak kanal {$validated['channel']} berhasil diperbarui.");
    }
}
