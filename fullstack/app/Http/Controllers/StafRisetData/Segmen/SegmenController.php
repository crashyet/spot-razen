<?php

namespace App\Http\Controllers\StafRisetData\Segmen;

use App\Http\Controllers\Controller;
use App\Http\Requests\StafRisetData\StoreSegmentRequest;
use App\Models\AuditLog;
use App\Models\Brand;
use App\Models\Campaign;
use App\Models\Product;
use App\Models\Segment;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SegmenController extends Controller
{
    /** Menampilkan daftar segmen prospek terisolasi per brand (SG-04). */
    public function index(Request $request): View
    {
        $user = $request->user();
        $brandIds = $user->isSuperAdmin()
            ? Brand::where('apakah_aktif', true)->pluck('id')
            : $user->brands()->where('merek.apakah_aktif', true)->pluck('merek.id');

        $query = Segment::with(['brand', 'creator'])
            ->whereIn('merek_id', $brandIds);

        $brandId = $request->input('brand_id') ?? $request->input('merek_id');
        if (!empty($brandId) && in_array((int) $brandId, $brandIds->toArray())) {
            $query->where('merek_id', (int) $brandId);
        }

        $type = $request->input('type') ?? $request->input('tipe');
        if (!empty($type)) {
            $query->where('tipe', $type);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        $segments = $query->latest()->paginate(10)->withQueryString();

        $brands = Brand::whereIn('id', $brandIds)->orderBy('nama')->get();
        $campaigns = Campaign::whereIn('merek_id', $brandIds)->orderBy('nama')->get();
        $products = Product::whereIn('merek_id', $brandIds)->where('status', 'active')->orderBy('nama')->get();

        return view('staf_riset_data.segmen.index', compact('segments', 'brands', 'campaigns', 'products'));
    }

    /** Menampilkan form tambah segmen (dialihkan ke modal pada indeks). */
    public function create(Request $request): RedirectResponse
    {
        return redirect()->route($this->indexRoute($request), ['action' => 'create']);
    }

    /** Menyimpan konfigurasi segmen baru. */
    public function store(StoreSegmentRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $user = $request->user();

        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $counter = 1;
        $brandId = (int) ($validated['merek_id'] ?? $validated['brand_id']);
        while (Segment::where('merek_id', $brandId)->where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $segment = Segment::create([
            'merek_id' => $brandId,
            'created_by' => $user->id,
            'name' => $validated['name'],
            'slug' => $slug,
            'type' => $validated['type'],
            'description' => $validated['description'] ?? null,
            'filters' => $validated['filters'] ?? [],
            'is_active' => true,
        ]);

        if ($segment->type === 'static' && $request->has('lead_ids')) {
            $validLeadIds = \App\Models\Lead::where('merek_id', $brandId)
                ->whereIn('id', (array) $request->input('lead_ids', []))
                ->where(function ($q) {
                    $q->where('apakah_digabung', false)->orWhereNull('apakah_digabung');
                })
                ->pluck('id')
                ->toArray();
            $segment->leads()->sync($validLeadIds);
        }
        $segment->recalculateCount();

        AuditLog::record(
            action: 'create_segment',
            auditable: $segment,
            description: 'Pembuatan segmen prospek baru',
            newValues: ['name' => $segment->name, 'merek_id' => $segment->brand_id, 'type' => $segment->type]
        );

        $targetRoute = $request->user()->role === 'manajer_pemasaran'
            ? 'manajer_pemasaran.segmen.index'
            : 'staf_riset_data.segmen.index';

        return redirect()->route($targetRoute)
            ->with('status', "Segmen '{$segment->name}' berhasil dibuat.");
    }

    /** Menampilkan pratinjau anggota segmen dan evaluasi kelayakan kontak kanal (SG-04). */
    public function show(Request $request, Segment $segmen): View
    {
        $this->authorize('view', $segmen);

        $leadsQuery = $segmen->buildQuery()->with(['business', 'product', 'campaign']);
        $totalMatched = (clone $leadsQuery)->count();

        // Hitung prospek yang sah dihubungi WhatsApp (izin granted & nomor ada)
        $whatsappEligible = (clone $leadsQuery)
            ->whereIn('status_persetujuan_whatsapp', ['granted', 'diberikan'])
            ->whereNotNull('telepon_ternormalisasi')
            ->count();

        // Hitung prospek yang sah dihubungi Email (izin granted & email ada)
        $emailEligible = (clone $leadsQuery)
            ->whereIn('status_persetujuan_email', ['granted', 'diberikan'])
            ->whereNotNull('email')
            ->count();

        $leads = $leadsQuery->latest()->paginate(10)->withQueryString();

        return view('staf_riset_data.segmen.show', compact('segmen', 'leads', 'totalMatched', 'whatsappEligible', 'emailEligible'));
    }

    /** Menampilkan form ubah segmen (dialihkan ke modal pada indeks). */
    public function edit(Request $request, Segment $segmen): RedirectResponse
    {
        $this->authorize('update', $segmen);

        return redirect()->route($this->indexRoute($request), ['action' => 'edit', 'edit_id' => $segmen->id]);
    }

    /** Memperbarui konfigurasi segmen prospek. */
    public function update(StoreSegmentRequest $request, Segment $segmen): RedirectResponse
    {
        $this->authorize('update', $segmen);
        $user = $request->user();
        $validated = $request->validated();

        $before = $segmen->only(['name', 'type', 'description', 'filters']);

        $segmen->update([
            'name' => $validated['name'],
            'type' => $validated['type'],
            'description' => $validated['description'] ?? null,
            'filters' => $validated['filters'] ?? [],
        ]);

        if ($segmen->type === 'static' && $request->has('lead_ids')) {
            $validLeadIds = \App\Models\Lead::where('merek_id', $segmen->merek_id)
                ->whereIn('id', (array) $request->input('lead_ids', []))
                ->where(function ($q) {
                    $q->where('apakah_digabung', false)->orWhereNull('apakah_digabung');
                })
                ->pluck('id')
                ->toArray();
            $segmen->leads()->sync($validLeadIds);
        }
        $segmen->recalculateCount();

        AuditLog::record(
            action: 'update_segment',
            auditable: $segmen,
            description: 'Pembaruan konfigurasi segmen prospek',
            oldValues: $before,
            newValues: $segmen->only(['name', 'type', 'description', 'filters'])
        );

        $targetRoute = $request->user()->role === 'manajer_pemasaran'
            ? 'manajer_pemasaran.segmen.index'
            : 'staf_riset_data.segmen.index';

        return redirect()->route($targetRoute)
            ->with('status', "Segmen '{$segmen->name}' berhasil diperbarui.");
    }

    /** Mengekspor data prospek anggota segmen ke berkas CSV dengan audit dan perlindungan data (SG-08). */
    public function export(Request $request, Segment $segmen): \Symfony\Component\HttpFoundation\StreamedResponse|RedirectResponse
    {
        $this->authorize('export', $segmen);

        $request->validate([
            'reason' => ['required', 'string', 'min:5', 'max:255'],
            'mask_sensitive' => ['nullable', 'boolean'],
        ], [
            'reason.required' => 'Alasan ekspor data wajib dicantumkan untuk audit akuntabilitas.',
            'reason.min' => 'Alasan ekspor minimal 5 karakter.',
        ]);

        $maskSensitive = $request->boolean('mask_sensitive', false);
        $reason = trim($request->reason);

        $leads = $segmen->buildQuery()
            ->with(['business'])
            ->latest()
            ->limit(10000)
            ->get();

        $totalExported = $leads->count();

        AuditLog::record(
            action: 'export_segment',
            auditable: $segmen,
            description: "Ekspor data segmen '{$segmen->name}': {$totalExported} baris. Alasan: {$reason}",
            newValues: [
                'segment_id' => $segmen->id,
                'total_rows' => $totalExported,
                'reason' => $reason,
                'mask_sensitive' => $maskSensitive,
                'format' => 'CSV',
            ]
        );

        $fileName = 'ekspor-segmen-' . Str::slug($segmen->name) . '-' . date('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () use ($leads, $maskSensitive) {
            $output = fopen('php://output', 'w');

            // Header CSV
            fputcsv($output, [
                'ID Publik',
                'Nama Prospek',
                'Perusahaan',
                'Jabatan',
                'Nomor Telepon',
                'Alamat Email',
                'Kota',
                'Izin WhatsApp',
                'Izin Email',
                'Tanggal Ditambahkan',
            ]);

            foreach ($leads as $lead) {
                $phone = $lead->phone ?? '';
                $email = $lead->email ?? '';

                if ($maskSensitive) {
                    if ($phone !== '') {
                        $phone = substr($phone, 0, 4) . '****' . substr($phone, -3);
                    }
                    if ($email !== '') {
                        $parts = explode('@', $email);
                        $userPart = $parts[0] ?? '';
                        $domainPart = $parts[1] ?? '';
                        $email = substr($userPart, 0, 1) . '***@' . $domainPart;
                    }
                }

                fputcsv($output, [
                    $lead->public_id,
                    \App\Support\SpreadsheetReader::sanitizeForCsv($lead->name),
                    \App\Support\SpreadsheetReader::sanitizeForCsv($lead->business?->name ?? 'Individu'),
                    \App\Support\SpreadsheetReader::sanitizeForCsv($lead->job_title ?? ''),
                    \App\Support\SpreadsheetReader::sanitizeForCsv($phone),
                    \App\Support\SpreadsheetReader::sanitizeForCsv($email),
                    \App\Support\SpreadsheetReader::sanitizeForCsv($lead->city ?? ''),
                    $lead->whatsapp_consent_status,
                    $lead->email_consent_status,
                    $lead->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($output);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ]);
    }

    /** Rute indeks segmen sesuai peran agar manajer tidak terlempar ke 403. */
    private function indexRoute(Request $request): string
    {
        return $request->user()->role === 'manajer_pemasaran'
            ? 'manajer_pemasaran.segmen.index'
            : 'staf_riset_data.segmen.index';
    }
}
