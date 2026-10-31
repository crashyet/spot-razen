<?php

namespace App\Http\Controllers\SuperAdmin\PermintaanPenghapusan;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\PermintaanPenghapusanData;
use App\Services\RetensiDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PermintaanPenghapusanController extends Controller
{
    public function __construct(
        protected RetensiDataService $retensiService
    ) {}

    /** Menampilkan daftar permohonan penghapusan data / Hak untuk Dilupakan PDP (S20). */
    public function index(Request $request): View
    {
        $query = PermintaanPenghapusanData::with(['brand', 'lead', 'requestedBy', 'reviewedBy'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('merek_id')) {
            $query->where('merek_id', $request->integer('merek_id'));
        }

        if ($request->filled('pencarian')) {
            $kw = '%' . $request->input('pencarian') . '%';
            $query->where(function ($q) use ($kw) {
                $q->where('nomor_tiket', 'like', $kw)
                    ->orWhere('nama_pemohon', 'like', $kw)
                    ->orWhere('email_pemohon', 'like', $kw);
            });
        }

        $permintaanList = $query->paginate(15)->withQueryString();
        $brands = Brand::where('apakah_aktif', true)->get();

        return view('super_admin.permintaan_penghapusan.index', compact('permintaanList', 'brands'));
    }

    /** Mencatat permohonan penghapusan data baru (S20). */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'merek_id' => ['required', 'exists:merek,id'],
            'nama' => ['required', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:150'],
            'telepon' => ['nullable', 'string', 'max:50'],
            'alasan' => ['nullable', 'string', 'max:1000'],
        ]);

        $permintaan = $this->retensiService->ajukanPermintaan($validated, $request->user());

        return redirect()->route('super_admin.permintaan_penghapusan.index')
            ->with('status', "Permintaan penghapusan data berhasil dicatat dengan nomor tiket {$permintaan->nomor_tiket}.");
    }

    /** Memverifikasi identitas pemohon permohonan penghapusan (S20). */
    public function verifikasi(Request $request, PermintaanPenghapusanData $permintaan): RedirectResponse
    {
        $validated = $request->validate([
            'apakah_valid' => ['required', 'boolean'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $this->retensiService->verifikasiIdentitas(
            $permintaan,
            (bool) $validated['apakah_valid'],
            $validated['catatan'] ?? null,
            $request->user()
        );

        $statusText = $validated['apakah_valid'] ? 'terverifikasi' : 'ditolak';
        return redirect()->route('super_admin.permintaan_penghapusan.index')
            ->with('status', "Status permintaan {$permintaan->nomor_tiket} telah diperbarui menjadi {$statusText}.");
    }

    /** Mengeksekusi tindakan penghapusan atau anonimisasi yang telah disetujui (S20). */
    public function eksekusi(Request $request, PermintaanPenghapusanData $permintaan): RedirectResponse
    {
        $validated = $request->validate([
            'tindakan' => ['required', 'in:anonimkan,hapus'],
        ]);

        $result = $this->retensiService->eksekusiPermintaan($permintaan, $validated['tindakan'], $request->user());

        $type = $result['status'] === 'success' ? 'status' : 'error';
        return redirect()->route('super_admin.permintaan_penghapusan.index')
            ->with($type, $result['pesan']);
    }

    /** Menolak permohonan penghapusan data (S20). */
    public function tolak(Request $request, PermintaanPenghapusanData $permintaan): RedirectResponse
    {
        $validated = $request->validate([
            'alasan' => ['required', 'string', 'max:500'],
        ]);

        $this->retensiService->verifikasiIdentitas($permintaan, false, $validated['alasan'], $request->user());

        return redirect()->route('super_admin.permintaan_penghapusan.index')
            ->with('status', "Permintaan {$permintaan->nomor_tiket} berhasil ditolak.");
    }
}

