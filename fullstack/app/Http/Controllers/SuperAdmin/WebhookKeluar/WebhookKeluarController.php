<?php

namespace App\Http\Controllers\SuperAdmin\WebhookKeluar;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Brand;
use App\Models\OutgoingWebhook;
use App\Services\OutgoingWebhookService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WebhookKeluarController extends Controller
{
    public function __construct(
        protected OutgoingWebhookService $webhookService
    ) {}

    /**
     * Menampilkan daftar webhook keluar (AK-10).
     */
    public function index(): View
    {
        $webhooks = OutgoingWebhook::with('merek')
            ->latest()
            ->paginate(15);

        $brands = Brand::where('apakah_aktif', true)->orderBy('nama')->get();

        $eventOptions = [
            'order.paid' => 'Pesanan Terbayar Lunas (order.paid)',
            'refund.approved' => 'Pengembalian Dana Disetujui (refund.approved)',
            'lead.created' => 'Lead Baru Dibuat (lead.created)',
            'lead.won' => 'Lead Deal / Menang (lead.won)',
            '*' => 'Semua Event (*)',
        ];

        return view('super_admin.webhook_keluar.index', compact('webhooks', 'brands', 'eventOptions'));
    }

    /**
     * Menyimpan webhook keluar baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'url_tujuan' => 'required|url|max:255',
            'pemicu_event' => 'required|string|max:50',
            'kunci_rahasia' => 'nullable|string|max:100',
            'merek_id' => 'nullable|exists:merek,id',
        ]);

        $validated['apakah_aktif'] = $request->boolean('apakah_aktif', true);

        $webhook = OutgoingWebhook::create($validated);

        AuditLog::record(
            action: 'buat_webhook_keluar',
            auditable: $webhook,
            description: "Webhook keluar [{$webhook->nama}] dibuat menuju {$webhook->url_tujuan} untuk event {$webhook->pemicu_event}."
        );

        return redirect()->route('super_admin.webhook_keluar.index')
            ->with('success', 'Webhook keluar berhasil ditambahkan.');
    }

    /**
     * Uji kirim / ping webhook keluar.
     */
    public function ping(OutgoingWebhook $webhook): RedirectResponse
    {
        $res = $this->webhookService->ping($webhook);

        if ($res['success']) {
            return back()->with('success', "Ping berhasil! Kode status: {$res['status']}.");
        }

        return back()->with('error', "Ping gagal! Status: {$res['status']}. Pesan: " . ($res['error'] ?? 'Periksa URL endpoint'));
    }

    /**
     * Mengaktifkan atau menonaktifkan webhook.
     */
    public function toggle(OutgoingWebhook $webhook): RedirectResponse
    {
        $webhook->update([
            'apakah_aktif' => !$webhook->apakah_aktif,
        ]);

        $status = $webhook->apakah_aktif ? 'diaktifkan' : 'dinonaktifkan';

        AuditLog::record(
            action: 'toggle_webhook_keluar',
            auditable: $webhook,
            description: "Webhook keluar [{$webhook->nama}] {$status}."
        );

        return back()->with('success', "Webhook keluar berhasil {$status}.");
    }

    /**
     * Menghapus webhook keluar.
     */
    public function destroy(OutgoingWebhook $webhook): RedirectResponse
    {
        $name = $webhook->nama;
        $webhook->delete();

        AuditLog::record(
            action: 'hapus_webhook_keluar',
            description: "Webhook keluar [{$name}] telah dihapus."
        );

        return back()->with('success', 'Webhook keluar berhasil dihapus.');
    }
}
