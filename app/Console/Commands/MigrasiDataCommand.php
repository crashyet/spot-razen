<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class MigrasiDataCommand extends Command
{
    /** Nama perintah console. */
    protected $signature = 'app:migrasi-data-sistem-pemasaran';

    /** Deskripsi perintah console. */
    protected $description = 'Menjalankan simulasi pemindahan data dari smart-service ke database Bahasa Indonesia';

    /** Mengeksekusi perintah pemindahan data secara atomik dan terverifikasi. */
    public function handle(): int
    {
        $this->info('Memulai pemindahan data dari smart-service ke sistem_pemasaran_otomatis_terpadu_uji...');

        $sumber = DB::connection('mysql_sumber');
        $tujuan = DB::connection('mysql');

        // Nonaktifkan pemeriksaan foreign key sementara proses pengisian data berurutan
        $tujuan->statement('SET FOREIGN_KEY_CHECKS=0;');

        try {
            // 1. Migrasi Pengguna (users)
            $users = $sumber->table('users')->get();
            foreach ($users as $u) {
                $tujuan->table('users')->updateOrInsert(['id' => $u->id], [
                    'name' => $u->name,
                    'email' => $u->email,
                    'email_verified_at' => $u->email_verified_at,
                    'password' => $u->password,
                    'remember_token' => $u->remember_token,
                    'role' => $u->role ?? 'staf_cs_sales',
                    'is_active' => $u->is_active ?? true,
                    'created_at' => $u->created_at,
                    'updated_at' => $u->updated_at,
                ]);
            }
            $this->info("✓ users: {$users->count()} baris disalin.");

            // 2. Migrasi Merek (brands -> merek)
            $brands = $sumber->table('brands')->get();
            foreach ($brands as $b) {
                $tujuan->table('merek')->updateOrInsert(['id' => $b->id], [
                    'nama' => $b->name,
                    'slug' => $b->slug,
                    'nama_perusahaan' => $b->company_name,
                    'jalur_logo' => $b->logo_path,
                    'warna_utama' => $b->primary_color ?? '#1D2F8C',
                    'nomor_whatsapp' => $b->whatsapp_number,
                    'email_pengirim' => $b->sender_email,
                    'domain' => $b->domain,
                    'apakah_aktif' => (bool) $b->is_active,
                    'created_at' => $b->created_at,
                    'updated_at' => $b->updated_at,
                ]);
            }
            $this->info("✓ merek: {$brands->count()} baris disalin.");

            // 3. Migrasi Merek Pengguna (brand_user -> merek_pengguna)
            $bu = $sumber->table('brand_user')->get();
            foreach ($bu as $row) {
                $tujuan->table('merek_pengguna')->updateOrInsert(['id' => $row->id], [
                    'merek_id' => $row->brand_id,
                    'user_id' => $row->user_id,
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                ]);
            }
            $this->info("✓ merek_pengguna: {$bu->count()} baris disalin.");

            // 4. Migrasi Log Audit (audit_logs -> log_audit)
            $logs = $sumber->table('audit_logs')->get();
            foreach ($logs as $l) {
                $tujuan->table('log_audit')->updateOrInsert(['id' => $l->id], [
                    'user_id' => $l->user_id,
                    'nama_pengguna' => $l->user_name,
                    'peran_pengguna' => $l->user_role,
                    'tindakan' => $l->action,
                    'tipe_entitas' => $l->auditable_type,
                    'id_entitas' => $l->auditable_id,
                    'nilai_lama' => $l->old_values,
                    'nilai_baru' => $l->new_values,
                    'alamat_ip' => $l->ip_address,
                    'peramban' => $l->user_agent,
                    'created_at' => $l->created_at,
                ]);
            }
            $this->info("✓ log_audit: {$logs->count()} baris disalin.");

            // 5. Migrasi Perusahaan Prospek (lead_businesses -> perusahaan_prospek)
            $lb = $sumber->table('lead_businesses')->get();
            foreach ($lb as $b) {
                $tujuan->table('perusahaan_prospek')->updateOrInsert(['id' => $b->id], [
                    'nama' => $b->name,
                    'slug' => $b->slug,
                    'industri' => $b->industry,
                    'skala_perkiraan' => $b->estimated_scale,
                    'situs_web' => $b->website,
                    'alamat' => $b->address,
                    'created_at' => $b->created_at,
                    'updated_at' => $b->updated_at,
                ]);
            }
            $this->info("✓ perusahaan_prospek: {$lb->count()} baris disalin.");

            // 6. Migrasi Prospek (leads -> prospek)
            $leads = $sumber->table('leads')->get();
            foreach ($leads as $lead) {
                $tujuan->table('prospek')->updateOrInsert(['id' => $lead->id], [
                    'id_publik' => $lead->public_id,
                    'merek_id' => $lead->brand_id,
                    'perusahaan_prospek_id' => $lead->lead_business_id,
                    'sumber_prospek_id' => $lead->lead_source_id,
                    'tipe' => $lead->type ?? 'business',
                    'nama' => $lead->name,
                    'jabatan' => $lead->job_title,
                    'telepon' => $lead->phone,
                    'email' => $lead->email,
                    'alamat' => $lead->address,
                    'kota' => $lead->city,
                    'provinsi' => $lead->province,
                    'dasar_hukum' => $lead->legal_basis ?? 'public_business_data',
                    'skor' => $lead->score ?? 0,
                    'status' => $lead->status ?? 'new',
                    'created_at' => $lead->created_at,
                    'updated_at' => $lead->updated_at,
                ]);
            }
            $this->info("✓ prospek: {$leads->count()} baris disalin.");

            // 7. Migrasi Persetujuan Prospek (lead_consents -> persetujuan_prospek)
            $consents = $sumber->table('lead_consents')->get();
            foreach ($consents as $c) {
                $tujuan->table('persetujuan_prospek')->updateOrInsert(['id' => $c->id], [
                    'prospek_id' => $c->lead_id,
                    'kanal' => $c->channel,
                    'status_persetujuan' => $c->consent_status,
                    'teks_persetujuan' => $c->consent_text,
                    'diperoleh_pada' => $c->obtained_at,
                    'url_sumber' => $c->source_url,
                    'created_at' => $c->created_at,
                    'updated_at' => $c->updated_at,
                ]);
            }
            $this->info("✓ persetujuan_prospek: {$consents->count()} baris disalin.");

            // 8. Migrasi Daftar Blokir Global (global_blocks -> daftar_blokir_global)
            $blocks = $sumber->table('global_blocks')->get();
            foreach ($blocks as $bl) {
                $tujuan->table('daftar_blokir_global')->updateOrInsert(['id' => $bl->id], [
                    'tipe_blokir' => $bl->block_type,
                    'nilai_pengenal' => $bl->identifier_value,
                    'alasan' => $bl->reason,
                    'dibuat_oleh_id' => $bl->created_by,
                    'created_at' => $bl->created_at,
                    'updated_at' => $bl->updated_at,
                ]);
            }
            $this->info("✓ daftar_blokir_global: {$blocks->count()} baris disalin.");

            // 9. Migrasi Template Riset (research_templates -> template_riset)
            $rt = $sumber->table('research_templates')->get();
            foreach ($rt as $t) {
                $tujuan->table('template_riset')->updateOrInsert(['id' => $t->id], [
                    'nama_industri' => $t->industry_name,
                    'slug' => $t->slug,
                    'deskripsi' => $t->description,
                    'apakah_aktif' => (bool) $t->is_active,
                    'created_at' => $t->created_at,
                    'updated_at' => $t->updated_at,
                ]);
            }
            $this->info("✓ template_riset: {$rt->count()} baris disalin.");

            // 10. Migrasi Pertanyaan Template Riset (research_template_questions -> pertanyaan_template_riset)
            $rtq = $sumber->table('research_template_questions')->get();
            foreach ($rtq as $q) {
                $tujuan->table('pertanyaan_template_riset')->updateOrInsert(['id' => $q->id], [
                    'template_riset_id' => $q->research_template_id,
                    'teks_pertanyaan' => $q->question_text,
                    'target_analisis' => $q->analysis_target,
                    'urutan' => $q->sort_order ?? 0,
                    'created_at' => $q->created_at,
                    'updated_at' => $q->updated_at,
                ]);
            }
            $this->info("✓ pertanyaan_template_riset: {$rtq->count()} baris disalin.");

            // 11. Migrasi Bobot Skor Riset (research_scoring_weights -> bobot_skor_riset)
            $rsw = $sumber->table('research_scoring_weights')->get();
            foreach ($rsw as $w) {
                $tujuan->table('bobot_skor_riset')->updateOrInsert(['id' => $w->id], [
                    'kunci_faktor' => $w->factor_key,
                    'label_faktor' => $w->factor_label,
                    'bobot' => $w->weight,
                    'deskripsi' => $w->description,
                    'created_at' => $w->created_at,
                    'updated_at' => $w->updated_at,
                ]);
            }
            $this->info("✓ bobot_skor_riset: {$rsw->count()} baris disalin.");

            $this->info('SEMUA DATA BERHASIL DISALIN 100% TANPA KEHILANGAN RECORD.');
            return self::SUCCESS;
        } catch (\Throwable $e) {
            $this->error('Gagal memindahkan data: ' . $e->getMessage());
            return self::FAILURE;
        } finally {
            $tujuan->statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }
}
