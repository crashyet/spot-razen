<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Models\MarketingTemplate;
use Illuminate\View\View;

class LandingCampaignController extends Controller
{
    /** Menampilkan halaman materi kampanye pemasaran yang dipublikasikan (R07). */
    public function show(string $slug): View
    {
        /** @var MarketingTemplate $template */
        $template = MarketingTemplate::with(['brand', 'product'])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        // R07: Jika produk terkait sedang dijeda, blokir penayangan publik
        if ($template->product && (bool) $template->product->apakah_dijeda) {
            abort(404, 'Materi kampanye ini sedang tidak aktif.');
        }

        return view('landing.kampanye_publik', compact('template'));
    }
}

