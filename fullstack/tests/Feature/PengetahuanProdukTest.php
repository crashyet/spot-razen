<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Product;
use App\Models\ProductKnowledgeDocument;
use App\Models\ProductType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PengetahuanProdukTest extends TestCase
{
    use RefreshDatabase;

    protected User $manager;
    protected Brand $brand;
    protected ProductType $productType;
    protected Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->brand = Brand::create([
            'nama' => 'Razen Smart Service',
            'slug' => 'razen-smart-service',
            'apakah_aktif' => true,
        ]);

        $this->productType = ProductType::create([
            'nama' => 'Layanan Umroh & Haji',
            'slug' => 'layanan-umroh-haji',
            'deskripsi' => 'Paket perjalanan ibadah',
            'apakah_aktif' => true,
        ]);

        $this->manager = User::factory()->create([
            'name' => 'Manajer Pemasaran',
            'email' => 'marketing@razen.co.id',
            'role' => 'manajer_pemasaran',
            'is_active' => true,
        ]);

        $this->manager->brands()->attach($this->brand->id);

        $this->product = Product::create([
            'merek_id' => $this->brand->id,
            'tipe_produk_id' => $this->productType->id,
            'pemilik_id' => $this->manager->id,
            'nama' => 'Paket Umroh Reguler 2026',
            'slug' => 'paket-umroh-reguler-2026',
            'deskripsi' => 'Paket perjalanan ibadah umroh bintang 5',
            'status' => 'active',
            'faq' => [
                ['question' => 'Berapa hari durasi paket?', 'answer' => 'Durasi 9 hari 8 malam.'],
                ['question' => 'Apakah termasuk tiket pesawat?', 'answer' => 'Ya, tiket pesawat PP Garuda Indonesia langsung Jakarta - Jeddah.'],
            ],
        ]);
    }

    /** Menguji manajer pemasaran dapat melihat halaman basis pengetahuan produk (MP-04). */
    public function test_manager_can_view_product_knowledge_index(): void
    {
        $response = $this->actingAs($this->manager)
            ->get(route('manajer_pemasaran.produk.pengetahuan.index', $this->product));

        $response->assertOk();
        $response->assertViewIs('manajer_pemasaran.produk.pengetahuan.index');
        $response->assertSee('Basis Pengetahuan AI');
        $response->assertSee('Paket Umroh Reguler 2026');
    }

    /** Menguji pengunggahan dokumen teks/berkas berhasil diekstrak dan diindeks ke FastAPI Qdrant (MP-04, CB-01). */
    public function test_manager_can_upload_and_embed_knowledge_document(): void
    {
        Storage::fake('local');

        Http::fake([
            '*/api/v1/ai/knowledge/embed' => Http::response([
                'status' => 'SUCCESS',
                'message' => 'Berhasil mengindeks 3 potongan dokumen ke Vector DB.',
                'brand_id' => (string) $this->brand->id,
                'product_id' => (string) $this->product->id,
                'doc_id' => 'doc_1',
                'chunks_indexed' => 3,
            ], 200),
        ]);

        $fakeFile = UploadedFile::fake()->createWithContent(
            'Brosur_Umroh_2026.txt',
            'Paket Umroh Reguler 2026 mencakup hotel bintang 5 depan Masjidil Haram, muthawwif berpengalaman, visa umroh resmi, dan asuransi perjalanan lengkap.'
        );

        $response = $this->actingAs($this->manager)
            ->post(route('manajer_pemasaran.produk.pengetahuan.store', $this->product), [
                'judul' => 'Brosur Paket Umroh Reguler 2026',
                'tipe_dokumen' => 'BROCHURE',
                'berkas' => $fakeFile,
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('dokumen_pengetahuan_produk', [
            'produk_id' => $this->product->id,
            'judul' => 'Brosur Paket Umroh Reguler 2026',
            'tipe_dokumen' => 'BROCHURE',
            'status_indeks' => 'terindeks',
            'vektor_chunk_count' => 3,
        ]);

        Http::assertSent(function ($request) {
            return str_contains($request->url(), '/api/v1/ai/knowledge/embed') &&
                   $request['brand_id'] === (string) $this->brand->id &&
                   $request['product_id'] === (string) $this->product->id &&
                   str_contains($request['content_text'], 'Masjidil Haram');
        });
    }

    /** Menguji sinkronisasi otomatis FAQ produk ke Vector DB (MP-04). */
    public function test_manager_can_sync_product_faq_to_vector_db(): void
    {
        Http::fake([
            '*/api/v1/ai/knowledge/embed' => Http::response([
                'status' => 'SUCCESS',
                'message' => 'Berhasil mengindeks FAQ.',
                'brand_id' => (string) $this->brand->id,
                'product_id' => (string) $this->product->id,
                'doc_id' => 'doc_faq',
                'chunks_indexed' => 2,
            ], 200),
        ]);

        $response = $this->actingAs($this->manager)
            ->post(route('manajer_pemasaran.produk.pengetahuan.sync-faq', $this->product));

        $response->assertRedirect();
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('dokumen_pengetahuan_produk', [
            'produk_id' => $this->product->id,
            'tipe_dokumen' => 'FAQ',
            'status_indeks' => 'terindeks',
            'vektor_chunk_count' => 2,
        ]);

        Http::assertSent(function ($request) {
            return str_contains($request['content_text'], 'Garuda Indonesia');
        });
    }

    /** Menguji sinkronisasi ulang dokumen (re-sync) (MP-04). */
    public function test_manager_can_resync_document(): void
    {
        $doc = ProductKnowledgeDocument::create([
            'merek_id' => $this->brand->id,
            'produk_id' => $this->product->id,
            'judul' => 'Syarat Visa Umroh',
            'tipe_dokumen' => 'TERMS',
            'teks_konten' => 'Paspor berlaku minimal 7 bulan, buku kuning meningitis, dan foto latar putih.',
            'status_indeks' => 'gagal',
        ]);

        Http::fake([
            '*/api/v1/ai/knowledge/embed' => Http::response([
                'status' => 'SUCCESS',
                'chunks_indexed' => 1,
            ], 200),
        ]);

        $response = $this->actingAs($this->manager)
            ->post(route('manajer_pemasaran.produk.pengetahuan.sync', [$this->product, $doc]));

        $response->assertRedirect();
        $response->assertSessionHas('status');

        $this->assertEquals('terindeks', $doc->fresh()->status_indeks);
        $this->assertEquals(1, $doc->fresh()->vektor_chunk_count);
    }

    /** Menguji penghapusan dokumen dan data vektor di Qdrant (MP-04). */
    public function test_manager_can_delete_knowledge_document(): void
    {
        $doc = ProductKnowledgeDocument::create([
            'merek_id' => $this->brand->id,
            'produk_id' => $this->product->id,
            'judul' => 'Dokumen Usang',
            'tipe_dokumen' => 'BROCHURE',
            'teks_konten' => 'Konten lama yang akan dihapus.',
            'status_indeks' => 'terindeks',
            'vektor_chunk_count' => 1,
        ]);

        Http::fake([
            '*/api/v1/ai/knowledge/delete' => Http::response([
                'status' => 'SUCCESS',
                'deleted_count' => 1,
            ], 200),
        ]);

        $response = $this->actingAs($this->manager)
            ->delete(route('manajer_pemasaran.produk.pengetahuan.destroy', [$this->product, $doc]));

        $response->assertRedirect();
        $this->assertDatabaseMissing('dokumen_pengetahuan_produk', ['id' => $doc->id]);

        Http::assertSent(function ($request) use ($doc) {
            return str_contains($request->url(), '/api/v1/ai/knowledge/delete') &&
                   $request['doc_id'] === "doc_{$doc->id}";
        });
    }
}

