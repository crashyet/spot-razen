<?php

namespace App\Http\Controllers\ManajerPemasaran\Laporan;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Product;
use App\Models\User;
use App\Services\AnalitikManajerialService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanKinerjaCSController extends Controller
{
    /** Inisialisasi service analitik manajerial. */
    public function __construct(
        protected AnalitikManajerialService $analitikService
    ) {}

    /** Menampilkan laporan kinerja operasional staf CS dan Sales (DB-04). */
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
            'user_id' => $request->filled('user_id') ? (int) $request->user_id : null,
            'tanggal_mulai' => $request->query('tanggal_mulai'),
            'tanggal_akhir' => $request->query('tanggal_akhir'),
        ];

        $productsQuery = Product::whereIn('merek_id', $accessibleBrandIds);
        if ($filters['merek_id']) {
            $productsQuery->where('merek_id', $filters['merek_id']);
        }
        $products = $productsQuery->orderBy('nama')->get();

        $stafUsers = User::whereHas('brands', function ($b) use ($accessibleBrandIds) {
            $b->whereIn('merek.id', $accessibleBrandIds);
        })->where('role', 'staf_cs_sales')->where('is_active', true)->orderBy('name')->get();

        $kinerjaStaf = $this->analitikService->getLaporanKinerjaCS($user, $filters);

        return view('manajer_pemasaran.laporan.kinerja_cs.index', compact(
            'accessibleBrands',
            'products',
            'stafUsers',
            'filters',
            'kinerjaStaf'
        ));
    }

    /** Ekspor laporan kinerja staf CS/Sales ke format CSV dengan pengamanan formula injection. */
    public function export(Request $request): StreamedResponse
    {
        $user = $request->user();

        if (! $user->isActive() || (! $user->isSuperAdmin() && ! $user->hasRole(\App\Enums\Role::MANAJER_PEMASARAN))) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengekspor laporan kinerja.');
        }

        if ($request->filled('merek_id') && ! $user->canAccessBrand((int) $request->merek_id)) {
            abort(403, 'Anda tidak memiliki hak akses ekspor untuk brand ini.');
        }

        $accessibleBrands = $this->analitikService->getAccessibleBrandIds($user);

        $filters = [
            'merek_id' => $request->filled('merek_id') && $accessibleBrands->contains((int) $request->merek_id)
                ? (int) $request->merek_id
                : null,
            'produk_id' => $request->filled('produk_id') ? (int) $request->produk_id : null,
            'user_id' => $request->filled('user_id') ? (int) $request->user_id : null,
            'tanggal_mulai' => $request->query('tanggal_mulai'),
            'tanggal_akhir' => $request->query('tanggal_akhir'),
        ];

        $kinerjaStaf = $this->analitikService->getLaporanKinerjaCS($user, $filters);

        $headers = [
            'Nama Staf',
            'Email',
            'Prospek Ditangani',
            'Belum Respons',
            'Rata-rata Waktu Respons (Menit)',
            'Kepatuhan SLA (%)',
            'Prospek Menang',
            'Tingkat Konversi (%)',
            'Beban Kerja Aktif',
        ];

        $rows = $kinerjaStaf->map(function ($item) {
            return [
                $item['nama'],
                $item['email'],
                $item['total_ditangani'],
                $item['belum_respons'],
                $item['rata_respons_menit'] !== null ? $item['rata_respons_menit'] : '—',
                $item['kepatuhan_sla_persen'] !== null ? $item['kepatuhan_sla_persen'] . '%' : '—',
                $item['prospek_menang'],
                $item['rasio_konversi_persen'] !== null ? $item['rasio_konversi_persen'] . '%' : '—',
                $item['beban_kerja'],
            ];
        })->toArray();

        $filename = 'laporan-kinerja-cs-' . now()->format('Ymd-His') . '.csv';

        return $this->analitikService->eksporCsvLaporan($filename, $headers, $rows, 'kinerja CS dan sales');
    }
}
