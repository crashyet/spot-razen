<?php

namespace Tests\Feature\Security;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\BrandAsset;
use App\Models\ContentComplianceReview;
use App\Models\MarketingTemplate;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\User;
use App\Services\KepatuhanKontenService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UploadAsetDanKontenS03U07Test extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    /** Helper membuat brand aktif. */
    protected function createBrand(): Brand
    {
        return Brand::create(['nama' => 'Brand Media', 'slug' => 'brand-media', 'apakah_aktif' => true]);
    }

    /** Helper membuat user desainer konten. */
    protected function createDesigner(Brand $brand): User
    {
        $user = User::factory()->create([
            'role' => Role::DESAINER_KONTEN->value,
            'is_active' => true,
        ]);
        $user->brands()->attach($brand->id);

        return $user;
    }

    /** Helper membuat user manajer pemasaran. */
    protected function createManager(Brand $brand): User
    {
        $user = User::factory()->create([
            'role' => Role::MANAJER_PEMASARAN->value,
            'is_active' => true,
        ]);
        $user->brands()->attach($brand->id);

        return $user;
    }

    /** S03: Upload gambar PNG sah berhasil disimpan. */
    public function test_s03_upload_gambar_sah_berhasil(): void
    {
        $brand = $this->createBrand();
        $designer = $this->createDesigner($brand);

        $file = UploadedFile::fake()->image('logo.png', 200, 200);

        $response = $this->actingAs($designer)->post(route('desainer_konten.aset_merek.store'), [
            'merek_id' => $brand->id,
            'nama_aset' => 'Logo Resmi',
            'tipe_aset' => 'logo',
            'berkas' => $file,
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('aset_merek', ['nama_aset' => 'Logo Resmi']);
    }

    /** S03: Upload file script palsu dengan ekstensi gambar ditolak (422). */
    public function test_s03_upload_script_palsu_dengan_ekstensi_gambar_ditolak(): void
    {
        $brand = $this->createBrand();
        $designer = $this->createDesigner($brand);

        $maliciousContent = '<?php echo "evil script"; ?>';
        $fakeImage = UploadedFile::fake()->createWithContent('malware.jpg', $maliciousContent);

        $response = $this->actingAs($designer)->postJson(route('desainer_konten.aset_merek.store'), [
            'merek_id' => $brand->id,
            'nama_aset' => 'Gambar Palsu',
            'tipe_aset' => 'logo',
            'berkas' => $fakeImage,
        ]);

        $response->assertStatus(422);
    }

    /** S03: Upload SVG yang mengandung skrip aktif atau event handler ditolak (422). */
    public function test_s03_upload_svg_mengandung_skrip_aktif_ditolak(): void
    {
        $brand = $this->createBrand();
        $designer = $this->createDesigner($brand);

        $maliciousSvg = '<svg xmlns="http://www.w3.org/2000/svg" onload="alert(1)"><circle cx="10" cy="10" r="5"/></svg>';
        $svgFile = UploadedFile::fake()->createWithContent('icon.svg', $maliciousSvg);

        $response = $this->actingAs($designer)->postJson(route('desainer_konten.aset_merek.store'), [
            'merek_id' => $brand->id,
            'nama_aset' => 'Ikon Berbahaya',
            'tipe_aset' => 'logo',
            'berkas' => $svgFile,
        ]);

        $response->assertStatus(422);
    }

    /** S03: Unduhan aset menyertakan header proteksi nosniff. */
    public function test_s03_unduh_aset_menyertakan_header_nosniff(): void
    {
        $brand = $this->createBrand();
        $designer = $this->createDesigner($brand);

        $path = 'brand_assets/' . $brand->id . '/test_image.png';
        Storage::disk('public')->put($path, 'dummy-content');

        $asset = BrandAsset::create([
            'merek_id' => $brand->id,
            'nama_aset' => 'Aset Unduhan',
            'tipe_aset' => 'logo',
            'jalur_berkas' => $path,
            'dibuat_oleh_id' => $designer->id,
            'apakah_aktif' => true,
        ]);

        $response = $this->actingAs($designer)->get(route('desainer_konten.aset_merek.download', $asset));
        $response->assertStatus(200);
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
    }

    /** U07: Dispensasi klaim tidak berlaku jika isi konten template telah diubah. */
    public function test_u07_dispensasi_klaim_batal_setelah_konten_berubah(): void
    {
        $brand = $this->createBrand();
        $designer = $this->createDesigner($brand);
        $manager = $this->createManager($brand);

        $type = ProductType::firstOrCreate(
            ['slug' => 'tipe-uji-klaim'],
            ['merek_id' => $brand->id, 'nama' => 'Tipe Uji Klaim']
        );

        $product = Product::create([
            'merek_id' => $brand->id,
            'tipe_produk_id' => $type->id,
            'pemilik_id' => $manager->id,
            'nama' => 'Produk Kesehatan',
            'slug' => 'produk-kesehatan',
            'status' => 'active',
        ]);

        // Buat aturan klaim terlarang
        BrandAsset::create([
            'merek_id' => $brand->id,
            'nama_aset' => 'Aturan Medis',
            'tipe_aset' => 'aturan_klaim',
            'muatan_aturan' => ['klaim_terlarang' => ['obat mujarab']],
            'dibuat_oleh_id' => $manager->id,
            'apakah_aktif' => true,
        ]);

        $template = MarketingTemplate::create([
            'merek_id' => $brand->id,
            'produk_id' => $product->id,
            'kategori' => 'landing_page',
            'judul' => 'Promo Sehat Versi 1',
            'slug' => 'promo-sehat-1',
            'isi_konten' => 'Produk ini adalah obat mujarab keluarga.',
            'versi' => 1,
            'status' => 'draft',
            'status_kepatuhan' => 'flagged',
            'dibuat_oleh_id' => $designer->id,
        ]);

        // Manajer memberikan dispensasi khusus resmi pada versi 1
        $this->actingAs($manager)->post(route('desainer_konten.kepatuhan_konten.review', $template), [
            'tindakan' => 'grant_exception',
            'kategori_alasan_pengecualian' => 'izin_khusus_direksi',
            'catatan_peninjauan' => 'Disetujui dispensasi versi 1.',
        ]);

        $template->refresh();
        $this->assertEquals('exception_granted', $template->status_kepatuhan);

        // Desainer memperbarui konten ke Versi 2 dengan konten berbeda
        $this->actingAs($designer)->put(route('desainer_konten.template_pemasaran.update', $template), [
            'judul' => 'Promo Sehat Versi 2',
            'isi_konten' => 'Isi baru masih obat mujarab tanpa izin baru.',
            'catatan_perubahan' => 'Revisi besar teks.',
        ]);

        $template->refresh();

        // Dispensasi versi 1 harus gugur dan status kepatuhan ter-reset menjadi flagged
        $this->assertEquals(2, $template->versi);
        $this->assertEquals('flagged', $template->status_kepatuhan);
    }
}
