<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\ScheduledLeadDiscovery;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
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
        $schedule = ScheduledLeadDiscovery::create([
            'merek_id' => $this->brand->id,
            'dibuat_oleh_id' => $this->user->id,
            'kata_kunci' => 'Kontraktor Baja',
            'lokasi' => 'Bandung',
            'penyedia' => 'mock_directory',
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
            'penyedia' => 'mock_directory',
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
}

