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

    /** Uji validasi kontak SG-02: Format email RFC, MX domain, nomor telepon ID, dan penandaan invaliditas. */
    public function test_contact_validation_and_ineligibility_when_marked_invalid(): void
    {
        // 1. Validasi format email RFC 5322
        $this->assertTrue(ContactNormalizer::validateEmailFormat('user@example.com'));
        $this->assertTrue(ContactNormalizer::validateEmailFormat('budi.santoso+test@razen.co.id'));
        $this->assertFalse(ContactNormalizer::validateEmailFormat('invalid-email-format'));
        $this->assertFalse(ContactNormalizer::validateEmailFormat('user@'));
        $this->assertFalse(ContactNormalizer::validateEmailFormat('@example.com'));

        // 2. Validasi nomor seluler Indonesia (628...)
        $this->assertTrue(ContactNormalizer::validateIndonesianPhone('081234567890'));
        $this->assertTrue(ContactNormalizer::validateIndonesianPhone('+6285183700720'));
        $this->assertFalse(ContactNormalizer::validateIndonesianPhone('0215551234')); // Telepon rumah/kantor
        $this->assertFalse(ContactNormalizer::validateIndonesianPhone('0800123456')); // Bebas pulsa
        $this->assertFalse(ContactNormalizer::validateIndonesianPhone('12345')); // Terlalu pendek

        // 3. Validasi DNS MX (mock / non-DNS check)
        $this->assertTrue(ContactNormalizer::validateEmailMx('test@example.com', checkDns: false));
        $this->assertFalse(ContactNormalizer::validateEmailMx('invalid-email', checkDns: false));

        // 4. Penandaan status kontak tidak valid mencegah pengiriman
        $lead = Lead::create([
            'merek_id' => $this->brandA->id,
            'name' => 'Prospek Uji Validitas',
            'phone' => '081234567890',
            'email' => 'valid@razen.co.id',
            'whatsapp_consent_status' => 'granted',
            'email_consent_status' => 'granted',
            'is_whatsapp_valid' => false, // Nomor dinyatakan tidak valid oleh gateway
            'is_email_valid' => false,    // Email dinyatakan tidak valid (bounce / MX gagal)
        ]);

        $this->assertFalse($lead->isEligibleForWhatsapp());
        $this->assertFalse($lead->isEligibleForEmail());
    }
}
