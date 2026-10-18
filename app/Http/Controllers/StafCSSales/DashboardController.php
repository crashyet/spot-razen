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
            ->with(['lead', 'product', 'brand'])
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

        // Ringkasan progres tahapan penjualan (agregat per jenis tahap standar)
        $tahapanRingkasan = ProductPipelineStage::whereHas('product', fn ($q) => $q->whereIn('merek_id', $brandIds))
            ->withCount(['pipelineItems as prospek_count' => function ($q) use ($brandIds, $user) {
                $q->whereHas('lead', function ($lq) use ($brandIds, $user) {
                    $lq->whereIn('merek_id', $brandIds)->where('apakah_digabung', false);
                    if (!$user->isSuperAdmin()) {
                        $lq->where('ditugaskan_ke_id', $user->id);
                    }
                });
            }])
            ->orderBy('urutan')
            ->limit(6)
            ->get();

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
