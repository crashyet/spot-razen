<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\Lead;
use App\Models\User;
use App\Support\ContactNormalizer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactNormalizerAndBlockTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;
    private Brand $brandA;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superAdmin = User::factory()->create([
            'role' => Role::SUPER_ADMIN->value,
            'is_active' => true,
        ]);

        $this->brandA = Brand::create([
            'nama' => 'Brand Alpha',
            'slug' => 'brand-alpha',
            'is_active' => true,
        ]);
    }

    /** Normalisasi kontak telepon, email, dan domain. */
    public function test_contact_normalizer_functions_correctly(): void
    {
        $this->assertEquals('6285183700720', ContactNormalizer::normalizePhone('0851-8370-0720'));
        $this->assertEquals('6285183700720', ContactNormalizer::normalizePhone('+6285183700720'));
        $this->assertEquals('6285183700720', ContactNormalizer::normalizePhone('6285183700720'));
        $this->assertEquals('kontak@perusahaan.com', ContactNormalizer::normalizeEmail('  KONTAK@Perusahaan.COM '));
        $this->assertEquals('domain.com', ContactNormalizer::normalizeDomain('https://www.domain.com/path'));
    }

    /** Daftar blokir global mencegah kontak dinyatakan siap dihubungi di seluruh brand. */
    public function test_global_block_disqualifies_contact_across_all_brands(): void
    {
        $lead = Lead::create([
            'merek_id' => $this->brandA->id,
            'name' => 'Klien Blokir Global',
            'phone' => '081700112233',
            'email' => 'spammer@blokir.com',
            'whatsapp_consent_status' => 'granted',
            'email_consent_status' => 'granted',
        ]);

        $this->assertTrue($lead->isEligibleForWhatsapp());
        $this->assertTrue($lead->isEligibleForEmail());

        $this->actingAs($this->superAdmin)
            ->post(route('super_admin.daftar_blokir.store'), [
                'type' => 'whatsapp',
                'identifier' => '081700112233',
                'reason' => 'Laporan pelanggaran privasi berulang',
            ]);

        $lead->refresh();
        $this->assertFalse($lead->isEligibleForWhatsapp());
        $this->assertTrue($lead->isEligibleForEmail());

        $this->actingAs($this->superAdmin)
            ->post(route('super_admin.daftar_blokir.store'), [
                'type' => 'domain',
                'identifier' => 'blokir.com',
                'reason' => 'Domain spam global',
            ]);

        $this->assertFalse($lead->isEligibleForEmail());
    }
}
