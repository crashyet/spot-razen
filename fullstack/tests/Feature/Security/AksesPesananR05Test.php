<?php

namespace Tests\Feature\Security;

use App\Models\Brand;
use App\Models\Lead;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\ProductVariant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AksesPesananR05Test extends TestCase
{
    use RefreshDatabase;

    /** Setup fixture pesanan dengan token akses berentropi tinggi. */
    protected function createOrderWithToken(): Order
    {
        $brand = Brand::create(['nama' => 'Brand Alfa', 'slug' => 'brand-alfa', 'apakah_aktif' => true]);
        $type = ProductType::create(['merek_id' => $brand->id, 'nama' => 'Tipe Alfa', 'slug' => 'tipe-alfa']);

        $product = Product::create([
            'merek_id' => $brand->id,
            'tipe_produk_id' => $type->id,
            'nama' => 'Layanan Alfa',
            'slug' => 'layanan-alfa',
            'status' => 'active',
        ]);

        $variant = ProductVariant::create([
            'produk_id' => $product->id,
            'nama' => 'Paket Standar',
            'harga' => 1500000,
            'status' => 'available',
        ]);

        $lead = Lead::create([
            'merek_id' => $brand->id,
            'nama' => 'Budi Santoso',
            'telepon' => '081234567890',
            'telepon_ternormalisasi' => '6281234567890',
            'email' => 'budi@example.com',
            'status' => 'new',
        ]);

        $token = bin2hex(random_bytes(32));

        return Order::create([
            'nomor_pesanan' => Order::generateOrderNumber(),
            'merek_id' => $brand->id,
            'prospek_id' => $lead->id,
            'produk_id' => $product->id,
            'varian_produk_id' => $variant->id,
            'sumber' => 'landing_page',
            'jumlah' => 1,
            'total_harga' => 1500000,
            'status' => 'menunggu_pembayaran',
            'metadata' => [
                'token_akses' => $token,
                'token_kedaluwarsa' => now()->addDays(30)->toIso8601String(),
                'pemesan_snapshot' => [
                    'nama' => 'Budi Santoso',
                    'email' => 'budi@example.com',
                    'telepon' => '081234567890',
                ],
            ],
        ]);
    }

    /** 10. Pengunjung anonim tanpa token/sesi ditolak melihat rincian pembayaran (R05). */
    public function test_10_pengunjung_anonim_tanpa_token_ditolak(): void
    {
        $order = $this->createOrderWithToken();
        session()->flush();

        $res = $this->get(route('pesanan.bayar', $order->nomor_pesanan));
        $res->assertStatus(403);
    }

    /** 11. Nomor pesanan saja pada halaman sukses tanpa token/sesi ditolak (R05). */
    public function test_11_nomor_pesanan_saja_tanpa_token_ditolak(): void
    {
        $order = $this->createOrderWithToken();
        session()->flush();

        $res = $this->get(route('pesanan.selesai', ['merchantOrderId' => $order->nomor_pesanan]));
        $res->assertStatus(403);
    }

    /** 12. Token akses yang tidak valid atau palsu ditolak (R05). */
    public function test_12_token_akses_palsu_ditolak(): void
    {
        $order = $this->createOrderWithToken();
        session()->flush();

        $res = $this->get(route('pesanan.bayar', ['order' => $order->nomor_pesanan, 'token' => 'invalid-token-palsu-123']));
        $res->assertStatus(403);
    }

    /** 13. Pelanggan sah dengan token atau sesi checkout dapat mengakses status pesanan (R05). */
    public function test_13_pelanggan_sah_dengan_token_dapat_mengakses(): void
    {
        $order = $this->createOrderWithToken();
        $token = $order->getAccessToken();

        $res = $this->get(route('pesanan.bayar', ['order' => $order->nomor_pesanan, 'token' => $token]));
        $res->assertStatus(200);

        $resSelesai = $this->get(route('pesanan.selesai', ['merchantOrderId' => $order->nomor_pesanan, 'token' => $token]));
        $resSelesai->assertStatus(200);
    }

    /** 14. Data pribadi pemesan disamarkan pada halaman pembayaran publik (R05). */
    public function test_14_data_pribadi_disamarkan_pada_halaman_pembayaran(): void
    {
        $order = $this->createOrderWithToken();
        $token = $order->getAccessToken();

        $res = $this->get(route('pesanan.bayar', ['order' => $order->nomor_pesanan, 'token' => $token]));
        $res->assertStatus(200);

        // Memastikan nomor telepon lengkap tidak bocor
        $res->assertSee($order->maskedCustomerName());
        $res->assertSee($order->maskedCustomerPhone());
        $res->assertDontSee('081234567890');
    }
}

