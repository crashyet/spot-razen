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
use Illuminate\Support\Str;
use Tests\TestCase;

class Tahap5CheckoutConsentTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $researcher;
    private Brand $brandA;
    private Brand $brandB;
    private Product $product;
    private ProductVariant $variant;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => Role::SUPER_ADMIN->value, 'is_active' => true]);
        $this->researcher = User::factory()->create(['role' => Role::STAF_RISET_DATA->value, 'is_active' => true]);

        $this->brandA = Brand::create(['nama' => 'Brand Alfa', 'slug' => 'brand-alfa', 'apakah_aktif' => true]);
        $this->brandB = Brand::create(['nama' => 'Brand Beta', 'slug' => 'brand-beta', 'apakah_aktif' => true]);

        $this->researcher->brands()->attach([$this->brandA->id, $this->brandB->id]);

        $type = ProductType::create(['merek_id' => $this->brandA->id, 'nama' => 'Solusi Bisnis', 'slug' => 'solusi-bisnis', 'apakah_aktif' => true]);

        $this->product = Product::create([
            'merek_id' => $this->brandA->id,
            'tipe_produk_id' => $type->id,
            'nama' => 'Paket Hosting Cloud',
            'slug' => 'paket-hosting-cloud',
            'status' => 'active',
            'harga' => 500000,
        ]);

        $this->variant = ProductVariant::create([
            'merek_id' => $this->brandA->id,
            'produk_id' => $this->product->id,
            'nama' => 'Server Premium 10GB',
            'sku' => 'SRV-10G',
            'harga' => 600000,
            'kuota' => 5,
            'status' => 'available',
        ]);
    }

    /** R06: Checkout atomik dan idempoten dengan idempotency_key mencegah order ganda. */
    public function test_r06_checkout_atomik_dan_idempoten_dengan_idempotency_key(): void
    {
        $idempotencyKey = (string) Str::uuid();
        $payload = [
            'nama' => 'Dewi Sartika',
            'email' => 'dewi@perusahaan.id',
            'persetujuan_pdp' => '1',
            'telepon' => '081377889900',
            'varian_produk_id' => $this->variant->id,
            'metode_pembayaran' => 'BC',
            'idempotency_key' => $idempotencyKey,
        ];

        // 1. Request checkout pertama
        $res1 = $this->post(route('landing.produk.checkout', $this->product->slug), $payload);
        $res1->assertRedirect();

        $this->assertEquals(1, Order::where('merek_id', $this->brandA->id)->count());
        $this->variant->refresh();
        $this->assertEquals(4, $this->variant->kuota);

        // 2. Retry request dengan idempotency_key yang persis sama
        $res2 = $this->post(route('landing.produk.checkout', $this->product->slug), $payload);
        $res2->assertRedirect();

        // Jumlah order dan kuota tidak boleh berkurang lagi
        $this->assertEquals(1, Order::where('merek_id', $this->brandA->id)->count());
        $this->variant->refresh();
        $this->assertEquals(4, $this->variant->kuota);

        // 3. Checkout baru dengan idempotency_key berbeda
        $payload['idempotency_key'] = (string) Str::uuid();
        $res3 = $this->post(route('landing.produk.checkout', $this->product->slug), $payload);
        $res3->assertRedirect();

        $this->assertEquals(2, Order::where('merek_id', $this->brandA->id)->count());
        $this->variant->refresh();
        $this->assertEquals(3, $this->variant->kuota);
    }

    /** R09: Validasi gagal mengarahkan kembali, membuka modal secara otomatis, dan memulihkan input aman. */
    public function test_r09_modal_checkout_pulihkan_input_dan_buka_kembali_saat_validasi_gagal(): void
    {
        // 1. Verifikasi redirect dan penyimpanan session errors saat validasi checkout gagal
        $response = $this->from(route('landing.produk.show', $this->product->slug))
            ->post(route('landing.produk.checkout', $this->product->slug), [
                'nama' => '', // Gagal validasi required
                'email' => 'email-salah-format', // Gagal validasi email
                'persetujuan_pdp' => '1',
                'telepon' => '081234567890',
                'catatan' => 'Kebutuhan mendesak',
            ]);

        $response->assertRedirect(route('landing.produk.show', $this->product->slug));
        $response->assertSessionHasErrors(['nama', 'email']);

        // 2. Ikuti redirect otomatis dan verifikasi bahwa modal terbuka serta input aman dipulihkan
        $follow = $this->followingRedirects()
            ->from(route('landing.produk.show', $this->product->slug))
            ->post(route('landing.produk.checkout', $this->product->slug), [
                'nama' => '',
                'email' => 'email-salah-format',
                'persetujuan_pdp' => '1',
                'telepon' => '081234567890',
                'catatan' => 'Kebutuhan mendesak',
            ]);

        $follow->assertStatus(200);
        $follow->assertSee('data-auto-open="true"', false);
        $follow->assertSee('value="081234567890"', false);
        $follow->assertSee('Kebutuhan mendesak');
    }

    /** S13: Pemberian izin (status granted) ditolak jika tidak disertai bukti persetujuan yang sah. */
    public function test_s13_opt_in_consent_wajib_sertakan_bukti_sah(): void
    {
        $lead = Lead::create([
            'merek_id' => $this->brandA->id,
            'nama' => 'Agus Pratama',
            'telepon' => '081200112233',
            'telepon_ternormalisasi' => '6281200112233',
            'status' => 'new',
        ]);

        // Coba berikan izin tanpa bukti sah -> Harus ditolak validasi
        $resTolak = $this->actingAs($this->researcher)
            ->post(route('staf_riset_data.lead.consent.store', $lead), [
                'channel' => 'whatsapp',
                'status' => 'granted',
                'source' => 'form_web',
                'evidence' => '', // Kosong tanpa bukti
            ]);

        $resTolak->assertSessionHasErrors('evidence');
        $this->assertEquals('unverified', $lead->fresh()->whatsapp_consent_status);

        // Berikan izin dengan bukti sah klausul persetujuan
        $resSukses = $this->actingAs($this->researcher)
            ->post(route('staf_riset_data.lead.consent.store', $lead), [
                'channel' => 'whatsapp',
                'status' => 'granted',
                'source' => 'explicit_form',
                'evidence' => 'Persetujuan dicentang pada formulir registrasi web 29 Okt 2026',
            ]);

        $resSukses->assertRedirect();
        $this->assertEquals('granted', $lead->fresh()->whatsapp_consent_status);
    }

    /** S14: Pencabutan per kanal terisolasi dan pemblokiran global tidak dapat dibypass oleh brand lain. */
    public function test_s14_global_unsubscribe_dan_isolasi_pencabutan_per_kanal(): void
    {
        $leadA = Lead::create([
            'merek_id' => $this->brandA->id,
            'nama' => 'Citra Lestari A',
            'telepon' => '081999888777',
            'telepon_ternormalisasi' => '6281999888777',
            'email' => 'citra@korporat.com',
            'whatsapp_consent_status' => 'granted',
            'email_consent_status' => 'granted',
        ]);

        $leadB = Lead::create([
            'merek_id' => $this->brandB->id,
            'nama' => 'Citra Lestari B',
            'telepon' => '081999888777',
            'telepon_ternormalisasi' => '6281999888777',
            'email' => 'citra@korporat.com',
            'whatsapp_consent_status' => 'granted',
            'email_consent_status' => 'granted',
        ]);

        // 1. Pencabutan kanal WhatsApp pada Lead A tidak mempengaruhi izin Email Lead A
        $this->actingAs($this->researcher)
            ->post(route('staf_riset_data.lead.consent.store', $leadA), [
                'channel' => 'whatsapp',
                'status' => 'revoked',
                'source' => 'user_request',
                'evidence' => 'Permintaan henti pesan via chat',
            ]);

        $leadA->refresh();
        $this->assertEquals('revoked', $leadA->whatsapp_consent_status);
        $this->assertEquals('granted', $leadA->email_consent_status); // Kanal email tetap aman

        // 2. Pemblokiran global kontak telepon mencegah komunikasi di seluruh brand
        GlobalBlock::create([
            'tipe_blokir' => 'whatsapp',
            'nilai_pengenal' => '6281999888777',
            'alasan' => 'Permintaan global unsubscribe pelanggan',
            'sumber' => 'admin_block',
            'dibuat_oleh_id' => $this->admin->id,
        ]);

        $this->assertFalse($leadA->isEligibleForWhatsapp());
        $this->assertFalse($leadB->isEligibleForWhatsapp()); // Brand B otomatis terblokir

        // 3. Brand B tidak dapat memberikan izin WhatsApp baru jika masih berada dalam daftar blokir global
        $resBypass = $this->actingAs($this->researcher)
            ->post(route('staf_riset_data.lead.consent.store', $leadB), [
                'channel' => 'whatsapp',
                'status' => 'granted',
                'source' => 'form_bypass',
                'evidence' => 'Mencoba bypass blokir global',
            ]);

        $resBypass->assertSessionHasErrors('status');
    }
}
