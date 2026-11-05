<?php

namespace App\Http\Controllers\StafRisetData\Lead;

use App\Http\Controllers\Controller;
use App\Http\Requests\StafRisetData\StoreLeadRequest;
use App\Http\Requests\StafRisetData\UpdateLeadRequest;
use App\Models\AuditLog;
use App\Models\Brand;
use App\Models\Campaign;
use App\Models\Lead;
use App\Models\LeadBusiness;
use App\Models\LeadConsent;
use App\Models\LeadSource;
use App\Models\Product;
use App\Services\AIService;
use App\Support\DuplicateDetector;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeadController extends Controller
{
    /** Menampilkan daftar prospek/lead sesuai hak akses brand pengguna. */
    public function index(Request $request): View
    {
        $user = $request->user();
        $brandIds = $user->isSuperAdmin()
            ? Brand::where('apakah_aktif', true)->pluck('id')
            : $user->brands()->where('merek.apakah_aktif', true)->pluck('merek.id');

        $query = Lead::with(['brand', 'business', 'product', 'campaign'])
            ->whereIn('merek_id', $brandIds)
            ->where('apakah_digabung', false);

        if ($request->filled('brand_id') && in_array((int) $request->brand_id, $brandIds->toArray())) {
            $query->where('merek_id', (int) $request->brand_id);
        }

        if ($request->filled('search')) {
            $search = '%' . trim((string) $request->search) . '%';
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', $search)
                    ->orWhere('email', 'like', $search)
                    ->orWhere('telepon', 'like', $search)
                    ->orWhere('kota', 'like', $search);
            });
        }

        if ($request->filled('whatsapp_consent')) {
            $query->where('status_persetujuan_whatsapp', $request->whatsapp_consent);
        }

        if ($request->filled('email_consent')) {
            $query->where('status_persetujuan_email', $request->email_consent);
        }

        $leads = $query->latest()->paginate(10)->withQueryString();

        $brands = Brand::whereIn('id', $brandIds)->orderBy('nama')->get();
        $businesses = LeadBusiness::whereIn('merek_id', $brandIds)->orderBy('nama')->get();
        $products = Product::whereIn('merek_id', $brandIds)->where('status', 'active')->orderBy('nama')->get();
        $campaigns = Campaign::whereIn('merek_id', $brandIds)->orderBy('nama')->get();
        return view('staf_riset_data.lead.index', compact('leads', 'brands', 'businesses', 'products', 'campaigns'));
    }

    /** Menampilkan form tambah lead (fallback route). */
    public function create(Request $request): View
    {
        $user = $request->user();
        $brandIds = $user->isSuperAdmin()
            ? Brand::where('apakah_aktif', true)->pluck('id')
            : $user->brands()->where('merek.apakah_aktif', true)->pluck('merek.id');

        $brands = Brand::whereIn('id', $brandIds)->orderBy('nama')->get();
        $businesses = LeadBusiness::whereIn('merek_id', $brandIds)->orderBy('nama')->get();
        $products = Product::whereIn('merek_id', $brandIds)->where('status', 'active')->orderBy('nama')->get();
        $campaigns = Campaign::whereIn('merek_id', $brandIds)->orderBy('nama')->get();
        return view('staf_riset_data.lead.create', compact('brands', 'businesses', 'products', 'campaigns'));
    }

    /** Menyimpan lead baru beserta histori sumber dan persetujuan awal (LD-02, LD-07). */
    public function store(StoreLeadRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $user = $request->user();

        $lead = DB::transaction(function () use ($validated, $user) {
            $brandId = (int) ($validated['merek_id'] ?? $validated['brand_id']);
            $lead = Lead::create([
                'merek_id' => $brandId,
                'business_id' => $validated['business_id'] ?? null,
                'product_id' => $validated['product_id'] ?? null,
                'campaign_id' => $validated['campaign_id'] ?? null,
                'created_by' => $user->id,
                'name' => $validated['name'],
                'job_title' => $validated['job_title'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'email' => $validated['email'] ?? null,
                'city' => $validated['city'] ?? null,
                'address' => $validated['address'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'whatsapp_consent_status' => $validated['whatsapp_consent_status'],
                'email_consent_status' => $validated['email_consent_status'],
            ]);

            // Catat asal sumber data awal (LD-07)
            LeadSource::create([
                'merek_id' => $brandId,
                'lead_id' => $lead->id,
                'campaign_id' => $lead->campaign_id,
                'recorded_by' => $user->id,
                'source_type' => $validated['source_type'],
                'reference_name' => $validated['reference_name'] ?? null,
                'legal_basis' => $validated['legal_basis'],
                'acquired_at' => now(),
            ]);

            // Catat riwayat persetujuan WhatsApp jika bukan unverified
            if ($validated['whatsapp_consent_status'] !== 'unverified') {
                LeadConsent::create([
                    'merek_id' => $lead->brand_id,
                    'lead_id' => $lead->id,
                    'recorded_by' => $user->id,
                    'channel' => 'whatsapp',
                    'status' => $validated['whatsapp_consent_status'],
                    'source' => $validated['source_type'],
                    'evidence' => $validated['consent_evidence'] ?? 'Pendaftaran awal',
                    'effective_at' => now(),
                ]);
            }

            // Catat riwayat persetujuan Email jika bukan unverified
            if ($validated['email_consent_status'] !== 'unverified') {
                LeadConsent::create([
                    'merek_id' => $lead->brand_id,
                    'lead_id' => $lead->id,
                    'recorded_by' => $user->id,
                    'channel' => 'email',
                    'status' => $validated['email_consent_status'],
                    'source' => $validated['source_type'],
                    'evidence' => $validated['consent_evidence'] ?? 'Pendaftaran awal',
                    'effective_at' => now(),
                ]);
            }

            // Deteksi kandidat duplikasi otomatis (LD-08)
            DuplicateDetector::detectForLead($lead);

            AuditLog::record(
                action: 'create_lead',
                auditable: $lead,
                description: 'Pendaftaran prospek baru',
                newValues: ['name' => $lead->name, 'merek_id' => $lead->brand_id]
            );

            return $lead;
        });

        // Distribusi otomatis prospek ke staf CS/Sales yang memenuhi syarat (CS-03)
        app(\App\Services\DistribusiProspekService::class)->distribusikanOtomatis($lead);

        return redirect()->route('staf_riset_data.lead.index')
            ->with('status', "Prospek '{$lead->name}' berhasil didaftarkan.");
    }

    /** Menampilkan profil lengkap lead, linimasa sumber, dan riwayat persetujuan (SG-01). */
    public function show(Request $request, Lead $lead): View
    {
        $this->authorize('view', $lead);

        $lead->load([
            'brand',
            'business',
            'product',
            'campaign',
            'creator',
            'sources.recorder',
            'consents.recorder',
        ]);

        $auditLogs = AuditLog::where('tipe_entitas', Lead::class)
            ->where('id_entitas', $lead->id)
            ->latest()
            ->take(20)
            ->get();

        return view('staf_riset_data.lead.show', compact('lead', 'auditLogs'));
    }

    /** Menampilkan form ubah lead (fallback route). */
    public function edit(Request $request, Lead $lead): View
    {
        $this->authorize('update', $lead);

        $user = $request->user();
        $brandIds = $user->isSuperAdmin()
            ? Brand::where('apakah_aktif', true)->pluck('id')
            : $user->brands()->where('merek.apakah_aktif', true)->pluck('merek.id');

        $businesses = LeadBusiness::where('merek_id', $lead->brand_id)->orderBy('nama')->get();
        $products = Product::where('merek_id', $lead->brand_id)->where('status', 'active')->orderBy('nama')->get();
        $campaigns = Campaign::where('merek_id', $lead->brand_id)->orderBy('nama')->get();

        return view('staf_riset_data.lead.edit', compact('lead', 'businesses', 'products', 'campaigns'));
    }

    /** Memperbarui data profil prospek. */
    public function update(UpdateLeadRequest $request, Lead $lead): RedirectResponse
    {
        $this->authorize('update', $lead);
        $user = $request->user();
        $before = $lead->only(['name', 'business_id', 'product_id', 'campaign_id', 'phone', 'email', 'city']);

        $lead->update($request->validated());

        DuplicateDetector::detectForLead($lead);

        AuditLog::record(
            action: 'update_lead',
            auditable: $lead,
            description: 'Pembaruan data profil prospek',
            oldValues: $before,
            newValues: $lead->only(['name', 'business_id', 'product_id', 'campaign_id', 'phone', 'email', 'city'])
        );

        return redirect()->route('staf_riset_data.lead.index')
            ->with('status', "Data prospek '{$lead->name}' berhasil diperbarui.");
    }

    /** Menghapus data prospek (soft delete). */
    public function destroy(Lead $lead): RedirectResponse
    {
        $this->authorize('delete', $lead);

        $name = $lead->name;
        $before = $lead->only(['name', 'phone', 'email', 'brand_id']);
        $lead->delete();

        AuditLog::record(
            action: 'delete_lead',
            auditable: $lead,
            description: "Penghapusan prospek: {$name}",
            oldValues: $before
        );

        return redirect()->route('staf_riset_data.lead.index')->with('status', "Data prospek '{$name}' berhasil dihapus.");
    }

    /** Mengekstrak data kontak kartu nama via AI OCR (LD-02). */
    public function scanBusinessCard(Request $request, AIService $aiService): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'image' => ['required', 'file', 'image', 'max:5120'],
        ]);

        $file = $request->file('image');
        $base64 = base64_encode(file_get_contents($file->getRealPath()));
        $mime = $file->getMimeType() ?: 'image/jpeg';
        $brandId = $request->user()->brands()->first()?->id ?: 1;

        $result = $aiService->extractBusinessCard($base64, $mime, $brandId);

        if (!$result['success']) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membaca kartu nama: ' . ($result['error'] ?? 'Terjadi kesalahan sistem'),
            ], 422);
        }

        return response()->json([
            'success' => true,
            'data' => $result['data'],
        ]);
    }
}
