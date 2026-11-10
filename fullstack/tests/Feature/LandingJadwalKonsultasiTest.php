<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\Lead;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\ProspectInteraction;
use App\Models\User;
use App\Services\OutboundGateway;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingJadwalKonsultasiTest extends TestCase
{
    use RefreshDatabase;

    private Brand $brand;
    private Product $product;
    private User $csStaff;

    protected function setUp(): void
    {
        parent::setUp();

        $this->brand = Brand::create([
            'nama' => 'Razen Heavy Equipment',
            'slug' => 'razen-heavy-equipment',
            'apakah_aktif' => true,
        ]);

        $this->csStaff = User::factory()->create([
            'role' => Role::STAF_CS_SALES->value,
            'name' => 'Budi Konsultan Alat Berat',
            'is_active' => true,
        ]);
        $this->csStaff->brands()->attach($this->brand->id);

        $type = ProductType::create([
            'merek_id' => $this->brand->id,
            'nama' => 'Alat Berat',
            'slug' => 'alat-berat',
        ]);

        $this->product = Product::create([
            'merek_id' => $this->brand->id,
            'tipe_produk_id' => $type->id,
            'nama' => 'Excavator Kobelco SK200',
            'slug' => 'excavator-kobelco-sk200',
            'status' => 'active',
        ]);
    }

    /** Menguji pengunjung publik dapat memesan jadwal survei/konsultasi produk (LP-11). */
    public function test_visitor_can_book_consultation_schedule(): void
    {
        $mockGateway = $this->mock(OutboundGateway::class);
        $mockGateway->shouldReceive('kirimPesan')->once()->andReturn(['status' => 'SENT']);

        $payload = [
            'nama' => 'Pak Joko Widodo',
            'telepon' => '081234567890',
            'email' => 'joko@tambang.com',
            'tipe_layanan' => 'survei',
            'tanggal_jadwal' => now()->addDays(2)->toDateString(),
            'waktu_jadwal' => '10:00',
            'catatan' => 'Survei kesiapan unit di area workshop Balikpapan',
            'persetujuan_pdp' => '1',
        ];

        $response = $this->post(route('landing.produk.jadwal.store', $this->product->slug), $payload);

        $interaction = ProspectInteraction::where('merek_id', $this->brand->id)
            ->where('tipe_interaksi', 'konsultasi')
            ->first();

        $this->assertNotNull($interaction);
        $this->assertEquals('terjadwal', $interaction->status);
        $this->assertNotNull($interaction->metadata['nomor_tiket']);

        $response->assertRedirect(route('landing.jadwal.show', $interaction->metadata['nomor_tiket']));

        $this->assertDatabaseHas('prospek', [
            'merek_id' => $this->brand->id,
            'telepon_ternormalisasi' => '6281234567890',
            'ditugaskan_ke_id' => $this->csStaff->id,
        ]);
    }

    /** Menguji pencegahan pemesanan ganda (double-booking) pada slot waktu yang sama (LP-11). */
    public function test_double_booking_prevention_on_same_slot(): void
    {
        $slotDate = now()->addDays(3)->toDateString();
        $slotTime = '14:00';
        $slotDatetime = \Carbon\Carbon::parse("{$slotDate} {$slotTime}");

        // Slot sudah terpesan
        ProspectInteraction::create([
            'merek_id' => $this->brand->id,
            'prospek_id' => Lead::create(['merek_id' => $this->brand->id, 'nama' => 'Lead Existing', 'telepon' => '081111111111'])->id,
            'tipe_interaksi' => 'konsultasi',
            'status' => 'terjadwal',
            'waktu_interaksi' => $slotDatetime,
        ]);

        $payload = [
            'nama' => 'Calon Kedua',
            'telepon' => '082222222222',
            'tipe_layanan' => 'demo',
            'tanggal_jadwal' => $slotDate,
            'waktu_jadwal' => $slotTime,
            'persetujuan_pdp' => '1',
        ];

        $response = $this->post(route('landing.produk.jadwal.store', $this->product->slug), $payload);

        $response->assertSessionHasErrors(['waktu_jadwal']);
    }

    /** Menguji pengunjung dapat melihat tiket dan membatalkan jadwal temu (LP-11). */
    public function test_visitor_can_view_ticket_and_cancel_appointment(): void
    {
        $lead = Lead::create(['merek_id' => $this->brand->id, 'nama' => 'Bambang', 'telepon' => '081333333333']);
        $tiket = 'SCH-TEST9999';

        $interaction = ProspectInteraction::create([
            'merek_id' => $this->brand->id,
            'prospek_id' => $lead->id,
            'tipe_interaksi' => 'konsultasi',
            'status' => 'terjadwal',
            'waktu_interaksi' => now()->addDays(1),
            'metadata' => [
                'nomor_tiket' => $tiket,
                'tipe_layanan' => 'test_drive',
                'produk_nama' => $this->product->nama,
            ],
        ]);

        // 1. Lihat tiket publik
        $viewRes = $this->get(route('landing.jadwal.show', $tiket));
        $viewRes->assertOk();
        $viewRes->assertSee($tiket);
        $viewRes->assertSee('TEST DRIVE');

        // 2. Batalkan jadwal
        $cancelRes = $this->post(route('landing.jadwal.cancel', $tiket));
        $cancelRes->assertRedirect();

        $interaction->refresh();
        $this->assertEquals('dibatalkan', $interaction->status);
        $this->assertTrue((bool) $interaction->apakah_selesai);
    }
}
