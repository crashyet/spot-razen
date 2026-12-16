<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Lead;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\ProductVariant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/** Regresi temuan audit halaman publik: validasi nomor, bukti PDP, dan chat web. */
class PerbaikanAuditPublikTest extends TestCase
{
    use RefreshDatabase;

    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $brand = Brand::create(['nama' => 'PT Uji', 'slug' => 'pt-uji', 'apakah_aktif' => true]);
        $type = ProductType::create(['merek_id' => $brand->id, 'nama' => 'Layanan', 'slug' => 'layanan']);
        $this->product = Product::create([
            'merek_id' => $brand->id,
            'tipe_produk_id' => $type->id,
            'nama' => 'Paket Uji',
            'slug' => 'paket-uji',
            'status' => 'active',
        ]);
        ProductVariant::create(['produk_id' => $this->product->id, 'nama' => 'Reguler', 'harga' => 1000000, 'status' => 'available']);
    }

    /** Nomor asal seperti 12345 ditolak pada checkout (LP-03, SG-02). */
    public function test_checkout_menolak_nomor_whatsapp_tidak_valid(): void
    {
        $this->post(route('landing.produk.checkout', $this->product->slug), [
            'nama' => 'Uji', 'telepon' => '12345', 'email' => 'uji@example.com', 'persetujuan_pdp' => '1',
        ])->assertSessionHasErrors('telepon');

        $this->assertDatabaseCount('pesanan', 0);
    }

    /** Checkout tanpa centang PDP ditolak dan yang dicentang tercatat di riwayat izin (AK-03). */
    public function test_checkout_mencatat_bukti_persetujuan_pdp(): void
    {
        $this->post(route('landing.produk.checkout', $this->product->slug), [
            'nama' => 'Uji', 'telepon' => '081234567890', 'email' => 'uji@example.com',
        ])->assertSessionHasErrors(['persetujuan_pdp' => 'Persetujuan kebijakan privasi wajib dicentang.']);

        $this->post(route('landing.produk.checkout', $this->product->slug), [
            'nama' => 'Uji', 'telepon' => '081234567890', 'email' => 'uji@example.com', 'persetujuan_pdp' => '1',
        ]);

        $lead = Lead::firstOrFail();
        $this->assertDatabaseHas('persetujuan_prospek', ['prospek_id' => $lead->id, 'kanal' => 'whatsapp', 'status_persetujuan' => 'granted']);
        $this->assertDatabaseHas('persetujuan_prospek', ['prospek_id' => $lead->id, 'kanal' => 'email', 'status_persetujuan' => 'granted']);
    }

    /** Pesan widget chat web masuk inbox dan dijawab bot AI (CB-01). */
    public function test_chat_web_tercatat_dan_dijawab_bot(): void
    {
        Http::fake(['*/api/v1/ai/chat/query' => Http::response(['reply_text' => 'Paket Reguler Rp 1.000.000.'])]);

        $this->postJson(route('landing.chat_web.kirim'), [
            'nama' => 'Sari', 'telepon' => '081298765432', 'pesan' => 'Berapa harganya?',
            'produk' => $this->product->slug, 'persetujuan_pdp' => '1',
        ])->assertOk()->assertJson(['balasan' => 'Paket Reguler Rp 1.000.000.', 'diteruskan' => false]);

        $lead = Lead::where('nama', 'Sari')->firstOrFail();
        $this->assertDatabaseHas('interaksi_prospek', ['prospek_id' => $lead->id, 'ringkasan' => 'Pesan masuk (Chat Web): Berapa harganya?']);
        $this->assertDatabaseHas('interaksi_prospek', ['prospek_id' => $lead->id, 'nama_kontak' => 'Razen AI Bot (Chat Web)']);
        $this->assertDatabaseHas('persetujuan_prospek', ['prospek_id' => $lead->id, 'kanal' => 'whatsapp']);
    }

    /** Saat AI gagal, pesan diteruskan ke CS dan tetap terbuka di inbox (CB-04). */
    public function test_chat_web_diteruskan_ke_cs_saat_ai_gagal(): void
    {
        Http::fake(['*' => Http::response('error', 500)]);

        $this->postJson(route('landing.chat_web.kirim'), [
            'nama' => 'Dodi', 'telepon' => '081211112222', 'pesan' => 'Halo', 'persetujuan_pdp' => '1',
        ])->assertOk()->assertJson(['diteruskan' => true]);

        $this->assertDatabaseHas('interaksi_prospek', ['nama_kontak' => 'Razen AI Bot (Eskalasi)', 'apakah_selesai' => false]);
    }

    /** Chat web menolak nomor tidak valid dan tanpa persetujuan PDP. */
    public function test_chat_web_memvalidasi_identitas(): void
    {
        $this->postJson(route('landing.chat_web.kirim'), [
            'nama' => 'X', 'telepon' => '12345', 'pesan' => 'Halo',
        ])->assertStatus(422)->assertJsonValidationErrors(['telepon', 'persetujuan_pdp']);

        $this->assertDatabaseCount('prospek', 0);
    }
}
