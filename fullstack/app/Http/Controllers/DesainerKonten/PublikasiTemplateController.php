<?php

namespace App\Http\Controllers\DesainerKonten;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\MarketingTemplate;
use App\Services\KepatuhanKontenService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PublikasiTemplateController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        protected KepatuhanKontenService $kepatuhanService
    ) {}

    /** Menyetujui template pemasaran yang telah memenuhi aturan kepatuhan (U08, R07). */
    public function approve(Request $request, MarketingTemplate $template): RedirectResponse
    {
        $this->authorize('approve', $template);

        // Jalankan pemindaian kepatuhan konten
        $hasil = $this->kepatuhanService->periksa($template);
        if (! $hasil['apakah_lolos'] && $template->status_kepatuhan !== 'exception_granted') {
            return back()->withErrors([
                'kepatuhan' => 'Template tidak dapat disetujui karena masih memiliki pelanggaran aturan klaim tanpa dispensasi resmi.',
            ]);
        }

        $user = $request->user();

        $template->update([
            'status' => 'approved',
            'ditinjau_oleh_id' => $user->id,
            'ditinjau_pada' => now(),
            'catatan_kepatuhan' => 'Disetujui oleh ' . $user->name . ' pada ' . now()->toFormattedDateString(),
        ]);

        AuditLog::record('template_approved', $template, "Template '{$template->judul}' disetujui oleh {$user->name}.", null, [
            'template_id' => $template->id,
            'versi' => $template->versi,
            'status' => 'approved',
        ]);

        return back()->with('pesan_sukses', "Template '{$template->judul}' berhasil disetujui.");
    }

    /** Menolak template pemasaran dengan alasan yang jelas (U08). */
    public function reject(Request $request, MarketingTemplate $template): RedirectResponse
    {
        $this->authorize('reject', $template);

        $validated = $request->validate([
            'alasan' => ['required', 'string', 'max:500'],
        ]);

        $user = $request->user();

        $template->update([
            'status' => 'rejected',
            'ditinjau_oleh_id' => $user->id,
            'ditinjau_pada' => now(),
            'catatan_kepatuhan' => 'Ditolak: ' . $validated['alasan'],
        ]);

        AuditLog::record('template_rejected', $template, "Template '{$template->judul}' ditolak oleh {$user->name}.", null, [
            'template_id' => $template->id,
            'alasan' => $validated['alasan'],
        ]);

        return back()->with('pesan_sukses', "Template '{$template->judul}' telah ditolak dengan catatan evaluasi.");
    }

    /** Mempublikasikan template pemasaran yang telah disetujui ke halaman publik (R07). */
    public function publish(Request $request, MarketingTemplate $template): RedirectResponse
    {
        $this->authorize('publish', $template);

        // R07: Hanya template berstatus 'approved' yang sah untuk diterbitkan
        if ($template->status !== 'approved') {
            return back()->withErrors([
                'publikasi' => 'Hanya template yang telah disetujui secara resmi yang dapat dipublikasikan.',
            ]);
        }

        // LP-08: Pemeriksaan kepatuhan kebijakan periklanan & klaim sebelum terbit ke publik
        $hasil = $this->kepatuhanService->periksa($template);
        if (! $hasil['apakah_lolos'] && $template->status_kepatuhan !== 'exception_granted') {
            return back()->withErrors([
                'publikasi' => 'Materi tidak dapat dipublikasikan karena melanggar aturan klaim atau kebijakan periklanan tanpa dispensasi resmi.',
            ]);
        }

        // R07: Produk jeda dilarang dipublikasikan secara tidak sah
        if ($template->product && (bool) $template->product->apakah_dijeda) {
            return back()->withErrors([
                'publikasi' => "Produk '{$template->product->nama}' sedang dalam status jeda. Publikasi materi pemasaran ditolak.",
            ]);
        }

        $user = $request->user();

        $template->update([
            'status' => 'published',
        ]);

        AuditLog::record('template_published', $template, "Template '{$template->judul}' dipublikasikan oleh {$user->name}.", null, [
            'template_id' => $template->id,
            'versi' => $template->versi,
            'slug' => $template->slug,
        ]);

        return back()->with('pesan_sukses', "Template '{$template->judul}' berhasil dipublikasikan.");
    }

    /** Menarik publikasi template pemasaran dari halaman publik (R07). */
    public function unpublish(Request $request, MarketingTemplate $template): RedirectResponse
    {
        $this->authorize('unpublish', $template);

        $user = $request->user();

        $template->update([
            'status' => 'archived',
        ]);

        AuditLog::record('template_unpublished', $template, "Publikasi template '{$template->judul}' ditarik oleh {$user->name}.", null, [
            'template_id' => $template->id,
            'status' => 'archived',
        ]);

        return back()->with('pesan_sukses', "Publikasi template '{$template->judul}' berhasil ditarik.");
    }
}

