<?php

namespace App\Console\Commands;

use App\Models\AdCost;
use App\Models\Brand;
use App\Models\Campaign;
use App\Models\Lead;
use App\Services\GoogleAdsService;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

class SyncGoogleAdsCostsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ads:sync-costs 
                            {--date= : Tanggal penarikan data (format: YYYY-MM-DD, default: kemarin)} 
                            {--customer= : Target Customer ID Google Ads} 
                            {--dry-run : Uji coba penarikan tanpa menyimpan ke basis data}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Menarik biaya & metrik performa iklan harian dari Google Ads per kampanye (AD-05)';

    /**
     * Execute the console command.
     */
    public function handle(GoogleAdsService $service): int
    {
        $targetDate = $this->option('date') ?: Carbon::yesterday()->toDateString();
        $customerId = $this->option('customer') ?: (config('google_ads.login_customer_id') ?: '8436040407');
        $isDryRun = (bool) $this->option('dry-run');

        $this->info("Menjalankan sinkronisasi biaya iklan Google Ads untuk tanggal [{$targetDate}]...");
        $this->line("Customer ID: {$customerId}");
        $this->line("Mode: " . ($isDryRun ? "DRY-RUN (Simulasi)" : "PRODUKSI (Tulis Database)"));
        $this->newLine();

        $defaultBrand = Brand::first();
        $brandId = $defaultBrand ? $defaultBrand->id : 1;

        try {
            $metrics = $service->fetchDailyCampaignCosts($customerId, $targetDate);

            if (empty($metrics)) {
                $this->warn("Tidak ada data kampanye aktif atau biaya ditemukan untuk tanggal {$targetDate}.");
                return Command::SUCCESS;
            }

            $tableRows = [];

            foreach ($metrics as $metric) {
                // Pencocokan kampanye internal berdasarkan nama atau kode
                $campaign = Campaign::where('nama', 'like', "%{$metric['external_campaign_name']}%")
                    ->orWhere('slug', 'like', "%{$metric['external_campaign_name']}%")
                    ->first();

                $campaignId = $campaign ? $campaign->id : null;

                // Hitung jumlah prospek yang diperoleh pada hari tersebut
                $prospekCount = Lead::whereDate('created_at', $targetDate)
                    ->when($campaignId, fn($q) => $q->where('kampanye_id', $campaignId))
                    ->count();

                $cpl = $prospekCount > 0 ? round($metric['biaya'] / $prospekCount, 2) : $metric['biaya'];

                $tableRows[] = [
                    $metric['external_campaign_id'],
                    $metric['external_campaign_name'],
                    'Rp ' . number_format($metric['biaya'], 0, ',', '.'),
                    $metric['impresi'],
                    $metric['klik'],
                    $prospekCount,
                    'Rp ' . number_format($cpl, 0, ',', '.'),
                    $campaign ? "ID: {$campaignId} ({$campaign->nama})" : '(Belum dipetakan)'
                ];

                if (!$isDryRun) {
                    AdCost::updateOrCreate(
                        [
                            'merek_id' => $brandId,
                            'platform' => 'google',
                            'external_campaign_id' => $metric['external_campaign_id'],
                            'tanggal' => $targetDate,
                        ],
                        [
                            'kampanye_id' => $campaignId,
                            'external_campaign_name' => $metric['external_campaign_name'],
                            'biaya' => $metric['biaya'],
                            'impresi' => $metric['impresi'],
                            'klik' => $metric['klik'],
                            'konversi' => $metric['konversi'],
                            'cpl' => $cpl,
                            'metadata' => [
                                'cost_micros' => $metric['cost_micros'],
                                'matched_at' => now()->toISOString(),
                            ]
                        ]
                    );
                }

                // Peringatan lonjakan CPL (AD-09)
                if ($cpl > 150000 && $prospekCount > 0) {
                    $this->warn("⚠️ PERINGATAN (AD-09): CPL untuk kampanye '{$metric['external_campaign_name']}' melonjak tinggi: Rp " . number_format($cpl, 0, ',', '.'));
                }
            }

            $this->table(
                ['ID Iklan', 'Nama Kampanye', 'Biaya', 'Impresi', 'Klik', 'Lead Baru', 'CPL', 'Kampanye Internal'],
                $tableRows
            );

            $this->info("✅ Sinkronisasi biaya iklan berhasil diselesaikan.");
            return Command::SUCCESS;
        } catch (\Throwable $e) {
            $this->error("❌ Gagal menarik biaya iklan: " . $e->getMessage());
            Log::error("Sync Google Ads Costs Failed: " . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
