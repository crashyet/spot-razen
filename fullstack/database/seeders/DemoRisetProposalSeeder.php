<?php

namespace Database\Seeders;

use App\Models\Lead;
use App\Models\Product;
use App\Models\ProspectResearch;
use App\Models\ResearchAnswer;
use App\Models\ResearchNeed;
use App\Models\ResearchProductRecommendation;
use App\Models\ResearchSource;
use App\Models\ResearchTemplate;
use App\Models\SolutionProposal;
use App\Models\SolutionProposalItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/** Riset prospek dan proposal demo untuk alur RS dan PR. */
class DemoRisetProposalSeeder extends Seeder
{
    /** Membuat satu riset disetujui beserta proposal, dan satu riset menunggu tinjauan. */
    public function run(): void
    {
        $template = ResearchTemplate::with('questions')->where('kode', 'TPL-B2B-STD')->first();
        if (! $template) {
            return;
        }

        $bambang = Lead::where('telepon_ternormalisasi', '6281000000103')->first();
        $dewi = Lead::where('telepon_ternormalisasi', '6281000000104')->first();

        if ($bambang && ! ProspectResearch::where('prospek_id', $bambang->id)->exists()) {
            $riset = $this->buatRiset($bambang, $template, 'approved', 'Analisis Kebutuhan Alat Berat PT Cipta Karya Bangun Persada', 86.5, [
                'Proyek gudang 2 lantai, 120 karyawan lapangan, 2 cabang proyek aktif di Gresik.',
                'Keterlambatan pekerjaan galian karena unit excavator milik sendiri sering rusak.',
                'Ya, anggaran sewa alat berat Rp 150 juta sudah disetujui direksi untuk Q1.',
                'Mulai minggu kedua bulan depan, durasi 3 bulan.',
                'Direktur Operasional, dengan rekomendasi Manajer Proyek.',
            ]);
            $this->buatProposal($bambang, $riset);
        }

        if ($dewi && ! ProspectResearch::where('prospek_id', $dewi->id)->exists()) {
            $this->buatRiset($dewi, $template, 'submitted', 'Kebutuhan Bulldozer CV Mitra Tambang Sejahtera', 74.0, [
                'Sekitar 60 karyawan, 1 lokasi tambang pasir di Pasuruan.',
                'Perataan lahan bekas galian harus selesai sebelum musim hujan.',
                'Anggaran masih menunggu persetujuan pemilik.',
                'Dalam 1 bulan ke depan, durasi 4 minggu.',
                'Pemilik CV, dengan masukan Kepala Pengadaan.',
            ]);
        }
    }

    /** Dokumen riset lengkap: jawaban kuesioner, kebutuhan, sumber bukti, rekomendasi produk. */
    private function buatRiset(Lead $lead, ResearchTemplate $template, string $status, string $judul, float $skor, array $jawaban): ProspectResearch
    {
        $analis = User::where('role', 'staf_riset_data')->first() ?? User::where('role', 'super_admin')->first();
        $produk = Product::find($lead->produk_id);

        $riset = ProspectResearch::create([
            'merek_id' => $lead->merek_id,
            'prospek_id' => $lead->id,
            'template_riset_id' => $template->id,
            'nomor_riset' => 'RES-' . date('Ym') . '-' . strtoupper(Str::random(6)),
            'judul' => $judul,
            'status' => $status,
            'tanggal_riset' => now()->subDays(5)->toDateString(),
            'analis_user_id' => $analis->id,
            'versi' => 1,
            'apakah_dikunci' => $status === 'approved',
            'skor_kecocokan' => $skor,
            'ringkasan_eksekutif' => 'Prospek membutuhkan ' . $produk?->nama . ' dalam waktu dekat dan memiliki pengambil keputusan yang jelas.',
            'diajukan_pada' => now()->subDays(4),
            'disetujui_pada' => $status === 'approved' ? now()->subDays(3) : null,
        ]);

        foreach ($template->questions->sortBy('urutan')->values() as $i => $q) {
            ResearchAnswer::create([
                'riset_prospek_id' => $riset->id,
                'pertanyaan_template_riset_id' => $q->id,
                'template_riset_id' => $template->id,
                'teks_jawaban' => $jawaban[$i] ?? 'Belum diketahui.',
                'nilai_skor' => (int) round($skor),
            ]);
        }

        $kebutuhan = ResearchNeed::create([
            'riset_prospek_id' => $riset->id,
            'tipe_pernyataan' => 'fact',
            'kategori' => 'problem',
            'pernyataan_kebutuhan' => $jawaban[1],
            'tingkat_prioritas' => 'high',
            'tingkat_keyakinan' => 'high',
            'status_validasi' => 'verified',
            'ringkasan_bukti' => 'Dikonfirmasi langsung melalui percakapan WhatsApp dengan prospek.',
        ]);

        ResearchSource::create([
            'riset_prospek_id' => $riset->id,
            'kebutuhan_riset_id' => $kebutuhan->id,
            'tipe_sumber' => 'direct_interview',
            'judul' => 'Percakapan WhatsApp dengan ' . $lead->nama,
            'url_atau_referensi' => 'Riwayat Live Chat Inbox RazenFlow',
            'tanggal_diambil' => now()->subDays(5)->toDateString(),
            'cuplikan_data_ekstraksi' => $jawaban[1],
            'skor_kredibilitas' => 'high',
        ]);

        if ($produk) {
            ResearchProductRecommendation::create([
                'riset_prospek_id' => $riset->id,
                'merek_id' => $lead->merek_id,
                'produk_id' => $produk->id,
                'kebutuhan_riset_id' => $kebutuhan->id,
                'alasan_kecocokan' => 'Menjawab langsung kendala utama prospek dengan unit siap pakai dan operator.',
                'estimasi_nilai' => (float) ($produk->variants()->min('harga') ?? 0) * 3,
                'skor_prioritas' => 1,
                'apakah_aktif' => true,
            ]);
        }

        return $riset;
    }

    /** Proposal resmi yang sudah dipresentasikan ke klien. */
    private function buatProposal(Lead $lead, ProspectResearch $riset): void
    {
        $cs = User::where('role', 'staf_cs_sales')->first();
        $produk = Product::with('variants')->find($lead->produk_id);
        $varian = $produk?->variants->sortByDesc('harga')->first();
        $harga = (float) ($varian?->harga ?? 0);
        $subtotal = $harga * 3;
        $diskon = round($subtotal * 0.05);

        $proposal = SolutionProposal::create([
            'merek_id' => $lead->merek_id,
            'prospek_id' => $lead->id,
            'riset_prospek_id' => $riset->id,
            'nomor_proposal' => 'PROP-' . date('Ym') . '-' . strtoupper(Str::random(6)),
            'judul' => 'Penawaran Sewa Excavator 3 Bulan untuk Proyek Gudang Gresik',
            'versi' => 1,
            'status' => 'presented',
            'staf_sales_id' => $cs?->id,
            'penulis_user_id' => $cs?->id,
            'subtotal' => $subtotal,
            'jumlah_diskon' => $diskon,
            'total_harga' => $subtotal - $diskon,
            'persentase_dp' => 30,
            'tanggal_proposal' => now()->subDays(2)->toDateString(),
            'berlaku_hingga' => now()->addDays(12)->toDateString(),
            'ringkasan_eksekutif' => 'Sewa excavator selama 3 bulan termasuk operator untuk mengatasi keterlambatan pekerjaan galian proyek gudang.',
            'syarat_dan_ketentuan' => 'Uang muka 30% sebelum mobilisasi unit. Pelunasan bertahap setiap akhir bulan sewa.',
            'diajukan_pada' => now()->subDays(2),
            'dipresentasikan_pada' => now()->subDay(),
        ]);

        SolutionProposalItem::create([
            'proposal_solusi_id' => $proposal->id,
            'merek_id' => $lead->merek_id,
            'produk_id' => $produk?->id,
            'varian_produk_id' => $varian?->id,
            'nama_item' => $varian?->nama,
            'deskripsi_solusi' => 'Unit excavator beserta operator bersertifikat, termasuk mobilisasi ke lokasi proyek.',
            'kuantitas' => 3,
            'harga_satuan' => $harga,
            'persentase_diskon' => 5,
            'subtotal' => $subtotal,
            'total_harga' => $subtotal - $diskon,
            'urutan' => 1,
        ]);
    }
}
