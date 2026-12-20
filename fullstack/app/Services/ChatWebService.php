<?php

namespace App\Services;

use App\Models\Brand;
use App\Models\Lead;
use App\Models\LeadSource;
use App\Models\Product;
use App\Models\ProspectInteraction;
use App\Support\ContactNormalizer;
use Illuminate\Validation\ValidationException;

/** Alur chat web: catat prospek, simpan pesan ke inbox, minta balasan AI berbasis harga resmi. */
class ChatWebService
{
    public function __construct(
        private AIService $ai,
        private PersetujuanPublikService $persetujuan,
        private DistribusiProspekService $distribusi,
    ) {
    }

    /** Memproses pesan pengunjung dan mengembalikan balasan untuk widget. */
    public function proses(array $data): array
    {
        $product = ! empty($data['produk']) ? Product::where('slug', $data['produk'])->first() : null;
        $brand = $product?->brand ?? Brand::where('apakah_aktif', true)->orderBy('id')->first();
        if (! $brand) {
            throw ValidationException::withMessages(['pesan' => 'Layanan chat belum tersedia.']);
        }

        $lead = $this->pastikanLead($brand, $product, $data);
        $pesan = trim($data['pesan']);

        $masuk = ProspectInteraction::create([
            'merek_id' => $brand->id,
            'prospek_id' => $lead->id,
            'tipe_interaksi' => 'web_chat',
            'nama_kontak' => $lead->nama,
            'waktu_interaksi' => now(),
            'ringkasan' => "Pesan masuk (Chat Web): {$pesan}",
            'sentimen_prospek' => 'neutral',
            'apakah_selesai' => false,
        ]);

        $respons = $this->ai->queryChat([
            'session_id' => "web_{$lead->id}",
            'product_id' => $product ? (string) $product->id : 'prod_general',
            'brand_id' => (string) $brand->id,
            'lead_profile' => ['name' => $lead->nama, 'phone' => $lead->telepon_ternormalisasi],
            'latest_user_message' => $pesan,
            'custom_context' => $this->konteksKatalog($brand, $product),
            'active_languages' => $product?->bahasa_aktif ?? ['id'],
        ]);

        $ai = $respons['data'] ?? [];
        $balasan = trim((string) ($ai['reply_text'] ?? ''));
        $eskalasi = empty($respons['success']) || $balasan === ''
            || ! empty($ai['trigger_handover']) || ! empty($ai['should_handover']);

        if ($eskalasi) {
            return $this->teruskanKeCs($lead, $brand->id, $ai['handover_reason'] ?? 'Bot AI belum dapat menjawab');
        }

        ProspectInteraction::create([
            'merek_id' => $brand->id,
            'prospek_id' => $lead->id,
            'tipe_interaksi' => 'web_chat',
            'nama_kontak' => 'Razen AI Bot (Chat Web)',
            'waktu_interaksi' => now(),
            'ringkasan' => $balasan,
            'sentimen_prospek' => 'neutral',
            'apakah_selesai' => true,
        ]);
        $masuk->update(['apakah_selesai' => true]);

        return ['balasan' => $balasan, 'diteruskan' => false];
    }

    /** Mencari atau membuat prospek dari identitas pengunjung beserta bukti persetujuannya. */
    private function pastikanLead(Brand $brand, ?Product $product, array $data): Lead
    {
        $telepon = ContactNormalizer::normalizePhone($data['telepon']);
        $lead = Lead::where('merek_id', $brand->id)->where('telepon_ternormalisasi', $telepon)->first();

        if (! $lead) {
            $lead = Lead::create([
                'merek_id' => $brand->id,
                'produk_id' => $product?->id,
                'nama' => $data['nama'],
                'telepon' => $data['telepon'],
                'telepon_ternormalisasi' => $telepon,
                'status' => 'new',
            ]);

            LeadSource::create([
                'merek_id' => $brand->id,
                'lead_id' => $lead->id,
                'source_type' => 'website',
                'legal_basis' => 'opt_in',
                'reference_name' => 'Widget Chat Web' . ($product ? ": {$product->nama}" : ''),
                'acquired_at' => now(),
            ]);
        }

        if ($lead->whatsapp_consent_status !== 'granted') {
            $this->persetujuan->catat($lead, (string) ($data['halaman'] ?? url('/')), 'widget chat web');
        }

        return $lead;
    }

    /** Mengalihkan percakapan ke staf CS saat bot tidak dapat menjawab (CB-04). */
    private function teruskanKeCs(Lead $lead, int $merekId, string $alasan): array
    {
        $staf = $this->distribusi->distribusikanOtomatis($lead);

        ProspectInteraction::create([
            'merek_id' => $merekId,
            'prospek_id' => $lead->id,
            'tipe_interaksi' => 'web_chat',
            'nama_kontak' => 'Razen AI Bot (Eskalasi)',
            'waktu_interaksi' => now(),
            'ringkasan' => "Eskalasi ke Staf CS: {$alasan}. " . ($staf ? "Ditugaskan ke: {$staf->name}" : 'Menunggu penugasan CS'),
            'sentimen_prospek' => 'neutral',
            'apakah_selesai' => false,
        ]);

        return [
            'balasan' => 'Terima kasih, pesan Anda sudah kami teruskan ke konsultan kami. Balasan akan dikirim melalui WhatsApp ke nomor yang Anda isi.',
            'diteruskan' => true,
        ];
    }

    /** Ringkasan katalog, harga resmi, dan kolom kualifikasi chatbot dari basis data (MP-01, CB-01). */
    private function konteksKatalog(Brand $brand, ?Product $product): string
    {
        $katalog = Product::where('merek_id', $brand->id)->where('status', 'active')
            ->with([
                'variants' => fn ($q) => $q->where('status', 'available'),
                'productType.fields',
            ])
            ->get()
            ->map(function (Product $p) {
                $varian = $p->variants->map(fn ($v) => "    * {$v->nama}: " . ((float) $v->harga > 0
                    ? 'Rp ' . number_format((float) $v->harga, 0, ',', '.') : 'Sesuai Penawaran'))->implode("\n");

                $chatbotFields = ($p->productType?->fields ?? collect())
                    ->filter(function ($field) {
                        $purposes = (array) ($field->tujuan_penggunaan ?? $field->usage_purposes ?? []);
                        return in_array('kualifikasi_chatbot', $purposes, true) || in_array('kualifikasi_lead', $purposes, true);
                    })
                    ->map(fn ($f) => $f->nama ?? $f->name)
                    ->filter()
                    ->values()
                    ->implode(', ');

                $entry = "• Layanan: {$p->nama}\n  Paket & Harga:\n{$varian}";
                if ($chatbotFields !== '') {
                    $entry .= "\n  Data Kualifikasi Chatbot yang Perlu Ditanyakan: {$chatbotFields}";
                }
                return $entry;
            })->implode("\n\n");

        return "Identitas Perusahaan: {$brand->nama}\n\n"
            . ($product ? "Produk yang sedang dilihat: {$product->nama}\n\n" : '')
            . "KATALOG & HARGA RESMI (jangan menyebut harga di luar daftar ini):\n{$katalog}";
    }
}
