<?php

namespace Tests\Feature\Security;

use App\Enums\Role;
use App\Models\AuditLog;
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
use Tests\TestCase;

class KeamananPembayaranR01Test extends TestCase
{
    use RefreshDatabase;

    /** Fixture data dasar untuk pengujian status pesanan dan pembayaran. */
    protected function createOrderFixture(string $orderStatus = 'menunggu_pembayaran', string $paymentStatus = 'pending'): Order
    {
        $brand = Brand::create([
            'nama' => 'Razen Test Brand',
            'slug' => 'razen-test-brand',
            'apakah_aktif' => true,
        ]);

        $productType = ProductType::create([
            'merek_id' => $brand->id,
            'nama' => 'Layanan Keamanan',
            'slug' => 'layanan-keamanan',
        ]);

        $product = Product::create([
            'merek_id' => $brand->id,
            'tipe_produk_id' => $productType->id,
            'nama' => 'Paket Audit Keamanan',
            'slug' => 'paket-audit-keamanan',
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
            'nama' => 'Klien Audit',
            'telepon' => '081234567890',
            'telepon_ternormalisasi' => '6281234567890',
            'email' => 'klien@example.com',
            'status' => 'new',
        ]);

        $order = Order::create([
            'nomor_pesanan' => 'ORD-SEC-' . strtoupper(bin2hex(random_bytes(3))),
            'merek_id' => $brand->id,
            'prospek_id' => $lead->id,
            'produk_id' => $product->id,
            'sumber' => 'landing_page',
            'jumlah' => 1,
            'total_harga' => 1500000,
            'status' => $orderStatus,
        ]);

        Payment::create([
            'pesanan_id' => $order->id,
            'nomor_transaksi' => Payment::generateTransactionNumber(),
            'penyedia' => 'duitku',
            'referensi_pembayaran' => 'REF-' . time(),
            'jumlah' => 1500000,
            'status' => $paymentStatus,
        ]);

        return $order->fresh(['latestPayment']);
    }

    /** Skenario A: Pengunjung anonim ditolak mengakses simulasi pelunasan pesanan. */
    public function test_skenario_a_pengunjung_anonim_tidak_bisa_memanggil_simulasi_pembayaran(): void
    {
        $order = $this->createOrderFixture();

        $response = $this->post(route('pesanan.simulasi_lunas', $order->nomor_pesanan));

        // Akses ditolak: dialihkan ke login atau status tidak terotorisasi
        $this->assertTrue($response->isRedirect(route('login')) || $response->status() === 401 || $response->status() === 403);

        $order->refresh();
        $this->assertEquals('menunggu_pembayaran', $order->status);
        $this->assertNull($order->dibayar_pada);
        $this->assertEquals('pending', $order->latestPayment->status);

        // Pastikan tidak ada log audit pelunasan ilegal yang tercatat
        $this->assertDatabaseMissing('log_audit', [
            'tipe_entitas' => Order::class,
            'id_entitas' => $order->id,
            'tindakan' => 'konfirmasi_pembayaran_lunas',
        ]);
    }

    /** Pengguna internal non-Super Admin ditolak mengakses simulasi pelunasan (403). */
    public function test_pengguna_non_super_admin_ditolak_mengakses_simulasi(): void
    {
        $order = $this->createOrderFixture();
        $staffCs = User::factory()->create(['role' => Role::STAF_CS_SALES->value, 'is_active' => true]);

        $this->actingAs($staffCs);

        $response = $this->post(route('pesanan.simulasi_lunas', $order->nomor_pesanan));
        $response->assertStatus(403);

        $order->refresh();
        $this->assertEquals('menunggu_pembayaran', $order->status);
    }

    /** Skenario B: Simulasi pelunasan dilarang mutlak pada lingkungan produksi. */
    public function test_skenario_b_route_simulasi_tidak_tersedia_di_lingkungan_produksi(): void
    {
        $order = $this->createOrderFixture();
        $superAdmin = User::factory()->create(['role' => Role::SUPER_ADMIN->value, 'is_active' => true]);

        // Simulasikan lingkungan produksi
        $this->app->detectEnvironment(fn () => 'production');
        config(['app.env' => 'production']);

        $service = app(StatusPembayaranService::class);

        $this->expectException(\DomainException::class);
        $this->expectExceptionMessage('Simulasi pelunasan dilarang pada lingkungan produksi.');

        $service->simulateSuccess($order, $superAdmin);

        $order->refresh();
        $this->assertEquals('menunggu_pembayaran', $order->status);
    }

    /** Skenario C: Parameter status palsu dari request publik diabaikan oleh sistem. */
    public function test_skenario_c_parameter_status_palsu_diabaikan_pada_checkout(): void
    {
        $order = $this->createOrderFixture();
        $product = $order->product;

        $response = $this->post(route('landing.produk.checkout', $product->slug), [
            'nama' => 'Penyerang Status',
            'telepon' => '08999888777',
            'email' => 'attacker@example.com',
            'persetujuan_pdp' => '1',
            'status' => 'dibayar',
            'status_pembayaran' => 'sukses',
            'payment_status' => 'paid',
        ]);

        $response->assertRedirect();

        $pesananBaru = Order::whereHas('lead', fn ($q) => $q->where('email', 'attacker@example.com'))->first();
        $this->assertNotNull($pesananBaru);
        $this->assertEquals('menunggu_pembayaran', $pesananBaru->status);
        $this->assertNull($pesananBaru->dibayar_pada);

        $this->assertDatabaseHas('pembayaran', [
            'pesanan_id' => $pesananBaru->id,
            'status' => 'pending',
        ]);
    }

    /** Skenario D: Request berulang bersifat idempoten tanpa duplikasi efek finansial. */
    public function test_skenario_d_request_berulang_idempoten_tanpa_duplikasi_audit(): void
    {
        $order = $this->createOrderFixture();
        $service = app(StatusPembayaranService::class);

        $paymentDetails = [
            'nomor_transaksi' => 'DUITKU-TRX-1001',
            'penyedia' => 'duitku',
            'metode_pembayaran' => 'QRIS',
            'referensi_pembayaran' => 'REF-1001',
            'jumlah' => 1500000,
        ];

        // Eksekusi pertama
        $hasilPertama = $service->markAsPaid($order, $paymentDetails, 'duitku_callback');
        $this->assertTrue($hasilPertama);

        $order->refresh();
        $this->assertEquals('dibayar', $order->status);
        $this->assertEquals('sukses', $order->latestPayment->status);

        $jumlahLogAuditAwal = AuditLog::where('tipe_entitas', Order::class)->where('id_entitas', $order->id)->count();
        $this->assertEquals(1, $jumlahLogAuditAwal);

        // Eksekusi kedua (duplikat callback/request)
        $hasilKedua = $service->markAsPaid($order, $paymentDetails, 'duitku_callback');
        $this->assertTrue($hasilKedua);

        $order->refresh();
        $jumlahLogAuditKedua = AuditLog::where('tipe_entitas', Order::class)->where('id_entitas', $order->id)->count();
        $this->assertEquals(1, $jumlahLogAuditKedua);
        $this->assertEquals(1, $order->payments()->count());
    }

    /** Skenario E: Transisi status tidak sah ditolak dan menjaga konsistensi database. */
    public function test_skenario_e_transisi_status_tidak_sah_ditolak(): void
    {
        $order = $this->createOrderFixture('dibatalkan', 'gagal');
        $service = app(StatusPembayaranService::class);

        $this->expectException(\DomainException::class);
        $this->expectExceptionMessage('Transisi pesanan dari dibatalkan ke dibayar ditolak.');

        $service->markAsPaid($order, [], 'duitku_callback');

        $order->refresh();
        $this->assertEquals('dibatalkan', $order->status);
        $this->assertEquals('gagal', $order->latestPayment->status);
    }

    /** Skenario F: Alur internal sah oleh Super Admin berhasil melunasi dan mencatat audit. */
    public function test_skenario_f_alur_sah_internal_super_admin_berhasil(): void
    {
        $order = $this->createOrderFixture();
        $superAdmin = User::factory()->create(['role' => Role::SUPER_ADMIN->value, 'is_active' => true]);

        $this->actingAs($superAdmin);

        $response = $this->post(route('pesanan.simulasi_lunas', $order->nomor_pesanan));
        $response->assertRedirect(route('pesanan.selesai', ['merchantOrderId' => $order->nomor_pesanan]));

        $order->refresh();
        $this->assertEquals('dibayar', $order->status);
        $this->assertNotNull($order->dibayar_pada);
        $this->assertEquals('sukses', $order->latestPayment->status);

        $this->assertDatabaseHas('log_audit', [
            'tipe_entitas' => Order::class,
            'id_entitas' => $order->id,
            'tindakan' => 'konfirmasi_pembayaran_lunas',
        ]);
    }
}
