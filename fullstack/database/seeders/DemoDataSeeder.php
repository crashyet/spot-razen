<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Campaign;
use App\Models\Lead;
use App\Models\LeadBusiness;
use App\Models\LeadConsent;
use App\Models\LeadSource;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductPipelineItem;
use App\Models\ProspectInteraction;
use App\Models\User;
use App\Support\ContactNormalizer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use RuntimeException;

/** Data demo realistis untuk presentasi klien; aman dijalankan ulang (idempoten). */
class DemoDataSeeder extends Seeder
{
    private Brand $brand;

    private ?User $cs;

    private ?User $riset;

    /** @var array<string, Campaign> */
    private array $kampanye = [];

    /** Menjalankan pengisian data demo: prospek, percakapan, tahapan, pesanan, kampanye. */
    public function run(): void
    {
        $this->brand = Brand::where('slug', 'razen-smart-service')->first()
            ?? throw new RuntimeException('Brand razen-smart-service belum ada. Jalankan ProdukLayananSeeder dahulu.');
        $this->cs = User::where('role', 'staf_cs_sales')->first();
        $this->riset = User::where('role', 'staf_riset_data')->first();

        $this->call(DemoKampanyeSeeder::class);
        $this->kampanye = Campaign::where('merek_id', $this->brand->id)->with('product')->get()
            ->keyBy(fn (Campaign $c) => $c->product?->slug)->all();

        foreach (require __DIR__ . '/demo/prospek.php' as $data) {
            $this->buatProspek($data);
        }

        $this->call(DemoRisetProposalSeeder::class);
    }

    /** Membuat satu prospek lengkap beserta sumber, izin, percakapan, tahapan, dan pesanan. */
    private function buatProspek(array $d): void
    {
        $telepon = ContactNormalizer::normalizePhone($d['telepon']);
        if (Lead::where('merek_id', $this->brand->id)->where('telepon_ternormalisasi', $telepon)->exists()) {
            return;
        }

        $produk = $this->produk($d['produk']);
        $waktu = now()->subDays($d['hari'])->setTime(9, 0);
        $inbound = in_array($d['sumber'], ['campaign_inbound', 'referral'], true);

        $firstCsIndex = null;
        foreach ($d['chat'] as $idx => [$arah, $teks]) {
            if ($arah === 'cs') {
                $firstCsIndex = $idx;
                break;
            }
        }
        $assignedAt = $waktu->copy()->addMinutes(2);
        $firstResponseAt = $firstCsIndex !== null ? $waktu->copy()->addMinutes(7 * ($firstCsIndex + 1)) : null;

        $lead = Lead::create([
            'merek_id' => $this->brand->id,
            'perusahaan_prospek_id' => $this->perusahaan($d)?->id,
            'produk_id' => $produk->id,
            'kampanye_id' => $d['sumber'] === 'campaign_inbound' ? ($this->kampanye[$d['produk']]->id ?? null) : null,
            'dibuat_oleh_id' => $this->riset?->id,
            'ditugaskan_ke_id' => $this->cs?->id,
            'waktu_ditugaskan' => $assignedAt,
            'waktu_respons_pertama' => $firstResponseAt,
            'status_sla' => $firstResponseAt ? 'selesai' : 'dalam_batas',
            'tipe' => $d['perusahaan'] ? 'business' : 'person',
            'nama' => $d['nama'],
            'jabatan' => $d['jabatan'],
            'telepon' => $d['telepon'],
            'telepon_ternormalisasi' => $telepon,
            'email' => $d['email'],
            'kota' => $d['kota'],
            'provinsi' => 'Jawa Timur',
            'status' => $d['status'],
            'status_persetujuan_whatsapp' => $inbound ? 'granted' : 'unverified',
            'status_persetujuan_email' => $inbound ? 'granted' : 'unverified',
            'dasar_hukum' => $inbound ? 'consent' : 'public_business_data',
            'catatan' => 'Data demo presentasi.',
        ]);
        $lead->forceFill(['created_at' => $waktu, 'updated_at' => $waktu])->saveQuietly();

        LeadSource::create([
            'merek_id' => $this->brand->id,
            'lead_id' => $lead->id,
            'source_type' => $d['sumber'],
            'legal_basis' => $inbound ? 'opt_in' : 'legitimate_interest',
            'reference_name' => $this->labelSumber($d),
            'acquired_at' => $waktu,
        ]);

        if ($inbound) {
            foreach (['whatsapp', 'email'] as $kanal) {
                LeadConsent::create([
                    'merek_id' => $this->brand->id,
                    'prospek_id' => $lead->id,
                    'kanal' => $kanal,
                    'status_persetujuan' => 'granted',
                    'teks_persetujuan' => 'Prospek mencentang persetujuan kebijakan privasi pada formulir ' . $this->labelSumber($d) . '.',
                    'diperoleh_pada' => $waktu,
                    'url_sumber' => url('/produk/' . $d['produk']),
                ]);
            }
        }

        $this->buatPercakapan($lead, $d, $waktu);
        $this->aturTahapan($lead, $produk, $d, $waktu);

        if (! empty($d['pesanan'])) {
            $this->buatPesanan($lead, $produk, $d['pesanan'], $waktu);
        }
    }

    /** Riwayat percakapan WhatsApp yang tampil di Live Chat Inbox. */
    private function buatPercakapan(Lead $lead, array $d, Carbon $waktu): void
    {
        $jumlah = count($d['chat']);
        foreach ($d['chat'] as $i => [$arah, $teks]) {
            $terakhir = $i === $jumlah - 1;
            ProspectInteraction::create([
                'merek_id' => $this->brand->id,
                'prospek_id' => $lead->id,
                'user_id' => $arah === 'cs' ? $this->cs?->id : null,
                'tipe_interaksi' => 'whatsapp',
                'nama_kontak' => match ($arah) {
                    'in' => $lead->nama,
                    'bot' => 'Razen AI Bot',
                    default => $this->cs?->name ?? 'Staf CS',
                },
                'waktu_interaksi' => $waktu->copy()->addMinutes(7 * ($i + 1)),
                'ringkasan' => $arah === 'in' ? "Pesan Masuk: {$teks}" : $teks,
                'sentimen_prospek' => $d['status'] === 'lost' ? 'negative' : 'positive',
                'apakah_selesai' => ! (! empty($d['terbuka']) && $terakhir),
            ]);
        }
    }

    /** Memindahkan kartu prospek ke tahap penjualan yang sesuai skenario demo. */
    private function aturTahapan(Lead $lead, Product $produk, array $d, Carbon $waktu): void
    {
        $tahap = $produk->pipelineStages()->orderBy('urutan')->get()->firstWhere('urutan', $d['tahap'])
            ?? $produk->ensureDefaultPipelineStages()->firstWhere('urutan', $d['tahap']);

        ProductPipelineItem::updateOrCreate(
            ['prospek_id' => $lead->id, 'produk_id' => $produk->id],
            [
                'tahapan_id' => $tahap->id,
                'nilai_estimasi' => $d['nilai'],
                'kategori_alasan_kalah' => isset($d['kalah']) ? 'anggaran_belum_tersedia' : null,
                'alasan_kalah' => $d['kalah'] ?? null,
                'ditangani_oleh_id' => $this->cs?->id,
                'waktu_pindah_tahap' => $waktu->copy()->addDays(min($d['hari'], 2)),
            ]
        );
    }

    /** Pesanan dari halaman produk beserta catatan pembayarannya. */
    private function buatPesanan(Lead $lead, Product $produk, array $p, Carbon $waktu): void
    {
        $varian = $produk->variants()->where('nama', $p['varian'])->first();
        $total = (float) ($varian?->harga ?? 0) * $p['jumlah'];
        $dipesan = $waktu->copy()->addHours(2);

        $order = Order::create([
            'nomor_pesanan' => Order::generateOrderNumber(),
            'merek_id' => $this->brand->id,
            'prospek_id' => $lead->id,
            'produk_id' => $produk->id,
            'varian_produk_id' => $varian?->id,
            'kampanye_id' => $lead->kampanye_id,
            'sumber' => 'landing_page',
            'jumlah' => $p['jumlah'],
            'total_harga' => $total,
            'status' => $p['lunas'] ? 'dibayar' : 'menunggu_pembayaran',
            'dibayar_pada' => $p['lunas'] ? $dipesan->copy()->addMinutes(25) : null,
            'jatuh_tempo_pada' => $p['lunas'] ? null : now()->addDays(2),
            'metadata' => ['pemesan_snapshot' => [
                'nama' => $lead->nama, 'email' => $lead->email,
                'telepon' => $lead->telepon, 'telepon_ternormalisasi' => $lead->telepon_ternormalisasi,
            ]],
        ]);
        $order->forceFill(['created_at' => $dipesan, 'updated_at' => $dipesan])->saveQuietly();

        Payment::create([
            'pesanan_id' => $order->id,
            'nomor_transaksi' => 'DEMO-' . strtoupper(Str::random(10)),
            'penyedia' => 'duitku',
            'metode_pembayaran' => $p['lunas'] ? 'QRIS' : 'BCA VA',
            'jumlah' => $total,
            'status' => $p['lunas'] ? 'sukses' : 'pending',
            'waktu_dibayar' => $order->dibayar_pada,
        ]);
    }

    /** Profil perusahaan untuk prospek B2B. */
    private function perusahaan(array $d): ?LeadBusiness
    {
        if (empty($d['perusahaan'])) {
            return null;
        }

        return LeadBusiness::firstOrCreate(
            ['merek_id' => $this->brand->id, 'slug' => Str::slug($d['perusahaan'])],
            [
                'dibuat_oleh_id' => $this->riset?->id,
                'nama' => $d['perusahaan'],
                'kategori_industri' => $d['industri'],
                'skala' => 'menengah',
                'kota' => $d['kota'],
                'email' => $d['email'],
            ]
        );
    }

    /** Label asal prospek yang mudah dibaca. */
    private function labelSumber(array $d): string
    {
        return match ($d['sumber']) {
            'campaign_inbound' => 'kampanye ' . ($this->kampanye[$d['produk']]->nama ?? 'website'),
            'referral' => 'rekomendasi pelanggan',
            'public_directory' => 'direktori bisnis publik',
            default => 'input staf riset',
        };
    }

    /** Mengambil produk brand berdasarkan slug. */
    private function produk(string $slug): Product
    {
        return Product::where('merek_id', $this->brand->id)->where('slug', $slug)->firstOrFail();
    }
}
