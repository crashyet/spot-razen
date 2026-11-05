<?php

namespace Tests\Unit;

use App\Services\AIService;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AIBudgetServiceTest extends TestCase
{
    public function test_get_budget_status_success()
    {
        Http::fake([
            '*/api/v1/ai/budget/status' => Http::response([
                'date' => '2026-11-04',
                'daily_budget_usd' => 10.0,
                'total_cost_usd' => 2.50,
                'remaining_budget_usd' => 7.50,
                'total_cost_idr' => 40000.0,
                'is_exceeded' => false,
                'total_tokens' => 15000,
                'total_requests' => 12,
                'by_service' => ['chat' => 2.0, 'research' => 0.5],
                'by_brand' => ['Razen Tech' => 2.5],
            ], 200),
        ]);

        $aiService = new AIService();
        $result = $aiService->getBudgetStatus();

        $this->assertTrue($result['success']);
        $this->assertEquals(10.0, $result['data']['daily_budget_usd']);
        $this->assertFalse($result['data']['is_exceeded']);
        $this->assertEquals(7.50, $result['data']['remaining_budget_usd']);
    }

    public function test_set_daily_budget_success()
    {
        Http::fake([
            '*/api/v1/ai/budget/set' => Http::response([
                'success' => true,
                'new_daily_budget_usd' => 25.0,
                'message' => 'Anggaran LLM harian berhasil diperbarui',
            ], 200),
        ]);

        $aiService = new AIService();
        $result = $aiService->setDailyBudget(25.0);

        $this->assertTrue($result['success']);
        $this->assertEquals(25.0, $result['data']['new_daily_budget_usd']);
    }

    public function test_get_budget_status_handles_failure()
    {
        Http::fake([
            '*/api/v1/ai/budget/status' => Http::response('Internal Server Error', 500),
        ]);

        $aiService = new AIService();
        $result = $aiService->getBudgetStatus();

        $this->assertFalse($result['success']);
        $this->assertNotNull($result['error']);
    }
}

