<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\Lead;
use App\Models\Order;
use App\Models\PermintaanPenghapusanData;
use App\Models\User;
use App\Services\RetensiDataService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Tahap7DataDeletionAndRetentionTest extends TestCase
{
    use RefreshDatabase;

    protected RetensiDataService $retensiService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->retensiService = app(RetensiDataService::class);
    }

    /** Uji S20: Pencatatan permohonan penghapusan data menghasilkan nomor tiket unik. */
    public function test_submit_deletion_request_creates_ticket(): void
    {
        $brand = Brand::factory()->create();
        $admin = User::factory()->create(['role' => Role::SUPER_ADMIN->value]);

        $lead = Lead::create([
            'merek_id' => $brand->id,
            'nama' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'telepon' => '081234567890',
            'status' => 'baru',
        ]);

        $permintaan = $this->retensiService->ajukanPermintaan([
            'merek_id' => $brand->id,
            'nama' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'alasan' => 'Permohonan hak dilupakan sesuai UU PDP',
        ], $admin);

        $this->assertNotNull($permintaan->nomor_tiket);
        $this->assertStringStartsWith('PDP-', $permintaan->nomor_tiket);
        $this->assertEquals($lead->id, $permintaan->prospek_id);
        $this->assertEquals('diajukan', $permintaan->status);
        $this->assertFalse($permintaan->apakah_ada_transaksi_finansial);

        $this->assertDatabaseHas('log_audit', [
            'tindakan' => 'deletion_request_submitted',
        ]);
    }

    /** Uji S20: Verifikasi identitas pemohon permohonan penghapusan data. */
    public function test_verify_requester_identity(): void
    {
        $brand = Brand::factory()->create();
        $admin = User::factory()->create(['role' => Role::SUPER_ADMIN->value]);

        $permintaan = PermintaanPenghapusanData::create([
            'nomor_tiket' => PermintaanPenghapusanData::generateTicketNumber(),
            'merek_id' => $brand->id,
            'nama_pemohon' => 'Siti Aminah',
            'email_pemohon' => 'siti@example.com',
            'status' => 'diajukan',
        ]);

        $this->retensiService->verifikasiIdentitas($permintaan, true, 'KTP dan nomor WA cocok', $admin);

        $permintaan->refresh();
        $this->assertEquals('diverifikasi', $permintaan->status);
        $this->assertTrue($permintaan->apakah_identitas_terverifikasi);
    }

    /** Uji S20: Prospek dengan histori finansial (Order/Payment) DILARANG dihapus, WAJIB dianonymize. */
    public function test_lead_with_orders_is_anonymized_not_deleted(): void
    {
        $brand = Brand::factory()->create();
        $admin = User::factory()->create(['role' => Role::SUPER_ADMIN->value]);

        $lead = Lead::create([
            'merek_id' => $brand->id,
            'nama' => 'Nasabah Pemesan',
            'email' => 'pemesan@example.com',
            'telepon' => '081234567891',
            'status' => 'won',
        ]);

        $productType = \App\Models\ProductType::create([
            'merek_id' => $brand->id,
            'nama' => 'Jasa Layanan',
            'slug' => 'jasa-layanan',
        ]);
        $product = \App\Models\Product::create([
            'merek_id' => $brand->id,
            'tipe_produk_id' => $productType->id,
            'nama' => 'Jasa Riset',
            'slug' => 'jasa-riset',
            'status' => 'active',
            'harga' => 5000000,
        ]);

        // Buat pesanan finansial aktif
        $order = Order::create([
            'nomor_pesanan' => 'ORD-2026-TEST-99',
            'prospek_id' => $lead->id,
            'merek_id' => $brand->id,
            'produk_id' => $product->id,
            'total_harga' => 5000000,
            'status' => 'dibayar',
            'metadata' => [
                'pemesan_snapshot' => [
                    'nama' => 'Nasabah Pemesan',
                    'email' => 'pemesan@example.com',
                ],
            ],
        ]);

        $permintaan = $this->retensiService->ajukanPermintaan([
            'merek_id' => $brand->id,
            'nama' => 'Nasabah Pemesan',
            'email' => 'pemesan@example.com',
        ], $admin);

        $this->assertTrue($permintaan->apakah_ada_transaksi_finansial);

        // Verifikasi identitas
        $this->retensiService->verifikasiIdentitas($permintaan, true, 'Identitas valid', $admin);

        // Eksekusi dengan permintaan 'hapus' — sistem wajib otomatis mengalihkan ke 'anonimkan'!
        $result = $this->retensiService->eksekusiPermintaan($permintaan, 'hapus', $admin);

        $this->assertEquals('success', $result['status']);
        $permintaan->refresh();
        $this->assertEquals('selesai', $permintaan->status);
        $this->assertEquals('anonimkan', $permintaan->tindakan_disetujui);

        // Periksa bahwa prospek tetap ada namun identitas pribadi telah teranonymisasi
        $lead->refresh();
        $this->assertEquals("Prospek Teranonymisasi #{$lead->id}", $lead->nama);
        $this->assertNull($lead->telepon);
        $this->assertEquals("anonymized_{$lead->id}@smart.service", $lead->email);

        // Periksa bahwa histori finansial order tetap utuh (total_harga, status tetap 5.000.000 & dibayar)
        $order->refresh();
        $this->assertEquals('ORD-2026-TEST-99', $order->nomor_pesanan);
        $this->assertEquals(5000000, $order->total_harga);
        $this->assertEquals('dibayar', $order->status);
        $this->assertEquals('Pelanggan Teranonymisasi', $order->metadata['pemesan_snapshot']['nama']);
    }

    /** Uji S20: Prospek tanpa histori finansial aman dihapus permanen. */
    public function test_lead_without_financial_history_is_safely_deleted(): void
    {
        $brand = Brand::factory()->create();
        $admin = User::factory()->create(['role' => Role::SUPER_ADMIN->value]);

        $lead = Lead::create([
            'merek_id' => $brand->id,
            'nama' => 'Prospek Polos',
            'email' => 'polos@example.com',
            'telepon' => '081234567892',
            'status' => 'baru',
        ]);

        $permintaan = $this->retensiService->ajukanPermintaan([
            'merek_id' => $brand->id,
            'nama' => 'Prospek Polos',
            'email' => 'polos@example.com',
        ], $admin);

        $this->retensiService->verifikasiIdentitas($permintaan, true, 'Ok', $admin);
        $this->retensiService->eksekusiPermintaan($permintaan, 'hapus', $admin);

        $this->assertDatabaseMissing('prospek', ['id' => $lead->id]);
    }
}
