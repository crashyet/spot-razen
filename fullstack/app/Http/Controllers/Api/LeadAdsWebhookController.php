<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Brand;
use App\Models\Campaign;
use App\Models\Lead;
use App\Models\LeadConsent;
use App\Models\LeadSource;
use App\Support\ContactNormalizer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Controller Webhook Penerimaan Prospek dari Iklan Berbayar (AD-04).
 * Mendukung Meta Instant Forms (Facebook/Instagram Lead Ads), Google Lead Forms, dan TikTok Lead Generation.
 */
class LeadAdsWebhookController extends Controller
{
    /**
     * Verifikasi Challenge Token Webhook Meta Graph API (GET /api/webhook/lead-ads/meta).
     */
    public function verifyMetaWebhook(Request $request): string|JsonResponse
    {
        $verifyToken = env('META_WEBHOOK_VERIFY_TOKEN', 'razen_lead_ads_secret_verify_token');
        $mode = $request->query('hub_mode') ?: $request->query('hub.mode');
        $token = $request->query('hub_verify_token') ?: $request->query('hub.verify_token');
        $challenge = $request->query('hub_challenge') ?: $request->query('hub.challenge');

        if ($mode === 'subscribe' && $token === $verifyToken) {
            return response($challenge, 200)->header('Content-Type', 'text/plain');
        }

        return response()->json(['error' => 'Invalid verification token'], 403);
    }

    /**
     * Menangani Event Notifikasi Prospek Baru Meta Instant Form (POST /api/webhook/lead-ads/meta).
     */
    public function handleMetaLead(Request $request): JsonResponse
    {
        $payload = $request->all();
        $entry = $payload['entry'][0] ?? null;

        if (!$entry) {
            return response()->json(['status' => 'ignored', 'reason' => 'Empty entry']);
        }

        $changes = $entry['changes'][0] ?? null;
        if (($changes['field'] ?? '') !== 'leadgen') {
            return response()->json(['status' => 'ignored', 'reason' => 'Non-leadgen event']);
        }

        $leadgenId = $changes['value']['leadgen_id'] ?? null;
        $formId = $changes['value']['form_id'] ?? null;
        $adId = $changes['value']['ad_id'] ?? null;

        $accessToken = env('META_WA_ACCESS_TOKEN', '');
        $leadData = [];

        // Ambil rincian field formulir dari Graph API jika token tersedia
        if ($leadgenId && $accessToken) {
            try {
                $graphRes = Http::withToken($accessToken)
                    ->get("https://graph.facebook.com/v21.0/{$leadgenId}");
                if ($graphRes->successful()) {
                    $fieldData = $graphRes->json('field_data') ?? [];
                    foreach ($fieldData as $f) {
                        $fName = strtolower($f['name']);
                        $val = $f['values'][0] ?? null;
                        if (str_contains($fName, 'name') || str_contains($fName, 'nama')) {
                            $leadData['nama'] = $val;
                        } elseif (str_contains($fName, 'phone') || str_contains($fName, 'telepon') || str_contains($fName, 'wa')) {
                            $leadData['telepon'] = $val;
                        } elseif (str_contains($fName, 'email')) {
                            $leadData['email'] = $val;
                        } elseif (str_contains($fName, 'city') || str_contains($fName, 'kota')) {
                            $leadData['kota'] = $val;
                        }
                    }
                }
            } catch (\Throwable $e) {
                Log::warning("Gagal fetch Meta leadgen #{$leadgenId}: " . $e->getMessage());
            }
        }

        $name = $leadData['nama'] ?? ('Meta Lead #' . ($leadgenId ?: uniqid()));
        $phone = $leadData['telepon'] ?? null;
        $email = $leadData['email'] ?? null;
        $city = $leadData['kota'] ?? null;

        $lead = $this->createOrUpdateLead([
            'nama' => $name,
            'telepon' => $phone,
            'email' => $email,
            'kota' => $city,
            'sumber' => 'iklan_meta',
            'fbclid' => $adId ? "ad_{$adId}" : null,
            'utm_source' => 'facebook',
            'utm_medium' => 'lead_ads',
            'utm_campaign' => $formId ? "form_{$formId}" : 'instant_form',
            'dasar_hukum' => 'persetujuan_eksplisit',
            'catatan' => "Prospek masuk otomatis dari Meta Lead Ads Form ID: {$formId}, Leadgen ID: {$leadgenId}",
        ]);

        return response()->json(['status' => 'success', 'lead_id' => $lead->id]);
    }

    /**
     * Menangani Event Notifikasi Prospek Baru Google Ads Lead Form (POST /api/webhook/lead-ads/google).
     */
    public function handleGoogleLead(Request $request): JsonResponse
    {
        $payload = $request->all();
        $expectedKey = env('GOOGLE_ADS_LEAD_FORM_KEY', 'razen_google_lead_ads_key');

        if (($payload['google_key'] ?? '') !== $expectedKey) {
            return response()->json(['error' => 'Unauthorized Google Key'], 401);
        }

        $name = null;
        $phone = null;
        $email = null;
        $city = null;

        foreach ($payload['user_column_data'] ?? [] as $col) {
            $id = strtoupper($col['column_id'] ?? '');
            $val = $col['string_value'] ?? null;
            if ($id === 'FULL_NAME' || str_contains($id, 'NAME')) {
                $name = $val;
            } elseif ($id === 'PHONE_NUMBER' || str_contains($id, 'PHONE')) {
                $phone = $val;
            } elseif ($id === 'EMAIL') {
                $email = $val;
            } elseif ($id === 'CITY') {
                $city = $val;
            }
        }

        $lead = $this->createOrUpdateLead([
            'nama' => $name ?: 'Google Ads Lead',
            'telepon' => $phone,
            'email' => $email,
            'kota' => $city,
            'sumber' => 'iklan_google',
            'gclid' => $payload['gclid'] ?? null,
            'utm_source' => 'google',
            'utm_medium' => 'lead_form',
            'utm_campaign' => $payload['campaign_id'] ?? 'google_lead_campaign',
            'dasar_hukum' => 'persetujuan_eksplisit',
            'catatan' => "Prospek masuk dari Google Lead Form (Form ID: " . ($payload['form_id'] ?? '-') . ")",
        ]);

        return response()->json(['status' => 'success', 'lead_id' => $lead->id]);
    }

    /**
     * Menangani Event Notifikasi Prospek TikTok Instant Form (POST /api/webhook/lead-ads/tiktok).
     */
    public function handleTikTokLead(Request $request): JsonResponse
    {
        $payload = $request->all();
        $name = $payload['name'] ?? 'TikTok Ads Lead';
        $phone = $payload['phone_number'] ?? ($payload['phone'] ?? null);
        $email = $payload['email'] ?? null;

        $lead = $this->createOrUpdateLead([
            'nama' => $name,
            'telepon' => $phone,
            'email' => $email,
            'sumber' => 'iklan_tiktok',
            'ttclid' => $payload['ttclid'] ?? null,
            'utm_source' => 'tiktok',
            'utm_medium' => 'lead_gen',
            'utm_campaign' => $payload['campaign_id'] ?? 'tiktok_campaign',
            'dasar_hukum' => 'persetujuan_eksplisit',
            'catatan' => "Prospek masuk dari TikTok Instant Form",
        ]);

        return response()->json(['status' => 'success', 'lead_id' => $lead->id]);
    }

    /**
     * Logika Pembentukan atau Pembaruan Lead dengan Pencatatan Consent & Sumber Lengkap (SG-07, AK-03).
     */
    protected function createOrUpdateLead(array $data): Lead
    {
        $brand = Brand::first();
        $normPhone = ContactNormalizer::normalizePhone($data['telepon'] ?? null);
        $normEmail = ContactNormalizer::normalizeEmail($data['email'] ?? null);

        $lead = null;
        if ($normPhone) {
            $lead = Lead::where('telepon_ternormalisasi', $normPhone)->first();
        }
        if (!$lead && $normEmail) {
            $lead = Lead::where('email', $normEmail)->first();
        }

        if (!$lead) {
            $lead = Lead::create([
                'merek_id' => $brand ? $brand->id : 1,
                'nama' => $data['nama'],
                'telepon' => $data['telepon'] ?? null,
                'telepon_ternormalisasi' => $normPhone,
                'email' => $normEmail,
                'kota' => $data['kota'] ?? null,
                'sumber' => $data['sumber'],
                'dasar_hukum' => $data['dasar_hukum'],
                'status' => 'new',
                'gclid' => $data['gclid'] ?? null,
                'fbclid' => $data['fbclid'] ?? null,
                'ttclid' => $data['ttclid'] ?? null,
                'utm_source' => $data['utm_source'] ?? null,
                'utm_medium' => $data['utm_medium'] ?? null,
                'utm_campaign' => $data['utm_campaign'] ?? null,
                'catatan' => $data['catatan'] ?? null,
                'is_whatsapp_valid' => $normPhone ? ContactNormalizer::validateIndonesianPhone($normPhone) : null,
            ]);

            // Catat Persetujuan Sah (Consent UU PDP - AK-03)
            LeadConsent::create([
                'merek_id' => $lead->merek_id,
                'prospek_id' => $lead->id,
                'jenis_persetujuan' => 'iklan_berbayar',
                'status' => 'diberikan',
                'saluran' => 'form_iklan',
                'tanggal_persetujuan' => now(),
                'catatan' => 'Persetujuan formulir instan iklan berbayar: ' . $data['sumber'],
            ]);

            // Catat Sumber
            LeadSource::create([
                'merek_id' => $lead->merek_id,
                'prospek_id' => $lead->id,
                'source_type' => $data['sumber'],
                'legal_basis' => $data['dasar_hukum'],
                'reference_name' => 'Lead Ads Form Webhook',
                'detail_sumber' => $data,
                'acquired_at' => now(),
            ]);

            AuditLog::record(
                action: 'lead_ad_form_ingest',
                auditable: $lead,
                description: "Prospek baru {$lead->nama} diterima via Webhook Iklan ({$data['sumber']})."
            );
        } else {
            // Update tracking jika lead sudah ada
            $lead->update(array_filter([
                'gclid' => $data['gclid'] ?? null,
                'fbclid' => $data['fbclid'] ?? null,
                'ttclid' => $data['ttclid'] ?? null,
                'catatan' => trim($lead->catatan . "\n[Update Iklan] " . ($data['catatan'] ?? '')),
            ]));
        }

        return $lead;
    }
}

