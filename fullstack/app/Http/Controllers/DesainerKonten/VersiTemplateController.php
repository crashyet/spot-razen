<?php

namespace App\Http\Controllers\DesainerKonten;

use App\Http\Controllers\Controller;
use App\Models\MarketingTemplate;
use App\Models\MarketingTemplateVersion;
use App\Services\KepatuhanKontenService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class VersiTemplateController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        protected KepatuhanKontenService $kepatuhanService
    ) {}

    /** Menampilkan seluruh daftar riwayat versi untuk suatu template pemasaran. */
    public function index(MarketingTemplate $template): View
    {
        $this->authorize('view', $template);

        $template->load(['brand']);
        $versions = $template->versions()->with('creator')->paginate(10);

        return view('desainer_konten.template_pemasaran.versi.index', compact('template', 'versions'));
    }

    /** Menampilkan pratinjau konten dari snapshot versi historis tertentu. */
    public function show(MarketingTemplate $template, MarketingTemplateVersion $version): View
    {
        $this->authorize('view', $template);

        abort_if($version->template_pemasaran_id !== $template->id, 404);

        $version->load('creator');
        $template->load('brand');

        return view('desainer_konten.template_pemasaran.versi.show', compact('template', 'version'));
    }

    /** Memulihkan versi historis menjadi versi aktif baru tanpa menimpa histori (LP-02). */
    public function restore(Request $request, MarketingTemplate $template, MarketingTemplateVersion $version): RedirectResponse
    {
        $this->authorize('restoreVersion', $template);

        abort_if($version->template_pemasaran_id !== $template->id, 404);

        $user = $request->user();

        DB::transaction(function () use ($template, $version, $user) {
            // U10: Gunakan lockForUpdate untuk mencegah konflik nomor versi antara dua editor
            $lockedTemplate = MarketingTemplate::where('id', $template->id)->lockForUpdate()->first();
            $maxVersion = (int) $lockedTemplate->versions()->max('nomor_versi');
            $nomorVersiBaru = max($lockedTemplate->versi, $maxVersion) + 1;

            // Perbarui template aktif dengan muatan lengkap dari versi yang dipulihkan (U10)
            $lockedTemplate->update([
                'judul' => $version->judul,
                'tajuk_utama' => $version->tajuk_utama,
                'ajakan_bertindak' => $version->ajakan_bertindak,
                'isi_konten' => $version->isi_konten,
                'susunan_blok' => $version->susunan_blok,
                'item_faq' => $version->item_faq,
                'versi' => $nomorVersiBaru,
                'status' => 'draft',
                'status_kepatuhan' => 'pending',
                'catatan_kepatuhan' => "Pemulihan dari Versi {$version->nomor_versi}. Menunggu verifikasi kepatuhan baru.",
                'ditinjau_oleh_id' => null,
                'ditinjau_pada' => null,
            ]);

            // Buat record versi baru yang mencatat peristiwa pemulihan
            MarketingTemplateVersion::create([
                'template_pemasaran_id' => $lockedTemplate->id,
                'nomor_versi' => $nomorVersiBaru,
                'judul' => $version->judul,
                'tajuk_utama' => $version->tajuk_utama,
                'ajakan_bertindak' => $version->ajakan_bertindak,
                'isi_konten' => $version->isi_konten,
                'susunan_blok' => $version->susunan_blok,
                'item_faq' => $version->item_faq,
                'catatan_perubahan' => "Pemulihan konten dari Versi {$version->nomor_versi}.",
                'dibuat_oleh_id' => $user->id,
            ]);
        });

        // Pindai kepatuhan pada konten yang dipulihkan
        $this->kepatuhanService->periksa($template);

        return redirect()->route('desainer_konten.template_pemasaran.show', $template)
            ->with('pesan_sukses', "Konten dari Versi {$version->nomor_versi} berhasil dipulihkan sebagai Versi aktif {$template->versi}.");
    }
}
