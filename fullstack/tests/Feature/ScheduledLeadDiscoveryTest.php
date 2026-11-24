<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\ScheduledLeadDiscovery;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ScheduledLeadDiscoveryTest extends TestCase
{
    use RefreshDatabase;

    protected Brand $brand;
    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->brand = Brand::create([
            'nama' => 'Razen Smart Service',
            'slug' => 'razen-smart-service',
            'apakah_aktif' => true,
        ]);

        $this->user = User::factory()->create([
            'role' => 'staf_riset_data',
            'is_active' => true,
        ]);

        $this->user->brands()->attach($this->brand->id);
    }

    public function test_scheduled_lead_discovery_command_executes_due_schedules()
    {
        Http::fake([
            'https://google.serper.dev/places' => Http::response([
                'places' => [
                    [
                        'title' => 'PT Baja Unggul Sentosa',
                        'address' => 'Jl. Soekarno Hatta No. 100, Bandung',
                        'phoneNumber' => '081234567899',
                        'category' => 'Kontraktor Baja',
                        'cid' => '776655443322',
                    ]
                ]
            ], 200),
        ]);

        $schedule = ScheduledLeadDiscovery::create([
            'merek_id' => $this->brand->id,
            'dibuat_oleh_id' => $this->user->id,
            'kata_kunci' => 'Kontraktor Baja',
            'lokasi' => 'Bandung',
            'penyedia' => 'serper',
            'frekuensi' => 'daily',
            'kuota_maksimal' => 5,
            'apakah_aktif' => true,
            'terakhir_dijalankan_at' => null, // Belum pernah dijalankan
        ]);

        $exitCode = Artisan::call('lead:discover-scheduled');

        $this->assertEquals(0, $exitCode);

        // Verifikasi jadwal diperbarui
        $schedule->refresh();
        $this->assertNotNull($schedule->terakhir_dijalankan_at);
        $this->assertGreaterThan(0, $schedule->total_ditemukan);

        // Verifikasi calon lead berhasil disimpan ke staging antrean
        $this->assertDatabaseHas('calon_prospek_pencarian', [
            'merek_id' => $this->brand->id,
            'kata_kunci_pencarian' => 'Kontraktor Baja',
            'status' => 'pending',
            'nama_bisnis' => 'PT Baja Unggul Sentosa',
        ]);
    }

    public function test_scheduled_lead_discovery_skips_inactive_or_not_due_schedules()
    {
        // Jadwal yang baru saja berjalan 10 menit lalu
        $recentSchedule = ScheduledLeadDiscovery::create([
            'merek_id' => $this->brand->id,
            'dibuat_oleh_id' => $this->user->id,
            'kata_kunci' => 'Travel Haji',
            'lokasi' => 'Jakarta',
            'penyedia' => 'serper',
            'frekuensi' => 'daily',
            'kuota_maksimal' => 5,
            'apakah_aktif' => true,
            'terakhir_dijalankan_at' => now()->subMinutes(10),
            'total_ditemukan' => 10,
        ]);

        $exitCode = Artisan::call('lead:discover-scheduled');
        $this->assertEquals(0, $exitCode);

        $recentSchedule->refresh();
        $this->assertEquals(10, $recentSchedule->total_ditemukan);
    }

    public function test_user_can_create_and_manage_scheduled_discovery_via_http()
    {
        // 1. Simpan jadwal baru
        $response = $this->actingAs($this->user)->post(route('staf_riset_data.lead.pencarian.jadwal.store'), [
            'kata_kunci' => 'Klinik Kecantikan',
            'lokasi' => 'Surabaya',
            'penyedia' => 'serper',
            'frekuensi' => 'weekly',
            'kuota_maksimal' => 15,
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('jadwal_pencarian_lead', [
            'kata_kunci' => 'Klinik Kecantikan',
            'lokasi' => 'Surabaya',
            'kuota_maksimal' => 15,
            'apakah_aktif' => true,
        ]);

        $schedule = ScheduledLeadDiscovery::where('kata_kunci', 'Klinik Kecantikan')->first();

        // 2. Toggle status aktif/jeda
        $toggleRes = $this->actingAs($this->user)->post(route('staf_riset_data.lead.pencarian.jadwal.toggle', $schedule));
        $toggleRes->assertSessionHasNoErrors();
        $this->assertFalse($schedule->fresh()->apakah_aktif);

        // 3. Jalankan on-demand
        $runRes = $this->actingAs($this->user)->post(route('staf_riset_data.lead.pencarian.jadwal.run', $schedule));
        $runRes->assertSessionHasNoErrors();
        $this->assertNotNull($schedule->fresh()->terakhir_dijalankan_at);

        // 4. Hapus jadwal
        $deleteRes = $this->actingAs($this->user)->delete(route('staf_riset_data.lead.pencarian.jadwal.destroy', $schedule));
        $deleteRes->assertSessionHasNoErrors();
        $this->assertDatabaseMissing('jadwal_pencarian_lead', ['id' => $schedule->id]);
    }
}

