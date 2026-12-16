<?php

namespace App\Services;

use App\Models\Brand;
use App\Models\Lead;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Support\ContactNormalizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutPesananService
{
    /** Memvalidasi input checkout dan memproses pesanan secara atomik dan aman (R02, R03, R05). */
    public function validateAndProcessCheckout(Request $request, Product $product): array
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'telepon' => ['required', 'string', 'max:25', new \App\Rules\NomorWhatsappIndonesia()],
            'email' => ['required', 'email', 'max:100'],
            'persetujuan_pdp' => ['required', 'accepted'],
            'varian_produk_id' => ['nullable', 'integer'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'metode_pembayaran' => ['nullable', 'string', 'max:10'],
            'idempotency_key' => ['nullable', 'string', 'max:100'],
        ], [
            'persetujuan_pdp.required' => 'Persetujuan kebijakan privasi wajib dicentang.',
            'persetujuan_pdp.accepted' => 'Persetujuan kebijakan privasi wajib dicentang.',
        ]);

        // R02: Validasi status produk dan merek pemilik
        if (!$product->isActive()) {
            throw ValidationException::withMessages(['produk' => 'Layanan ini sedang tidak aktif dan tidak menerima pesanan.']);
        }

        $brand = $product->brand ?: Brand::find($product->merek_id);
        if (!$brand || !$brand->apakah_aktif) {
            throw ValidationException::withMessages(['produk' => 'Unit bisnis pemilik layanan ini sedang tidak aktif.']);
        }

        // R02: Validasi varian produk, kepemilikan, ketersediaan, dan kuota
        $variant = null;
        if (!empty($validated['varian_produk_id'])) {
            $variant = ProductVariant::where('produk_id', $product->id)->find($validated['varian_produk_id']);
            if (!$variant) {
                throw ValidationException::withMessages(['varian_produk_id' => 'Varian yang dipilih tidak sesuai dengan produk ini.']);
            }
        } elseif ($product->variants()->exists()) {
            $variant = $product->variants()
                ->where('status', 'available')
                ->where(function ($q) { $q->whereNull('kuota')->orWhere('kuota', '>', 0); })
                ->orderBy('harga', 'asc')
                ->first();

            if (!$variant) {
                throw ValidationException::withMessages(['varian_produk_id' => 'Seluruh varian untuk produk ini saat ini tidak tersedia.']);
            }
        }

        if ($variant && !$variant->isAvailable()) {
            throw ValidationException::withMessages(['varian_produk_id' => 'Varian paket layanan yang dipilih sudah habis atau tidak aktif.']);
        }

        // R02: Validasi harga resmi server (dilarang fallback fiktif atau otomatis gratis)
        $harga = $variant ? (float) $variant->harga : (float) ($product->base_price ?? 0);
        if ($harga <= 0) {
            throw ValidationException::withMessages(['harga' => 'Layanan ini memerlukan penawaran khusus dan belum dapat dipesan langsung.']);
        }

        $normalizedPhone = ContactNormalizer::normalizePhone($validated['telepon']);
        $normalizedEmail = ContactNormalizer::normalizeEmail($validated['email']);
        $brandId = (int) $product->merek_id;

        // R06: Idempotency guard - cegah order ganda dan binding identitas pemesan
        $idempotencyKey = $request->input('idempotency_key') ?: $request->header('X-Idempotency-Key');
        $payloadHash = hash('sha256', json_encode([
            'merek_id' => $brandId,
            'produk_id' => (int) $product->id,
            'varian_produk_id' => $variant ? (int) $variant->id : null,
            'nama' => $validated['nama'],
            'email' => $normalizedEmail,
            'telepon' => $normalizedPhone,
            'total_harga' => $harga,
        ]));

        if (!empty($idempotencyKey)) {
            $existingOrder = Order::where('kunci_idempotensi', $idempotencyKey)
                ->orWhere(function ($q) use ($idempotencyKey) {
                    $q->where('metadata->idempotency_key', $idempotencyKey);
                })
                ->first();

            if ($existingOrder) {
                if ((int) $existingOrder->merek_id !== $brandId) {
                    throw ValidationException::withMessages(['idempotency_key' => 'Kunci transaksi sudah digunakan pada unit bisnis lain.']);
                }

                $snapshot = (array) ($existingOrder->metadata['pemesan_snapshot'] ?? []);
                $existingPhone = $snapshot['telepon_ternormalisasi'] ?? $existingOrder->lead?->telepon_ternormalisasi;
                $existingEmail = $snapshot['email'] ?? $existingOrder->lead?->email;

                if (($existingPhone && $existingPhone !== $normalizedPhone) || ($existingEmail && $existingEmail !== $normalizedEmail)) {
                    throw ValidationException::withMessages(['idempotency_key' => 'Kunci transaksi sudah digunakan oleh pemesan lain.']);
                }

                $existingHash = $existingOrder->metadata['payload_hash'] ?? null;
                if (($existingHash && !hash_equals($existingHash, $payloadHash)) ||
                    (int) $existingOrder->produk_id !== (int) $product->id ||
                    (int) ($existingOrder->varian_produk_id ?? 0) !== (int) ($variant ? $variant->id : 0)) {
                    throw ValidationException::withMessages(['idempotency_key' => 'Parameter transaksi berbeda dengan rekaman idempotensi sebelumnya.']);
                }

                $meta = (array) ($existingOrder->metadata ?? []);
                $token = $meta['token_akses'] ?? null;
                if (!$token || $existingOrder->isTokenExpired()) {
                    $token = bin2hex(random_bytes(32));
                    $meta['token_akses'] = $token;
                    $meta['token_kedaluwarsa'] = now()->addDays(30)->toIso8601String();
                    $existingOrder->metadata = $meta;
                    $existingOrder->save();
                }

                return [
                    'order' => $existingOrder,
                    'token' => $token,
                    'validated' => $validated,
                    'lead' => $existingOrder->lead,
                ];
            }
        }

        try {
            return DB::transaction(function () use ($product, $variant, $validated, $normalizedPhone, $normalizedEmail, $brandId, $harga, $idempotencyKey, $payloadHash) {
                // R02: Kurangi kuota dengan row locking jika kuota terbatas
                if ($variant && $variant->kuota !== null) {
                    /** @var ProductVariant $lockedVariant */
                    $lockedVariant = ProductVariant::where('id', $variant->id)->lockForUpdate()->firstOrFail();
                    if ($lockedVariant->kuota <= 0 || !$lockedVariant->isAvailable()) {
                        throw ValidationException::withMessages([
                            'varian_produk_id' => 'Kuota varian produk telah habis saat pemrosesan pesanan.',
                        ]);
                    }
                    $lockedVariant->decrement('kuota');
                }

                // R03: Isolasi lead per brand dan lindungi identitas lama tanpa penimpaan anonim
                $lead = Lead::where('merek_id', $brandId)
                    ->where('telepon_ternormalisasi', $normalizedPhone)
                    ->first();

                if (!$lead) {
                    $lead = Lead::create([
                        'merek_id' => $brandId,
                        'nama' => $validated['nama'],
                        'email' => $normalizedEmail,
                        'telepon' => $validated['telepon'],
                        'telepon_ternormalisasi' => $normalizedPhone,
                        'produk_id' => $product->id,
                        'status' => 'new',
                        'whatsapp_consent_status' => 'unverified',
                        'email_consent_status' => 'unverified',
                    ]);

                    \App\Models\LeadSource::create([
                        'merek_id' => $brandId,
                        'lead_id' => $lead->id,
                        'source_type' => 'website',
                        'legal_basis' => 'opt_in',
                        'reference_name' => "Checkout Katalog: {$product->nama}",
                        'notes' => 'Diakuisisi melalui checkout pesanan mandiri',
                        'acquired_at' => now(),
                    ]);
                }

                // R05: Hasilkan token akses berentropi tinggi (256-bit) dan simpan snapshot pemesan
                $accessToken = bin2hex(random_bytes(32));

                $order = Order::create([
                    'nomor_pesanan' => Order::generateOrderNumber(),
                    'kunci_idempotensi' => $idempotencyKey ?: null,
                    'merek_id' => $brandId,
                    'prospek_id' => $lead->id,
                    'produk_id' => $product->id,
                    'varian_produk_id' => $variant ? $variant->id : null,
                    'sumber' => 'landing_page',
                    'jumlah' => 1,
                    'total_harga' => $harga,
                    'status' => 'menunggu_pembayaran',
                    'catatan' => $validated['catatan'] ?? null,
                    'metadata' => [
                        'idempotency_key' => $idempotencyKey,
                        'payload_hash' => $payloadHash,
                        'token_akses' => $accessToken,
                        'token_kedaluwarsa' => now()->addDays(30)->toIso8601String(),
                        'pemesan_snapshot' => [
                            'nama' => $validated['nama'],
                            'email' => $normalizedEmail,
                            'telepon' => $validated['telepon'],
                            'telepon_ternormalisasi' => $normalizedPhone,
                        ],
                    ],
                ]);

                // AK-03: Catat bukti persetujuan PDP yang dicentang pemesan
                app(PersetujuanPublikService::class)->catat($lead, request()->fullUrl(), "checkout produk {$product->nama}");

                return [
                    'order' => $order,
                    'token' => $accessToken,
                    'validated' => $validated,
                    'lead' => $lead,
                ];
            });
        } catch (\Illuminate\Database\QueryException $e) {
            // R06: Concurrency safety saat parallel request menabrak unique constraint kunci_idempotensi
            if (!empty($idempotencyKey) && (str_contains($e->getMessage(), 'UNIQUE') || str_contains($e->getMessage(), 'Duplicate') || $e->getCode() === '23000')) {
                $existingOrder = Order::where('kunci_idempotensi', $idempotencyKey)->first();
                if ($existingOrder) {
                    $snapshot = (array) ($existingOrder->metadata['pemesan_snapshot'] ?? []);
                    $cPhone = $snapshot['telepon_ternormalisasi'] ?? $existingOrder->lead?->telepon_ternormalisasi;
                    $cEmail = $snapshot['email'] ?? $existingOrder->lead?->email;
                    if (($cPhone && $cPhone !== $normalizedPhone) || ($cEmail && $cEmail !== $normalizedEmail)) {
                        throw ValidationException::withMessages(['idempotency_key' => 'Kunci transaksi sudah digunakan oleh pemesan lain.']);
                    }
                    $meta = (array) ($existingOrder->metadata ?? []);
                    $token = $meta['token_akses'] ?? bin2hex(random_bytes(32));
                    return ['order' => $existingOrder, 'token' => $token, 'validated' => $validated, 'lead' => $existingOrder->lead];
                }
            }
            throw $e;
        }
    }

    /** Memverifikasi hak akses pengunjung terhadap rincian pesanan (R05). */
    public function canAccessOrder(Request $request, Order $order): bool
    {
        if (auth()->check()) {
            $user = auth()->user();
            if ($user->isActive() && ($user->isSuperAdmin() || ($user->hasValidInternalRole() && $user->canAccessBrand($order->merek_id)))) {
                return true;
            }
        }

        $sessionToken = $request->session()->get("order_access_{$order->nomor_pesanan}");
        if ($sessionToken && $order->hasValidAccessToken($sessionToken)) {
            return true;
        }

        $providedToken = $request->query('token') ?: $request->header('X-Order-Token');
        return $providedToken ? $order->hasValidAccessToken($providedToken) : false;
    }
}

