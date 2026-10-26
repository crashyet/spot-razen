<?php

namespace App\Http\Controllers\StafRisetData\Riset;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\ProspectResearch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengajuanRisetController extends Controller
{
    /** Mengajukan draf riset untuk ditinjau oleh manajer riset atau pemasaran. */
    public function __invoke(Request $request, ProspectResearch $riset): RedirectResponse
    {
        $this->authorize('submit', $riset);

        // Validasi: pastikan fakta terbukti memiliki sumber referensi
        $unreferencedFacts = $riset->needs()
            ->where('tipe_pernyataan', 'fact')
            ->whereDoesntHave('sources')
            ->count();

        if ($unreferencedFacts > 0) {
            return back()->withErrors([
                'submit' => "Pengajuan ditolak: Terdapat {$unreferencedFacts} pernyataan fakta yang belum memiliki rujukan sumber bukti. Setiap fakta wajib didukung bukti valid.",
            ]);
        }

        DB::transaction(function () use ($request, $riset) {
            $riset->update([
                'status' => 'submitted',
                'submitted_at' => now(),
            ]);

            AuditLog::record(
                action: 'submit_review',
                auditable: $riset,
                description: "Mengajukan riset prospek {$riset->research_number} untuk peninjauan manajer.",
                oldValues: ['status' => 'draft'],
                newValues: ['status' => 'submitted']
            );
        });

        return redirect()->route('staf_riset_data.riset.show', $riset)
            ->with('status', "Dokumen riset {$riset->research_number} berhasil diajukan untuk peninjauan.");
    }
}
