<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Campaign;
use App\Models\Product;
use App\Models\Segment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/** Kampanye dan segmen demo untuk presentasi klien. */
class DemoKampanyeSeeder extends Seeder
{
    private Brand $brand;

    private ?User $riset;

    /** Menjalankan pengisian kampanye dan segmen demo. */
    public function run(): void
    {
        $this->brand = Brand::where('slug', 'razen-smart-service')->firstOrFail();
        $this->riset = User::where('role', 'staf_riset_data')->first();
        $this->buatKampanye();
        $this->buatSegmen();
    }

    /** Kampanye aktif yang menjadi sumber prospek inbound. */
    private function buatKampanye(): void
    {
        $manajer = User::where('role', 'manajer_pemasaran')->first();
        $daftar = [
            ['Umroh Awal Tahun 2027 - Meta Ads', 'layanan-umroh-haji', 'ads', 'running', 15000000, 'Leads umroh terkualifikasi'],
            ['Outbound Kontraktor Jawa Timur Q1', 'sewa-rental-alat-berat', 'outbound', 'running', 5000000, 'Kontrak sewa alat berat'],
            ['Rental Armada Korporat Surabaya', 'rental-transportasi-kendaraan', 'ads', 'running', 8000000, 'Kontrak rental bulanan'],
            ['Promo UMKM Go Digital', 'strategi-digital-marketing', 'ads', 'draft', 3000000, 'Langganan paket sosmed'],
        ];

        foreach ($daftar as [$nama, $produkSlug, $kanal, $status, $anggaran, $tujuan]) {
            $produk = $this->produk($produkSlug);
            Campaign::firstOrCreate(
                ['merek_id' => $this->brand->id, 'slug' => Str::slug($nama)],
                [
                    'produk_id' => $produk->id,
                    'penanggung_jawab_id' => $manajer?->id,
                    'nama' => $nama,
                    'kanal' => $kanal,
                    'tujuan' => $tujuan,
                    'anggaran' => $anggaran,
                    'tanggal_mulai' => now()->subDays(30)->toDateString(),
                    'tanggal_selesai' => now()->addDays(60)->toDateString(),
                    'status' => $status,
                ]
            );
        }
    }

    /** Segmen dinamis contoh untuk broadcast dan analisis. */
    private function buatSegmen(): void
    {
        Segment::firstOrCreate(
            ['merek_id' => $this->brand->id, 'slug' => 'calon-jamaah-umroh-jatim'],
            [
                'dibuat_oleh_id' => $this->riset?->id,
                'nama' => 'Calon Jamaah Umroh Jawa Timur',
                'tipe' => 'dynamic',
                'deskripsi' => 'Prospek umroh yang sudah memberi izin WhatsApp, untuk broadcast jadwal keberangkatan.',
                'kriteria_filter' => [
                    'produk_id' => $this->produk('layanan-umroh-haji')->id,
                    'status_persetujuan_whatsapp' => 'granted',
                ],
                'apakah_aktif' => true,
            ]
        );
    }

    /** Mengambil produk brand berdasarkan slug. */
    private function produk(string $slug): Product
    {
        return Product::where('merek_id', $this->brand->id)->where('slug', $slug)->firstOrFail();
    }
}
