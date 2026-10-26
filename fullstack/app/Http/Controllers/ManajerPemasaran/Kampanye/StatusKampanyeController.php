<?php

namespace App\Http\Controllers\ManajerPemasaran\Kampanye;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Campaign;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StatusKampanyeController extends Controller
{
    /** Memperbarui status siklus hidup kampanye pemasaran. */
    public function toggleStatus(Request $request, Campaign $kampanye): RedirectResponse
    {
        $this->authorize('update', $kampanye);

        $targetStatus = $request->input('target_status');
        if (! in_array($targetStatus, ['draft', 'running', 'paused', 'completed'], true)) {
            return back()->withErrors(['status' => 'Status kampanye tidak valid.']);
        }

        if ($targetStatus === 'running' && ! $kampanye->canRun()) {
            return back()->withErrors([
                'status' => 'Kampanye tidak dapat dijalankan karena belum lengkap: ' . implode(', ', $kampanye->missingRequirements()),
            ]);
        }

        $oldStatus = $kampanye->status;
        $kampanye->update(['status' => $targetStatus]);

        AuditLog::record(
            action: 'transition_campaign_status',
            auditable: $kampanye,
            description: "Mengubah status kampanye '{$kampanye->name}' dari {$oldStatus} ke {$targetStatus}",
            oldValues: ['status' => $oldStatus],
            newValues: ['status' => $targetStatus]
        );

        return back()->with('status', "Status kampanye berhasil diubah menjadi {$kampanye->statusLabel()}.");
    }
}
