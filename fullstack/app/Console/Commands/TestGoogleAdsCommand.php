<?php

namespace App\Console\Commands;

use App\Services\GoogleAdsService;
use Illuminate\Console\Command;

class TestGoogleAdsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'google-ads:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Tes koneksi ke Google Ads API dan tampilkan daftar akun yang dapat diakses';

    /**
     * Execute the console command.
     */
    public function handle(GoogleAdsService $service): int
    {
        $this->info('Memulai pengujian koneksi Google Ads API...');
        $this->line('Client ID: ' . config('google_ads.client_id'));
        $this->line('Login Customer ID: ' . (config('google_ads.login_customer_id') ?: '(tidak disetel)'));
        $this->line('Developer Token: ' . (config('google_ads.developer_token') ? 'Sudah disetel' : 'KOSONG!'));
        $this->line('Transport: ' . config('google_ads.transport'));
        $this->newLine();

        $this->comment('Menghubungi Google Ads API...');
        $result = $service->testConnection();

        if ($result['status'] === 'success') {
            $this->info('✅ ' . $result['message']);
            $this->newLine();
            $this->info('Daftar Akun (Accessible Customers):');

            if (empty($result['accessible_customers'])) {
                $this->warn('Tidak ada akun customer yang ditemukan pada token ini.');
            } else {
                foreach ($result['accessible_customers'] as $customer) {
                    $this->line(' - ' . $customer);
                }
            }

            return Command::SUCCESS;
        }

        $this->error('❌ Gagal terhubung ke Google Ads API:');
        $this->error($result['message']);

        return Command::FAILURE;
    }
}
