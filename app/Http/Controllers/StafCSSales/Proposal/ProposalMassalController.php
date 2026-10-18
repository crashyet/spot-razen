<?php

namespace App\Http\Controllers\StafCSSales\Proposal;

use App\Http\Controllers\Controller;
use App\Models\Segment;
use App\Services\ProposalMassalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProposalMassalController extends Controller
{
    /** Menghasilkan draf proposal massal untuk prospek dalam segmen (PR-09). */
    public function store(Request $request, ProposalMassalService $service): RedirectResponse
    {
        $validated = $request->validate([
            'segment_id' => ['required', 'integer', 'exists:segmen,id'],
            'judul_awalan' => ['nullable', 'string', 'max:150'],
            'berlaku_hingga' => ['nullable', 'date', 'after_or_equal:today'],
        ]);

        $segment = Segment::findOrFail($validated['segment_id']);
        $result = $service->generateForSegment($segment, $validated, $request->user());

        $pesan = "Pembuatan proposal massal selesai. {$result['berhasil']} draf proposal berhasil dibuat, {$result['dilewati']} prospek dilewati (sudah memiliki proposal aktif).";

        return back()->with('status', $pesan);
    }
}
