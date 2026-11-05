<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\CommunityInvite;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class UndanganKomunitasTest extends TestCase
{
    use RefreshDatabase;

    protected Brand $brand;
    protected User $manager;
    protected Product $product;
    protected CommunityInvite $invite;

    protected function setUp(): void
    {
        parent::setUp();

        $this->brand = Brand::create([
            'nama' => 'Razen Smart Service',
            'slug' => 'razen-smart-service',
            'apakah_aktif' => true,
        ]);

        $this->manager = User::factory()->create([
            'role' => 'manajer_pemasaran',
            'is_active' => true,
        ]);

        $this->manager->brands()->attach($this->brand->id);

        $type = \App\Models\ProductType::create([
            'nama' => 'Umroh & Haji',
            'slug' => 'umroh-haji',
        ]);

        $this->product = Product::create([
            'merek_id' => $this->brand->id,
            'tipe_produk_id' => $type->id,
            'nama' => 'Paket Umroh Reguler 9 Hari',
            'slug' => 'paket-umroh-reguler-9-hari',
            'status' => 'active',
        ]);

        $this->invite = CommunityInvite::create([
            'merek_id' => $this->brand->id,
            'produk_id' => $this->product->id,
            'dibuat_oleh_id' => $this->manager->id,
            'nama_komunitas' => 'Komunitas Alumni Haji Surabaya',
            'kode_unik' => 'KOM-HAJI-SBY-01',
            'pesan_sambutan' => 'Selamat datang calon jamaah, admin kami akan segera menghubungi Anda.',
            'apakah_aktif' => true,
        ]);
    }

    public function test_public_user_can_view_invite_page()
    {
        $response = $this->get(route('undangan.show', $this->invite->kode_unik));

        $response->assertStatus(200);
        $response->assertSee('Komunitas Alumni Haji Surabaya');
        $response->assertSee('Paket Umroh Reguler 9 Hari');
        $response->assertSee('UU No. 27 Tahun 2022 tentang Pelindungan Data Pribadi');
    }

    public function test_public_user_can_submit_opt_in_registration_and_creates_lead_with_consent()
    {
        Http::fake([
            '*/message/sendText/*' => Http::response(['status' => 'success'], 200),
        ]);

        $payload = [
            'nama' => 'Ustadz Abdullah',
            'telepon' => '081298765432',
            'email' => 'abdullah@example.com',
            'catatan' => 'Mohon info keberangkatan bulan Ramadhan untuk 2 orang.',
            'persetujuan_pdp' => '1',
        ];

        $response = $this->post(route('undangan.store', $this->invite->kode_unik), $payload);

        $response->assertStatus(200);
        $response->assertSee('Pendaftaran Berhasil!');
        $response->assertSee('Ustadz Abdullah');

        // Verifikasi Lead dibuat dengan status opt_in dan granted
        $this->assertDatabaseHas('prospek', [
            'merek_id' => $this->brand->id,
            'nama' => 'Ustadz Abdullah',
            'status_persetujuan_whatsapp' => 'granted',
            'dasar_hukum' => 'opt_in',
        ]);

        // Verifikasi LeadConsent tercatat (UU PDP)
        $this->assertDatabaseHas('persetujuan_prospek', [
            'merek_id' => $this->brand->id,
            'kanal' => 'whatsapp',
            'status_persetujuan' => 'granted',
        ]);

        // Verifikasi LeadSource mencatat komunitas (LD-07)
        $this->assertDatabaseHas('sumber_prospek', [
            'merek_id' => $this->brand->id,
            'tipe_sumber' => 'community_invite',
            'dasar_hukum' => 'opt_in',
        ]);

        // Verifikasi statistik pendaftar meningkat
        $this->invite->refresh();
        $this->assertEquals(1, $this->invite->total_pendaftar);
    }

    public function test_registration_requires_uu_pdp_consent_acceptance()
    {
        $payload = [
            'nama' => 'Ustadz Abdullah',
            'telepon' => '081298765432',
            // persetujuan_pdp tidak dicentang
        ];

        $response = $this->post(route('undangan.store', $this->invite->kode_unik), $payload);

        $response->assertSessionHasErrors('persetujuan_pdp');
        $this->assertDatabaseMissing('prospek', [
            'nama' => 'Ustadz Abdullah',
        ]);
    }

    public function test_marketing_manager_can_create_and_manage_community_invites()
    {
        $payload = [
            'nama_komunitas' => 'Asosiasi Pedagang Pasar Grosir',
            'produk_id' => $this->product->id,
            'deskripsi' => 'Program promo pameran produk',
        ];

        $response = $this->actingAs($this->manager)
            ->post(route('manajer_pemasaran.undangan_komunitas.store'), $payload);

        $response->assertRedirect();
        $this->assertDatabaseHas('undangan_komunitas', [
            'merek_id' => $this->brand->id,
            'nama_komunitas' => 'Asosiasi Pedagang Pasar Grosir',
        ]);
    }
}
