<?php

namespace Tests\Unit;

use App\Models\Brand;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\ProductVariant;
use App\Services\AIService;
use App\Services\KepatuhanKontenService;
use App\Services\LandingPageBuilderService;
use App\Support\ProductTypePresetRegistry;
use Tests\TestCase;

class LandingPageBuilderServiceTest extends TestCase
{
    /** Memastikan payload konteks produk merangkum data resmi secara akurat untuk grounding AI. */
    public function test_build_context_payload_extracts_real_product_data(): void
    {
        $brand = new Brand(['id' => 1, 'nama' => 'PT Razen Solusi']);
        $type = new ProductType(['id' => 1, 'nama' => 'Perjalanan Ibadah', 'slug' => 'perjalanan-ibadah']);
        $product = new Product([
            'id' => 10,
            'merek_id' => 1,
            'tipe_produk_id' => 1,
            'nama' => 'Paket Umroh Bintang Lima',
            'deskripsi' => 'Perjalanan ibadah eksklusif 9 hari.',
            'target_pasar' => 'Keluarga muslim profesional',
            'wilayah_layanan' => 'Nasional',
            'syarat_ketentuan' => 'Paspor valid minimal 7 bulan.',
            'faq' => [['pertanyaan' => 'Apakah termasuk visa?', 'jawaban' => 'Ya, sudah termasuk.']],
        ]);
        $product->setRelation('brand', $brand);
        $product->setRelation('productType', $type);
        $product->setRelation('variants', collect([
            new ProductVariant(['nama' => 'Kamar Quad', 'harga' => 28500000, 'syarat_khusus' => 'Sekamar berempat']),
        ]));
        $product->setRelation('knowledgeDocuments', collect());

        $service = new LandingPageBuilderService(new AIService(), new KepatuhanKontenService(new AIService()));
        $preset = ProductTypePresetRegistry::findByProductTypeSlug('perjalanan-ibadah');

        $payload = $service->buildContextPayload($product, $preset);

        $this->assertEquals('PT Razen Solusi', $payload['brand_name']);
        $this->assertEquals('Paket Umroh Bintang Lima', $payload['product_name']);
        $this->assertCount(1, $payload['official_variants']);
        $this->assertEquals(28500000, $payload['official_variants'][0]['price']);
        $this->assertEquals('Rp 28.500.000', $payload['official_variants'][0]['formatted_price']);
    }

    /** Memastikan aturan anti-halusinasi mengunci mode_harga menjadi otomatis pada blok harga. */
    public function test_enforce_data_grounding_locks_price_mode_to_automatic(): void
    {
        $product = new Product(['id' => 5, 'nama' => 'Produk A']);
        $product->setRelation('variants', collect([
            new ProductVariant(['nama' => 'Varian Standar', 'harga' => 500000]),
        ]));

        $service = new LandingPageBuilderService(new AIService(), new KepatuhanKontenService(new AIService()));
        $preset = ProductTypePresetRegistry::findById('layanan-umum');

        $blocks = [
            [
                'tipe' => 'harga',
                'judul' => 'Paket Harga',
                'konten' => 'Penawaran menarik',
                'konfigurasi' => ['mode_harga' => 'kustom', 'paket' => []],
                'gaya' => [],
            ],
        ];

        $groundedBlocks = $service->enforceDataGrounding($blocks, $product, $preset);

        $this->assertNotEmpty($groundedBlocks);
        $hargaBlock = collect($groundedBlocks)->firstWhere('tipe', 'harga');
        $this->assertNotNull($hargaBlock);
        $this->assertEquals('otomatis', $hargaBlock['konfigurasi']['mode_harga']);
    }

    /** Memastikan generator fallback deterministik menyusun draf lengkap tanpa ketergantungan AI eksternal. */
    public function test_deterministic_draft_builder_creates_complete_grounded_structure(): void
    {
        $brand = new Brand(['id' => 1, 'nama' => 'Razen']);
        $product = new Product([
            'id' => 1,
            'nama' => 'Sewa Excavator',
            'deskripsi' => 'Alat berat berkualitas siap pakai.',
            'target_pasar' => 'Kontraktor sipil',
            'wilayah_layanan' => 'Jawa Timur',
            'faq' => [],
        ]);
        $product->setRelation('brand', $brand);

        $service = new LandingPageBuilderService(new AIService(), new KepatuhanKontenService(new AIService()));
        $preset = ProductTypePresetRegistry::findById('alat-berat-konstruksi');

        $draft = $service->buildDeterministicDraft($product, $preset);

        $this->assertStringContainsString('Sewa Excavator', $draft['judul']);
        $this->assertNotEmpty($draft['manfaat']);
        $this->assertNotEmpty($draft['item_faq']);
        $this->assertNotEmpty($draft['susunan_blok']);
        $this->assertTrue($service->validateDraftStructure($draft));
    }
}

