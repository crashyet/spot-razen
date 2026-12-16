<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\Campaign;
use App\Models\Lead;
use App\Models\LeadBusiness;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeadManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;
    private User $stafRiset;
    private Brand $brandA;
    private Brand $brandB;
    private Product $productA;
    private Campaign $campaignA;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superAdmin = User::factory()->create([
            'role' => Role::SUPER_ADMIN->value,
            'is_active' => true,
        ]);

        $this->brandA = Brand::create([
            'nama' => 'Brand Alpha',
            'slug' => 'brand-alpha',
            'is_active' => true,
        ]);

        $this->brandB = Brand::create([
            'nama' => 'Brand Beta',
            'slug' => 'brand-beta',
            'is_active' => true,
        ]);

        $this->stafRiset = User::factory()->create([
            'role' => Role::STAF_RISET_DATA->value,
            'is_active' => true,
        ]);
        $this->stafRiset->brands()->attach($this->brandA->id);

        $type = ProductType::create([
            'name' => 'Software Layanan',
            'slug' => 'software-layanan',
            'is_active' => true,
        ]);

        $this->productA = Product::create([
            'merek_id' => $this->brandA->id,
            'product_type_id' => $type->id,
            'name' => 'ERP Pro Alpha',
            'slug' => 'erp-pro-alpha',
            'status' => 'active',
        ]);

        $this->campaignA = Campaign::create([
            'merek_id' => $this->brandA->id,
            'product_id' => $this->productA->id,
            'name' => 'Promo Q4 Alpha',
            'slug' => 'promo-q4-alpha',
            'channel' => 'outbound',
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(30)->toDateString(),
            'status' => 'running',
        ]);
    }

    /** Pendaftaran lead lengkap dengan sumber dan audit persetujuan awal. */
    public function test_staf_riset_can_create_lead_with_source_and_consent(): void
    {
        $biz = LeadBusiness::create([
            'merek_id' => $this->brandA->id,
            'name' => 'CV Sumber Makmur',
            'slug' => 'cv-sumber-makmur',
            'industry_category' => 'Distributor',
        ]);

        $response = $this->actingAs($this->stafRiset)
            ->post(route('staf_riset_data.lead.store'), [
                'merek_id' => $this->brandA->id,
                'business_id' => $biz->id,
                'product_id' => $this->productA->id,
                'campaign_id' => $this->campaignA->id,
                'name' => 'Budi Santoso',
                'job_title' => 'Purchasing Manager',
                'phone' => '081299887766',
                'email' => 'budi@sumbermakmur.com',
                'city' => 'Surabaya',
                'source_type' => 'manual_input',
                'legal_basis' => 'legitimate_interest',
                'reference_name' => 'Pertemuan Bisnis Jatim Expo',
                'whatsapp_consent_status' => 'granted',
                'email_consent_status' => 'granted',
                'consent_evidence' => 'Kartu nama & persetujuan lisan',
            ]);

        $response->assertRedirect(route('staf_riset_data.lead.index'));

        $lead = Lead::where('nama', 'Budi Santoso')->first();
        $this->assertNotNull($lead);
        $this->assertNotEmpty($lead->public_id);
        $this->assertEquals('6281299887766', $lead->normalized_phone);

        $this->assertDatabaseHas('sumber_prospek', [
            'prospek_id' => $lead->id,
            'merek_id' => $this->brandA->id,
            'tipe_sumber' => 'manual_input',
            'dasar_hukum' => 'legitimate_interest',
            'nama' => 'Pertemuan Bisnis Jatim Expo',
        ]);

        $this->assertDatabaseHas('persetujuan_prospek', [
            'prospek_id' => $lead->id,
            'merek_id' => $this->brandA->id,
            'kanal' => 'whatsapp',
            'status_persetujuan' => 'granted',
        ]);
    }

    /** Route model binding menggunakan UUID (public_id) bukan ID database. */
    public function test_lead_route_model_binding_uses_uuid(): void
    {
        $lead = Lead::create([
            'merek_id' => $this->brandA->id,
            'name' => 'Dewi Lestari',
            'phone' => '081311223344',
            'email' => 'dewi@example.com',
        ]);

        $this->assertNotNull($lead->public_id);

        $response = $this->actingAs($this->stafRiset)
            ->get(route('staf_riset_data.lead.show', $lead->public_id));

        $response->assertOk();
        $response->assertSee('Dewi Lestari');
    }

    /** Isolasi multi-brand: Staf tidak dapat mengakses data brand lain. */
    public function test_multi_brand_isolation_blocks_cross_brand_access(): void
    {
        $leadBeta = Lead::create([
            'merek_id' => $this->brandB->id,
            'name' => 'Target Asing',
            'phone' => '08991234567',
        ]);

        $response = $this->actingAs($this->stafRiset)
            ->get(route('staf_riset_data.lead.show', $leadBeta->public_id));
        $response->assertStatus(403);
    }

    /** Pencatatan dan pencabutan izin kontak serta dampaknya terhadap kelayakan kanal. */
    public function test_consent_revocation_updates_eligibility_and_logs(): void
    {
        $lead = Lead::create([
            'merek_id' => $this->brandA->id,
            'name' => 'Ahmad Fauzi',
            'phone' => '081288776655',
            'email' => 'fauzi@example.com',
            'whatsapp_consent_status' => 'granted',
            'email_consent_status' => 'granted',
        ]);

        $this->assertTrue($lead->isEligibleForWhatsapp());

        $response = $this->actingAs($this->stafRiset)
            ->post(route('staf_riset_data.lead.consent.store', $lead), [
                'channel' => 'whatsapp',
                'status' => 'revoked',
                'source' => 'Permintaan via chat WhatsApp',
                'evidence' => 'Screenshot pesan stop promo',
            ]);

        $response->assertRedirect();
        $lead->refresh();

        $this->assertEquals('revoked', $lead->whatsapp_consent_status);
        $this->assertFalse($lead->isEligibleForWhatsapp());

        $this->assertDatabaseHas('persetujuan_prospek', [
            'prospek_id' => $lead->id,
            'kanal' => 'whatsapp',
            'status_persetujuan' => 'revoked',
        ]);
    }

    /** Update lead dan verifikasi perubahan data. */
    public function test_staf_riset_can_update_lead(): void
    {
        $lead = Lead::create([
            'merek_id' => $this->brandA->id,
            'name' => 'Bambang S',
            'phone' => '081234567000',
            'email' => 'bambang@lama.com',
            'city' => 'Semarang',
        ]);

        $response = $this->actingAs($this->stafRiset)
            ->put(route('staf_riset_data.lead.update', $lead), [
                'name' => 'Bambang Susanto',
                'phone' => '081234567111',
                'email' => 'bambang.susanto@baru.com',
                'city' => 'Yogyakarta',
            ]);

        $response->assertRedirect(route('staf_riset_data.lead.index'));
        $lead->refresh();

        $this->assertEquals('Bambang Susanto', $lead->name);
        $this->assertEquals('6281234567111', $lead->normalized_phone);
        $this->assertEquals('Yogyakarta', $lead->city);
    }

    /** Hapus langsung hanya untuk Super Admin; Staf Riset ditolak (SG-09). */
    public function test_hanya_super_admin_dapat_menghapus_lead_langsung(): void
    {
        $lead = Lead::create([
            'merek_id' => $this->brandA->id,
            'name' => 'Data Sampah',
            'phone' => '081200000000',
        ]);

        $this->actingAs($this->stafRiset)
            ->delete(route('staf_riset_data.lead.destroy', $lead))
            ->assertForbidden();
        $this->assertDatabaseHas('prospek', ['id' => $lead->id]);

        $this->actingAs($this->superAdmin)
            ->delete(route('staf_riset_data.lead.destroy', $lead))
            ->assertRedirect(route('staf_riset_data.lead.index'));
        $this->assertDatabaseMissing('prospek', ['id' => $lead->id]);
    }

    /** Validasi gagal mempertahankan _action sehingga modal tetap terbuka otomatis (:autoOpen). */
    public function test_validation_error_preserves_action_for_modal_auto_open(): void
    {
        $response = $this->actingAs($this->stafRiset)
            ->post(route('staf_riset_data.lead.store'), [
                '_action' => 'create_lead',
                'merek_id' => $this->brandA->id,
                'name' => '',
                'source_type' => 'manual_input',
                'legal_basis' => 'legitimate_interest',
            ]);

        $response->assertSessionHasErrors(['name']);
        $this->assertEquals('create_lead', session('_old_input._action'));
    }

    /** Otorisasi role: Desainer Konten tidak memiliki akses modul Lead. */
    public function test_desainer_konten_cannot_access_lead_management(): void
    {
        $desainer = User::factory()->create([
            'role' => Role::DESAINER_KONTEN->value,
            'is_active' => true,
        ]);
        $desainer->brands()->attach($this->brandA->id);

        $response = $this->actingAs($desainer)
            ->get(route('staf_riset_data.lead.index'));

        $response->assertStatus(403);
    }
}
