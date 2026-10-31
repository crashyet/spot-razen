<?php

namespace Tests\Feature\Security;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\BrandAsset;
use App\Models\MarketingTemplate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Tahap6UiUxResponsiveAccessibilityTest extends TestCase
{
    use RefreshDatabase;

    /** Menguji V07: Tab peninjauan duplikat membungkus (flex-wrap) dan memiliki fokus keyboard aksesibel. */
    public function test_v07_peninjauan_duplikat_tabs_contain_flex_wrap_and_focus_ring(): void
    {
        $user = User::factory()->create(['role' => Role::STAF_RISET_DATA->value]);
        $brand = Brand::factory()->create();
        $user->accessibleBrands()->attach($brand->id);

        $response = $this->actingAs($user)->get(route('staf_riset_data.duplikat.index'));

        $response->assertOk();
        $response->assertSee('flex-wrap', false);
        $response->assertSee('focus:ring-2 focus:ring-[#1D2F8C]', false);
        $response->assertSee('Semua Status');
        $response->assertSee('Menunggu Peninjauan');
        $response->assertSee('Sudah Digabung');
        $response->assertSee('Diabaikan (Bukan Duplikat)');
    }

    /** Menguji U12: Dropdown custom-select dan modal dialog memiliki kelengkapan atribut aksesibilitas WAI-ARIA. */
    public function test_u12_custom_select_and_modal_accessibility_attributes(): void
    {
        $renderedSelect = (string) $this->blade(
            '<x-custom-select name="kategori" id="pilih-kategori" :options="[\'a\' => \'Pilihan A\', \'b\' => \'Pilihan B\']" placeholder="Pilih Kategori" />'
        );

        // Pastikan tidak ada aria-labelledby yang menunjuk ke label yang tidak ada di DOM
        $this->assertStringNotContainsString('aria-labelledby="pilih-kategori-label"', $renderedSelect);
        $this->assertStringContainsString('role="listbox"', $renderedSelect);
        $this->assertStringContainsString('aria-labelledby="pilih-kategori-trigger"', $renderedSelect);
        $this->assertStringContainsString('tabindex="-1"', $renderedSelect);
        $this->assertStringContainsString('role="option"', $renderedSelect);

        $renderedModal = (string) $this->withViewErrors([])->blade(
            '<x-modal id="modal-uji" title="Judul Modal Uji">Konten Uji</x-modal>'
        );

        $this->assertStringContainsString('role="dialog"', $renderedModal);
        $this->assertStringContainsString('aria-modal="true"', $renderedModal);
        $this->assertStringContainsString('aria-labelledby="modal-uji-title"', $renderedModal);
        $this->assertStringContainsString('tabindex="-1"', $renderedModal);
    }

    /** Menguji U15: Modal edit aset merek tetap ter-render untuk item di luar halaman pagination aktif. */
    public function test_u15_aset_merek_edit_modal_rendered_for_item_outside_current_pagination(): void
    {
        $user = User::factory()->create(['role' => Role::DESAINER_KONTEN->value]);
        $brand = Brand::factory()->create();
        $user->accessibleBrands()->attach($brand->id);

        // Buat 15 aset agar terjadi pagination (12 item per halaman)
        $assets = collect();
        for ($i = 1; $i <= 15; $i++) {
            $assets->push(BrandAsset::create([
                'merek_id' => $brand->id,
                'nama_aset' => "Aset Uji {$i}",
                'tipe_aset' => 'logo',
                'apakah_aktif' => true,
                'dibuat_oleh_id' => $user->id,
            ]));
        }

        // Aset pertama (tertua) berada di halaman 2 karena diurutkan latest()
        $targetAsset = $assets->first();

        // Akses halaman 1 dengan parameter edit aset halaman 2
        $response = $this->actingAs($user)->get(route('desainer_konten.aset_merek.index', [
            'action' => 'edit',
            'edit_id' => $targetAsset->id,
        ]));

        $response->assertOk();
        $response->assertSee("modal-ubah-aset-merek-{$targetAsset->id}", false);
        $response->assertSee("Ubah Aset Merek — {$targetAsset->nama_aset}", false);
        $response->assertSee("value=\"{$targetAsset->id}\"", false);
    }

    /** Menguji U15: Modal edit template pemasaran tetap ter-render untuk item di luar halaman pagination aktif. */
    public function test_u15_template_pemasaran_edit_modal_rendered_for_item_outside_current_pagination(): void
    {
        $user = User::factory()->create(['role' => Role::DESAINER_KONTEN->value]);
        $brand = Brand::factory()->create();
        $user->accessibleBrands()->attach($brand->id);

        // Buat 13 template agar terjadi pagination (10 item per halaman)
        $templates = collect();
        for ($i = 1; $i <= 13; $i++) {
            $templates->push(MarketingTemplate::create([
                'merek_id' => $brand->id,
                'slug' => "template-penawaran-{$i}",
                'judul' => "Template Penawaran {$i}",
                'kategori' => 'landing_page',
                'tajuk_utama' => "Solusi Terbaik {$i}",
                'isi_konten' => "Naskah promosi konten template penawaran {$i}",
                'status' => 'disetujui',
                'versi' => 1,
                'dibuat_oleh_id' => $user->id,
            ]));
        }

        $targetTemplate = $templates->first();

        // Akses halaman 1 dengan parameter edit template halaman 2
        $response = $this->actingAs($user)->get(route('desainer_konten.template_pemasaran.index', [
            'action' => 'edit',
            'edit_id' => $targetTemplate->id,
        ]));

        $response->assertOk();
        $response->assertSee("modal-ubah-template-pemasaran-{$targetTemplate->id}", false);
        $response->assertSee("Ubah Template Pemasaran — {$targetTemplate->judul}", false);
    }

    /** Menguji V04: Tombol Tambah Balasan Cepat memiliki shrink-0 dan whitespace-nowrap agar tidak membungkus. */
    public function test_v04_tambah_balasan_cepat_button_shrink_and_whitespace(): void
    {
        $user = User::factory()->create(['role' => Role::STAF_CS_SALES->value]);
        $brand = Brand::factory()->create();
        $user->accessibleBrands()->attach($brand->id);

        $response = $this->actingAs($user)->get(route('staf_cs_sales.balasan_cepat.index'));

        $response->assertOk();
        $response->assertSee('Tambah Balasan Cepat');
        $response->assertSee('whitespace-nowrap shrink-0', false);
    }

    /** Menguji V05: Tombol Tampilkan Tahapan Penjualan memiliki whitespace-nowrap dan grid responsif. */
    public function test_v05_tampilkan_tahapan_button_whitespace_nowrap(): void
    {
        $user = User::factory()->create(['role' => Role::STAF_CS_SALES->value]);
        $brand = Brand::factory()->create();
        $user->accessibleBrands()->attach($brand->id);

        $response = $this->actingAs($user)->get(route('staf_cs_sales.tahapan_penjualan.index'));

        $response->assertOk();
        $response->assertSee('Tampilkan Tahapan');
        $response->assertSee('whitespace-nowrap shrink-0', false);
    }

    /** Menguji V06: Tombol Tambah Kebijakan Retensi memiliki shrink-0 dan whitespace-nowrap. */
    public function test_v06_tambah_kebijakan_retensi_button_shrink_and_whitespace(): void
    {
        $user = User::factory()->create(['role' => Role::SUPER_ADMIN->value]);

        $response = $this->actingAs($user)->get(route('super_admin.pusat_kepatuhan.index'));

        $response->assertOk();
        $response->assertSee('Tambah Kebijakan Retensi');
        $response->assertSee('whitespace-nowrap shrink-0', false);
    }

    /** Menguji U16: Header mobile merender rute dashboard yang sesuai dengan wewenang role aktif. */
    public function test_u16_mobile_header_logo_renders_role_dashboard_route(): void
    {
        $userRiset = User::factory()->create(['role' => Role::STAF_RISET_DATA->value]);
        $brand = Brand::factory()->create();
        $userRiset->accessibleBrands()->attach($brand->id);

        $responseRiset = $this->actingAs($userRiset)->get(route('staf_riset_data.dashboard'));
        $responseRiset->assertOk();
        $responseRiset->assertSee(route('staf_riset_data.dashboard'), false);
        $responseRiset->assertDontSee('href="#" class="lg:hidden', false);

        $userDesainer = User::factory()->create(['role' => Role::DESAINER_KONTEN->value]);
        $userDesainer->accessibleBrands()->attach($brand->id);

        $responseDesainer = $this->actingAs($userDesainer)->get(route('desainer_konten.dashboard'));
        $responseDesainer->assertOk();
        $responseDesainer->assertSee(route('desainer_konten.dashboard'), false);
    }

    /** Menguji regresi R09: Modal checkout tetap memiliki atribut autoOpen saat terjadi galat validasi. */
    public function test_r09_modal_checkout_preserves_auto_open_behavior(): void
    {
        $renderedModalWithErrors = (string) $this->withViewErrors(['nama' => 'Nama wajib diisi'])
            ->blade('<x-modal id="modal-checkout-produk" title="Beli Langsung">Form</x-modal>');

        $this->assertStringContainsString('data-auto-open="true"', $renderedModalWithErrors);
        $this->assertStringContainsString('flex', $renderedModalWithErrors);
    }
}
