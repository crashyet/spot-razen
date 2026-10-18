<?php

namespace App\Http\Controllers\SuperAdmin\DaftarBlokir;

use App\Http\Controllers\Controller;
use App\Http\Requests\SuperAdmin\StoreGlobalBlockRequest;
use App\Models\AuditLog;
use App\Models\GlobalBlock;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DaftarBlokirController extends Controller
{
    /** Menampilkan daftar pemblokiran kontak global lintas brand (SG-07). */
    public function index(Request $request): View
    {
        $query = GlobalBlock::with('creator');

        if ($request->filled('type')) {
            $query->where('tipe_blokir', $request->type);
        }

        if ($request->filled('search')) {
            $search = '%' . trim((string) $request->search) . '%';
            $query->where(function ($q) use ($search) {
                $q->where('nilai_pengenal', 'like', $search)
                    ->orWhere('alasan', 'like', $search);
            });
        }

        $blocks = $query->latest()->paginate(10)->withQueryString();

        return view('super_admin.daftar_blokir.index', compact('blocks'));
    }

    /** Menambahkan identifier baru ke daftar pemblokiran global. */
    public function store(StoreGlobalBlockRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $user = $request->user();

        $type = $validated['type'] ?? $validated['tipe_blokir'];
        $identifier = $validated['identifier'] ?? $validated['nilai_pengenal'];

        // Pastikan tidak ada duplikasi entri
        $exists = GlobalBlock::where('tipe_blokir', $type)
            ->where('nilai_pengenal', $identifier)
            ->exists();

        if ($exists) {
            return back()->withInput()->withErrors([
                'identifier' => 'Identifier ini sudah terdaftar dalam daftar blokir global.',
            ]);
        }

        $block = GlobalBlock::create([
            'tipe_blokir' => $type,
            'nilai_pengenal' => $identifier,
            'alasan' => $validated['reason'] ?? $validated['alasan'] ?? null,
            'sumber' => $validated['source'] ?? $validated['sumber'] ?? 'admin_input',
            'dibuat_oleh_id' => $user->id,
        ]);

        AuditLog::record(
            action: 'create_global_block',
            auditable: $block,
            description: 'Penambahan entri daftar blokir global',
            newValues: ['type' => $block->type, 'identifier' => $block->identifier]
        );

        return redirect()->route('super_admin.daftar_blokir.index')
            ->with('status', "Identifier '{$block->identifier}' berhasil ditambahkan ke daftar blokir global.");
    }

    /** Menghapus entri dari daftar blokir global. */
    public function destroy(Request $request, GlobalBlock $daftar_blokir): RedirectResponse
    {
        $user = $request->user();
        if (! $user->isSuperAdmin()) {
            abort(403);
        }

        $identifier = $daftar_blokir->identifier;
        $before = $daftar_blokir->only(['type', 'identifier']);

        $daftar_blokir->delete();

        AuditLog::record(
            action: 'delete_global_block',
            auditable: $daftar_blokir,
            description: 'Penghapusan entri daftar blokir global',
            oldValues: $before
        );

        return redirect()->route('super_admin.daftar_blokir.index')
            ->with('status', "Identifier '{$identifier}' berhasil dihapus dari daftar blokir.");
    }
}
