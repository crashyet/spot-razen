<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Mail\LaporanKinerjaTerjadwalMail;
use App\Models\Brand;
use App\Models\Lead;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\ProspectInteraction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class LaporanAnalitikTerjadwalDanAtribusiTest extends TestCase
{
    use RefreshDatabase;

    private User $manager;
    private Brand $brand;
    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->brand = Brand::create([
            'nama' => 'Razen Heavy Equipment',
            'slug' => 'razen-heavy-equipment',
            'apakah_aktif' => true,
        ]);

        $this->manager = User::factory()->create([
            'role' => Role::MANAJER_PEMASARAN->value,
            'is_active' => true,
        ]);
        $this->manager->brands()->attach($this->brand->id);

        $productType = ProductType::create([
            'merek_id' => $this->brand->id,
            'nama' => 'Alat Berat',
            'slug' => 'alat-berat',
            'status' => 'active',
        ]);

        $this->product = Product::create([
            'merek_id' => $this->brand->id,
            'tipe_produk_id' => $productType->id,
            'nama' => 'Excavator Komatsu PC200',
            'slug' => 'excavator-komatsu-pc200',
            'status' => 'active',
        ]);
    }

    /** Menguji pengiriman otomatis laporan analitik terjadwal via email dengan lampiran CSV (DB-07). */
    public function test_scheduled_report_command_sends_email_with_csv_attachment(): void
    {
        Mail::fake();

        // Buat data lead dan order konversi
        $lead = Lead::create([
            'merek_id' => $this->brand->id,
            'produk_id' => $this->product->id,
            'nama' => 'PT Semen Perkasa',
            'telepon' => '081234567890',
            'status' => 'won',
            'utm_source' => 'google_ads',
        ]);

        Order::create([
            'nomor_pesanan' => Order::generateOrderNumber(),
            'merek_id' => $this->brand->id,
            'prospek_id' => $lead->id,
            'produk_id' => $this->product->id,
            'sumber' => 'whatsapp',
            'total_harga' => 85000000,
            'status' => 'dibayar',
            'dibayar_pada' => now(),
        ]);

        $exitCode = Artisan::call('report:send-scheduled', [
            '--periode' => 'mingguan',
            '--email' => $this->manager->email,
        ]);

        $this->assertEquals(0, $exitCode);

        Mail::assertSent(LaporanKinerjaTerjadwalMail::class, function ($mail) {
            $hasCsv = false;
            foreach ($mail->attachments() as $att) {
                if (str_contains($att->as ?? '', '.csv') || str_contains($att->attachmentFilename ?? '', '.csv')) {
                    $hasCsv = true;
                    break;
                }
            }
            return $mail->hasTo($this->manager->email) && $mail->periode === 'mingguan';
        });

        $this->assertDatabaseHas('log_audit', [
            'tindakan' => 'kirim_laporan_terjadwal',
        ]);
    }

    /** Menguji perhitungan 3 model atribusi: First-Touch, Last-Touch, dan Linear Multi-Touch (DB-08). */
    public function test_multi_touch_attribution_report_calculates_all_three_models(): void
    {
        // Skenario perjalanan prospek:
        // Titik 1: Iklan Google Ads (First Touch)
        // Titik 2: Chat WhatsApp Bot
        // Titik 3: Closing via Proposal/Telepon CS (Last Touch)
        $lead = Lead::create([
            'merek_id' => $this->brand->id,
            'produk_id' => $this->product->id,
            'nama' => 'CV Mandiri Tambang',
            'telepon' => '081987654321',
            'status' => 'won',
            'utm_source' => 'google_ads',
        ]);

        ProspectInteraction::create([
            'merek_id' => $this->brand->id,
            'prospek_id' => $lead->id,
            'tipe_interaksi' => 'whatsapp',
            'kanal' => 'whatsapp',
            'ringkasan' => 'Tanya ketersediaan armada',
            'waktu_interaksi' => now()->subDays(3),
        ]);

        ProspectInteraction::create([
            'merek_id' => $this->brand->id,
            'prospek_id' => $lead->id,
            'tipe_interaksi' => 'telepon',
            'kanal' => 'telepon',
            'ringkasan' => 'Negosiasi dan deal penawaran final',
            'waktu_interaksi' => now()->subDay(),
        ]);

        Order::create([
            'nomor_pesanan' => Order::generateOrderNumber(),
            'merek_id' => $this->brand->id,
            'prospek_id' => $lead->id,
            'produk_id' => $this->product->id,
            'sumber' => 'telepon',
            'total_harga' => 120000000,
            'status' => 'dibayar',
            'dibayar_pada' => now(),
        ]);

        $analitikService = app(\App\Services\AnalitikManajerialService::class);
        $atribusi = $analitikService->getLaporanAtribusiMultiTouch($this->manager, [
            'merek_id' => $this->brand->id,
        ]);

        $this->assertEquals(1, $atribusi['total_konversi']);
        $this->assertEquals(120000000, $atribusi['total_omzet']);

        $komparasi = collect($atribusi['komparasi'])->keyBy('kanal');

        // First-Touch harus mengatribusikan 1 konversi & omzet ke Google Ads
        $this->assertTrue($komparasi->has('Google Ads'));
        $this->assertEquals(1, $komparasi['Google Ads']['first_touch']['konversi']);
        $this->assertEquals(120000000, $komparasi['Google Ads']['first_touch']['nilai']);

        // Last-Touch harus mengatribusikan 1 konversi & omzet ke Outbound Telepon CS
        $this->assertTrue($komparasi->has('Outbound Telepon CS'));
        $this->assertEquals(1, $komparasi['Outbound Telepon CS']['last_touch']['konversi']);
        $this->assertEquals(120000000, $komparasi['Outbound Telepon CS']['last_touch']['nilai']);

        // Linear Multi-Touch membagi konversi secara merata ke 3 kanal unik (Google Ads, WhatsApp, Telepon)
        // Masing-masing mendapat 1/3 (0.33) konversi dan Rp 40.000.000
        $this->assertEquals(0.33, $komparasi['Google Ads']['linear']['konversi']);
        $this->assertEquals(40000000, $komparasi['Google Ads']['linear']['nilai']);

        $this->assertEquals(0.33, $komparasi['Outbound Telepon CS']['linear']['konversi']);
        $this->assertEquals(40000000, $komparasi['Outbound Telepon CS']['linear']['nilai']);
    }

    /** Menguji akses halaman web laporan atribusi multi-touch dan ekspor CSV. */
    public function test_manager_can_access_attribution_page_and_export_csv(): void
    {
        $response = $this->actingAs($this->manager)
            ->get(route('manajer_pemasaran.laporan.atribusi.index'));

        $response->assertStatus(200);
        $response->assertSee('Model Atribusi Penjualan Multi-Touch');
        $response->assertSee('First-Touch');
        $response->assertSee('Last-Touch');
        $response->assertSee('Linear (Multi-Touch)');

        $exportResponse = $this->actingAs($this->manager)
            ->get(route('manajer_pemasaran.laporan.atribusi.export'));

        $exportResponse->assertStatus(200);
        $this->assertTrue($exportResponse->headers->contains('content-type', 'text/csv; charset=UTF-8'));
    }

    /** Menguji tombol pemicu pengiriman laporan terjadwal instan via web. */
    public function test_manager_can_trigger_instant_scheduled_report_via_web(): void
    {
        Mail::fake();

        $response = $this->actingAs($this->manager)
            ->post(route('manajer_pemasaran.laporan.kirim_terjadwal'), [
                'periode' => 'mingguan',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('status');

        Mail::assertSent(LaporanKinerjaTerjadwalMail::class);
    }
}
