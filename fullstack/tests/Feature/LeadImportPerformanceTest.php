<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Brand;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class LeadImportPerformanceTest extends TestCase
{
    use RefreshDatabase;

    private User $stafRiset;
    private Brand $brandA;

    protected function setUp(): void
    {
        parent::setUp();

        $this->brandA = Brand::create(['nama' => 'Brand Alfa', 'slug' => 'brand-alfa', 'is_active' => true]);

        $this->stafRiset = User::factory()->create([
            'role' => Role::STAF_RISET_DATA->value,
            'is_active' => true,
        ]);
        $this->stafRiset->brands()->attach($this->brandA->id);
    }

    /** Menguji kinerja impor skala penuh 5.000 baris pada database pengujian terisolasi. */
    public function test_import_performance_with_5000_rows_benchmark(): void
    {
        $rows = ["Nama,Telepon,Email,Kota,Perusahaan"];
        for ($i = 1; $i <= 5000; $i++) {
            $phone = '082' . str_pad((string)$i, 8, '0', STR_PAD_LEFT);
            $rows[] = "Prospek Uji Skala {$i},{$phone},lead{$i}@testcorp.id,Kota {$i},PT Korporat Uji {$i}";
        }
        $csvContent = implode("\n", $rows);
        $file = UploadedFile::fake()->createWithContent('5000_leads.csv', $csvContent);

        $startTime = microtime(true);
        $startMemory = memory_get_usage();

        $parseResponse = $this->actingAs($this->stafRiset)
            ->post(route('staf_riset_data.lead.import.parse'), [
                'merek_id' => $this->brandA->id,
                'file' => $file,
            ]);
        $importToken = $parseResponse->viewData('importToken');

        $processResponse = $this->actingAs($this->stafRiset)
            ->post(route('staf_riset_data.lead.import.store'), [
                'import_token' => $importToken,
                'source_type' => 'csv_import',
                'legal_basis' => 'legitimate_interest',
                'mapping' => [
                    'name' => 'Nama',
                    'phone' => 'Telepon',
                    'email' => 'Email',
                    'city' => 'Kota',
                    'company_name' => 'Perusahaan',
                ],
            ]);

        $elapsedTime = microtime(true) - $startTime;
        $memoryPeak = memory_get_peak_usage() - $startMemory;

        $processResponse->assertStatus(200);
        $result = $processResponse->viewData('result');

        $this->assertEquals(5000, $result['total']);
        $this->assertEquals(5000, $result['imported']);
        $this->assertEquals(0, $result['failed']);

        // Laporkan metrik benchmark terukur
        echo "\n[BENCHMARK 5.000 BARIS] Waktu: " . round($elapsedTime, 2) . " detik | Memori: " . round($memoryPeak / 1024 / 1024, 2) . " MB\n";

        // Batasan wajar untuk 5.000 baris transaksi database: di bawah 60 detik dan memori di bawah 80MB
        $this->assertLessThan(60.0, $elapsedTime);
        $this->assertLessThan(80 * 1024 * 1024, $memoryPeak);
    }
}
