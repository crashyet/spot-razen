<?php

namespace Database\Seeders;

use App\Models\ResearchScoringWeight;
use App\Models\ResearchTemplate;
use App\Models\ResearchTemplateQuestion;
use App\Models\User;
use Illuminate\Database\Seeder;

class ResearchStage7Seeder extends Seeder
{
    /** Menjalankan seeder inisialisasi template dan bobot skor riset prospek. */
    public function run(): void
    {
        $superAdmin = User::where('role', 'super_admin')->first();
        $adminId = $superAdmin ? $superAdmin->id : 1;

        // 1. Konfigurasi Bobot Global Versi 1 (Tepat 100.00%)
        $weights = [
            [
                'factor_key' => 'need_alignment',
                'factor_label' => 'Kesesuaian Solusi & Kebutuhan',
                'weight_percentage' => 30.00,
                'description' => 'Tingkat kecocokan produk brand dengan kendala operasional prospek.',
            ],
            [
                'factor_key' => 'budget_fit',
                'factor_label' => 'Daya Beli & Estimasi Anggaran',
                'weight_percentage' => 20.00,
                'description' => 'Kesesuaian alokasi biaya pengadaan solusi prospek.',
            ],
            [
                'factor_key' => 'business_scale',
                'factor_label' => 'Skala Bisnis & Kompleksitas Usaha',
                'weight_percentage' => 20.00,
                'description' => 'Ukuran perusahaan, jumlah cabang, dan armada klien.',
            ],
            [
                'factor_key' => 'urgency',
                'factor_label' => 'Urgensi Implementasi',
                'weight_percentage' => 15.00,
                'description' => 'Kebutuhan solusi segera dalam kurun waktu 1-3 bulan ke depan.',
            ],
            [
                'factor_key' => 'decision_authority',
                'factor_label' => 'Otoritas Pengambil Keputusan',
                'weight_percentage' => 15.00,
                'description' => 'Akses langsung ke jajaran direksi atau pengambil kebijakan belanja.',
            ],
        ];

        foreach ($weights as $w) {
            ResearchScoringWeight::firstOrCreate(
                [
                    'tipe_cakupan' => 'global',
                    'id_cakupan' => 0,
                    'versi' => 1,
                    'kunci_faktor' => $w['factor_key'],
                ],
                [
                    'merek_id' => null,
                    'label_faktor' => $w['factor_label'],
                    'bobot' => $w['weight_percentage'],
                    'deskripsi' => $w['description'],
                    'apakah_aktif' => true,
                    'dibuat_oleh_id' => $adminId,
                ]
            );
        }

        // 2. Template Riset Global B2B Standar
        $template = ResearchTemplate::firstOrCreate(
            ['kode' => 'TPL-B2B-STD'],
            [
                'merek_id' => null,
                'tipe_cakupan' => 'global',
                'judul' => 'Template Standar Analisis Solusi B2B',
                'deskripsi' => 'Kuesioner komprehensif analisis kelayakan solusi produk untuk prospek korporat dan UMKM.',
                'nama_industri' => 'Multi-Industri',
                'versi' => 1,
                'apakah_aktif' => true,
                'dibuat_oleh_id' => $adminId,
            ]
        );

        // 3. Pertanyaan Template Standar
        $questions = [
            [
                'nama_seksi' => 'Profil dan Skala Bisnis',
                'teks_pertanyaan' => 'Berapa perkiraan jumlah karyawan tetap atau cabang operasional klien?',
                'tipe_bidang' => 'select',
                'opsi' => ['< 20 Karyawan / 1 Cabang', '20 - 100 Karyawan / 2-5 Cabang', '> 100 Karyawan / > 5 Cabang'],
                'kunci_faktor_skor' => 'business_scale',
                'kontribusi_bobot' => 20.00,
                'apakah_wajib' => true,
                'urutan' => 1,
            ],
            [
                'nama_seksi' => 'Identifikasi Kendala',
                'teks_pertanyaan' => 'Apa kendala operasional terbesar yang dihadapi prospek saat ini?',
                'tipe_bidang' => 'textarea',
                'opsi' => null,
                'kunci_faktor_skor' => 'need_alignment',
                'kontribusi_bobot' => 30.00,
                'apakah_wajib' => true,
                'urutan' => 2,
            ],
            [
                'nama_seksi' => 'Kesiapan Anggaran',
                'teks_pertanyaan' => 'Apakah prospek telah mengalokasikan anggaran khusus untuk solusi ini?',
                'tipe_bidang' => 'select',
                'opsi' => ['Belum Ada Alokasi', 'Dalam Pembahasan RKAP', 'Anggaran Sudah Disetujui'],
                'kunci_faktor_skor' => 'budget_fit',
                'kontribusi_bobot' => 20.00,
                'apakah_wajib' => true,
                'urutan' => 3,
            ],
            [
                'nama_seksi' => 'Jadwal Implementasi',
                'teks_pertanyaan' => 'Kapan target implementasi solusi diharapkan mulai berjalan?',
                'tipe_bidang' => 'select',
                'opsi' => ['Lebih dari 6 Bulan', '3 - 6 Bulan', 'Segera (< 3 Bulan)'],
                'kunci_faktor_skor' => 'urgency',
                'kontribusi_bobot' => 15.00,
                'apakah_wajib' => true,
                'urutan' => 4,
            ],
            [
                'nama_seksi' => 'Struktur Keputusan',
                'teks_pertanyaan' => 'Siapa pihak penentu keputusan akhir pengadaan di pihak prospek?',
                'tipe_bidang' => 'select',
                'opsi' => ['Staf Operasional', 'Manajer Departemen', 'Direksi / Pemilik Usaha'],
                'kunci_faktor_skor' => 'decision_authority',
                'kontribusi_bobot' => 15.00,
                'apakah_wajib' => true,
                'urutan' => 5,
            ],
        ];

        foreach ($questions as $q) {
            ResearchTemplateQuestion::firstOrCreate(
                [
                    'template_riset_id' => $template->id,
                    'urutan' => $q['urutan'],
                ],
                $q
            );
        }
    }
}
