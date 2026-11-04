<?php

namespace Tests\Feature;

use App\Mail\MarketingEmail;
use App\Models\Brand;
use App\Models\GlobalBlock;
use App\Models\Lead;
use App\Models\LeadConsent;
use App\Models\ProspectInteraction;
use App\Services\OutboundGateway;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class EmailMarketingComplianceTest extends TestCase
{
    use RefreshDatabase;

    protected Brand $brand;
    protected Lead $lead;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2026-10-28 10:00:00');

        $this->brand = Brand::create([
            'nama' => 'Razen Solusi Bisnis',
            'slug' => 'razen-solusi-bisnis',
            'kode' => 'RSB',
            'email_pengirim' => 'promo@razen.co.id',
            'warna_utama' => '#1D2F8C',
            'apakah_aktif' => true,
        ]);

        $this->lead = Lead::create([
            'merek_id' => $this->brand->id,
            'nama' => 'Rina Sasmita',
            'email' => 'rina.sasmita@example.com',
            'telepon' => '081298765432',
            'status' => 'kontak',
            'status_persetujuan_email' => 'diberikan',
            'persetujuan_email_pada' => now(),
        ]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    /** Test 1: OutboundGateway menolak pengiriman email jika prospek belum memberikan izin (consent) (BC-04, AK-03). */
    public function test_outbound_gateway_rejects_email_without_consent(): void
    {
        $this->lead->update(['status_persetujuan_email' => 'belum_diminta']);

        $gateway = app(OutboundGateway::class);
        $result = $gateway->boleh_kirim($this->lead, 'email');

        $this->assertFalse($result['allowed']);
        $this->assertEquals('NO_CONSENT', $result['code']);
    }

    /** Test 2: OutboundGateway menolak pengiriman email jika alamat terdaftar di daftar pemblokiran global (BC-07). */
    public function test_outbound_gateway_rejects_email_in_global_block(): void
    {
        GlobalBlock::create([
            'tipe_blokir' => 'email',
            'nilai_pengenal' => $this->lead->email,
            'alasan' => 'Permintaan berhenti berlangganan',
        ]);

        $gateway = app(OutboundGateway::class);
        $result = $gateway->boleh_kirim($this->lead, 'email');

        $this->assertFalse($result['allowed']);
        $this->assertEquals('GLOBAL_BLOCKED', $result['code']);
    }

    /** Test 3: Pengiriman email berhasil via OutboundGateway dengan header kepatuhan RFC 8058 List-Unsubscribe (BC-04). */
    public function test_outbound_gateway_sends_email_with_rfc8058_headers_and_logs_interaction(): void
    {
        Mail::fake();

        $gateway = app(OutboundGateway::class);
        $result = $gateway->kirimPesan($this->lead, 'email', 'Halo {nama}, ini adalah penawaran khusus dari kami.', [
            'subject' => 'Penawaran Spesial Oktober',
        ]);

        $this->assertTrue($result['success']);
        $this->assertEquals('SENT', $result['code']);

        Mail::assertSent(MarketingEmail::class, function (MarketingEmail $mail) {
            $headers = $mail->headers()->text;
            $this->assertArrayHasKey('List-Unsubscribe', $headers);
            $this->assertArrayHasKey('List-Unsubscribe-Post', $headers);
            $this->assertEquals('List-Unsubscribe=One-Click', $headers['List-Unsubscribe-Post']);
            $this->assertStringContainsString('/unsubscribe/', $headers['List-Unsubscribe']);
            $this->assertStringContainsString($this->lead->id_publik, $headers['List-Unsubscribe']);

            return $mail->hasTo('rina.sasmita@example.com') &&
                   $mail->subjectLine === 'Penawaran Spesial Oktober';
        });

        $this->assertDatabaseHas('interaksi_prospek', [
            'prospek_id' => $this->lead->id,
            'tipe_interaksi' => 'email',
            'ringkasan' => 'Email Keluar: Penawaran Spesial Oktober',
        ]);
    }

    /** Test 4: Halaman publik konfirmasi berhenti berlangganan dapat diakses dengan token sah (BC-04). */
    public function test_public_unsubscribe_page_renders_clean_confirmation(): void
    {
        $token = $this->lead->getUnsubscribeToken();

        // Akses dengan token yang valid
        $response = $this->get(route('email.unsubscribe.show', ['lead' => $this->lead, 'token' => $token]));
        $response->assertOk();
        $response->assertSee('Konfirmasi Berhenti Berlangganan');
        $response->assertSee($this->lead->email);
        $response->assertSee($this->brand->nama);

        // Akses dengan token palsu harus ditolak (403 Forbidden)
        $invalidResponse = $this->get(route('email.unsubscribe.show', ['lead' => $this->lead, 'token' => 'invalid-token-123']));
        $invalidResponse->assertForbidden();
    }

    /** Test 5: Aksi 1-klik berhenti berlangganan mencabut izin PDP dan mendaftarkan email ke blokir global (BC-04, SG-06, SG-07). */
    public function test_1_click_unsubscribe_revokes_consent_and_adds_to_global_block(): void
    {
        $token = $this->lead->getUnsubscribeToken();

        $response = $this->post(route('email.unsubscribe.submit', ['lead' => $this->lead, 'token' => $token]));
        $response->assertOk();
        $response->assertSee('Pencabutan Izin Berhasil');

        // Status persetujuan email prospek menjadi dicabut
        $this->lead->refresh();
        $this->assertEquals('dicabut', $this->lead->status_persetujuan_email);

        // Terdaftar di riwayat penarikan persetujuan (PDP)
        $this->assertDatabaseHas('persetujuan_prospek', [
            'prospek_id' => $this->lead->id,
            'kanal' => 'email',
            'status_persetujuan' => 'withdrawn',
        ]);

        // Terdaftar di daftar pemblokiran global lintas brand
        $this->assertDatabaseHas('daftar_blokir_global', [
            'tipe_blokir' => 'email',
            'nilai_pengenal' => 'rina.sasmita@example.com',
        ]);

        // Cek bahwa OutboundGateway seketika menolak pengiriman email berikutnya
        $gateway = app(OutboundGateway::class);
        $check = $gateway->boleh_kirim($this->lead, 'email');
        $this->assertFalse($check['allowed']);
    }

    /** Test 6: Permintaan RFC 8058 One-Click POST dari mail client mengembalikan respons 200 Plain Text (BC-04). */
    public function test_rfc_8058_one_click_post_returns_200_plain_text(): void
    {
        $token = $this->lead->getUnsubscribeToken();

        $response = $this->post(
            route('email.unsubscribe.submit', ['lead' => $this->lead, 'token' => $token]),
            ['List-Unsubscribe' => 'One-Click']
        );

        $response->assertOk();
        $response->assertSee('Unsubscribed successfully');

        $this->lead->refresh();
        $this->assertEquals('dicabut', $this->lead->status_persetujuan_email);
    }
}
