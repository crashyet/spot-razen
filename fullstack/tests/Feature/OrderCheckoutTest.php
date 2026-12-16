<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\ProductVariant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderCheckoutTest extends TestCase
{
    use RefreshDatabase;

    /** Menguji alur pemesanan langsung dari halaman produk (LP-04, OP-01). */
    public function test_customer_can_checkout_product_directly(): void
    {
        $brand = Brand::create([
            'nama' => config('smartservice.company.name', 'PT. Razen Smart Service'),
            'slug' => 'razen-smart-service',
            'nomor_whatsapp' => config('smartservice.company.whatsapp_bot_number', '085183700720'),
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
            'nama' => 'Sewa Excavator 20 Ton',
            'slug' => 'sewa-excavator-20-ton',
            'status' => 'active',
        ]);

        $variant = ProductVariant::create([
            'produk_id' => $product->id,
            'nama' => 'Paket Mingguan',
            'harga' => 5000000,
            'status' => 'available',
        ]);

        $response = $this->post(route('landing.produk.checkout', $product->slug), [
            'nama' => 'Budi Santoso',
            'telepon' => '081234567890',
            'email' => 'budi@example.com',
            'varian_produk_id' => $variant->id,
            'catatan' => 'Mohon unit siap pakai hari Senin.',
            'persetujuan_pdp' => '1',
        ]);

        $this->assertDatabaseHas('prospek', [
            'nama' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'telepon_ternormalisasi' => '6281234567890',
        ]);

        $this->assertDatabaseHas('pesanan', [
            'produk_id' => $product->id,
            'varian_produk_id' => $variant->id,
            'total_harga' => 5000000,
            'status' => 'menunggu_pembayaran',
        ]);

        $order = Order::first();
        $this->assertNotNull($order);
        $this->assertDatabaseHas('pembayaran', [
            'pesanan_id' => $order->id,
            'penyedia' => 'duitku',
            'status' => 'pending',
        ]);

        // Pembeli diarahkan ke tautan pembayaran Duitku
        $response->assertRedirect();
    }
}
