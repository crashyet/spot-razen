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
                    'scope_type' => 'global',
                    'scope_id' => 0,
                    'version' => 1,
                    'factor_key' => $w['factor_key'],
                ],
                [
                    'brand_id' => null,
                    'factor_label' => $w['factor_label'],
                    'weight_percentage' => $w['weight_percentage'],
                    'description' => $w['description'],
                    'is_active' => true,
                    'created_by' => $adminId,
                ]
            );
        }

        // 2. Template Riset Global B2B Standar
        $template = ResearchTemplate::firstOrCreate(
            ['code' => 'TPL-B2B-STD'],
            [
                'brand_id' => null,
                'scope_type' => 'global',
                'title' => 'Template Standar Analisis Solusi B2B',
                'description' => 'Kuesioner komprehensif analisis kelayakan solusi produk untuk prospek korporat dan UMKM.',
                'target_industry' => 'Multi-Industri',
                'version' => 1,
                'is_active' => true,
                'created_by' => $adminId,
            ]
        );

        // 3. Pertanyaan Template Standar
        $questions = [
            [
                'section_name' => 'Profil dan Skala Bisnis',
                'question_text' => 'Berapa perkiraan jumlah karyawan tetap atau cabang operasional klien?',
                'field_type' => 'select',
                'options' => ['< 20 Karyawan / 1 Cabang', '20 - 100 Karyawan / 2-5 Cabang', '> 100 Karyawan / > 5 Cabang'],
                'scoring_factor_key' => 'business_scale',
                'weight_contribution' => 20.00,
                'is_mandatory' => true,
                'order_index' => 1,
            ],
            [
                'section_name' => 'Identifikasi Kendala',
                'question_text' => 'Apa kendala operasional terbesar yang dihadapi prospek saat ini?',
                'field_type' => 'textarea',
                'options' => null,
                'scoring_factor_key' => 'need_alignment',
                'weight_contribution' => 30.00,
                'is_mandatory' => true,
                'order_index' => 2,
            ],
            [
                'section_name' => 'Kesiapan Anggaran',
                'question_text' => 'Apakah prospek telah mengalokasikan anggaran khusus untuk solusi ini?',
                'field_type' => 'select',
                'options' => ['Belum Ada Alokasi', 'Dalam Pembahasan RKAP', 'Anggaran Sudah Disetujui'],
                'scoring_factor_key' => 'budget_fit',
                'weight_contribution' => 20.00,
                'is_mandatory' => true,
                'order_index' => 3,
            ],
            [
                'section_name' => 'Jadwal Implementasi',
                'question_text' => 'Kapan target implementasi solusi diharapkan mulai berjalan?',
                'field_type' => 'select',
                'options' => ['Lebih dari 6 Bulan', '3 - 6 Bulan', 'Segera (< 3 Bulan)'],
                'scoring_factor_key' => 'urgency',
                'weight_contribution' => 15.00,
                'is_mandatory' => true,
                'order_index' => 4,
            ],
            [
                'section_name' => 'Struktur Keputusan',
                'question_text' => 'Siapa pihak penentu keputusan akhir pengadaan di pihak prospek?',
                'field_type' => 'select',
                'options' => ['Staf Operasional', 'Manajer Departemen', 'Direksi / Pemilik Usaha'],
                'scoring_factor_key' => 'decision_authority',
                'weight_contribution' => 15.00,
                'is_mandatory' => true,
                'order_index' => 5,
            ],
        ];

        foreach ($questions as $q) {
            ResearchTemplateQuestion::firstOrCreate(
                [
                    'template_id' => $template->id,
                    'order_index' => $q['order_index'],
                ],
                $q
            );
        }
    }
}
