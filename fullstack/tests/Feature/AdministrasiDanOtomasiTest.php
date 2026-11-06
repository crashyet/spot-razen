<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\AutomationRule;
use App\Models\Brand;
use App\Models\Lead;
use App\Models\OutgoingWebhook;
use App\Models\User;
use App\Services\AutomationRuleEngine;
use App\Services\InternalNotificationService;
use App\Services\OutgoingWebhookService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AdministrasiDanOtomasiTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;
    protected User $csUser;
    protected Brand $brand;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superAdmin = User::factory()->create([
            'email' => 'admin_test@razen.co.id',
            'role' => Role::SUPER_ADMIN->value,
            'two_factor_confirmed_at' => now(),
        ]);

        $this->csUser = User::factory()->create([
            'email' => 'cs_test@razen.co.id',
            'role' => Role::STAF_CS_SALES->value,
        ]);

        $this->brand = Brand::create([
            'nama' => 'Razen Agency',
            'slug' => 'razen-agency',
            'apakah_aktif' => true,
        ]);
    }

    public function test_internal_notification_can_be_dispatched_and_read(): void
    {
        $lead = Lead::create([
            'merek_id' => $this->brand->id,
            'nama' => 'Budi Hot Lead',
            'telepon' => '6281234567890',
            'email' => 'budi@test.com',
            'status' => 'kontak',
            'skor' => 95,
        ]);

        $service = app(InternalNotificationService::class);
        $service->notifyHotLead($lead);

        // Super Admin login dan membuka halaman notifikasi
        $response = $this->actingAs($this->superAdmin)
            ->withSession(['two_factor_verified_at' => now()->timestamp])
            ->get(route('notifikasi.index'));

        $response->assertStatus(200);
        $response->assertSeeText('Budi Hot Lead');

        $notif = $this->superAdmin->notifications()->first();
        $this->assertNotNull($notif);
        $this->assertNull($notif->read_at);

        // Tandai sudah dibaca
        $readResponse = $this->actingAs($this->superAdmin)
            ->withSession(['two_factor_verified_at' => now()->timestamp])
            ->post(route('notifikasi.read', $notif->id));

        $readResponse->assertRedirect();
        $this->assertNotNull($notif->fresh()->read_at);
    }

    public function test_database_backup_command_creates_backup_file(): void
    {
        $backupDir = storage_path('app/backups');
        if (!File::isDirectory($backupDir)) {
            File::makeDirectory($backupDir, 0755, true);
        }

        // Jalankan perintah cadangan basis data
        $exitCode = Artisan::call('backup:database');
        $this->assertEquals(0, $exitCode);

        $files = File::files($backupDir);
        $this->assertNotEmpty($files, "Berkas cadangan basis data harus ditemukan di storage/app/backups");
    }

    public function test_outgoing_webhook_dispatches_with_hmac_signature(): void
    {
        Http::fake([
            'https://api.erp-client.com/webhook' => Http::response(['received' => true], 200),
        ]);

        $webhook = OutgoingWebhook::create([
            'merek_id' => $this->brand->id,
            'nama' => 'ERP Integration Test',
            'url_tujuan' => 'https://api.erp-client.com/webhook',
            'pemicu_event' => 'order.paid',
            'kunci_rahasia' => 'whsec_secret_12345',
            'apakah_aktif' => true,
        ]);

        $service = app(OutgoingWebhookService::class);
        $results = $service->dispatch('order.paid', [
            'order_id' => 101,
            'nomor_pesanan' => 'ORD-202611-0001',
            'total_harga' => 1500000,
        ], $this->brand->id);

        $this->assertCount(1, $results);
        $this->assertTrue($results[0]['success']);
        $this->assertEquals(200, $results[0]['status']);

        // Verifikasi bahwa Http Client mengirim dengan header HMAC SHA-256
        Http::assertSent(function ($request) {
            return $request->url() === 'https://api.erp-client.com/webhook'
                && $request->hasHeader('X-Razen-Signature')
                && $request->header('X-Razen-Event')[0] === 'order.paid';
        });

        // Verifikasi database record terupdate
        $webhook->refresh();
        $this->assertNotNull($webhook->terakhir_dipicu_pada);
        $this->assertEquals(200, $webhook->respons_terakhir_status);
    }

    public function test_automation_rule_engine_executes_actions_when_condition_met(): void
    {
        $lead = Lead::create([
            'merek_id' => $this->brand->id,
            'nama' => 'Siti Prospek VIP',
            'telepon' => '6289988776655',
            'email' => 'siti@vip.com',
            'status' => 'belum_dihubungi',
            'skor' => 88,
        ]);

        // Buat aturan otomasi: IF skor >= 80 THEN tugaskan_cs & ubah_status_lead
        $rule = AutomationRule::create([
            'merek_id' => $this->brand->id,
            'nama' => 'Auto Assign Staf CS untuk Lead Panas',
            'pemicu' => 'skor_panas',
            'kondisi' => [
                ['field' => 'skor', 'operator' => '>=', 'nilai' => 80],
            ],
            'aksi' => [
                ['tipe' => 'tugaskan_cs', 'staf_id' => $this->csUser->id],
                ['tipe' => 'ubah_status_lead', 'status' => 'kontak'],
            ],
            'apakah_aktif' => true,
        ]);

        $engine = app(AutomationRuleEngine::class);
        $res = $engine->trigger('skor_panas', [
            'lead' => $lead,
            'skor' => 88,
            'merek_id' => $this->brand->id,
        ]);

        $this->assertCount(1, $res);

        // Verifikasi perubahan pada Lead
        $lead->refresh();
        $this->assertEquals($this->csUser->id, $lead->ditugaskan_ke_id);
        $this->assertEquals('kontak', $lead->status);

        // Verifikasi audit & increment
        $rule->refresh();
        $this->assertEquals(1, $rule->jumlah_dieksekusi);
        $this->assertNotNull($rule->dieksekusi_terakhir_pada);
    }

    public function test_super_admin_can_access_ui_pages_and_manage(): void
    {
        // 1. Halaman Pencadangan
        $resBackup = $this->actingAs($this->superAdmin)
            ->withSession(['two_factor_verified_at' => now()->timestamp])
            ->get(route('super_admin.pencadangan.index'));
        $resBackup->assertStatus(200);
        $resBackup->assertSeeText('Buat Cadangan Sekarang');

        // 2. Halaman Webhook Keluar
        $resWebhook = $this->actingAs($this->superAdmin)
            ->withSession(['two_factor_verified_at' => now()->timestamp])
            ->get(route('super_admin.webhook_keluar.index'));
        $resWebhook->assertStatus(200);
        $resWebhook->assertSeeText('Integrasi Webhook Keluar');

        // 3. Halaman Aturan Otomasi
        $resAutomation = $this->actingAs($this->superAdmin)
            ->withSession(['two_factor_verified_at' => now()->timestamp])
            ->get(route('super_admin.aturan_otomasi.index'));
        $resAutomation->assertStatus(200);
        $resAutomation->assertSeeText('Mesin Alur Kerja & Otomasi');
    }
}
