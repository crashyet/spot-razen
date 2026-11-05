<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BroadcastAICopyTest extends TestCase
{
    use RefreshDatabase;

    protected User $manager;
    protected Brand $brand;

    protected function setUp(): void
    {
        parent::setUp();

        $this->brand = Brand::create([
            'nama' => 'Razen Smart Marketing',
            'slug' => 'razen-smart-marketing',
            'apakah_aktif' => true,
        ]);

        $this->manager = User::factory()->create([
            'name' => 'Manajer Pemasaran Test',
            'email' => 'marketing@razen.co.id',
            'role' => 'manajer_pemasaran',
            'is_active' => true,
        ]);

        $this->manager->brands()->attach($this->brand->id);
    }

    public function test_manajer_bisa_meminta_variasi_copywriting_pesan_siaran_ai(): void
    {
        Http::fake([
            '*/api/v1/ai/broadcast/generate-copy' => Http::response([
                'success' => true,
                'topic' => 'ERP Cloud Retail',
                'channel' => 'whatsapp',
                'variations' => [
                    [
                        'title' => 'Varian A: Nada Personal & Ramah',
                        'content' => "Halo Kak *{nama}*! Salam dari *Razen Smart Marketing* di *{kota}*...\nKetik STOP untuk berhenti.",
                        'call_to_action' => 'Balas chat ini'
                    ],
                    [
                        'title' => 'Varian B: Solusi Praktis',
                        'content' => "Selamat siang Kak *{nama}*, apakah *{perusahaan}* siap optimasi sistem?",
                        'call_to_action' => 'Hubungi kami'
                    ]
                ],
                'compliance_tips' => [
                    'Sertakan klausul opt-out',
                    'Jaga jeda waktu kirim'
                ]
            ], 200),
        ]);

        $payload = [
            'merek_id' => $this->brand->id,
            'topik' => 'ERP Cloud Retail',
            'kanal' => 'whatsapp',
            'nada' => 'persuasif',
            'cta' => 'Balas chat ini',
        ];

        $response = $this->actingAs($this->manager)
            ->postJson(route('manajer_pemasaran.broadcast.generate-ai-copy'), $payload);

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'data' => [
                'topic' => 'ERP Cloud Retail',
                'channel' => 'whatsapp',
            ]
        ]);

        $variations = $response->json('data.variations');
        $this->assertCount(2, $variations);
        $this->assertStringContainsString('{nama}', $variations[0]['content']);
        $this->assertStringContainsString('STOP', $variations[0]['content']);
    }
}

