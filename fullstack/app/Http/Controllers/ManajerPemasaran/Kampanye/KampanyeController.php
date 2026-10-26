<?php

namespace App\Http\Controllers\ManajerPemasaran\Kampanye;

use App\Http\Controllers\Controller;
use App\Http\Requests\Campaign\StoreCampaignRequest;
use App\Http\Requests\Campaign\UpdateCampaignRequest;
use App\Models\AuditLog;
use App\Models\Brand;
use App\Models\Campaign;
use App\Models\Product;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class KampanyeController extends Controller
{
    /** Menampilkan daftar kampanye pemasaran. */
    public function index(Request $request): View
    {
        $user = $request->user();
        $accessibleBrandIds = $user->isSuperAdmin()
            ? Brand::pluck('id')
            : $user->brands()->where('merek.apakah_aktif', true)->pluck('merek.id');

        $query = Campaign::whereIn('merek_id', $accessibleBrandIds)
            ->with(['brand', 'product', 'pic'])
            ->latest();

        if ($request->filled('brand_id')) {
            $query->where('merek_id', $request->input('brand_id'));
        }

        if ($request->filled('channel')) {
            $query->where('channel', $request->input('channel'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('tujuan', 'like', "%{$search}%");
            });
        }

        $campaigns = $query->paginate(12)->withQueryString();
        $brands = $user->accessibleBrands()->orderBy('nama')->get();
        $products = Product::whereIn('merek_id', $brands->pluck('id'))->orderBy('nama')->get();
        $pics = $user->isSuperAdmin()
            ? User::where('is_active', true)->orderBy('name')->get()
            : User::where('is_active', true)
                ->whereHas('brands', fn ($q) => $q->whereIn('merek.id', $brands->pluck('id')))
                ->orderBy('name')
                ->get();

        return view('manajer_pemasaran.kampanye.index', compact('campaigns', 'brands', 'products', 'pics'));
    }

    /** Menampilkan formulir pembuatan kampanye baru. */
    public function create(Request $request): View
    {
        $user = $request->user();
        $brands = $user->accessibleBrands()->orderBy('nama')->get();

        $products = Product::whereIn('merek_id', $brands->pluck('id'))
            ->orderBy('nama')
            ->get();

        $pics = $user->isSuperAdmin()
            ? User::where('is_active', true)->orderBy('name')->get()
            : User::where('is_active', true)
                ->whereHas('brands', fn ($q) => $q->whereIn('merek.id', $brands->pluck('id')))
                ->orderBy('name')
                ->get();

        return view('manajer_pemasaran.kampanye.create', compact('brands', 'products', 'pics'));
    }

    /** Menyimpan data kampanye pemasaran baru. */
    public function store(StoreCampaignRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $campaign = DB::transaction(function () use ($validated) {
            $slugBase = Str::slug($validated['name']);
            $slug = $slugBase;
            $counter = 1;
            while (Campaign::where('slug', $slug)->exists()) {
                $slug = "{$slugBase}-{$counter}";
                $counter++;
            }

            $brandId = (int) ($validated['merek_id'] ?? $validated['brand_id'] ?? request('merek_id') ?? request('brand_id'));
            $productId = (int) ($validated['produk_id'] ?? $validated['product_id'] ?? request('produk_id') ?? request('product_id'));

            $campaign = Campaign::create([
                'merek_id' => $brandId,
                'produk_id' => $productId,
                'penanggung_jawab_id' => $validated['pic_id'] ?? null,
                'nama' => $validated['name'],
                'slug' => $slug,
                'kanal' => $validated['channel'],
                'objective' => $validated['objective'] ?? null,
                'target_metric' => $validated['target_metric'],
                'budget' => $validated['budget'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'status' => $validated['status'],
                'notes' => $validated['notes'] ?? null,
            ]);

            AuditLog::record(
                action: 'create_campaign',
                auditable: $campaign,
                description: "Membuat kampanye: {$campaign->name} (Jalur: {$campaign->channelLabel()}, Status: {$campaign->statusLabel()})",
                newValues: $campaign->toArray()
            );

            return $campaign;
        });

        return redirect()->route('manajer_pemasaran.kampanye.show', $campaign)
            ->with('status', 'Kampanye berhasil dibuat.');
    }

    /** Menampilkan detail kampanye pemasaran. */
    public function show(Request $request, Campaign $kampanye): View
    {
        $this->authorize('view', $kampanye);

        $kampanye->load(['brand', 'product', 'pic']);
        $missingRequirements = $kampanye->missingRequirements();

        return view('manajer_pemasaran.kampanye.show', compact('kampanye', 'missingRequirements'));
    }

    /** Menampilkan formulir edit kampanye. */
    public function edit(Request $request, Campaign $kampanye): View
    {
        $this->authorize('update', $kampanye);

        $user = $request->user();
        $brands = $user->accessibleBrands()->orderBy('nama')->get();
        $products = Product::whereIn('merek_id', $brands->pluck('id'))->orderBy('nama')->get();

        $pics = $user->isSuperAdmin()
            ? User::where('is_active', true)->orderBy('name')->get()
            : User::where('is_active', true)
                ->whereHas('brands', fn ($q) => $q->whereIn('merek.id', $brands->pluck('id')))
                ->orderBy('name')
                ->get();

        return view('manajer_pemasaran.kampanye.edit', compact('kampanye', 'brands', 'products', 'pics'));
    }

    /** Memperbarui data kampanye. */
    public function update(UpdateCampaignRequest $request, Campaign $kampanye): RedirectResponse
    {
        $this->authorize('update', $kampanye);

        $validated = $request->validated();
        $oldValues = $kampanye->toArray();

        DB::transaction(function () use ($validated, $kampanye, $oldValues) {
            $kampanye->update([
                'merek_id' => $validated['brand_id'],
                'product_id' => $validated['product_id'],
                'pic_id' => $validated['pic_id'] ?? null,
                'name' => $validated['name'],
                'channel' => $validated['channel'],
                'objective' => $validated['objective'] ?? null,
                'target_metric' => $validated['target_metric'],
                'budget' => $validated['budget'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'status' => $validated['status'],
                'notes' => $validated['notes'] ?? null,
            ]);

            AuditLog::record(
                action: 'update_campaign',
                auditable: $kampanye,
                description: "Memperbarui data kampanye: {$kampanye->name}",
                oldValues: $oldValues,
                newValues: $kampanye->fresh()->toArray()
            );
        });

        return redirect()->route('manajer_pemasaran.kampanye.show', $kampanye)
            ->with('status', 'Data kampanye berhasil diperbarui.');
    }
}
