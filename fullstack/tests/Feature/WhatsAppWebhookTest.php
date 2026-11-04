<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Lead;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\ProductVariant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WhatsAppWebhookTest extends TestCase
{
    use RefreshDatabase;

    /** Menguji pesan masuk WhatsApp otomatis mencatat lead dan interaksi (CS-01). */
    public function test_incoming_whatsapp_message_creates_lead_and_interaction(): void
    {
        // Mock HTTP call ke wa-service dan FastAPI AI
        Http::fake([
            'http://localhost:8001/api/v1/ai/chat/query' => Http::response([
                'reply_text' => 'Halo Kak! Ada yang bisa kami bantu seputar layanan?',
                'detected_intent' => 'GENERAL_GREETING',
                'trigger_handover' => false,
            ], 200),
            'http://localhost:8080/message/sendText/*' => Http::response([
                'status' => 'SENT',
            ], 200),
        ]);

        $brand = Brand::create([
            'nama' => config('smartservice.company.name', 'PT. Razen Smart Service'),
            'slug' => 'razen-smart-service',
            'nomor_whatsapp' => config('smartservice.company.whatsapp_bot_number', '085183700720'),
            'apakah_aktif' => true,
        ]);

        $payload = [
            'event' => 'messages.upsert',
            'instance' => 'razen_main',
            'data' => [
                'key' => [
                    'remoteJid' => '6285711223344@s.whatsapp.net',
                ],
                'pushName' => 'Siti Rahma',
                'text' => 'Halo, saya mau tanya layanan konsultasi bisnis.',
            ],
        ];

        $response = $this->postJson(route('api.webhook.whatsapp'), $payload);

        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'replied',
            'reply' => 'Halo Kak! Ada yang bisa kami bantu seputar layanan?',
        ]);

        $this->assertDatabaseHas('prospek', [
            'telepon_ternormalisasi' => '6285711223344',
        ]);

        $this->assertDatabaseHas('interaksi_prospek', [
            'tipe_interaksi' => 'whatsapp',
            'ringkasan' => 'Pesan Masuk: Halo, saya mau tanya layanan konsultasi bisnis.',
        ]);
    }

    /** Menguji pesan masuk dengan maksud membeli langsung membuatkan pesanan dan link pembayaran. */
    public function test_incoming_whatsapp_order_intent_generates_order_and_payment_link(): void
    {
        Http::fake([
            'http://localhost:8080/message/sendText/*' => Http::response(['status' => 'SENT'], 200),
            'https://sandbox.duitku.com/*' => Http::response([
                'statusCode' => '00',
                'paymentUrl' => 'https://sandbox.duitku.com/pay/xyz',
                'reference' => 'REF-12345',
            ], 200),
        ]);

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
            'nama' => 'Sewa Truk Tronton',
            'slug' => 'sewa-truk-tronton',
            'status' => 'active',
        ]);

        ProductVariant::create([
            'produk_id' => $product->id,
            'nama' => 'Paket Harian',
            'harga' => 1200000,
            'status' => 'available',
        ]);

        $payload = [
            'event' => 'messages.upsert',
            'instance' => 'razen_main',
            'data' => [
                'key' => [
                    'remoteJid' => '6281987654321@s.whatsapp.net',
                ],
                'pushName' => 'Bambang',
                'text' => 'Halo, saya mau pesan sewa truk ini (Ref: sewa-truk-tronton)',
            ],
        ];

        $response = $this->postJson(route('api.webhook.whatsapp'), $payload);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'status',
            'order_number',
            'payment_url',
        ]);

        $this->assertDatabaseHas('pesanan', [
            'produk_id' => $product->id,
            'status' => 'menunggu_pembayaran',
            'total_harga' => 1200000,
        ]);
    }

    /** Menguji deteksi produk dinamis dari nama dan varian di database tanpa hardcoded regex (Aturan Emas #3). */
    public function test_incoming_whatsapp_dynamic_product_detection_matches_database_product(): void
    {
        Http::fake([
            'http://localhost:8001/api/v1/ai/chat/query' => Http::response([
                'reply_text' => 'Halo! Info sewa kapal tongkang siap dibantu.',
                'detected_intent' => 'INQUIRY_PRICE',
                'trigger_handover' => false,
            ], 200),
            '*/message/sendText/*' => Http::response(['status' => 'SENT'], 200),
        ]);

        $brand = Brand::create([
            'nama' => 'Razen Marine',
            'slug' => 'razen-marine',
            'apakah_aktif' => true,
        ]);

        $productType = ProductType::create([
            'merek_id' => $brand->id,
            'nama' => 'Maritim',
            'slug' => 'maritim',
        ]);

        $product = Product::create([
            'merek_id' => $brand->id,
            'tipe_produk_id' => $productType->id,
            'nama' => 'Sewa Kapal Tongkang',
            'slug' => 'sewa-kapal-tongkang',
            'status' => 'active',
        ]);

        ProductVariant::create([
            'produk_id' => $product->id,
            'nama' => 'Paket Bulanan 300 Feet',
            'harga' => 75000000,
            'status' => 'available',
        ]);

        $payload = [
            'event' => 'messages.upsert',
            'instance' => 'razen_main',
            'data' => [
                'key' => [
                    'remoteJid' => '6281234567890@s.whatsapp.net',
                ],
                'pushName' => 'Capt Hendra',
                'text' => 'Halo, mau tanya ketersediaan sewa kapal tongkang untuk muatan batu bara.',
            ],
        ];

        $response = $this->postJson(route('api.webhook.whatsapp'), $payload);

        $response->assertStatus(200);
        $this->assertDatabaseHas('prospek', [
            'telepon_ternormalisasi' => '6281234567890',
            'produk_id' => $product->id,
        ]);
    }

    /** Menguji sinyal handover dari AI FastAPI otomatis mengalihkan prospek ke CS via round-robin (CB-04). */
    public function test_incoming_whatsapp_ai_handover_signal_triggers_cs_assignment_and_followup(): void
    {
        Http::fake([
            'http://localhost:8001/api/v1/ai/chat/query' => Http::response([
                'reply_text' => 'Pesan Anda kami teruskan ke staf kami.',
                'detected_intent' => 'REQUEST_HUMAN',
                'trigger_handover' => true,
                'handover_reason' => 'Pelanggan ingin berbicara dengan staf sales manusia',
            ], 200),
            '*/message/sendText/*' => Http::response(['status' => 'SENT'], 200),
        ]);

        $brand = Brand::create([
            'nama' => 'Razen Smart Service',
            'slug' => 'razen-smart-service',
            'apakah_aktif' => true,
        ]);

        // Buat staf CS aktif
        $csStaff = \App\Models\User::create([
            'name' => 'Budi Staf CS',
            'email' => 'budi.cs@razen.com',
            'password' => bcrypt('password123'),
            'role' => 'staf_cs_sales',
            'is_active' => true,
        ]);
        $csStaff->brands()->attach($brand->id);

        $payload = [
            'event' => 'messages.upsert',
            'instance' => 'razen_main',
            'data' => [
                'key' => [
                    'remoteJid' => '6289988776655@s.whatsapp.net',
                ],
                'pushName' => 'Rina Wijaya',
                'text' => 'Saya mau komplain dan bicara langsung dengan manajer atau staf manusia!',
            ],
        ];

        $response = $this->postJson(route('api.webhook.whatsapp'), $payload);

        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'handed_over',
            'reason' => 'Pelanggan ingin berbicara dengan staf sales manusia',
            'assigned_to' => 'Budi Staf CS',
        ]);

        $this->assertDatabaseHas('prospek', [
            'telepon_ternormalisasi' => '6289988776655',
            'status' => 'need_followup',
            'ditugaskan_ke_id' => $csStaff->id,
        ]);

        $this->assertDatabaseHas('interaksi_prospek', [
            'nama_kontak' => 'Razen AI Bot (Eskalasi)',
            'apakah_selesai' => false,
        ]);
    }
}
