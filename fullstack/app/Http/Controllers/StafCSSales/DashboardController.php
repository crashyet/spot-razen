<?php

namespace App\Http\Controllers\StafCSSales;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Lead;
use App\Models\ProductPipelineItem;
use App\Models\ProductPipelineStage;
use App\Models\ProspectInteraction;
use App\Models\SolutionProposal;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /** Menampilkan dashboard operasional Staf CS/Sales dengan fokus penanganan prospek dan SLA. */
    public function index(Request $request): View
    {
        $user = $request->user();

        $assignedBrands = $user->isSuperAdmin()
            ? Brand::where('apakah_aktif', true)->orderBy('nama')->get()
            : $user->brands()->where('merek.apakah_aktif', true)->orderBy('nama')->get();

        $brandIds = $assignedBrands->pluck('id');

        // Query dasar prospek yang ditugaskan ke staf ini (atau seluruh prospek brand jika super admin)
        $leadsBase = Lead::whereIn('merek_id', $brandIds)->where('apakah_digabung', false);
        if (!$user->isSuperAdmin()) {
            $leadsBase->where('ditugaskan_ke_id', $user->id);
        }

        // 4 Indikator Pekerjaan Utama CS & Sales
        $prospekDitugaskan = (clone $leadsBase)->count();
        $prospekMenungguRespons = (clone $leadsBase)->whereNull('waktu_respons_pertama')->count();
        $prospekTerlambatSla = (clone $leadsBase)->where('status_sla', 'terlambat')->count();

        // Proposal penjualan aktif
        $proposalQuery = SolutionProposal::whereIn('merek_id', $brandIds)
            ->whereNotIn('status', ['won', 'lost', 'rejected']);
        if (!$user->isSuperAdmin()) {
            $proposalQuery->where(function ($q) use ($user) {
                $q->where('staf_sales_id', $user->id)
                    ->orWhere('penulis_user_id', $user->id);
            });
        }
        $proposalAktifCount = $proposalQuery->count();

        // Daftar prospek prioritas penanganan (belum direspons atau SLA mendekati batas / terlambat)
        $prospekPrioritas = (clone $leadsBase)
            ->with(['brand', 'business'])
            ->where(function ($q) {
                $q->whereNull('waktu_respons_pertama')
                    ->orWhereIn('status_sla', ['terlambat', 'mendekati_batas']);
            })
            ->orderByRaw("CASE WHEN status_sla = 'terlambat' THEN 1 WHEN waktu_respons_pertama IS NULL THEN 2 ELSE 3 END")
            ->latest('waktu_ditugaskan')
            ->limit(5)
            ->get();

        // Proposal yang perlu ditindaklanjuti
        $proposalTindakLanjutQuery = SolutionProposal::whereIn('merek_id', $brandIds)
            ->with(['lead', 'brand'])
            ->whereNotIn('status', ['won', 'lost', 'rejected']);
        if (!$user->isSuperAdmin()) {
            $proposalTindakLanjutQuery->where(function ($q) use ($user) {
                $q->where('staf_sales_id', $user->id)
                    ->orWhere('penulis_user_id', $user->id);
            });
        }
        $proposalTindakLanjut = $proposalTindakLanjutQuery
            ->latest()
            ->limit(4)
            ->get();

        // DB-02: Pastikan semua prospek ber-produk sudah tersinkronisasi dengan papan tahapan penjualan
        app(\App\Services\PipelineService::class)->sinkronkanProspekMerek($brandIds->all());

        // Ringkasan progres tahapan penjualan: agregasi unik per nama tahap lintas seluruh produk agar tidak duplikat "Baru" 5x dan jumlah cocok dengan papan
        $allStages = ProductPipelineStage::whereHas('product', fn ($q) => $q->whereIn('merek_id', $brandIds))
            ->withCount(['pipelineItems as prospek_count' => function ($q) use ($brandIds) {
                $q->whereHas('lead', function ($lq) use ($brandIds) {
                    $lq->whereIn('merek_id', $brandIds)
                        ->where(fn ($mq) => $mq->where('apakah_digabung', false)->orWhereNull('apakah_digabung'));
                });
            }])
            ->orderBy('urutan')
            ->get();

        $tahapanRingkasan = $allStages
            ->groupBy(fn ($stage) => strtolower(trim((string) $stage->nama)))
            ->map(function ($group) {
                $first = $group->sortBy('urutan')->first();
                return (object) [
                    'nama' => $first->nama,
                    'warna' => $first->warna ?? '#1D2F8C',
                    'urutan' => (int) $group->min('urutan'),
                    'prospek_count' => (int) $group->sum('prospek_count'),
                ];
            })
            ->sortBy('urutan')
            ->values();

        // Riwayat komunikasi terbaru
        $komunikasiTerbaru = ProspectInteraction::whereIn('merek_id', $brandIds)
            ->with(['lead', 'user', 'brand'])
            ->latest('waktu_interaksi')
            ->limit(4)
            ->get();

        return view('staf_cs_sales.dashboard.index', compact(
            'assignedBrands',
            'prospekDitugaskan',
            'prospekMenungguRespons',
            'prospekTerlambatSla',
            'proposalAktifCount',
            'prospekPrioritas',
            'proposalTindakLanjut',
            'tahapanRingkasan',
            'komunikasiTerbaru'
        ));
    }
}
