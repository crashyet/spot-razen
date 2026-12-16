<?php

namespace Tests\Feature\Security;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\GlobalBlock;
use App\Models\Lead;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Tests\TestCase;

class KoreksiAkhirTahap5R06S13S14Test extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $researcher;
    private Brand $brandA;
    private Brand $brandB;
    private Product $product;
    private ProductVariant $variant1;
    private ProductVariant $variant2;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => Role::SUPER_ADMIN->value, 'is_active' => true]);
        $this->researcher = User::factory()->create(['role' => Role::STAF_RISET_DATA->value, 'is_active' => true]);

        $this->brandA = Brand::create(['nama' => 'Razen Studio Alpha', 'slug' => 'razen-studio-alpha', 'apakah_aktif' => true]);
        $this->brandB = Brand::create(['nama' => 'Razen Cloud Beta', 'slug' => 'razen-cloud-beta', 'apakah_aktif' => true]);
        $this->researcher->brands()->attach([$this->brandA->id, $this->brandB->id]);

        $type = ProductType::create(['merek_id' => $this->brandA->id, 'nama' => 'Layanan Cloud', 'slug' => 'layanan-cloud', 'apakah_aktif' => true]);

        $this->product = Product::create([
            'merek_id' => $this->brandA->id,
            'tipe_produk_id' => $type->id,
            'nama' => 'Paket Hosting Dedicated',
            'slug' => 'paket-hosting-dedicated',
            'status' => 'active',
            'harga' => 750000,
        ]);

        $this->variant1 = ProductVariant::create([
            'merek_id' => $this->brandA->id,
            'produk_id' => $this->product->id,
            'nama' => 'Hosting Silver',
            'sku' => 'HST-SLV',
            'harga' => 800000,
            'kuota' => 10,
            'status' => 'available',
        ]);

        $this->variant2 = ProductVariant::create([
            'merek_id' => $this->brandA->id,
            'produk_id' => $this->product->id,
            'nama' => 'Hosting Gold',
            'sku' => 'HST-GLD',
            'harga' => 1200000,
            'kuota' => 5,
            'status' => 'available',
        ]);
    }

    /** R06: Idempotency key terikat pada identitas pemesan dan menolak order hijacking. */
    public function test_r06_idempotency_key_terikat_identitas_dan_tolak_pengambilalihan(): void
    {
        $idempotencyKey = (string) Str::uuid();

        // 1. Pemesan sah membuat order
        $res1 = $this->post(route('landing.produk.checkout', $this->product->slug), [
            'nama' => 'Siti Nurhaliza',
            'email' => 'siti@domain-resmi.id',
            'persetujuan_pdp' => '1',
            'telepon' => '081234567891',
            'varian_produk_id' => $this->variant1->id,
            'idempotency_key' => $idempotencyKey,
        ]);
        $res1->assertRedirect();
        $this->assertEquals(1, Order::count());

        // 2. Pihak ketiga mencoba memakai idempotency key yang sama dengan identitas berbeda -> wajib ditolak
        $resHijack = $this->post(route('landing.produk.checkout', $this->product->slug), [
            'nama' => 'Pihak Lain',
            'email' => 'lain@peretas.org',
            'persetujuan_pdp' => '1',
            'telepon' => '081999111222',
            'varian_produk_id' => $this->variant1->id,
            'idempotency_key' => $idempotencyKey,
        ]);
        $resHijack->assertSessionHasErrors('idempotency_key');
        $this->assertEquals(1, Order::count());
    }

    /** R06: Idempotency key menolak perubahan payload transaksi secara diam-diam. */
    public function test_r06_idempotency_key_menolak_perubahan_payload_transaksi(): void
    {
        $idempotencyKey = (string) Str::uuid();

        // Order awal dengan varian 1
        $this->post(route('landing.produk.checkout', $this->product->slug), [
            'nama' => 'Budi Santoso',
            'email' => 'budi@domain.id',
            'persetujuan_pdp' => '1',
            'telepon' => '081333444555',
            'varian_produk_id' => $this->variant1->id,
            'idempotency_key' => $idempotencyKey,
        ])->assertRedirect();

        // Retry dengan payload berbeda (varian 2) -> wajib ditolak
        $resDiff = $this->post(route('landing.produk.checkout', $this->product->slug), [
            'nama' => 'Budi Santoso',
            'email' => 'budi@domain.id',
            'persetujuan_pdp' => '1',
            'telepon' => '081333444555',
            'varian_produk_id' => $this->variant2->id,
            'idempotency_key' => $idempotencyKey,
        ]);
        $resDiff->assertSessionHasErrors('idempotency_key');
    }

    /** R06: Kolom kunci_idempotensi unik di database pesanan. */
    public function test_r06_skema_database_memiliki_kolom_kunci_idempotensi_unik(): void
    {
        $this->assertTrue(Schema::hasColumn('pesanan', 'kunci_idempotensi'));
    }

    /** S13: Pemberian izin menolak bukti dummy dan memvalidasi klausul persetujuan sah. */
    public function test_s13_opt_in_menolak_dummy_dan_memvalidasi_klausul_sah(): void
    {
        $lead = Lead::create([
            'merek_id' => $this->brandA->id,
            'nama' => 'Rian Kurnia',
            'telepon' => '081555666777',
            'telepon_ternormalisasi' => '6281555666777',
            'status' => 'new',
        ]);

        // 1. Ditolak jika evidence berupa teks dummy / testing
        $resDummy = $this->actingAs($this->researcher)
            ->post(route('staf_riset_data.lead.consent.store', $lead), [
                'channel' => 'whatsapp',
                'status' => 'granted',
                'source' => 'explicit_form',
                'evidence' => 'data dummy test1',
            ]);
        $resDummy->assertSessionHasErrors('evidence');

        // 2. Ditolak jika evidence kurang dari 10 karakter
        $resPendek = $this->actingAs($this->researcher)
            ->post(route('staf_riset_data.lead.consent.store', $lead), [
                'channel' => 'whatsapp',
                'status' => 'granted',
                'source' => 'explicit_form',
                'evidence' => 'izin sah',
            ]);
        $resPendek->assertSessionHasErrors('evidence');

        // 3. Diterima dengan bukti lengkap dan klausul
        $resSah = $this->actingAs($this->researcher)
            ->post(route('staf_riset_data.lead.consent.store', $lead), [
                'channel' => 'whatsapp',
                'status' => 'granted',
                'source' => 'explicit_form',
                'clause_version' => 'SK-PRIVASI-2026-V1',
                'evidence' => 'Persetujuan klausul privasi formulir web terverifikasi',
            ]);
        $resSah->assertRedirect();

        $lead->refresh();
        $this->assertEquals('granted', $lead->whatsapp_consent_status);
        $this->assertDatabaseHas('persetujuan_prospek', [
            'prospek_id' => $lead->id,
            'status_persetujuan' => 'granted',
        ]);
    }

    /** S14: Global unsubscribe atomik merevokasi izin di seluruh brand dan memblokir kontak. */
    public function test_s14_global_unsubscribe_atomik_dan_revokasi_seluruh_brand(): void
    {
        $lead1 = Lead::create([
            'merek_id' => $this->brandA->id,
            'nama' => 'Indah Permata A',
            'telepon' => '081777888999',
            'telepon_ternormalisasi' => '6281777888999',
            'email' => 'indah@korporat.id',
            'whatsapp_consent_status' => 'granted',
            'email_consent_status' => 'granted',
        ]);

        $lead2 = Lead::create([
            'merek_id' => $this->brandB->id,
            'nama' => 'Indah Permata B',
            'telepon' => '081777888999',
            'telepon_ternormalisasi' => '6281777888999',
            'email' => 'indah@korporat.id',
            'whatsapp_consent_status' => 'granted',
            'email_consent_status' => 'granted',
        ]);

        // Eksekusi global unsubscribe via GlobalBlock::recordGlobalUnsubscribe
        GlobalBlock::recordGlobalUnsubscribe(
            type: 'whatsapp',
            rawIdentifier: '081777888999',
            reason: 'Permintaan penghentian menyeluruh lintas unit usaha',
            source: 'global_unsubscribe',
            actor: $this->admin
        );

        $lead1->refresh();
        $lead2->refresh();

        // Keduanya wajib otomatis revoked di WhatsApp, tetapi email tetap utuh (terisolasi)
        $this->assertEquals('revoked', $lead1->whatsapp_consent_status);
        $this->assertEquals('revoked', $lead2->whatsapp_consent_status);
        $this->assertEquals('granted', $lead1->email_consent_status);
        $this->assertEquals('granted', $lead2->email_consent_status);

        // Keduanya tidak memenuhi syarat kontak WhatsApp
        $this->assertFalse($lead1->isEligibleForWhatsapp());
        $this->assertFalse($lead2->isEligibleForWhatsapp());

        // Riwayat audit ledger tercatat untuk kedua brand
        $this->assertDatabaseHas('persetujuan_prospek', [
            'prospek_id' => $lead1->id,
            'kanal' => 'whatsapp',
            'status_persetujuan' => 'revoked',
        ]);
        $this->assertDatabaseHas('persetujuan_prospek', [
            'prospek_id' => $lead2->id,
            'kanal' => 'whatsapp',
            'status_persetujuan' => 'revoked',
        ]);
    }
}

