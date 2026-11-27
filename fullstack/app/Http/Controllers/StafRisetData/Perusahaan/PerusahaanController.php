<?php

namespace App\Http\Controllers\StafRisetData\Perusahaan;

use App\Http\Controllers\Controller;
use App\Http\Requests\StafRisetData\StoreLeadBusinessRequest;
use App\Http\Requests\StafRisetData\UpdateLeadBusinessRequest;
use App\Models\AuditLog;
use App\Models\Brand;
use App\Models\LeadBusiness;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PerusahaanController extends Controller
{
    /** Menampilkan daftar entitas bisnis/perusahaan klien prospek (SG-01). */
    public function index(Request $request): View
    {
        $user = $request->user();
        $brandIds = $user->isSuperAdmin()
            ? Brand::where('apakah_aktif', true)->pluck('id')
            : $user->brands()->where('merek.apakah_aktif', true)->pluck('merek.id');

        $query = LeadBusiness::with(['brand', 'creator'])
            ->withCount('leads')
            ->whereIn('merek_id', $brandIds);

        if ($request->filled('brand_id') && in_array((int) $request->brand_id, $brandIds->toArray(), true)) {
            $query->where('merek_id', (int) $request->brand_id);
        }

        if ($request->filled('category')) {
            $query->where('kategori_industri', trim((string) $request->category));
        }

        if ($request->filled('scale')) {
            $scaleVal = trim((string) $request->scale);
            $matchScales = match ($scaleVal) {
                'micro' => ['micro', 'mikro'],
                'small' => ['small', 'kecil'],
                'medium' => ['medium', 'menengah'],
                'enterprise' => ['enterprise', 'besar', 'large'],
                default => [$scaleVal],
            };
            $query->whereIn('skala', $matchScales);
        }

        if ($request->filled('city')) {
            $query->where('kota', trim((string) $request->city));
        }

        if ($request->filled('search')) {
            $search = '%' . trim((string) $request->search) . '%';
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', $search)
                    ->orWhere('kota', 'like', $search)
                    ->orWhere('kategori_industri', 'like', $search);
            });
        }

        $businesses = $query->latest()->paginate(10)->withQueryString();
        $brands = Brand::whereIn('id', $brandIds)->orderBy('nama')->get();

        $categories = LeadBusiness::whereIn('merek_id', $brandIds)
            ->whereNotNull('kategori_industri')
            ->where('kategori_industri', '!=', '')
            ->distinct()
            ->orderBy('kategori_industri')
            ->pluck('kategori_industri');

        $cities = LeadBusiness::whereIn('merek_id', $brandIds)
            ->whereNotNull('kota')
            ->where('kota', '!=', '')
            ->distinct()
            ->orderBy('kota')
            ->pluck('kota');

        $scales = [
            'micro' => 'Mikro',
            'small' => 'Kecil',
            'medium' => 'Menengah',
            'enterprise' => 'Besar / Korporasi',
        ];

        return view('staf_riset_data.perusahaan.index', compact('businesses', 'brands', 'categories', 'cities', 'scales'));
    }

    /** Menampilkan form tambah perusahaan (dialihkan ke modal pada indeks). */
    public function create(Request $request): RedirectResponse
    {
        return redirect()->route('staf_riset_data.perusahaan.index', ['action' => 'create']);
    }

    /** Mendaftarkan profil perusahaan baru. */
    public function store(StoreLeadBusinessRequest $request): RedirectResponse
    {
        $user = $request->user();
        $brandId = (int) ($request->input('merek_id') ?: $request->input('brand_id'));
        $name = trim((string) ($request->input('nama') ?: $request->input('name')));

        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;
        while (LeadBusiness::where('merek_id', $brandId)->where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $business = LeadBusiness::create([
            'merek_id' => $brandId,
            'dibuat_oleh_id' => $user->id,
            'nama' => $name,
            'slug' => $slug,
            'kategori_industri' => $request->input('kategori_industri') ?: $request->input('industry_category'),
            'skala' => $request->input('skala') ?: $request->input('scale'),
            'telepon' => $request->input('telepon') ?: $request->input('phone'),
            'email' => $request->input('email'),
            'situs_web' => $request->input('situs_web') ?: $request->input('website'),
            'kota' => $request->input('kota') ?: $request->input('city'),
            'alamat' => $request->input('alamat') ?: $request->input('address'),
        ]);

        AuditLog::record(
            action: 'create_lead_business',
            auditable: $business,
            description: 'Pendaftaran entitas bisnis prospek',
            newValues: ['nama' => $business->nama, 'merek_id' => $business->merek_id]
        );

        return redirect()->route('staf_riset_data.perusahaan.index')
            ->with('status', "Perusahaan '{$business->nama}' berhasil didaftarkan.");
    }

    /** Menampilkan detail profil perusahaan dan daftar kontak prospek yang bernaung di bawahnya. */
    public function show(Request $request, LeadBusiness $perusahaan): View
    {
        $this->authorize('view', $perusahaan);
        $perusahaan->load(['brand', 'creator', 'leads.creator']);

        return view('staf_riset_data.perusahaan.show', ['business' => $perusahaan]);
    }

    /** Menampilkan form ubah data perusahaan (dialihkan ke modal pada indeks). */
    public function edit(Request $request, LeadBusiness $perusahaan): RedirectResponse
    {
        $this->authorize('update', $perusahaan);

        return redirect()->route('staf_riset_data.perusahaan.index', ['action' => 'edit', 'edit_slug' => $perusahaan->slug]);
    }

    /** Memperbarui profil perusahaan. */
    public function update(UpdateLeadBusinessRequest $request, LeadBusiness $perusahaan): RedirectResponse
    {
        $this->authorize('update', $perusahaan);
        $user = $request->user();
        $before = $perusahaan->only(['name', 'industry_category', 'scale', 'phone', 'email', 'city']);

        $data = $request->validated();
        foreach (array_keys($data) as $field) {
            $perusahaan->markFieldAsManual($field);
        }

        $perusahaan->update($data);

        AuditLog::record(
            action: 'update_lead_business',
            auditable: $perusahaan,
            description: 'Pembaruan data entitas bisnis',
            oldValues: $before,
            newValues: $perusahaan->only(['name', 'industry_category', 'scale', 'phone', 'email', 'city'])
        );

        return redirect()->route('staf_riset_data.perusahaan.index')
            ->with('status', "Data perusahaan '{$perusahaan->name}' berhasil diperbarui.");
    }

    /** Menjalankan pengayaan data otomatis dari sumber web publik dan direktori (SG-03). */
    public function enrich(Request $request, LeadBusiness $perusahaan, \App\Services\PengayaanDataService $enrichmentService): RedirectResponse
    {
        $this->authorize('update', $perusahaan);

        $result = $enrichmentService->enrichBusiness($perusahaan);

        AuditLog::record(
            action: 'enrich_lead_business',
            auditable: $perusahaan,
            description: "Pengayaan data otomatis entitas bisnis '{$perusahaan->nama}' (SG-03)",
            newValues: $result['data_pengayaan'] ?? []
        );

        return back()->with('status', "Pengayaan data perusahaan '{$perusahaan->nama}' berhasil dijalankan.");
    }
}
