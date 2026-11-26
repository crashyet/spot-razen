<?php

namespace App\Http\Controllers\SuperAdmin\Brand;

use App\Http\Controllers\Controller;
use App\Http\Requests\SuperAdmin\StoreBrandRequest;
use App\Http\Requests\SuperAdmin\UpdateBrandRequest;
use App\Models\AuditLog;
use App\Models\Brand;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BrandController extends Controller
{
    /** Menampilkan daftar brand dengan pencarian dan filter status. */
    public function index(Request $request): View
    {
        $query = Brand::withCount('users')->latest();

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nama_perusahaan', 'like', "%{$search}%")
                  ->orWhere('domain', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('apakah_aktif', $request->input('status') === 'active');
        }

        $brands = $query->paginate(12)->withQueryString();
        $totalBrands = Brand::count();
        $activeBrands = Brand::where('apakah_aktif', true)->count();
        $users = User::where('is_active', true)->orderBy('name')->get();

        return view('super_admin.brand.index', compact('brands', 'totalBrands', 'activeBrands', 'users'));
    }

    /** Menampilkan formulir pendaftaran brand baru (dialihkan ke modal pada indeks). */
    public function create(): RedirectResponse
    {
        return redirect()->route('super_admin.brand.index', ['action' => 'create']);
    }

    /** Menyimpan data brand baru dengan slug otomatis dan penanganan logo aman. */
    public function store(StoreBrandRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $brand = new Brand();
            $brandName = trim((string) ($request->input('nama') ?: $request->input('name')));
            $brand->nama = $brandName;

            // Pembentukan slug unik untuk URL publik/UI yang aman tanpa mengekspos ID numerik
            $baseSlug = Str::slug($brandName);
            $slug = $baseSlug;
            $counter = 1;
            while (Brand::where('slug', $slug)->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }
            $brand->slug = $slug;

            $brand->nama_perusahaan = $request->input('nama_perusahaan') ?: $request->input('company_name');
            $brand->warna_utama = $request->input('warna_utama') ?: $request->input('primary_color') ?: '#1D2F8C';
            $brand->nomor_whatsapp = $request->input('nomor_whatsapp') ?: $request->input('whatsapp_number');
            $brand->email_pengirim = $request->input('email_pengirim') ?: $request->input('sender_email');
            $brand->domain = $request->input('domain');
            $brand->apakah_aktif = $request->has('apakah_aktif') ? $request->boolean('apakah_aktif') : $request->boolean('is_active', true);

            // Unggah berkas logo secara aman ke penyimpanan publik
            if ($request->hasFile('logo')) {
                $brand->jalur_logo = $request->file('logo')->store('brands/logos', 'public');
            }

            $brand->save();

            $userIds = $request->validated('user_ids', []);
            $brand->users()->sync($userIds);

            AuditLog::record(
                'create_brand',
                $brand,
                "Membuat entitas brand baru: {$brand->nama} ({$brand->slug})",
                null,
                [
                    'nama' => $brand->nama,
                    'slug' => $brand->slug,
                    'nama_perusahaan' => $brand->nama_perusahaan,
                    'apakah_aktif' => $brand->apakah_aktif,
                    'user_ids' => $userIds,
                ]
            );
        });

        return redirect()->route('super_admin.brand.index')
            ->with('status', 'Brand baru berhasil ditambahkan.');
    }

    /** Menampilkan detail informasi brand, anggota teralokasi, dan audit log. */
    public function show(Brand $brand): View
    {
        $brand->load('users');
        $users = User::where('is_active', true)->orderBy('name')->get();
        $auditLogs = AuditLog::where('tipe_entitas', Brand::class)
            ->where('id_entitas', $brand->id)
            ->latest('created_at')
            ->limit(10)
            ->get();

        return view('super_admin.brand.show', compact('brand', 'users', 'auditLogs'));
    }

    /** Menampilkan formulir pengubahan informasi brand (dialihkan ke modal pada indeks). */
    public function edit(Brand $brand): RedirectResponse
    {
        return redirect()->route('super_admin.brand.index', ['action' => 'edit', 'edit_slug' => $brand->slug]);
    }

    /** Memperbarui informasi brand dan penugasan akses pengguna. */
    public function update(UpdateBrandRequest $request, Brand $brand): RedirectResponse
    {
        DB::transaction(function () use ($request, $brand) {
            $brand->load('users');
            $oldValues = [
                'nama' => $brand->nama,
                'nama_perusahaan' => $brand->nama_perusahaan,
                'warna_utama' => $brand->warna_utama,
                'apakah_aktif' => $brand->apakah_aktif,
                'user_ids' => $brand->users->pluck('id')->all(),
            ];

            $newName = trim((string) ($request->input('nama') ?: $request->input('name')));
            if ($brand->nama !== $newName) {
                $baseSlug = Str::slug($newName);
                $slug = $baseSlug;
                $counter = 1;
                while (Brand::where('slug', $slug)->where('id', '!=', $brand->id)->exists()) {
                    $slug = "{$baseSlug}-{$counter}";
                    $counter++;
                }
                $brand->slug = $slug;
            }
            $brand->nama = $newName;
            $brand->nama_perusahaan = $request->input('nama_perusahaan') ?: $request->input('company_name');
            $brand->warna_utama = $request->input('warna_utama') ?: $request->input('primary_color') ?: '#1D2F8C';
            $brand->nomor_whatsapp = $request->input('nomor_whatsapp') ?: $request->input('whatsapp_number');
            $brand->email_pengirim = $request->input('email_pengirim') ?: $request->input('sender_email');
            $brand->domain = $request->input('domain');
            $brand->apakah_aktif = $request->has('apakah_aktif') ? $request->boolean('apakah_aktif') : $request->boolean('is_active', true);

            // Pergantian berkas logo jika ada berkas baru yang diunggah
            if ($request->hasFile('logo')) {
                if ($brand->jalur_logo && Storage::disk('public')->exists($brand->jalur_logo)) {
                    Storage::disk('public')->delete($brand->jalur_logo);
                }
                $brand->jalur_logo = $request->file('logo')->store('brands/logos', 'public');
            }

            $brand->save();

            $userIds = $request->validated('user_ids', []);
            $brand->users()->sync($userIds);

            $newValues = [
                'nama' => $brand->nama,
                'nama_perusahaan' => $brand->nama_perusahaan,
                'warna_utama' => $brand->warna_utama,
                'apakah_aktif' => $brand->apakah_aktif,
                'user_ids' => $userIds,
            ];

            AuditLog::record(
                'update_brand',
                $brand,
                "Memperbarui data identitas brand: {$brand->nama}",
                $oldValues,
                $newValues
            );
        });

        if (url()->previous() === route('super_admin.brand.show', $brand->slug) || str_contains(url()->previous(), "/super-admin/brand/{$brand->slug}")) {
            return redirect()->route('super_admin.brand.show', $brand->slug)
                ->with('status', "Informasi brand {$brand->nama} berhasil diperbarui.");
        }

        return redirect()->route('super_admin.brand.index')
            ->with('status', "Informasi brand {$brand->nama} berhasil diperbarui.");
    }

    /** Mengubah status aktif/nonaktif brand. */
    public function toggleStatus(Brand $brand): RedirectResponse
    {
        $oldStatus = $brand->apakah_aktif;
        $brand->apakah_aktif = ! $oldStatus;
        $brand->save();

        $actionDesc = $brand->apakah_aktif ? 'mengaktifkan' : 'menonaktifkan';

        AuditLog::record(
            'toggle_brand_status',
            $brand,
            "Telah {$actionDesc} brand: {$brand->nama}",
            ['apakah_aktif' => $oldStatus],
            ['apakah_aktif' => $brand->apakah_aktif]
        );

        return back()->with('status', "Brand {$brand->nama} berhasil di-{$actionDesc}.");
    }
}
