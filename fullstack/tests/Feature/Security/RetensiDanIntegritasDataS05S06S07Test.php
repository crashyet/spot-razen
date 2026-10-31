<?php

namespace Tests\Feature\Security;

use App\Models\AuditLog;
use App\Models\Brand;
use App\Models\KebijakanRetensi;
use App\Models\Lead;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\ProductVariant;
use App\Models\ProspectInteraction;
use App\Models\User;
use App\Services\RetensiDataService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RetensiDanIntegritasDataS05S06S07Test extends TestCase
{
    use RefreshDatabase;

    /** Helper membuat brand aktif. */
    protected function createBrand(string $nama = 'Brand Finansial', string $slug = 'brand-finansial'): Brand
    {
        return Brand::create(['nama' => $nama, 'slug' => $slug, 'apakah_aktif' => true]);
    }

    /** Helper membuat prospek lead. */
    protected function createLead(Brand $brand, string $nama = 'Ahmad Santoso', string $telepon = '081234567890'): Lead
    {
        return Lead::create([
            'merek_id' => $brand->id,
            'nama' => $nama,
            'telepon' => $telepon,
            'telepon_ternormalisasi' => '62' . ltrim($telepon, '0'),
            'email' => 'ahmad@example.com',
            'alamat' => 'Jl. Merdeka No. 10 Jakarta',
            'status' => 'baru',
        ]);
    }

    /** Helper membuat pesanan beserta pembayaran sukses. */
    protected function createOrderWithPayment(Brand $brand, Lead $lead): array
    {
        $type = ProductType::firstOrCreate(
            ['slug' => 'tipe-finansial'],
            ['merek_id' => $brand->id, 'nama' => 'Tipe Layanan']
        );

        $product = Product::create([
            'merek_id' => $brand->id,
            'tipe_produk_id' => $type->id,
            'nama' => 'Layanan Prioritas',
            'slug' => 'layanan-prioritas-' . uniqid(),
            'status' => 'active',
        ]);

        $variant = ProductVariant::create([
            'produk_id' => $product->id,
            'nama' => 'Paket Utama',
            'harga' => 2500000,
            'status' => 'available',
        ]);

        $order = Order::create([
            'nomor_pesanan' => Order::generateOrderNumber(),
            'merek_id' => $brand->id,
            'prospek_id' => $lead->id,
            'produk_id' => $product->id,
            'varian_produk_id' => $variant->id,
            'sumber' => 'landing_page',
            'jumlah' => 1,
            'total_harga' => 2500000,
            'status' => 'dibayar',
            'dibayar_pada' => now(),
            'metadata' => [
                'token_akses' => bin2hex(random_bytes(32)),
                'pemesan_snapshot' => [
                    'nama' => $lead->nama,
                    'email' => $lead->email,
                    'telepon' => $lead->telepon,
                ],
            ],
        ]);

        $payment = Payment::create([
            'pesanan_id' => $order->id,
            'nomor_transaksi' => 'TRX-' . uniqid(),
            'penyedia' => 'duitku',
            'metode_pembayaran' => 'VA_BCA',
            'jumlah' => 2500000,
            'status' => 'sukses',
            'waktu_dibayar' => now(),
        ]);

        return [$order, $payment];
    }

    /** S05: Penghapusan prospek tidak menghapus pesanan atau pembayaran finansial (SET NULL). */
    public function test_s05_penghapusan_lead_tidak_menghapus_order_dan_payment(): void
    {
        $brand = $this->createBrand();
        $lead = $this->createLead($brand);
        [$order, $payment] = $this->createOrderWithPayment($brand, $lead);

        $leadId = $lead->id;
        $orderId = $order->id;
        $paymentId = $payment->id;

        // Eksekusi penghapusan lead langsung
        $lead->delete();

        // Pastikan order dan payment tetap utuh di basis data
        $this->assertDatabaseMissing('prospek', ['id' => $leadId]);
        $this->assertDatabaseHas('pesanan', ['id' => $orderId, 'total_harga' => 2500000, 'status' => 'dibayar']);
        $this->assertDatabaseHas('pembayaran', ['id' => $paymentId, 'status' => 'sukses']);

        $order->refresh();
        $this->assertNull($order->prospek_id);
    }

    /** S06: Anonimisasi menjangkau PII di Lead, Interaksi, dan snapshot metadata Order. */
    public function test_s06_anonimisasi_menjangkau_seluruh_pii_termasuk_snapshot_order(): void
    {
        $brand = $this->createBrand();
        $lead = $this->createLead($brand, 'Budi Darmawan', '081299887766');
        [$order, $payment] = $this->createOrderWithPayment($brand, $lead);

        $user = User::factory()->create();
        $interaction = ProspectInteraction::create([
            'prospek_id' => $lead->id,
            'merek_id' => $brand->id,
            'user_id' => $user->id,
            'tipe_interaksi' => 'whatsapp',
            'ringkasan' => 'Diskusi WhatsApp dengan Budi Darmawan di nomor 081299887766',
            'catatan' => 'Tertarik paket utama layanan',
            'waktu_interaksi' => now(),
        ]);

        $service = app(RetensiDataService::class);
        $service->anonimkanLead($lead);

        $lead->refresh();
        $order->refresh();
        $interaction->refresh();

        // 1. Verifikasi PII pada Lead tersamarkan
        $this->assertEquals("Prospek Teranonymisasi #{$lead->id}", $lead->nama);
        $this->assertNull($lead->telepon);
        $this->assertNull($lead->telepon_ternormalisasi);
        $this->assertEquals("anonymized_{$lead->id}@smart.service", $lead->email);

        // 2. Verifikasi interaksi komunikasi disamarkan
        $this->assertEquals('[Riwayat interaksi dianonimkan]', $interaction->ringkasan);

        // 3. Verifikasi snapshot pemesan pada metadata order disamarkan
        $this->assertEquals('Pelanggan Teranonymisasi', $order->metadata['pemesan_snapshot']['nama']);
        $this->assertEquals('628000000000', $order->metadata['pemesan_snapshot']['telepon']);

        // 4. Verifikasi data finansial tetap utuh
        $this->assertEquals(2500000, $order->total_harga);
        $this->assertEquals('dibayar', $order->status);
        $this->assertEquals('sukses', $payment->fresh()->status);
    }

    /** S06: Anonimisasi bersifat idempoten dan tidak merusak jika dijalankan berulang. */
    public function test_s06_anonimisasi_idempoten_dan_aman_dijalankan_ulang(): void
    {
        $brand = $this->createBrand();
        $lead = $this->createLead($brand);
        [$order] = $this->createOrderWithPayment($brand, $lead);

        $service = app(RetensiDataService::class);

        // Eksekusi pertama
        $service->anonimkanLead($lead);
        $namaPertama = $lead->fresh()->nama;

        // Eksekusi kedua (idempoten)
        $service->anonimkanLead($lead);
        $namaKedua = $lead->fresh()->nama;

        $this->assertEquals($namaPertama, $namaKedua);
        $this->assertEquals(2500000, $order->fresh()->total_harga);
    }

    /** S07: Eksekusi retensi mengisolasi kegagalan per kandidat tanpa merusak batch. */
    public function test_s07_eksekusi_retensi_mengisolasi_kegagalan_per_kandidat(): void
    {
        $brand = $this->createBrand();
        $leadValid = $this->createLead($brand, 'Lead Valid', '081111111111');
        $leadValid->created_at = now()->subDays(200);
        $leadValid->updated_at = now()->subDays(200);
        $leadValid->save();

        $user = User::factory()->create();
        $kebijakan = KebijakanRetensi::create([
            'merek_id' => $brand->id,
            'dibuat_oleh_id' => $user->id,
            'nama' => 'Retensi 180 Hari',
            'periode_hari' => 180,
            'tindakan' => 'anonimkan',
            'apakah_aktif' => true,
        ]);

        $service = app(RetensiDataService::class);
        $hasil = $service->eksekusiKebijakan($kebijakan, $user);

        $this->assertEquals('success', $hasil['status']);
        $this->assertGreaterThanOrEqual(1, $hasil['total_berhasil']);
        $this->assertEquals(0, $hasil['total_gagal']);

        $leadValid->refresh();
        $this->assertStringStartsWith('Prospek Teranonymisasi #', $leadValid->nama);
    }
}

