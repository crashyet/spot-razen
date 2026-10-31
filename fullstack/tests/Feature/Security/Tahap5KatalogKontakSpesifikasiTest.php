<?php

namespace Tests\Feature\Security;

use App\Models\Brand;
use App\Models\Lead;
use App\Models\LeadSource;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\ProductTypeField;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Tahap5KatalogKontakSpesifikasiTest extends TestCase
{
    use RefreshDatabase;

    private Brand $brand;
    private ProductType $typeSoftware;
    private ProductType $typeHardware;
    private Product $prodErp;
    private Product $prodCrm;
    private Product $prodServer;
    private Product $prodInactive;

    protected function setUp(): void
    {
        parent::setUp();

        $this->brand = Brand::create(['nama' => 'PT Razen Solusi', 'slug' => 'razen-solusi', 'apakah_aktif' => true]);

        $this->typeSoftware = ProductType::create(['merek_id' => $this->brand->id, 'nama' => 'Software Cloud', 'slug' => 'software-cloud', 'apakah_aktif' => true]);
        $this->typeHardware = ProductType::create(['merek_id' => $this->brand->id, 'nama' => 'Hardware Server', 'slug' => 'hardware-server', 'apakah_aktif' => true]);

        ProductTypeField::create([
            'tipe_produk_id' => $this->typeSoftware->id,
            'nama' => 'Kapasitas Pengguna',
            'kunci_bidang' => 'kapasitas_user',
            'tipe_input' => 'number',
            'apakah_wajib' => true,
        ]);
        ProductTypeField::create([
            'tipe_produk_id' => $this->typeSoftware->id,
            'nama' => 'Model Lisensi',
            'kunci_bidang' => 'model_lisensi',
            'tipe_input' => 'select',
            'pilihan' => ['Bulanan', 'Tahunan'],
            'apakah_wajib' => false,
        ]);

        $this->prodErp = Product::create([
            'merek_id' => $this->brand->id,
            'tipe_produk_id' => $this->typeSoftware->id,
            'nama' => 'Razen ERP Enterprise',
            'slug' => 'razen-erp-enterprise',
            'status' => 'active',
            'harga' => 15000000,
            'deskripsi' => 'Solusi manajemen operasional terintegrasi skala enterprise',
            'custom_fields' => ['kapasitas_user' => 500, 'model_lisensi' => 'Tahunan'],
        ]);

        $this->prodCrm = Product::create([
            'merek_id' => $this->brand->id,
            'tipe_produk_id' => $this->typeSoftware->id,
            'nama' => 'Razen CRM Pro',
            'slug' => 'razen-crm-pro',
            'status' => 'active',
            'harga' => 5000000,
            'deskripsi' => 'Aplikasi otomasi tim sales dan loyalitas pelanggan',
            'custom_fields' => ['kapasitas_user' => 100],
        ]);

        $this->prodServer = Product::create([
            'merek_id' => $this->brand->id,
            'tipe_produk_id' => $this->typeHardware->id,
            'nama' => 'Server AI Rackmount',
            'slug' => 'server-ai-rackmount',
            'status' => 'active',
            'harga' => 75000000,
            'deskripsi' => 'Komputasi tinggi untuk pemrosesan data lokal',
        ]);

        $this->prodInactive = Product::create([
            'merek_id' => $this->brand->id,
            'tipe_produk_id' => $this->typeSoftware->id,
            'nama' => 'Modul Legacy Nonaktif',
            'slug' => 'modul-legacy-nonaktif',
            'status' => 'inactive',
            'harga' => 1000000,
            'deskripsi' => 'Produk dihentikan tidak boleh muncul di katalog',
        ]);
    }

    /** D01: Pencarian kata kunci mengembalikan tepat satu produk yang cocok, bukan seluruh katalog. */
    public function test_d01_pencarian_katalog_hanya_cocokkan_kata_kunci_unik(): void
    {
        $response = $this->get(route('landing.produk.index', ['q' => 'CRM']));
        $response->assertStatus(200);
        $response->assertSee('Razen CRM Pro');
        $response->assertDontSee('Razen ERP Enterprise');
        $response->assertDontSee('Server AI Rackmount');
        $response->assertDontSee('Modul Legacy Nonaktif');

        // Dukungan parameter backward-compatible 'cari'
        $responseAlt = $this->get(route('landing.produk.index', ['cari' => 'Rackmount']));
        $responseAlt->assertStatus(200);
        $responseAlt->assertSee('Server AI Rackmount');
        $responseAlt->assertDontSee('Razen CRM Pro');
    }

    /** D01: Filter kategori tipe produk dan kombinasi pencarian serta penanganan hasil kosong. */
    public function test_d01_filter_kategori_dan_kombinasi_pencarian(): void
    {
        // Filter kategori tipe Hardware
        $resHardware = $this->get(route('landing.produk.index', ['type' => 'hardware-server']));
        $resHardware->assertStatus(200);
        $resHardware->assertSee('Server AI Rackmount');
        $resHardware->assertDontSee('Razen ERP Enterprise');

        // Kombinasi filter kategori tipe Software + pencarian kata kunci
        $resKombinasi = $this->get(route('landing.produk.index', ['type' => 'software-cloud', 'q' => 'Enterprise']));
        $resKombinasi->assertStatus(200);
        $resKombinasi->assertSee('Razen ERP Enterprise');
        $resKombinasi->assertDontSee('Razen CRM Pro');

        // Pencarian tidak ditemukan -> Empty state
        $resKosong = $this->get(route('landing.produk.index', ['q' => 'TidakPernahAda']));
        $resKosong->assertStatus(200);
        $resKosong->assertSee('Produk Tidak Ditemukan');
        $resKosong->assertSee('Reset Filter');
    }

    /** D02: Formulir Hubungi Kami menampilkan flash feedback sukses dan merekam lead dengan benar. */
    public function test_d02_formulir_hubungi_kami_tampilkan_notifikasi_sukses_dan_rekam_lead(): void
    {
        $response = $this->from(route('landing.kontak'))
            ->post(route('landing.kontak.store'), [
            'nama' => 'Arya Gunawan',
            'email' => 'arya@perusahaan.co.id',
            'telepon' => '081234567890',
            'subjek' => 'Permintaan Demo Cloud ERP',
            'pesan' => 'Mohon jadwal demo implementasi ERP untuk perusahaan logistik kami.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        // Ikuti redirect dan pastikan pesan sukses tampil di HTML
        $follow = $this->followRedirects($response);
        $follow->assertStatus(200);
        $follow->assertSee('Permintaan Berhasil Terkirim!');

        // Lead tersimpan di database dengan consent unverified
        $lead = Lead::where('email', 'arya@perusahaan.co.id')->first();
        $this->assertNotNull($lead);
        $this->assertEquals('Arya Gunawan', $lead->nama);
        $this->assertEquals('unverified', $lead->whatsapp_consent_status);
        $this->assertEquals('unverified', $lead->email_consent_status);

        // LeadSource tersimpan secara sah
        $source = LeadSource::where('prospek_id', $lead->id)->first();
        $this->assertNotNull($source);
        $this->assertEquals('contact_form', $source->source_type);
    }

    /** D02 & R04: Form Hubungi Kami tidak menimpa profil nama lead existing secara anonim. */
    public function test_d02_r04_hubungi_kami_tidak_menimpa_profil_lama(): void
    {
        $existingLead = Lead::create([
            'merek_id' => $this->brand->id,
            'nama' => 'Budi Santoso Asli',
            'email' => 'budi@asli.com',
            'telepon' => '081299887766',
            'telepon_ternormalisasi' => '6281299887766',
            'status' => 'active',
            'catatan' => 'Klien terverifikasi sebelumnya.',
        ]);

        $this->post(route('landing.kontak.store'), [
            'nama' => 'Penyerang Anonim',
            'email' => 'hacker@anonim.com',
            'telepon' => '081299887766',
            'subjek' => 'Tanya Harga',
            'pesan' => 'Berapa biaya instalasi?',
        ]);

        $existingLead->refresh();
        $this->assertEquals('Budi Santoso Asli', $existingLead->nama);
        $this->assertStringContainsString('Tanya Harga', $existingLead->catatan);
    }

    /** D03: Detail produk merender nilai spesifikasi aktual, bukan metadata editor (NUMBER/Wajib). */
    public function test_d03_spesifikasi_detail_produk_tampilkan_nilai_aktual_bukan_metadata(): void
    {
        $response = $this->get(route('landing.produk.show', $this->prodErp->slug));
        $response->assertStatus(200);

        // Nama atribut dan nilai aktual muncul
        $response->assertSee('Kapasitas Pengguna');
        $response->assertSee('500');
        $response->assertSee('Tahunan');

        // Metadata internal teknis tidak boleh ditampilkan ke pelanggan
        $response->assertDontSee('Format: NUMBER');
        $response->assertDontSee('Parameter Wajib Kontrak');
        $response->assertDontSee('Wajib Dilengkapi');
    }
}
