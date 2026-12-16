<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Lead;
use App\Models\Product;
use App\Models\ProspectInteraction;
use App\Models\User;
use App\Services\OutboundGateway;
use App\Services\PersetujuanPublikService;
use App\Support\ContactNormalizer;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class JadwalKonsultasiPublicController extends Controller
{
    /** Memproses pemesanan jadwal konsultasi, demo, survei, atau test drive (LP-11). */
    public function store(Request $request, Product $product, OutboundGateway $outboundGateway): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'telepon' => ['required', 'string', 'max:25', new \App\Rules\NomorWhatsappIndonesia()],
            'email' => ['nullable', 'email', 'max:100'],
            'tipe_layanan' => ['required', 'in:konsultasi,demo,survei,test_drive'],
            'tanggal_jadwal' => ['required', 'date', 'after_or_equal:today'],
            'waktu_jadwal' => ['required', 'string', 'max:10'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'persetujuan_pdp' => ['required', 'accepted'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'telepon.required' => 'Nomor WhatsApp wajib diisi.',
            'tanggal_jadwal.required' => 'Pilih tanggal jadwal yang diinginkan.',
            'tanggal_jadwal.after_or_equal' => 'Tanggal jadwal tidak boleh di masa lampau.',
            'waktu_jadwal.required' => 'Pilih slot jam pertemuan.',
            'persetujuan_pdp.required' => 'Persetujuan kebijakan privasi wajib dicentang.',
            'persetujuan_pdp.accepted' => 'Persetujuan kebijakan privasi wajib dicentang.',
        ]);

        $normalizedPhone = ContactNormalizer::normalizePhone($validated['telepon']);
        $normalizedEmail = !empty($validated['email']) ? ContactNormalizer::normalizeEmail($validated['email']) : null;
        $merekId = $product->merek_id;

        // Validasi bentrok slot (mencegah double booking pada slot yang sama)
        $slotDatetime = Carbon::parse($validated['tanggal_jadwal'] . ' ' . $validated['waktu_jadwal']);
        $isSlotBooked = ProspectInteraction::where('merek_id', $merekId)
            ->where('tipe_interaksi', 'konsultasi')
            ->where('status', 'terjadwal')
            ->where('waktu_interaksi', $slotDatetime)
            ->exists();

        if ($isSlotBooked) {
            return back()->withInput()->withErrors([
                'waktu_jadwal' => 'Slot waktu pada ' . $validated['tanggal_jadwal'] . ' pukul ' . $validated['waktu_jadwal'] . ' sudah terisi. Silakan pilih slot jam lain.',
            ]);
        }

        // Cari atau buat Lead
        $lead = Lead::where('merek_id', $merekId)
            ->where(function ($q) use ($normalizedPhone, $normalizedEmail) {
                if ($normalizedPhone) {
                    $q->where('telepon_ternormalisasi', $normalizedPhone);
                }
                if ($normalizedEmail) {
                    $q->orWhere('email', $normalizedEmail);
                }
            })->first();

        if (!$lead) {
            $lead = Lead::create([
                'merek_id' => $merekId,
                'produk_id' => $product->id,
                'nama' => $validated['nama'],
                'telepon' => $validated['telepon'],
                'telepon_ternormalisasi' => $normalizedPhone,
                'email' => $normalizedEmail,
                'status' => 'qualified',
                'status_persetujuan_whatsapp' => 'diberikan',
                'sumber' => 'landing_page_schedule',
            ]);
        }

        // AK-03: Catat bukti persetujuan PDP yang dicentang pemesan jadwal
        app(PersetujuanPublikService::class)->catat($lead, $request->fullUrl(), "booking jadwal {$product->nama}");

        // Tentukan staf penanggung jawab (round-robin / pertama tersedia)
        $stafCS = User::whereHas('brands', fn ($q) => $q->where('merek.id', $merekId))
            ->where('role', 'staf_cs_sales')
            ->where('is_active', true)
            ->first();

        if ($stafCS && empty($lead->ditugaskan_ke_id)) {
            $lead->update(['ditugaskan_ke_id' => $stafCS->id]);
        }

        $tiket = 'SCH-' . strtoupper(Str::random(8));

        // Buat interaksi jadwal pertemuan
        $labelLayanan = ucfirst(str_replace('_', ' ', $validated['tipe_layanan']));
        $interaction = ProspectInteraction::create([
            'merek_id' => $merekId,
            'prospek_id' => $lead->id,
            'user_id' => $stafCS?->id,
            'tipe_interaksi' => 'konsultasi',
            'kanal' => 'landing_page',
            'status' => 'terjadwal',
            'waktu_interaksi' => $slotDatetime,
            'ringkasan' => "Jadwal {$labelLayanan} produk {$product->nama} pada {$slotDatetime->format('d/m/Y H:i')}. Tiket: {$tiket}",
            'metadata' => [
                'nomor_tiket' => $tiket,
                'tipe_layanan' => $validated['tipe_layanan'],
                'catatan_pemesan' => $validated['catatan'] ?? null,
                'produk_nama' => $product->nama,
            ],
            'apakah_selesai' => false,
        ]);

        // Kirim konfirmasi via OutboundGateway
        $linkBatal = route('landing.jadwal.show', $tiket);
        $pesanKonfirmasi = "Halo Kak *{$lead->nama}*,\n\n" .
            "Jadwal *{$labelLayanan}* Anda untuk produk *{$product->nama}* berhasil dikonfirmasi!\n\n" .
            "📅 Waktu: *{$slotDatetime->format('l, d F Y - H:i')} WIB*\n" .
            "🎫 No. Tiket: *{$tiket}*\n" .
            "👤 Petugas: *" . ($stafCS?->name ?? 'Tim Spesialis') . "*\n\n" .
            "Untuk melihat rincian atau mengubah jadwal, silakan akses tautan berikut:\n{$linkBatal}\n\n" .
            "Terima kasih!";

        $outboundGateway->kirimPesan($lead, 'whatsapp', $pesanKonfirmasi, [
            'is_reply' => true,
            'is_template' => true,
            'sender_name' => 'Penjadwalan Layanan SPOT',
        ]);

        return redirect()->route('landing.jadwal.show', $tiket)
            ->with('success', 'Jadwal pertemuan Anda berhasil dikonfirmasi!');
    }

    /** Menampilkan rincian tiket jadwal temu publik (LP-11). */
    public function show(string $tiket): View
    {
        $interaction = ProspectInteraction::where('metadata->nomor_tiket', $tiket)
            ->with(['lead', 'user', 'brand'])
            ->firstOrFail();

        return view('landing.jadwal_tiket', compact('interaction', 'tiket'));
    }

    /** Membatalkan jadwal temu yang telah dipesan (LP-11). */
    public function cancel(string $tiket): RedirectResponse
    {
        $interaction = ProspectInteraction::where('metadata->nomor_tiket', $tiket)
            ->where('status', 'terjadwal')
            ->firstOrFail();

        $interaction->update([
            'status' => 'dibatalkan',
            'apakah_selesai' => true,
            'ringkasan' => $interaction->ringkasan . ' [DIBATALKAN OLEH PELANGGAN]',
        ]);

        return back()->with('success', 'Jadwal pertemuan berhasil dibatalkan.');
    }
}
