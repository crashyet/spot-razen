<?php

namespace Tests\Feature\Security;

use App\Enums\Role;
use App\Models\AuditLog;
use App\Models\Brand;
use App\Models\Lead;
use App\Models\LeadBusiness;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\ProductVariant;
use App\Models\ProspectInteraction;
use App\Models\ProspectResearch;
use App\Models\SolutionProposal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Tahap3DatabaseDanModelC01C02C07C13S10Test extends TestCase
{
    use RefreshDatabase;

    /** Uji S10 & C01: Query audit log pada detail pengguna menggunakan kolom tipe_entitas & id_entitas. */
    public function test_s10_c01_audit_log_query_di_pengguna_show_berhasil(): void
    {
        $superAdmin = User::factory()->create(['role' => Role::SUPER_ADMIN->value, 'is_active' => true]);
        $targetUser = User::factory()->create(['role' => Role::STAF_CS_SALES->value, 'is_active' => true]);

        AuditLog::record('update_profile', $targetUser, 'Uji audit log pengguna');

        $response = $this->actingAs($superAdmin)->get(route('super_admin.pengguna.show', $targetUser));

        $response->assertOk();
        $response->assertViewHas('auditLogs');
    }

    /** Uji S10 & C01: Query audit log pada detail lead tidak error 500 column not found. */
    public function test_s10_c01_audit_log_query_di_lead_show_berhasil(): void
    {
        $brand = Brand::create(['nama' => 'Brand Alfa', 'slug' => 'brand-alfa', 'apakah_aktif' => true]);
        $staf = User::factory()->create(['role' => Role::STAF_RISET_DATA->value, 'is_active' => true]);
        $staf->brands()->attach($brand->id);

        $lead = Lead::create([
            'merek_id' => $brand->id,
            'dibuat_oleh_id' => $staf->id,
            'nama' => 'Budi Santoso',
            'telepon' => '081234567890',
            'email' => 'budi@example.com',
            'status' => 'new',
        ]);

        AuditLog::record('update_lead', $lead, 'Uji audit log lead');

        $response = $this->actingAs($staf)->get(route('staf_riset_data.lead.show', $lead));

        $response->assertOk();
        $response->assertViewHas('auditLogs');
    }

    /** Uji C01: Pencarian perusahaan prospek menggunakan kolom fisik nama, kota, kategori_industri. */
    public function test_c01_search_perusahaan_menggunakan_kolom_fisik(): void
    {
        $brand = Brand::create(['nama' => 'Brand Alfa', 'slug' => 'brand-alfa', 'apakah_aktif' => true]);
        $staf = User::factory()->create(['role' => Role::STAF_RISET_DATA->value, 'is_active' => true]);
        $staf->brands()->attach($brand->id);

        LeadBusiness::create([
            'merek_id' => $brand->id,
            'dibuat_oleh_id' => $staf->id,
            'nama' => 'PT Maju Bersama',
            'kota' => 'Surabaya',
            'kategori_industri' => 'Teknologi',
        ]);

        $response = $this->actingAs($staf)->get(route('staf_riset_data.perusahaan.index', ['search' => 'Maju']));
        $response->assertOk();

        $responseCity = $this->actingAs($staf)->get(route('staf_riset_data.perusahaan.index', ['search' => 'Surabaya']));
        $responseCity->assertOk();
    }

    /** Uji C01: Pencarian riset prospek menggunakan kolom fisik judul, nomor_riset, dan relasi lead nama. */
    public function test_c01_search_riset_prospek_menggunakan_kolom_fisik(): void
    {
        $brand = Brand::create(['nama' => 'Brand Alfa', 'slug' => 'brand-alfa', 'apakah_aktif' => true]);
        $staf = User::factory()->create(['role' => Role::STAF_RISET_DATA->value, 'is_active' => true]);
        $staf->brands()->attach($brand->id);

        $lead = Lead::create([
            'merek_id' => $brand->id,
            'dibuat_oleh_id' => $staf->id,
            'nama' => 'Joko Anwar',
            'status' => 'new',
        ]);

        $template = \App\Models\ResearchTemplate::create([
            'merek_id' => $brand->id,
            'dibuat_oleh_id' => $staf->id,
            'kode' => 'TPL-01',
            'judul' => 'Template Riset Standar',
            'slug' => 'template-riset-standar',
            'apakah_aktif' => true,
        ]);

        ProspectResearch::create([
            'merek_id' => $brand->id,
            'prospek_id' => $lead->id,
            'template_riset_id' => $template->id,
            'analis_user_id' => $staf->id,
            'nomor_riset' => 'RST-2026-001',
            'judul' => 'Riset Kebutuhan Digital Joko',
            'status' => 'draft',
            'tanggal_riset' => now(),
        ]);

        $response = $this->actingAs($staf)->get(route('staf_riset_data.riset.index', ['search' => 'Digital']));
        $response->assertOk();

        $responseLead = $this->actingAs($staf)->get(route('staf_riset_data.riset.index', ['search' => 'Joko']));
        $responseLead->assertOk();
    }

    /** Uji C01: Peninjauan proposal & riset menggunakan kolom fisik order diajukan_pada. */
    public function test_c01_peninjauan_proposal_dan_riset_order_diajukan_pada(): void
    {
        $brand = Brand::create(['nama' => 'Brand Alfa', 'slug' => 'brand-alfa', 'apakah_aktif' => true]);
        $manajer = User::factory()->create(['role' => Role::MANAJER_PEMASARAN->value, 'is_active' => true]);
        $manajer->brands()->attach($brand->id);

        $responseRiset = $this->actingAs($manajer)->get(route('manajer_pemasaran.peninjauan-riset.index'));
        $responseRiset->assertOk();

        $responseProposal = $this->actingAs($manajer)->get(route('manajer_pemasaran.peninjauan_proposal.index', ['search' => 'Audit']));
        $responseProposal->assertOk();
    }

    /** Uji C01 & C13: Pencarian dan urutan komunikasi menggunakan kolom fisik waktu_interaksi. */
    public function test_c01_c13_komunikasi_search_dan_order_waktu_interaksi(): void
    {
        $brand = Brand::create(['nama' => 'Brand Alfa', 'slug' => 'brand-alfa', 'apakah_aktif' => true]);
        $staf = User::factory()->create(['role' => Role::STAF_CS_SALES->value, 'is_active' => true]);
        $staf->brands()->attach($brand->id);

        $lead = Lead::create([
            'merek_id' => $brand->id,
            'dibuat_oleh_id' => $staf->id,
            'nama' => 'Hendra Setiawan',
            'status' => 'contacted',
        ]);

        $interaction = ProspectInteraction::create([
            'merek_id' => $brand->id,
            'prospek_id' => $lead->id,
            'user_id' => $staf->id,
            'tipe_interaksi' => 'whatsapp',
            'waktu_interaksi' => now(),
            'ringkasan' => 'Follow up penawaran awal',
            'nama_kontak' => 'Hendra',
        ]);

        // Verifikasi accessor interaction_date menghasilkan objek Carbon yang bisa di-format (C13)
        $this->assertInstanceOf(\Illuminate\Support\Carbon::class, $interaction->interaction_date);
        $this->assertNotEmpty($interaction->interaction_date->format('d M Y H:i'));

        $response = $this->actingAs($staf)->get(route('staf_cs_sales.komunikasi.index', ['search' => 'Follow up']));
        $response->assertOk();
    }

    /** Uji C02: Relasi pesanan pada Product, ProductVariant, dan Brand tersedia. */
    public function test_c02_relasi_pesanan_tersedia_pada_model(): void
    {
        $brand = Brand::create(['nama' => 'Brand Alfa', 'slug' => 'brand-alfa', 'apakah_aktif' => true]);
        $productType = ProductType::create(['nama' => 'SaaS', 'slug' => 'saas', 'apakah_aktif' => true]);
        $product = Product::create([
            'merek_id' => $brand->id,
            'tipe_produk_id' => $productType->id,
            'nama' => 'Aplikasi CRM',
            'slug' => 'aplikasi-crm',
            'status' => 'active',
        ]);
        $variant = ProductVariant::create([
            'produk_id' => $product->id,
            'nama' => 'Paket Bulanan',
            'harga' => 500000,
            'status' => 'available',
        ]);

        $order = Order::create([
            'merek_id' => $brand->id,
            'produk_id' => $product->id,
            'varian_produk_id' => $variant->id,
            'nomor_pesanan' => 'ORD-TEST-001',
            'status_pesanan' => 'menunggu_pembayaran',
            'harga_satuan' => 500000,
            'kuantitas' => 1,
            'total_harga' => 500000,
            'nama_pelanggan' => 'Pembeli Satu',
            'telepon_pelanggan' => '081234567890',
            'email_pelanggan' => 'pembeli@example.com',
            'token_akses' => 'token-test-123456',
        ]);

        $this->assertTrue($product->orders()->exists());
        $this->assertTrue($variant->orders()->exists());
        $this->assertTrue($brand->orders()->exists());
        $this->assertEquals($order->id, $product->orders->first()->id);
        $this->assertEquals($order->id, $variant->orders->first()->id);
        $this->assertEquals($order->id, $brand->orders->first()->id);
    }

    /** Uji C07: Normalisasi nomor telepon pada Lead dan LeadBusiness tersinkron dan aman saat null. */
    public function test_c07_normalisasi_telepon_otomatis_dan_reset_null(): void
    {
        $brand = Brand::create(['nama' => 'Brand Alfa', 'slug' => 'brand-alfa', 'apakah_aktif' => true]);
        $staf = User::factory()->create(['role' => Role::STAF_RISET_DATA->value, 'is_active' => true]);

        $lead = Lead::create([
            'merek_id' => $brand->id,
            'dibuat_oleh_id' => $staf->id,
            'nama' => 'Siti Nurhaliza',
            'telepon' => '081399887766',
            'status' => 'new',
        ]);

        $this->assertEquals('6281399887766', $lead->telepon_ternormalisasi);

        // Jika nomor telepon dikosongkan, telepon_ternormalisasi harus otomatis menjadi null
        $lead->update(['telepon' => null]);
        $this->assertNull($lead->fresh()->telepon_ternormalisasi);

        $biz = LeadBusiness::create([
            'merek_id' => $brand->id,
            'dibuat_oleh_id' => $staf->id,
            'nama' => 'CV Sumber Rejeki',
            'telepon' => '085712345678',
        ]);

        $this->assertEquals('6285712345678', $biz->telepon_ternormalisasi);

        $biz->update(['telepon' => null]);
        $this->assertNull($biz->fresh()->telepon_ternormalisasi);
    }
}
