<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DuitkuService
{
    /** Kode pedagang Duitku. */
    protected string $merchantCode;

    /** Kunci rahasia API Duitku. */
    protected string $apiKey;

    /** Mode lingkungan sandbox atau produksi. */
    protected bool $isSandbox;

    /** URL callback notifikasi pembayaran. */
    protected string $callbackUrl;

    /** URL pengalihan kembali setelah pembayaran. */
    protected string $returnUrl;

    /** Inisialisasi konfigurasi payment gateway Duitku. */
    public function __construct()
    {
        $this->merchantCode = config('services.duitku.merchant_code', 'DS36573');
        $this->apiKey = config('services.duitku.api_key', '02b6b330f5f9e502c72151458f0ac96a');
        $this->isSandbox = (bool) config('services.duitku.sandbox', true);
        $this->callbackUrl = config('services.duitku.callback_url', url('/api/payment/duitku/callback'));
        $this->returnUrl = config('services.duitku.return_url', url('/pesanan/selesai'));
    }

    /** Mendapatkan URL endpoint hosted checkout Duitku (menampilkan seluruh opsi pembayaran). */
    protected function getCheckoutUrl(): string
    {
        return $this->isSandbox
            ? 'https://api-sandbox.duitku.com/api/merchant/createInvoice'
            : 'https://api-prod.duitku.com/api/merchant/createInvoice';
    }

    /** Mendapatkan URL endpoint direct inquiry Duitku v2. */
    protected function getInquiryUrl(): string
    {
        return $this->isSandbox
            ? 'https://sandbox.duitku.com/webapi/api/merchant/v2/inquiry'
            : 'https://passport.duitku.com/webapi/api/merchant/v2/inquiry';
    }

    /** Membuat invoice baru dan menghasilkan tautan pembayaran Duitku (OP-02). */
    public function createInvoice(Order $order, array $customer = []): array
    {
        $amount = (int) round((float) $order->total_harga);
        $merchantOrderId = $order->nomor_pesanan;

        $productName = $order->product ? $order->product->nama : 'Pesanan Layanan';
        if ($order->variant) {
            $productName .= ' - ' . $order->variant->nama;
        }

        $custName = $customer['nama'] ?? ($order->lead ? $order->lead->nama : 'Pelanggan');
        $custEmail = $customer['email'] ?? ($order->lead ? $order->lead->email : config('smartservice.company.email', 'kontak@razen.co.id'));
        $custPhone = $customer['telepon'] ?? ($order->lead ? $order->lead->telepon : config('smartservice.company.whatsapp_bot_number', '085183700720'));
        $requestedMethod = $customer['metode_pembayaran'] ?? null;

        $paymentUrl = null;
        $reference = null;
        $vaNumber = null;
        $qrString = null;

        // 1. Hosted Checkout Duitku: jika metode tidak dikunci spesifik, tampilkan SEMUA metode pembayaran
        if (empty($requestedMethod) || $requestedMethod === 'ALL') {
            try {
                $timestamp = (string) round(microtime(true) * 1000);
                $signature = hash('sha256', $this->merchantCode . $timestamp . $this->apiKey);

                $response = Http::withHeaders([
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                    'x-duitku-merchantcode' => $this->merchantCode,
                    'x-duitku-timestamp' => $timestamp,
                    'x-duitku-signature' => $signature,
                ])->timeout(15)->post($this->getCheckoutUrl(), [
                    'merchantCode' => $this->merchantCode,
                    'paymentAmount' => $amount,
                    'merchantOrderId' => $merchantOrderId,
                    'productDetails' => substr($productName, 0, 250),
                    'email' => $custEmail,
                    'phoneNumber' => $custPhone,
                    'customerVaName' => substr($custName, 0, 50),
                    'callbackUrl' => $this->callbackUrl,
                    'returnUrl' => $this->returnUrl,
                    'expiryPeriod' => 1440,
                ]);

                $result = $response->json();
                if ($response->successful() && isset($result['statusCode']) && $result['statusCode'] === '00') {
                    $paymentUrl = $result['paymentUrl'] ?? null;
                    $reference = $result['reference'] ?? null;
                }
            } catch (\Throwable $e) {
                Log::warning("Duitku hosted checkout gagal: " . $e->getMessage());
            }
        }

        // 2. Jika nominal <= 5jt, ambil juga string QRIS langsung agar bisa ditampilkan di WhatsApp
        if ($amount <= 5000000) {
            try {
                $qrOrderId = $merchantOrderId . '-QR';
                $qrSig = md5($this->merchantCode . $qrOrderId . $amount . $this->apiKey);
                $qrRes = Http::withHeaders(['Content-Type' => 'application/json'])
                    ->timeout(10)
                    ->post($this->getInquiryUrl(), [
                        'merchantCode' => $this->merchantCode,
                        'paymentAmount' => $amount,
                        'merchantOrderId' => $qrOrderId,
                        'productDetails' => substr($productName, 0, 250),
                        'email' => $custEmail,
                        'phoneNumber' => $custPhone,
                        'customerVaName' => substr($custName, 0, 50),
                        'paymentMethod' => 'SP',
                        'callbackUrl' => $this->callbackUrl,
                        'returnUrl' => $this->returnUrl,
                        'signature' => $qrSig,
                        'expiryPeriod' => 1440,
                    ]);

                $qrData = $qrRes->json();
                if ($qrRes->successful() && isset($qrData['statusCode']) && $qrData['statusCode'] === '00') {
                    $qrString = $qrData['qrString'] ?? null;
                    if (!$paymentUrl) {
                        $paymentUrl = $qrData['paymentUrl'] ?? null;
                        $reference = $qrData['reference'] ?? null;
                    }
                }
            } catch (\Throwable $e) {
                Log::warning("Generate QRIS Duitku gagal: " . $e->getMessage());
            }
        }

        // 3. Fallback direct inquiry jika satu metode spesifik dipilih (misal BCA VA) atau hosted checkout gagal
        if (!$paymentUrl) {
            $paymentMethod = $requestedMethod ?: ($amount > 5000000 ? 'BC' : 'SP');
            try {
                $sig = md5($this->merchantCode . $merchantOrderId . $amount . $this->apiKey);
                $res = Http::withHeaders(['Content-Type' => 'application/json'])
                    ->timeout(15)
                    ->post($this->getInquiryUrl(), [
                        'merchantCode' => $this->merchantCode,
                        'paymentAmount' => $amount,
                        'merchantOrderId' => $merchantOrderId,
                        'productDetails' => substr($productName, 0, 250),
                        'email' => $custEmail,
                        'phoneNumber' => $custPhone,
                        'customerVaName' => substr($custName, 0, 50),
                        'paymentMethod' => $paymentMethod,
                        'callbackUrl' => $this->callbackUrl,
                        'returnUrl' => $this->returnUrl,
                        'signature' => $sig,
                        'expiryPeriod' => 1440,
                    ]);

                $data = $res->json();
                if ($res->successful() && isset($data['statusCode']) && $data['statusCode'] === '00') {
                    $paymentUrl = $data['paymentUrl'] ?? null;
                    $reference = $data['reference'] ?? null;
                    $vaNumber = $data['vaNumber'] ?? null;
                    $qrString = $qrString ?: ($data['qrString'] ?? null);
                }
            } catch (\Throwable $e) {
                Log::error("Direct inquiry Duitku gagal: " . $e->getMessage());
            }
        }

        if ($paymentUrl) {
            $qrImageUrl = $qrString ? 'https://api.qrserver.com/v1/create-qr-code/?size=500x500&data=' . urlencode($qrString) : null;
            $payment = Payment::create([
                'pesanan_id' => $order->id,
                'nomor_transaksi' => Payment::generateTransactionNumber(),
                'penyedia' => 'duitku',
                'referensi_pembayaran' => $reference,
                'tautan_pembayaran' => $paymentUrl,
                'jumlah' => $amount,
                'status' => 'pending',
            ]);

            return [
                'success' => true,
                'payment_url' => $paymentUrl,
                'reference' => $reference,
                'va_number' => $vaNumber,
                'qr_string' => $qrString,
                'qr_image_url' => $qrImageUrl,
                'payment_method' => $requestedMethod ?: 'ALL',
                'payment' => $payment,
            ];
        }

        // Simulasi tautan pembayaran lokal aman jika API gateway luar tidak dapat dijangkau
        $fallbackUrl = url("/pesanan/{$order->nomor_pesanan}/bayar");
        $payment = Payment::create([
            'pesanan_id' => $order->id,
            'nomor_transaksi' => Payment::generateTransactionNumber(),
            'penyedia' => 'duitku',
            'referensi_pembayaran' => 'SIM-' . time(),
            'tautan_pembayaran' => $fallbackUrl,
            'jumlah' => $amount,
            'status' => 'pending',
        ]);

        return [
            'success' => true,
            'payment_url' => $fallbackUrl,
            'reference' => $payment->referensi_pembayaran,
            'payment' => $payment,
        ];
    }

    /** Memvalidasi keaslian signature notifikasi callback dari Duitku. */
    public function validateCallbackSignature(array $data): bool
    {
        $merchantCode = $data['merchantCode'] ?? '';
        $amount = $data['amount'] ?? '';
        $merchantOrderId = $data['merchantOrderId'] ?? '';
        $receivedSignature = $data['signature'] ?? '';

        $calculatedSignature = md5($merchantCode . $amount . $merchantOrderId . $this->apiKey);
        return hash_equals($calculatedSignature, $receivedSignature);
    }
}
