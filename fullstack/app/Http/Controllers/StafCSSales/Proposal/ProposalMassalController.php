<?php

namespace App\Http\Controllers\StafCSSales\Proposal;

use App\Http\Controllers\Controller;
use App\Models\Segment;
use App\Services\ProposalMassalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProposalMassalController extends Controller
{
    /** Menghasilkan draf proposal massal untuk prospek dalam segmen (PR-09, C08, C09). */
    public function store(Request $request, ProposalMassalService $service): RedirectResponse
    {
        $validated = $request->validate([
            'segment_id' => ['required', 'integer', 'exists:segmen,id'],
            'title' => ['nullable', 'string', 'max:150'],
            'judul_awalan' => ['nullable', 'string', 'max:150'],
            'valid_days' => ['nullable', 'integer', 'min:1', 'max:365'],
            'berlaku_hingga' => ['nullable', 'date', 'after_or_equal:today'],
            'notes' => ['nullable', 'string'],
        ]);

        $segment = Segment::findOrFail($validated['segment_id']);
        $result = $service->generateForSegment($segment, $validated, $request->user());

        $pesan = "Pembuatan proposal massal selesai. {$result['berhasil']} draf proposal berhasil dibuat, {$result['dilewati']} prospek dilewati.";
        if (!empty($result['kegagalan'])) {
            $rincian = collect($result['kegagalan'])->map(fn ($k) => "{$k['nama']} ({$k['alasan']})")->implode(', ');
            $pesan .= " Rincian dilewati: {$rincian}.";
        }

        return back()->with('status', $pesan)->with('bulk_result', $result);
    }
}
