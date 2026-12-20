<?php

namespace App\Http\Controllers\ManajerPemasaran\Laporan;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Product;
use App\Services\AnalitikManajerialService;
use App\Support\CsvReportExporter;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanChatbotController extends Controller
{
    /** Menampilkan halaman laporan performa dan kinerja chatbot AI (DB-03). */
    public function index(Request $request, AnalitikManajerialService $analitikService): View
    {
        $user = $request->user();
        $brandIds = $analitikService->getAccessibleBrandIds($user);
        $brands = Brand::whereIn('id', $brandIds)->orderBy('nama')->get();

        $productQuery = Product::whereIn('merek_id', $brandIds)->orderBy('nama');
        if ($request->filled('merek_id')) {
            $productQuery->where('merek_id', $request->integer('merek_id'));
        }
        $products = $productQuery->get();

        $filters = $request->only(['merek_id', 'produk_id', 'tanggal_mulai', 'tanggal_akhir']);
        $laporan = $analitikService->getLaporanKinerjaChatbot($user, $filters);

        return view('manajer_pemasaran.laporan.chatbot', compact('laporan', 'brands', 'products', 'filters'));
    }

    /** Ekspor ringkasan performa chatbot ke format CSV (DB-03). */
    public function export(Request $request, AnalitikManajerialService $analitikService): StreamedResponse
    {
        $user = $request->user();
        $filters = $request->only(['merek_id', 'produk_id', 'tanggal_mulai', 'tanggal_akhir']);
        $laporan = $analitikService->getLaporanKinerjaChatbot($user, $filters);

        $headers = ['Metrik', 'Nilai'];
        $rows = [
            ['Total Percakapan Ditangani', $laporan['total_percakapan']],
            ['Selesai Mandiri (Tanpa Manusia)', $laporan['selesai_tanpa_manusia']],
            ['Persentase Selesai Mandiri', $laporan['persentase_selesai_tanpa_manusia'] . '%'],
            ['Total Serah-Terima ke CS Manusia', $laporan['total_serah_terima']],
            ['Tingkat Serah-Terima (Handover Rate)', $laporan['tingkat_serah_terima_persen'] . '%'],
            ['Topik Butuh Penyesuaian Pengetahuan', $laporan['topik_tak_terjawab_count']],
            ['Indeks Kepuasan Pengguna (Skala 5)', $laporan['rata_kepuasan'] ?? 'Belum ada data'],
        ];

        return CsvReportExporter::export('laporan-kinerja-chatbot-' . date('Ymd-His') . '.csv', $headers, $rows, 'laporan kinerja chatbot');
    }
}
