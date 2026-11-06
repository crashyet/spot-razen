<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\Lead;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\ProductVariant;
use App\Models\User;
use App\Services\StatusPembayaranService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PesananDanPembayaranTest extends TestCase
{
    use RefreshDatabase;

    private User $manager;
    private Brand $brand;
    private Product $product;
    private ProductVariant $variant;
    private Lead $lead;

    protected function setUp(): void
    {
        parent::setUp();

        // Fake WhatsApp HTTP Gateway
        Http::fake([
            '*/message/sendText/*' => Http::response(['status' => 'SENT'], 200),
        ]);

        $this->brand = Brand::create([
            'nama' => 'Razen Solusi Digital',
            'slug' => 'razen-solusi-digital',
            'apakah_aktif' => true,
        ]);

        $this->manager = User::factory()->create([
            'role' => Role::MANAJER_PEMASARAN->value,
            'is_active' => true,
        ]);
        $this->manager->brands()->attach($this->brand->id);

        $productType = ProductType::create([
            'merek_id' => $this->brand->id,
            'nama' => 'Software & SaaS',
            'slug' => 'software-saas',
            'status' => 'active',
        ]);

        $this->product = Product::create([
            'merek_id' => $this->brand->id,
            'tipe_produk_id' => $productType->id,
            'nama' => 'Razen CRM Pro Cloud',
            'slug' => 'razen-crm-pro-cloud',
            'status' => 'active',
        ]);

        $this->variant = ProductVariant::create([
            'produk_id' => $this->product->id,
            'nama' => 'Lisensi 1 Tahun (5 User)',
            'harga' => 2500000,
            'status' => 'available',
        ]);

        $this->lead = Lead::create([
            'merek_id' => $this->brand->id,
            'produk_id' => $this->product->id,
            'nama' => 'Budi Santoso',
            'telepon' => '081234567890',
            'email' => 'budi.santoso@corporate.com',
            'status' => 'new',
        ]);
    }

    /** Menguji pelunasan pesanan otomatis memicu pengiriman akses produk digital (OP-03). */
    public function test_mark_as_paid_triggers_digital_product_delivery(): void
    {
        $order = Order::create([
            'nomor_pesanan' => Order::generateOrderNumber(),
            'merek_id' => $this->brand->id,
            'prospek_id' => $this->lead->id,
            'produk_id' => $this->product->id,
            'varian_produk_id' => $this->variant->id,
            'sumber' => 'landing_page',
            'jumlah' => 1,
            'total_harga' => 2500000,
            'status' => 'menunggu_pembayaran',
        ]);

        $statusService = app(StatusPembayaranService::class);
        $result = $statusService->markAsPaid(
            order: $order,
            paymentDetails: [
                'metode_pembayaran' => 'QRIS',
                'referensi_pembayaran' => 'REF-DUITKU-12345',
            ],
            source: 'duitku_callback'
        );

        $this->assertTrue($result);
        $order->refresh();

        $this->assertEquals('dibayar', $order->status);
        $this->assertNotNull($order->dibayar_pada);

        // Verifikasi metadata produk digital terbentuk (OP-03)
        $digitalInfo = $order->metadata['produk_digital'] ?? null;
        $this->assertNotNull($digitalInfo);
        $this->assertStringStartsWith('KEY-', $digitalInfo['kunci_lisensi']);
        $this->assertNotNull($digitalInfo['token_unduh']);
        $this->assertStringContainsString('/unduh-digital/', $digitalInfo['tautan_unduh']);
    }

    /** Menguji pelunasan pesanan otomatis memicu alur pasca-pembelian: survei kepuasan & kode referral (OP-08). */
    public function test_mark_as_paid_triggers_post_purchase_survey_and_referral(): void
    {
        $order = Order::create([
            'nomor_pesanan' => Order::generateOrderNumber(),
            'merek_id' => $this->brand->id,
            'prospek_id' => $this->lead->id,
            'produk_id' => $this->product->id,
            'sumber' => 'chat',
            'total_harga' => 1500000,
            'status' => 'menunggu_pembayaran',
        ]);

        $statusService = app(StatusPembayaranService::class);
        $statusService->markAsPaid($order, [], 'duitku_callback');

        $order->refresh();

        // Verifikasi metadata pasca-pembelian terbentuk (OP-08)
        $postPurchase = $order->metadata['pasca_pembelian'] ?? null;
        $this->assertNotNull($postPurchase);
        $this->assertStringStartsWith('REF-', $postPurchase['kode_referral']);
        $this->assertStringContainsString('/survei/', $postPurchase['tautan_survei']);
    }

    /** Menguji alur pengajuan dan persetujuan pengembalian dana (refund) (OP-06). */
    public function test_refund_request_and_approval_workflow(): void
    {
        $order = Order::create([
            'nomor_pesanan' => Order::generateOrderNumber(),
            'merek_id' => $this->brand->id,
            'prospek_id' => $this->lead->id,
            'produk_id' => $this->product->id,
            'sumber' => 'landing_page',
            'total_harga' => 2000000,
            'status' => 'dibayar',
            'dibayar_pada' => now(),
        ]);

        // 1. Manajer mengajukan refund
        $requestResponse = $this->actingAs($this->manager)
            ->post(route('manajer_pemasaran.pesanan.refund.request', $order), [
                'nominal' => 2000000,
                'alasan' => 'Pelanggan membatalkan implementasi proyek',
            ]);

        $requestResponse->assertRedirect();
        $order->refresh();
        $this->assertEquals('menunggu_pengembalian_dana', $order->status);
        $this->assertEquals('menunggu_persetujuan', $order->metadata['refund']['status']);

        // 2. Manajer menyetujui refund
        $approveResponse = $this->actingAs($this->manager)
            ->post(route('manajer_pemasaran.pesanan.refund.approve', $order), [
                'catatan' => 'Refund disetujui sesuai klausul garansi 14 hari',
            ]);

        $approveResponse->assertRedirect();
        $order->refresh();
        $this->assertEquals('dikembalikan', $order->status);
        $this->assertEquals('disetujui', $order->metadata['refund']['status']);

        $this->assertDatabaseHas('log_audit', [
            'tindakan' => 'persetujuan_refund',
        ]);
    }

    /** Menguji ekspor transaksi ke CSV untuk rekonsiliasi akuntansi (OP-07). */
    public function test_manager_can_export_accounting_reconciliation_csv(): void
    {
        Order::create([
            'nomor_pesanan' => Order::generateOrderNumber(),
            'merek_id' => $this->brand->id,
            'prospek_id' => $this->lead->id,
            'produk_id' => $this->product->id,
            'sumber' => 'landing_page',
            'total_harga' => 3000000,
            'status' => 'dibayar',
            'dibayar_pada' => now(),
        ]);

        $response = $this->actingAs($this->manager)
            ->get(route('manajer_pemasaran.pesanan.export'));

        $response->assertStatus(200);
        $this->assertTrue($response->headers->contains('content-type', 'text/csv; charset=UTF-8'));
    }

    /** Menguji halaman daftar pesanan dan detail pesanan. */
    public function test_manager_can_view_orders_index_and_detail(): void
    {
        $order = Order::create([
            'nomor_pesanan' => Order::generateOrderNumber(),
            'merek_id' => $this->brand->id,
            'prospek_id' => $this->lead->id,
            'produk_id' => $this->product->id,
            'sumber' => 'whatsapp',
            'total_harga' => 2500000,
            'status' => 'dibayar',
            'dibayar_pada' => now(),
        ]);

        $indexResponse = $this->actingAs($this->manager)
            ->get(route('manajer_pemasaran.pesanan.index'));

        $indexResponse->assertStatus(200);
        $indexResponse->assertSee($order->nomor_pesanan);

        $showResponse = $this->actingAs($this->manager)
            ->get(route('manajer_pemasaran.pesanan.show', $order));

        $showResponse->assertStatus(200);
        $showResponse->assertSee($order->nomor_pesanan);
        $showResponse->assertSeeText('Akses & Lisensi Produk Digital');
    }
}
