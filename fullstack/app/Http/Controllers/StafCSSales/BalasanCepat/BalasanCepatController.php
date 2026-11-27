<?php

namespace App\Http\Controllers\StafCSSales\BalasanCepat;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\BalasanCepat;
use App\Models\Brand;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BalasanCepatController extends Controller
{
    /** Menampilkan pustaka balasan cepat staf CS/Sales (CS-06, S02). */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', BalasanCepat::class);

        $user = $request->user();
        $query = BalasanCepat::with(['brand', 'creator'])->accessibleBy($user)->latest();

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('isi_pesan', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('merek_id')) {
            $query->where('merek_id', $request->merek_id);
        }

        $balasanList = $query->paginate(15)->withQueryString();
        $brands = $user->accessibleBrands()->get();

        return view('staf_cs_sales.balasan_cepat.index', compact('balasanList', 'brands'));
    }

    /** Menyimpan template balasan cepat baru dengan validasi wewenang merek (S02). */
    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', BalasanCepat::class);

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', 'max:50'],
            'isi_pesan' => ['required', 'string'],
            'merek_id' => ['nullable', 'integer', 'exists:merek,id'],
        ]);

        $user = $request->user();

        // S02: Hak pembuatan balasan cepat global dibatasi pada peran yang berwenang
        if (empty($validated['merek_id'])) {
            if (!$user->can('manageGlobal', BalasanCepat::class)) {
                abort(403, 'Akses ditolak: Pembuatan balasan cepat global hanya diizinkan untuk Super Admin atau Manajer Pemasaran.');
            }
        } elseif (!$user->canAccessBrand((int) $validated['merek_id'])) {
            abort(403, 'Akses ditolak: Anda tidak memiliki wewenang pada merek ini.');
        }

        $balasan = BalasanCepat::create([
            'merek_id' => $validated['merek_id'] ?? null,
            'dibuat_oleh_id' => $user->id,
            'judul' => $validated['judul'],
            'kategori' => $validated['kategori'],
            'isi_pesan' => $validated['isi_pesan'],
            'apakah_aktif' => true,
        ]);

        AuditLog::record(
            action: 'create_quick_reply',
            auditable: $balasan,
            description: "Membuat template balasan cepat: {$balasan->judul}",
            newValues: $balasan->toArray()
        );

        return back()->with('status', 'Template balasan cepat berhasil ditambahkan.');
    }

    /** Memperbarui template balasan cepat dan memvalidasi perpindahan merek asal-tujuan (S02). */
    public function update(Request $request, BalasanCepat $balasanCepat): RedirectResponse
    {
        $this->authorize('update', $balasanCepat);

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', 'max:50'],
            'isi_pesan' => ['required', 'string'],
            'merek_id' => ['nullable', 'integer', 'exists:merek,id'],
            'apakah_aktif' => ['nullable', 'boolean'],
        ]);

        $user = $request->user();
        $targetMerekId = !empty($validated['merek_id']) ? (int) $validated['merek_id'] : null;

        // S02: Validasi perpindahan merek asal dan tujuan
        if ($targetMerekId === null && $balasanCepat->merek_id !== null) {
            if (!$user->can('manageGlobal', BalasanCepat::class)) {
                abort(403, 'Akses ditolak: Memindahkan balasan cepat lokal menjadi global hanya diizinkan untuk peran manajerial.');
            }
        } elseif ($targetMerekId !== null && (int) $balasanCepat->merek_id !== $targetMerekId) {
            if (!$user->canAccessBrand($targetMerekId)) {
                abort(403, 'Akses ditolak: Anda tidak memiliki wewenang memindahkan balasan cepat ke merek tujuan tersebut.');
            }
        }

        $balasanCepat->update([
            'judul' => $validated['judul'],
            'kategori' => $validated['kategori'],
            'isi_pesan' => $validated['isi_pesan'],
            'merek_id' => $targetMerekId,
            'apakah_aktif' => $request->boolean('apakah_aktif', true),
        ]);

        AuditLog::record(
            action: 'update_quick_reply',
            auditable: $balasanCepat,
            description: "Memperbarui template balasan cepat: {$balasanCepat->judul}",
            newValues: $balasanCepat->toArray()
        );

        return back()->with('status', 'Template balasan cepat berhasil diperbarui.');
    }

    /** Menghapus template balasan cepat sesuai otorisasi (S02). */
    public function destroy(Request $request, BalasanCepat $balasanCepat): RedirectResponse
    {
        $this->authorize('delete', $balasanCepat);

        AuditLog::record(
            action: 'delete_quick_reply',
            auditable: $balasanCepat,
            description: "Menghapus template balasan cepat: {$balasanCepat->judul}",
            oldValues: $balasanCepat->toArray()
        );

        $balasanCepat->delete();

        return back()->with('status', 'Template balasan cepat berhasil dihapus.');
    }

    /** Endpoint JSON untuk picker balasan cepat pada modal dialog. */
    public function jsonList(Request $request): JsonResponse
    {
        $user = $request->user();
        $replies = BalasanCepat::accessibleBy($user)
            ->select('id', 'judul', 'kategori', 'isi_pesan', 'merek_id')
            ->orderBy('judul')
            ->get();

        return response()->json($replies);
    }
}
