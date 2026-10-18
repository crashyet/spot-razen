<?php

namespace Tests\Feature\DesainerKonten;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\MarketingTemplate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TemplateModalAndLabelTest extends TestCase
{
    use RefreshDatabase;

    private User $desainer;
    private Brand $brandA;

    protected function setUp(): void
    {
        parent::setUp();

        $this->brandA = Brand::factory()->create(['nama' => 'Merek Alpha', 'is_active' => true]);

        $this->desainer = User::factory()->create([
            'role' => Role::DESAINER_KONTEN->value,
            'is_active' => true,
        ]);

        $this->desainer->brands()->attach($this->brandA->id);
    }

    /** Akses langsung ke rute create dan edit mengarahkan ke modal pada daftar template. */
    public function test_create_and_edit_routes_redirect_to_modal_action(): void
    {
        $template = MarketingTemplate::factory()->create([
            'merek_id' => $this->brandA->id,
            'dibuat_oleh_id' => $this->desainer->id,
        ]);

        $createRes = $this->actingAs($this->desainer)
            ->get(route('desainer_konten.template_pemasaran.create'));
        $createRes->assertRedirect(route('desainer_konten.template_pemasaran.index', ['action' => 'create']));

        $editRes = $this->actingAs($this->desainer)
            ->get(route('desainer_konten.template_pemasaran.edit', $template));
        $editRes->assertRedirect(route('desainer_konten.template_pemasaran.index', [
            'action' => 'edit',
            'edit_id' => $template->id,
        ]));
    }

    /** Tampilan daftar dan pratinjau merender pemicu modal dan label natural tanpa tanda pagar. */
    public function test_index_and_preview_render_modal_trigger_and_natural_labels(): void
    {
        $template = MarketingTemplate::factory()->create([
            'merek_id' => $this->brandA->id,
            'dibuat_oleh_id' => $this->desainer->id,
            'susunan_blok' => [
                ['id' => 'b1', 'tipe' => 'hero', 'judul' => 'Promo Awal', 'konten' => 'Isi'],
            ],
        ]);

        $indexRes = $this->actingAs($this->desainer)
            ->get(route('desainer_konten.template_pemasaran.index'));
        $indexRes->assertOk();
        $indexRes->assertSee('data-modal-open="modal-tambah-template-pemasaran"', false);
        $indexRes->assertDontSee('Blok #');

        $previewRes = $this->actingAs($this->desainer)
            ->get(route('desainer_konten.template_pemasaran.preview', $template));
        $previewRes->assertOk();
        $previewRes->assertSee('Sorotan Utama');
        $previewRes->assertDontSee('#1 HERO');
    }
}
