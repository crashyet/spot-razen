<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Lead;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentGatewayTest extends TestCase
{
    use RefreshDatabase;

    /** Menguji penanganan callback Duitku dengan signature yang valid (OP-02). */
    public function test_duitku_callback_updates_order_to_paid(): void
    {
        $brand = Brand::create([
            'nama' => 'Razen Smart Service',
            'slug' => 'razen-smart-service',
            'apakah_aktif' => true,
        ]);

        $productType = ProductType::create([
            'merek_id' => $brand->id,
            'nama' => 'Layanan Bisnis',
            'slug' => 'layanan-bisnis',
        ]);

        $product = Product::create([
            'merek_id' => $brand->id,
            'tipe_produk_id' => $productType->id,
            'nama' => 'Jasa Pembuatan Landing Page',
            'slug' => 'jasa-pembuatan-landing-page',
            'status' => 'active',
        ]);

        $lead = Lead::create([
            'merek_id' => $brand->id,
            'nama' => 'Ahmad Dahlan',
            'telepon' => '081298765432',
            'telepon_ternormalisasi' => '6281298765432',
            'email' => 'ahmad@example.com',
            'status' => 'new',
        ]);

        $order = Order::create([
            'nomor_pesanan' => 'ORD-20261020-TEST1',
            'merek_id' => $brand->id,
            'prospek_id' => $lead->id,
            'produk_id' => $product->id,
            'sumber' => 'landing_page',
            'jumlah' => 1,
            'total_harga' => 2500000,
            'status' => 'menunggu_pembayaran',
        ]);

        $merchantCode = config('services.duitku.merchant_code', 'DS36573');
        $apiKey = config('services.duitku.api_key', '02b6b330f5f9e502c72151458f0ac96a');
        $amount = '2500000';
        $signature = md5($merchantCode . $amount . $order->nomor_pesanan . $apiKey);

        $payload = [
            'merchantCode' => $merchantCode,
            'amount' => $amount,
            'merchantOrderId' => $order->nomor_pesanan,
            'resultCode' => '00', // Sukses lunas
            'reference' => 'DUITKU-REF-998877',
            'paymentCode' => 'VA_BCA',
            'signature' => $signature,
        ];

        $response = $this->post(route('api.payment.duitku.callback'), $payload);

        $response->assertStatus(200);
        $this->assertEquals('OK', $response->getContent());

        $order->refresh();
        $this->assertEquals('dibayar', $order->status);
        $this->assertNotNull($order->dibayar_pada);

        $this->assertDatabaseHas('pembayaran', [
            'pesanan_id' => $order->id,
            'status' => 'sukses',
            'metode_pembayaran' => 'VA_BCA',
            'referensi_pembayaran' => 'DUITKU-REF-998877',
        ]);
    }

    /** Menguji penolakan callback Duitku jika signature tidak sah. */
    public function test_duitku_callback_rejects_invalid_signature(): void
    {
        $payload = [
            'merchantCode' => 'DS36573',
            'amount' => '100000',
            'merchantOrderId' => 'ORD-FAKE-999',
            'resultCode' => '00',
            'signature' => 'invalid_signature_hash',
        ];

        $response = $this->post(route('api.payment.duitku.callback'), $payload);

        $response->assertStatus(400);
    }
}
