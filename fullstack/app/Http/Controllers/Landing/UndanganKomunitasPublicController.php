<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Models\CommunityInvite;
use App\Models\Lead;
use App\Models\LeadConsent;
use App\Models\LeadSource;
use App\Services\OutboundGateway;
use App\Support\ContactNormalizer;
use App\Support\DuplicateDetector;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Controller Jalur Pendaftaran Mandiri / Undangan Komunitas & QR Code (LD-05).
 * Memfasilitasi pendaftaran opt-in resmi menggantikan scraping media sosial/grup.
 */
class UndanganKomunitasPublicController extends Controller
{
    protected OutboundGateway $outboundGateway;

    public function __construct(OutboundGateway $outboundGateway)
    {
        $this->outboundGateway = $outboundGateway;
    }

    /** Menampilkan formulir pendaftaran opt-in bertema komunitas dan produk. */
    public function show(string $code): View
    {
        $invite = CommunityInvite::with(['brand', 'product'])
            ->where('kode_unik', $code)
            ->where('apakah_aktif', true)
            ->firstOrFail();

        return view('landing.undangan_komunitas', compact('invite'));
    }

    /** Memproses pendaftaran opt-in mandiri calon customer. */
    public function store(Request $request, string $code)
    {
        $invite = CommunityInvite::where('kode_unik', $code)
            ->where('apakah_aktif', true)
            ->firstOrFail();

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'telepon' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'persetujuan_pdp' => ['required', 'accepted'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'telepon.required' => 'Nomor WhatsApp wajib diisi.',
            'persetujuan_pdp.accepted' => 'Anda wajib menyetujui syarat pelindungan data pribadi (UU PDP) untuk melanjutkan.',
        ]);

        $normPhone = ContactNormalizer::normalizePhone($validated['telepon']);

        $lead = null;

        DB::transaction(function () use ($validated, $invite, $code, $normPhone, $request, &$lead) {
            // 1. Cari atau buat entitas Lead
            $lead = Lead::where('merek_id', $invite->merek_id)
                ->where(function ($q) use ($normPhone, $validated) {
                    if ($normPhone) {
                        $q->where('telepon_ternormalisasi', $normPhone);
                    }
                    if (!empty($validated['email'])) {
                        $q->orWhere('email', $validated['email']);
                    }
                })->first();

            if ($lead) {
                $lead->update([
                    'nama' => $validated['nama'],
                    'telepon' => $validated['telepon'],
                    'email' => $validated['email'] ?? $lead->email,
                    'catatan' => $validated['catatan'] ?? $lead->catatan,
                    'status_persetujuan_whatsapp' => 'granted',
                    'status_persetujuan_email' => 'granted',
                    'dasar_hukum' => 'opt_in',
                    'produk_id' => $invite->produk_id ?: $lead->produk_id,
                ]);
            } else {
                $lead = Lead::create([
                    'merek_id' => $invite->merek_id,
                    'produk_id' => $invite->produk_id,
                    'nama' => $validated['nama'],
                    'phone' => $validated['telepon'],
                    'email' => $validated['email'] ?? null,
                    'notes' => $validated['catatan'] ?? null,
                    'sumber' => 'community_invite',
                    'dasar_hukum' => 'opt_in',
                    'status_persetujuan_whatsapp' => 'granted',
                    'status_persetujuan_email' => 'granted',
                    'status' => 'new',
                ]);
            }

            // 2. Catat Bukti Izin Eksplisit (UU PDP) pada LeadConsent
            LeadConsent::create([
                'merek_id' => $invite->merek_id,
                'prospek_id' => $lead->id,
                'kanal' => 'whatsapp',
                'status_persetujuan' => 'granted',
                'teks_persetujuan' => "Pendaftar memberikan izin opt-in untuk dihubungi via WhatsApp melalui tautan undangan komunitas [{$invite->nama_komunitas}] (Kode: {$code}).",
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'diberikan_pada' => now(),
            ]);

            // 3. Catat Sumber Perolehan Lead (LD-07)
            LeadSource::create([
                'merek_id' => $invite->merek_id,
                'prospek_id' => $lead->id,
                'source_type' => 'community_invite',
                'legal_basis' => 'opt_in',
                'reference_name' => "Undangan Komunitas: {$invite->nama_komunitas} ({$code})",
                'detail_sumber' => [
                    'community_code' => $code,
                    'community_name' => $invite->nama_komunitas,
                    'registered_at' => now()->toIso8601String(),
                ],
                'acquired_at' => now(),
            ]);

            // 4. Deteksi Duplikat
            DuplicateDetector::detectForLead($lead);

            // 5. Tingkatkan Statistik Pendaftar
            $invite->increment('total_pendaftar');
        });

        // 6. Kirim Balasan Terima Kasih Otomatis via OutboundGateway (LD-05)
        $welcomeMsg = $invite->pesan_sambutan ?: "Halo {$validated['nama']}, terima kasih telah mendaftar melalui komunitas {$invite->nama_komunitas}. Tim konsultan kami akan segera menghubungi Anda dengan informasi penawaran terbaik.";

        try {
            $this->outboundGateway->kirimPesan($lead, 'whatsapp', $welcomeMsg, ['is_reply' => true]);
        } catch (\Throwable $e) {
            // Silently ignore if WA service offline in dev
        }

        return view('landing.undangan_sukses', [
            'invite' => $invite,
            'lead' => $lead,
        ]);
    }
}

