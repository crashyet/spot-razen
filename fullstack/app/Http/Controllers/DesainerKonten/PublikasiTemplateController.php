<?php

namespace App\Http\Controllers\DesainerKonten;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\MarketingTemplate;
use App\Services\KepatuhanKontenService;
use App\Services\LandingPageSpeedService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PublikasiTemplateController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        protected KepatuhanKontenService $kepatuhanService,
        protected ?LandingPageSpeedService $speedService = null
    ) {
        $this->speedService = $speedService ?: app(LandingPageSpeedService::class);
    }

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

        // LP-10: Pengukuran otomatis kecepatan & LCP mobile via job antrean latar belakang
        $targetUrl = route('kampanye.publik', $template->slug ?: 'template-' . $template->id);
        \App\Jobs\UkurKecepatanLandingPageJob::dispatch($template->id, $targetUrl);

        AuditLog::record('template_published', $template, "Template '{$template->judul}' dipublikasikan oleh {$user->name}.", null, [
            'template_id' => $template->id,
            'versi' => $template->versi,
            'slug' => $template->slug,
            'url_diuji' => $targetUrl,
        ]);

        return back()->with('pesan_sukses', "Template '{$template->judul}' berhasil dipublikasikan. Pengukuran kecepatan mobile nyata (LP-10) diproses di latar belakang.");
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

    /** Mengajukan template pesan ke Meta WhatsApp Business Account untuk persetujuan resmi (BC-02). */
    public function submitToMeta(Request $request, MarketingTemplate $template, \App\Services\WhatsAppService $waService): RedirectResponse
    {
        $this->authorize('publish', $template);

        if ($template->kategori !== 'naskah_pesan') {
            return back()->withErrors(['meta' => 'Hanya template naskah pesan WhatsApp yang dapat diajukan ke Meta.']);
        }

        $validated = $request->validate([
            'kategori_meta' => ['nullable', 'in:MARKETING,UTILITY,AUTHENTICATION'],
            'bahasa' => ['nullable', 'string', 'max:10'],
        ]);

        $category = $validated['kategori_meta'] ?? ($template->meta_kategori ?: 'MARKETING');
        $language = $validated['bahasa'] ?? ($template->meta_bahasa ?: 'id');
        $cleanName = str_replace('-', '_', strtolower($template->slug));

        // Format komponen Meta Template
        $components = [['type' => 'BODY', 'text' => $template->isi_konten]];
        if (!empty($template->tajuk_utama)) {
            array_unshift($components, ['type' => 'HEADER', 'format' => 'TEXT', 'text' => $template->tajuk_utama]);
        }
        if (!empty($template->ajakan_bertindak)) {
            $components[] = [
                'type' => 'BUTTONS',
                'buttons' => [['type' => 'QUICK_REPLY', 'text' => mb_substr($template->ajakan_bertindak, 0, 25)]],
            ];
        }

        $result = $waService->registerTemplate([
            'name' => $cleanName,
            'category' => $category,
            'language' => $language,
            'components' => $components,
        ]);

        if (!$result['success']) {
            return back()->withErrors([
                'meta' => 'Pengajuan template ke Meta gagal: ' . ($result['error'] ?? 'Kesalahan tidak diketahui'),
            ]);
        }

        $template->update([
            'meta_template_id' => $result['template_id'] ?? $template->meta_template_id,
            'meta_kategori' => $category,
            'meta_status' => strtolower($result['status'] ?? 'pending'),
            'meta_bahasa' => $language,
            'meta_disinkronkan_pada' => now(),
        ]);

        AuditLog::record('template_submitted_to_meta', $template, "Template '{$template->judul}' diajukan ke Meta WhatsApp Cloud API.", null, [
            'meta_template_name' => $cleanName,
            'status' => $template->meta_status,
        ]);

        return back()->with('pesan_sukses', "Template '{$template->judul}' berhasil diajukan ke Meta. Status saat ini: " . strtoupper($template->meta_status));
    }

    /** Menyinkronkan status persetujuan template dari Meta WhatsApp Business Account (BC-02). */
    public function syncMetaStatus(Request $request, MarketingTemplate $template, \App\Services\WhatsAppService $waService): RedirectResponse
    {
        $this->authorize('publish', $template);

        $cleanName = str_replace('-', '_', strtolower($template->slug));
        $result = $waService->getTemplateStatus($cleanName);

        if (!$result['success']) {
            return back()->withErrors([
                'meta' => 'Sinkronisasi status dari Meta gagal: ' . ($result['error'] ?? 'Template belum ditemukan'),
            ]);
        }

        $newStatus = strtolower($result['status'] ?? 'unknown');
        $rejectedReason = $result['rejected_reason'] ?? null;

        $template->update([
            'meta_status' => $newStatus,
            'meta_alasan_penolakan' => $rejectedReason,
            'meta_disinkronkan_pada' => now(),
        ]);

        AuditLog::record('template_meta_status_synced', $template, "Status Meta untuk template '{$template->judul}' disinkronkan: " . strtoupper($newStatus));

        return back()->with('pesan_sukses', "Status template Meta berhasil diperbarui: " . strtoupper($newStatus));
    }
}

