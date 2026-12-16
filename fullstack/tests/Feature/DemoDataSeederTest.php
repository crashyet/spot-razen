<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\Order;
use App\Models\ProspectResearch;
use App\Models\SolutionProposal;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoDataSeederTest extends TestCase
{
    use RefreshDatabase;

    /** Seeder demo membuat data lengkap dan aman dijalankan ulang. */
    public function test_seeder_demo_lengkap_dan_idempoten(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DemoDataSeeder::class);
        $this->seed(DemoDataSeeder::class);

        $this->assertSame(10, Lead::count());
        $this->assertSame(4, Order::count());
        $this->assertSame(3, Order::where('status', 'dibayar')->count());
        $this->assertSame(2, ProspectResearch::count());
        $this->assertSame(1, SolutionProposal::where('status', 'presented')->count());
        $this->assertTrue(Lead::pluck('telepon_ternormalisasi')->every(fn ($n) => str_starts_with($n, '6281000')));
    }
}
