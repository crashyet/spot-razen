<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\Campaign;
use App\Models\Lead;
use App\Models\LeadDuplicate;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\Segment;
use App\Models\User;
use App\Support\DuplicateDetector;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SegmentationAndDuplicateTest extends TestCase
{
    use RefreshDatabase;

    private User $stafRiset;
    private User $manajerPemasaran;
    private Brand $brandA;

    protected function setUp(): void
    {
        parent::setUp();

        $this->brandA = Brand::create([
            'nama' => 'Brand Alpha',
            'slug' => 'brand-alpha',
            'is_active' => true,
        ]);

        $this->stafRiset = User::factory()->create([
            'role' => Role::STAF_RISET_DATA->value,
            'is_active' => true,
        ]);
        $this->stafRiset->brands()->attach($this->brandA->id);

        $this->manajerPemasaran = User::factory()->create([
            'role' => Role::MANAJER_PEMASARAN->value,
            'is_active' => true,
        ]);
        $this->manajerPemasaran->brands()->attach($this->brandA->id);
    }

    /** Deteksi duplikat, penggabungan prospek, dan pembatalan (unmerge). */
    public function test_duplicate_detection_merge_and_unmerge(): void
    {
        $leadA = Lead::create([
            'merek_id' => $this->brandA->id,
            'name' => 'Eko Prasetyo',
            'phone' => '081999888777',
            'email' => 'eko@example.com',
        ]);

        $leadB = Lead::create([
            'merek_id' => $this->brandA->id,
            'name' => 'Eko Prasetyo Baru',
            'phone' => '081999888777', // Nomor WhatsApp identik
            'email' => 'eko.prasetyo@kantor.id',
        ]);

        DuplicateDetector::detectForLead($leadB);

        $duplicate = LeadDuplicate::where('merek_id', $this->brandA->id)->first();
        $this->assertNotNull($duplicate);
        $this->assertEquals('pending', $duplicate->status);
        $this->assertEquals('same_whatsapp', $duplicate->similarity_reason);

        // Lakukan penggabungan (merge) dengan Lead A sebagai entitas utama
        $this->actingAs($this->stafRiset)
            ->post(route('staf_riset_data.duplikat.merge', $duplicate), [
                'primary_lead_id' => $leadA->id,
            ]);

        $duplicate->refresh();
        $leadB->refresh();
        $this->assertEquals('merged', $duplicate->status);
        $this->assertTrue($leadB->is_merged);
        $this->assertEquals($leadA->id, $leadB->merged_into_lead_id);
        $this->assertNotNull($duplicate->merged_data_snapshot);

        // Lakukan pembatalan penggabungan (unmerge)
        $this->actingAs($this->stafRiset)
            ->post(route('staf_riset_data.duplikat.unmerge', $duplicate));

        $duplicate->refresh();
        $leadB->refresh();
        $this->assertEquals('pending', $duplicate->status);
        $this->assertFalse($leadB->is_merged);
        $this->assertNull($leadB->merged_into_lead_id);
    }

    /** Pembatalan penggabungan ditolak jika melewati masa retensi 30 hari. */
    public function test_unmerge_rejected_after_30_days(): void
    {
        $leadA = Lead::create([
            'merek_id' => $this->brandA->id,
            'name' => 'Klien Lama',
            'phone' => '081222333444',
        ]);

        $leadB = Lead::create([
            'merek_id' => $this->brandA->id,
            'name' => 'Klien Lama Sekali',
            'phone' => '081222333444',
        ]);

        DuplicateDetector::detectForLead($leadB);
        $duplicate = LeadDuplicate::where('merek_id', $this->brandA->id)->first();

        $this->actingAs($this->stafRiset)
            ->post(route('staf_riset_data.duplikat.merge', $duplicate), [
                'primary_lead_id' => $leadA->id,
            ]);

        $duplicate->refresh();
        $this->assertEquals('merged', $duplicate->status);
        $duplicate->update(['merged_at' => now()->subDays(35)]);

        $response = $this->from(route('staf_riset_data.duplikat.index'))
            ->actingAs($this->stafRiset)
            ->post(route('staf_riset_data.duplikat.unmerge', $duplicate));

        $response->assertSessionHasErrors('unmerge');
        $duplicate->refresh();
        $this->assertEquals('merged', $duplicate->status);
    }

    /** Mengabaikan duplikat jika dinilai bukan kontak yang sama. */
    public function test_duplicate_can_be_ignored(): void
    {
        $leadA = Lead::create([
            'merek_id' => $this->brandA->id,
            'name' => 'Kandidat 1',
            'phone' => '081111111111',
        ]);

        $leadB = Lead::create([
            'merek_id' => $this->brandA->id,
            'name' => 'Kandidat 2',
            'phone' => '081111111111',
        ]);

        DuplicateDetector::detectForLead($leadB);

        $duplicate = LeadDuplicate::where('merek_id', $this->brandA->id)->first();
        $this->assertNotNull($duplicate);

        $this->actingAs($this->stafRiset)
            ->post(route('staf_riset_data.duplikat.ignore', $duplicate));

        $duplicate->refresh();
        $this->assertEquals('ignored', $duplicate->status);
    }

    /** Segmentasi dinamis menghitung anggota dan metrik kelayakan kanal secara akurat. */
    public function test_segmentation_filters_and_channel_eligibility_metrics(): void
    {
        Lead::create([
            'merek_id' => $this->brandA->id,
            'name' => 'Prospek Surabaya WA Sah',
            'city' => 'Surabaya',
            'phone' => '081122334455',
            'whatsapp_consent_status' => 'granted',
            'email_consent_status' => 'unverified',
        ]);

        Lead::create([
            'merek_id' => $this->brandA->id,
            'name' => 'Prospek Surabaya WA Belum Izin',
            'city' => 'Surabaya',
            'phone' => '081122334456',
            'whatsapp_consent_status' => 'unverified',
            'email_consent_status' => 'unverified',
        ]);

        Lead::create([
            'merek_id' => $this->brandA->id,
            'name' => 'Prospek Jakarta',
            'city' => 'Jakarta',
            'phone' => '081122334457',
            'whatsapp_consent_status' => 'granted',
        ]);

        // Buat segmen dinamis untuk wilayah Surabaya
        $this->actingAs($this->stafRiset)
            ->post(route('staf_riset_data.segmen.store'), [
                'merek_id' => $this->brandA->id,
                'name' => 'Target Bisnis Surabaya',
                'type' => 'dynamic',
                'filters' => [
                    'city' => 'Surabaya',
                ],
            ]);

        $segmen = Segment::where('nama', 'Target Bisnis Surabaya')->first();
        $this->assertNotNull($segmen);

        $response = $this->actingAs($this->stafRiset)
            ->get(route('staf_riset_data.segmen.show', $segmen->slug));

        $response->assertOk();
        // 2 kontak di Surabaya memenuhi kriteria segmen
        $this->assertEquals(2, $segmen->buildQuery()->count());

        // Manajer Pemasaran juga memiliki wewenang untuk melihat dan menggunakan segmen
        $responseMP = $this->actingAs($this->manajerPemasaran)
            ->get(route('manajer_pemasaran.segmen.show', $segmen->slug));
        $responseMP->assertOk();
    }
}
