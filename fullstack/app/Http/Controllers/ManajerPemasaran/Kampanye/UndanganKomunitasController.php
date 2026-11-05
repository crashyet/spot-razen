<?php

namespace App\Http\Controllers\ManajerPemasaran\Kampanye;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\CommunityInvite;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Controller Manajemen Undangan Komunitas & QR Code (LD-05).
 */
class UndanganKomunitasController extends Controller
{
    /** Menampilkan daftar tautan undangan komunitas dan statistik pendaftar. */
    public function index(Request $request): View
    {
        $user = $request->user();
        $brandId = $user->brands()->first()?->id ?: 1;

        $invites = CommunityInvite::with(['product'])
            ->where('merek_id', $brandId)
            ->latest()
            ->paginate(15);

        $products = Product::where('merek_id', $brandId)->where('status', 'active')->get();

        return view('manajer_pemasaran.kampanye.undangan_komunitas.index', compact('invites', 'products'));
    }

    /** Menyimpan tautan undangan komunitas baru. */
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $brandId = $user->brands()->first()?->id ?: 1;

        $validated = $request->validate([
            'nama_komunitas' => ['required', 'string', 'max:150'],
            'produk_id' => ['nullable', 'exists:produk,id'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'pesan_sambutan' => ['nullable', 'string', 'max:500'],
        ]);

        $slug = Str::slug($validated['nama_komunitas']);
        $uniqueCode = 'KOM-' . strtoupper(substr($slug, 0, 8)) . '-' . Str::random(4);

        CommunityInvite::create([
            'merek_id' => $brandId,
            'dibuat_oleh_id' => $user->id,
            'produk_id' => $validated['produk_id'] ?? null,
            'nama_komunitas' => $validated['nama_komunitas'],
            'kode_unik' => $uniqueCode,
            'deskripsi' => $validated['deskripsi'] ?? null,
            'pesan_sambutan' => $validated['pesan_sambutan'] ?? null,
            'apakah_aktif' => true,
        ]);

        return back()->with('success', "Tautan undangan komunitas untuk '{$validated['nama_komunitas']}' berhasil dibuat.");
    }

    /** Mengaktifkan atau menonaktifkan status tautan undangan. */
    public function toggle(CommunityInvite $invite): RedirectResponse
    {
        $invite->update(['apakah_aktif' => !$invite->apakah_aktif]);
        $statusText = $invite->apakah_aktif ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Tautan undangan komunitas {$statusText}.");
    }

    /** Menghapus tautan undangan komunitas. */
    public function destroy(CommunityInvite $invite): RedirectResponse
    {
        $invite->delete();
        return back()->with('success', 'Tautan undangan komunitas telah dihapus.');
    }
}

