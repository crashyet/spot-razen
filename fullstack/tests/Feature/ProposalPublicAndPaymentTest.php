<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\Lead;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\SolutionProposal;
use App\Models\SolutionProposalItem;
use App\Models\User;
use App\Services\OutboundGateway;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProposalPublicAndPaymentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Set test time to 11:00 WIB so OutboundGateway passes working hours check
        Carbon::setTestNow(Carbon::create(2026, 10, 28, 11, 0, 0, 'Asia/Jakarta'));
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function createProposalFixture(string $status = 'approved'): array
    {
        $brand = Brand::create([
            'nama' => 'Razen Creative Solution',
            'slug' => 'razen-creative-solution',
            'apakah_aktif' => true,
        ]);

        $productType = ProductType::create([
            'merek_id' => $brand->id,
            'nama' => 'Layanan Digital',
            'slug' => 'layanan-digital',
        ]);

        $product = Product::create([
            'merek_id' => $brand->id,
            'tipe_produk_id' => $productType->id,
            'nama' => 'Paket Transformasi Digital',
            'slug' => 'paket-transformasi-digital',
            'status' => 'active',
        ]);

        $staff = User::factory()->create([
            'role' => Role::STAF_CS_SALES->value,
            'is_active' => true,
        ]);
        $staff->brands()->attach($brand->id);

        $lead = Lead::create([
            'merek_id' => $brand->id,
            'nama' => 'PT Maju Makmur Bersama',
            'telepon' => '081234567890',
            'telepon_ternormalisasi' => '6281234567890',
            'email' => 'direksi@majumakmur.com',
            'status' => 'qualified',
            'ditugaskan_ke_id' => $staff->id,
            'status_persetujuan_whatsapp' => 'diberikan',
        ]);

        $proposal = SolutionProposal::create([
            'merek_id' => $brand->id,
            'prospek_id' => $lead->id,
            'nomor_proposal' => 'PROP-2026-001',
            'judul' => 'Penawaran Solusi Otomasi Pemasaran & CS Terpadu',
            'versi' => 1,
            'status' => $status,
            'staf_sales_id' => $staff->id,
            'penulis_user_id' => $staff->id,
            'subtotal' => 10000000,
            'jumlah_diskon' => 1000000,
            'total_harga' => 9000000,
            'persentase_dp' => 30.00,
            'tanggal_proposal' => now()->toDateString(),
            'berlaku_hingga' => now()->addDays(14)->toDateString(),
            'ringkasan_eksekutif' => 'Solusi peningkatan konversi penjualan digital melalui omnichannel chatbot dan CS live chat.',
            'syarat_dan_ketentuan' => 'Uang muka wajib disetorkan sebelum pengerjaan sprint awal.',
        ]);

        SolutionProposalItem::create([
            'proposal_id' => $proposal->id,
            'merek_id' => $brand->id,
            'product_id' => $product->id,
            'solution_description' => 'Setup dan konfigurasi integrasi WhatsApp gateway serta dashboard CS',
            'quantity' => 1,
            'unit_price' => 10000000,
            'discount_percentage' => 10,
            'subtotal' => 9000000,
            'order_index' => 1,
        ]);

        return compact('brand', 'product', 'staff', 'lead', 'proposal');
    }

    /** Menguji bahwa klien dapat melihat proposal publik dan sistem mencatat waktu & view count (PR-06). */
    public function test_klien_dapat_melihat_proposal_publik_dan_pelacakan_tercatat(): void
    {
        $fixture = $this->createProposalFixture('presented');
        $proposal = $fixture['proposal'];

        $this->assertEquals(0, $proposal->jumlah_dilihat);
        $this->assertNull($proposal->dibuka_pertama_kali_pada);

        $response = $this->get(route('public.proposal.show', $proposal->id_publik));

        $response->assertOk();
        $response->assertSee('PT Maju Makmur Bersama');
        $response->assertSee('PROP-2026-001');
        $response->assertSee('9.000.000');
        $response->assertSee('Uang Muka (DP 30%)');

        $proposal->refresh();
        $this->assertEquals(1, $proposal->jumlah_dilihat);
        $this->assertNotNull($proposal->dibuka_pertama_kali_pada);
        $this->assertNotNull($proposal->dibuka_terakhir_pada);

        // Pastikan ada interaksi tercatat di prospek
        $this->assertDatabaseHas('interaksi_prospek', [
            'prospek_id' => $proposal->prospek_id,
            'proposal_solusi_id' => $proposal->id,
            'tipe_interaksi' => 'sistem',
        ]);
    }

    /** Menguji bahwa draf atau proposal yang belum diajukan tidak dapat dibuka oleh publik (PR-06). */
    public function test_draf_proposal_tidak_dapat_dibuka_publik(): void
    {
        $fixture = $this->createProposalFixture('draft');
        $proposal = $fixture['proposal'];

        $response = $this->get(route('public.proposal.show', $proposal->id_publik));
        $response->assertNotFound();
    }

    /** Menguji persetujuan proposal dengan pembayaran DP mengarahkan ke Duitku dan membuat Order (PR-07, OP-04). */
    public function test_klien_dapat_menyetujui_proposal_dengan_pembayaran_dp_ke_duitku(): void
    {
        $fixture = $this->createProposalFixture('presented');
        $proposal = $fixture['proposal'];
        $lead = $fixture['lead'];

        // Mock OutboundGateway agar pengiriman notifikasi WhatsApp sukses
        $mockGateway = $this->mock(OutboundGateway::class);
        $mockGateway->shouldReceive('kirimPesan')
            ->once()
            ->andReturn([
                'success' => true,
                'message' => 'Notifikasi invoice terkirim ke WhatsApp.',
                'log_id' => 101,
            ]);

        $response = $this->post(route('public.proposal.accept', $proposal->id_publik), [
            'tipe_tagihan' => 'dp',
            'catatan' => 'Disetujui oleh Direktur Operasional',
        ]);

        // Klien harus dialihkan ke gateway pembayaran
        $response->assertRedirect();

        $proposal->refresh();
        $this->assertEquals('accepted', $proposal->status);
        $this->assertNotNull($proposal->disetujui_klien_pada);
        $this->assertEquals('Disetujui oleh Direktur Operasional', $proposal->catatan_klien);

        // Nominal DP 30% dari 9.000.000 = 2.700.000
        $this->assertDatabaseHas('pesanan', [
            'proposal_solusi_id' => $proposal->id,
            'prospek_id' => $lead->id,
            'tipe_tagihan' => 'dp',
            'total_harga' => 2700000,
            'status' => 'menunggu_pembayaran',
        ]);

        $this->assertEquals('negotiation', $lead->fresh()->status);
    }

    /** Menguji akses format cetak PDF dokumen proposal resmi (PR-04). */
    public function test_klien_dapat_melihat_format_cetak_pdf(): void
    {
        $fixture = $this->createProposalFixture('presented');
        $proposal = $fixture['proposal'];

        $response = $this->get(route('public.proposal.print', $proposal->id_publik));

        $response->assertOk();
        $response->assertSee('SURAT PENAWARAN RESMI');
        $response->assertSee($proposal->nomor_proposal);
    }

    /** Menguji staf CS dapat mengirimkan tautan proposal langsung ke WhatsApp prospek (PR-06, BC-01). */
    public function test_staf_cs_dapat_mengirim_tautan_proposal_via_whatsapp(): void
    {
        $fixture = $this->createProposalFixture('approved');
        $proposal = $fixture['proposal'];
        $staff = $fixture['staff'];

        $mockGateway = $this->mock(OutboundGateway::class);
        $mockGateway->shouldReceive('kirimPesan')
            ->once()
            ->withArgs(function ($lead, $channel, $message, $options) use ($proposal) {
                return $channel === 'whatsapp'
                    && str_contains($message, $proposal->getPublicUrl())
                    && str_contains($message, $proposal->nomor_proposal);
            })
            ->andReturn([
                'success' => true,
                'message' => 'Proposal berhasil dikirim.',
                'log_id' => 102,
            ]);

        $response = $this->actingAs($staff)->post(route('staf_cs_sales.proposal.send_whatsapp', $proposal));

        $response->assertRedirect();
        $proposal->refresh();
        $this->assertEquals('presented', $proposal->status);
        $this->assertNotNull($proposal->dipresentasikan_pada);

        $this->assertDatabaseHas('log_audit', [
            'tindakan' => 'send_proposal_whatsapp',
            'tipe_entitas' => SolutionProposal::class,
            'id_entitas' => $proposal->id,
        ]);
    }

    /** Menguji bahwa callback lunas Duitku otomatis mengubah status proposal menjadi Deal Won (PR-07, OP-02). */
    public function test_callback_duitku_mengubah_proposal_menjadi_deal_won(): void
    {
        $fixture = $this->createProposalFixture('accepted');
        $proposal = $fixture['proposal'];
        $lead = $fixture['lead'];
        $brand = $fixture['brand'];
        $product = $fixture['product'];

        $order = Order::create([
            'nomor_pesanan' => 'ORD-PROP-TEST-01',
            'merek_id' => $brand->id,
            'prospek_id' => $lead->id,
            'proposal_solusi_id' => $proposal->id,
            'produk_id' => $product->id,
            'sumber' => 'proposal_b2b',
            'tipe_tagihan' => 'dp',
            'total_harga' => 2700000,
            'status' => 'menunggu_pembayaran',
        ]);

        $mockGateway = $this->mock(OutboundGateway::class);
        $mockGateway->shouldReceive('kirimPesan')
            ->atLeast()->once()
            ->andReturn([
                'success' => true,
                'message' => 'Konfirmasi pembayaran berhasil dikirim.',
                'log_id' => 103,
            ]);

        $merchantCode = config('services.duitku.merchant_code', 'DS36573');
        $apiKey = config('services.duitku.api_key', '02b6b330f5f9e502c72151458f0ac96a');
        $amount = '2700000';
        $signature = md5($merchantCode . $amount . $order->nomor_pesanan . $apiKey);

        $payload = [
            'merchantCode' => $merchantCode,
            'amount' => $amount,
            'merchantOrderId' => $order->nomor_pesanan,
            'resultCode' => '00',
            'reference' => 'DUITKU-REF-PROP-01',
            'paymentCode' => 'QRIS',
            'signature' => $signature,
        ];

        $response = $this->post(route('api.payment.duitku.callback'), $payload);

        $response->assertOk();
        $this->assertEquals('OK', $response->getContent());

        $order->refresh();
        $proposal->refresh();
        $lead->refresh();

        $this->assertEquals('dibayar', $order->status);
        $this->assertEquals('won', $proposal->status);
        $this->assertEquals('won', $lead->status);

        $this->assertDatabaseHas('log_audit', [
            'tindakan' => 'proposal_deal_won_by_payment',
            'tipe_entitas' => SolutionProposal::class,
            'id_entitas' => $proposal->id,
        ]);
    }
}
