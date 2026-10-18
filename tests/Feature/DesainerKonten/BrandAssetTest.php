<?php

namespace Tests\Feature\DesainerKonten;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\BrandAsset;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BrandAssetTest extends TestCase
{
    use RefreshDatabase;

    private User $desainer;
    private Brand $brandA;
    private Brand $brandB;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        $this->brandA = Brand::factory()->create(['nama' => 'Merek Alpha', 'is_active' => true]);
        $this->brandB = Brand::factory()->create(['nama' => 'Merek Beta', 'is_active' => true]);

        $this->desainer = User::factory()->create([
            'role' => Role::DESAINER_KONTEN->value,
            'is_active' => true,
        ]);

        // Alokasikan hanya Merek Alpha ke Desainer (MP-07)
        $this->desainer->brands()->attach($this->brandA->id);
    }

    /** Desainer dapat melihat daftar aset merek yang dialokasikan kepadanya. */
    public function test_designer_can_view_assets_for_assigned_brand(): void
    {
        BrandAsset::factory()->create([
            'merek_id' => $this->brandA->id,
            'nama_aset' => 'Logo Utama Alpha',
            'dibuat_oleh_id' => $this->desainer->id,
        ]);

        $response = $this->actingAs($this->desainer)
            ->get(route('desainer_konten.aset_merek.index'));

        $response->assertOk();
        $response->assertSee('Logo Utama Alpha');
    }

    /** Desainer tidak dapat melihat aset milik merek yang tidak dialokasikan (MP-07). */
    public function test_designer_cannot_see_or_access_unassigned_brand_asset(): void
    {
        $asetBeta = BrandAsset::factory()->create([
            'merek_id' => $this->brandB->id,
            'nama_aset' => 'Logo Rahasia Beta',
        ]);

        $responseList = $this->actingAs($this->desainer)
            ->get(route('desainer_konten.aset_merek.index'));
        $responseList->assertDontSee('Logo Rahasia Beta');

        $responseShow = $this->actingAs($this->desainer)
            ->get(route('desainer_konten.aset_merek.show', $asetBeta));
        $responseShow->assertForbidden();
    }

    /** Desainer dapat mengunggah aset baru yang valid untuk merek yang diizinkan. */
    public function test_designer_can_upload_valid_asset(): void
    {
        $file = UploadedFile::fake()->image('logo_alpha.png', 400, 400);

        $payload = [
            'merek_id' => $this->brandA->id,
            'nama_aset' => 'Logo Vektor Baru',
            'tipe_aset' => 'logo',
            'berkas' => $file,
            'apakah_aktif' => 1,
        ];

        $response = $this->actingAs($this->desainer)
            ->post(route('desainer_konten.aset_merek.store'), $payload);

        $response->assertRedirect(route('desainer_konten.aset_merek.index'));

        $this->assertDatabaseHas('aset_merek', [
            'merek_id' => $this->brandA->id,
            'nama_aset' => 'Logo Vektor Baru',
            'tipe_aset' => 'logo',
        ]);
    }

    /** Sistem menolak berkas berbahaya atau ekstensi yang tidak diizinkan. */
    public function test_upload_rejects_unauthorized_extension(): void
    {
        $dangerousFile = UploadedFile::fake()->create('malware.exe', 100);

        $payload = [
            'merek_id' => $this->brandA->id,
            'nama_aset' => 'File Berbahaya',
            'tipe_aset' => 'logo',
            'berkas' => $dangerousFile,
        ];

        $response = $this->actingAs($this->desainer)
            ->post(route('desainer_konten.aset_merek.store'), $payload);

        $response->assertSessionHasErrors('berkas');
    }

    /** Sistem menolak berkas SVG yang mengandung injeksi skrip XSS. */
    public function test_upload_rejects_malicious_svg_file(): void
    {
        $svgWithScript = '<svg xmlns="http://www.w3.org/2000/svg"><script>alert("XSS")</script></svg>';
        $file = UploadedFile::fake()->createWithContent('exploit.svg', $svgWithScript);

        $payload = [
            'merek_id' => $this->brandA->id,
            'nama_aset' => 'SVG Exploit',
            'tipe_aset' => 'logo',
            'berkas' => $file,
        ];

        $response = $this->actingAs($this->desainer)
            ->post(route('desainer_konten.aset_merek.store'), $payload);

        $response->assertSessionHasErrors('berkas');
    }

    /** Desainer dapat mengunduh berkas fisik aset merek yang berhak diakses. */
    public function test_designer_can_download_own_brand_asset(): void
    {
        $filePath = 'brand_assets/' . $this->brandA->id . '/logo_test.png';
        Storage::disk('public')->put($filePath, 'konten-gambar-palsu');

        $asset = BrandAsset::factory()->create([
            'merek_id' => $this->brandA->id,
            'jalur_berkas' => $filePath,
        ]);

        $response = $this->actingAs($this->desainer)
            ->get(route('desainer_konten.aset_merek.download', $asset));

        $response->assertOk();
    }

    /** Desainer tidak dapat mengunduh berkas fisik aset merek lain. */
    public function test_designer_cannot_download_other_brand_asset(): void
    {
        $filePath = 'brand_assets/' . $this->brandB->id . '/secret_beta.png';
        Storage::disk('public')->put($filePath, 'konten-gambar-rahasia');

        $asset = BrandAsset::factory()->create([
            'merek_id' => $this->brandB->id,
            'jalur_berkas' => $filePath,
        ]);

        $response = $this->actingAs($this->desainer)
            ->get(route('desainer_konten.aset_merek.download', $asset));

        $response->assertForbidden();
    }

    /** Desainer dapat mengarsipkan aset merek yang tidak digunakan lagi. */
    public function test_designer_can_toggle_asset_status(): void
    {
        $asset = BrandAsset::factory()->create([
            'merek_id' => $this->brandA->id,
            'apakah_aktif' => true,
        ]);

        $response = $this->actingAs($this->desainer)
            ->post(route('desainer_konten.aset_merek.toggle-status', $asset));

        $response->assertRedirect();
        $this->assertDatabaseHas('aset_merek', [
            'id' => $asset->id,
            'apakah_aktif' => false,
        ]);
    }

    /** Role yang tidak berhak tidak dapat mengakses halaman manajemen aset merek. */
    public function test_unauthorized_roles_cannot_access_brand_assets(): void
    {
        $salesUser = User::factory()->create([
            'role' => Role::STAF_CS_SALES->value,
            'is_active' => true,
        ]);

        $response = $this->actingAs($salesUser)
            ->get(route('desainer_konten.aset_merek.index'));

        $response->assertForbidden();
    }

    /** Tombol Tambah Aset Pertama pada kondisi data kosong memiliki atribut pembuka modal. */
    public function test_empty_state_button_opens_modal(): void
    {
        $response = $this->actingAs($this->desainer)
            ->get(route('desainer_konten.aset_merek.index'));

        $response->assertOk();
        $response->assertSee('data-modal-open="modal-tambah-aset-merek"', false);
        $response->assertSee('Tambah Aset Pertama');
    }

    /** Akses langsung rute create dan edit mengarahkan ke modal pada daftar aset merek. */
    public function test_create_and_edit_routes_redirect_to_modal(): void
    {
        $asset = BrandAsset::factory()->create([
            'merek_id' => $this->brandA->id,
            'dibuat_oleh_id' => $this->desainer->id,
        ]);

        $createRes = $this->actingAs($this->desainer)
            ->get(route('desainer_konten.aset_merek.create'));
        $createRes->assertRedirect(route('desainer_konten.aset_merek.index', ['action' => 'create']));

        $editRes = $this->actingAs($this->desainer)
            ->get(route('desainer_konten.aset_merek.edit', $asset));
        $editRes->assertRedirect(route('desainer_konten.aset_merek.index', [
            'action' => 'edit',
            'edit_id' => $asset->id,
        ]));
    }
}
