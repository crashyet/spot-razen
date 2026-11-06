<?php

namespace App\Http\Controllers\ManajerPemasaran\Laporan;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Product;
use App\Services\AnalitikManajerialService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanAtribusiController extends Controller
{
    public function __construct(
        protected AnalitikManajerialService $analitikService
    ) {}

    /** Menampilkan laporan komparasi model atribusi multi-touch (DB-08). */
    public function index(Request $request): View
    {
        $user = $request->user();

        $accessibleBrands = $user->isSuperAdmin()
            ? Brand::where('apakah_aktif', true)->orderBy('nama')->get()
            : $user->brands()->where('merek.apakah_aktif', true)->orderBy('nama')->get();

        $accessibleBrandIds = $accessibleBrands->pluck('id');

        $filters = [
            'merek_id' => $request->filled('merek_id') && $accessibleBrandIds->contains((int) $request->merek_id)
                ? (int) $request->merek_id
                : null,
            'produk_id' => $request->filled('produk_id') ? (int) $request->produk_id : null,
            'tanggal_mulai' => $request->query('tanggal_mulai'),
            'tanggal_akhir' => $request->query('tanggal_akhir'),
        ];

        $productsQuery = Product::whereIn('merek_id', $accessibleBrandIds);
        if ($filters['merek_id']) {
            $productsQuery->where('merek_id', $filters['merek_id']);
        }
        $products = $productsQuery->orderBy('nama')->get();

        $atribusi = $this->analitikService->getLaporanAtribusiMultiTouch($user, $filters);

        return view('manajer_pemasaran.laporan.atribusi.index', compact(
            'accessibleBrands',
            'products',
            'filters',
            'atribusi'
        ));
    }

    /** Ekspor data analisis atribusi ke CSV. */
    public function export(Request $request): StreamedResponse
    {
        $user = $request->user();

        if (! $user->isActive() || (! $user->isSuperAdmin() && ! $user->hasRole(\App\Enums\Role::MANAJER_PEMASARAN))) {
            abort(403, 'Akses ekspor ditolak.');
        }

        $filters = [
            'merek_id' => $request->filled('merek_id') ? (int) $request->merek_id : null,
            'produk_id' => $request->filled('produk_id') ? (int) $request->produk_id : null,
            'tanggal_mulai' => $request->query('tanggal_mulai'),
            'tanggal_akhir' => $request->query('tanggal_akhir'),
        ];

        $atribusi = $this->analitikService->getLaporanAtribusiMultiTouch($user, $filters);

        $headers = [
            'Kanal Pemasaran',
            'First-Touch (Konversi)',
            'First-Touch (Nilai IDR)',
            'Last-Touch (Konversi)',
            'Last-Touch (Nilai IDR)',
            'Linear Multi-Touch (Konversi)',
            'Linear Multi-Touch (Nilai IDR)',
        ];

        $rows = [];
        foreach ($atribusi['komparasi'] as $row) {
            $rows[] = [
                $row['kanal'],
                $row['first_touch']['konversi'],
                $row['first_touch']['nilai'],
                $row['last_touch']['konversi'],
                $row['last_touch']['nilai'],
                $row['linear']['konversi'],
                $row['linear']['nilai'],
            ];
        }

        $filename = 'laporan-atribusi-multitouch-' . now()->format('Ymd-His') . '.csv';
        return $this->analitikService->eksporCsvLaporan($filename, $headers, $rows, 'atribusi multi-touch');
    }

    /** Memicu pengiriman laporan terjadwal instan via email ke pengguna saat ini (DB-07). */
    public function kirimLaporanSekarang(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user->isActive() || (! $user->isSuperAdmin() && ! $user->hasRole(\App\Enums\Role::MANAJER_PEMASARAN))) {
            abort(403, 'Akses pengiriman laporan ditolak.');
        }

        $periode = $request->input('periode', 'mingguan');

        Artisan::call('report:send-scheduled', [
            '--periode' => $periode,
            '--email' => $user->email,
        ]);

        return back()->with('status', "Laporan analitik terjadwal ({$periode}) berhasil dikirim ke alamat email: {$user->email}");
    }
}
