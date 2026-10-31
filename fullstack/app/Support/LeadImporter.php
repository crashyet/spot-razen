<?php

namespace App\Support;

use App\Models\AuditLog;
use App\Models\GlobalBlock;
use App\Models\Lead;
use App\Models\LeadBusiness;
use App\Models\LeadImportBatch;
use App\Models\LeadSource;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LeadImporter
{
    /** Metadata definisi atribut profil prospek yang dapat dipetakan saat impor. */
    public static function getMappableFields(): array
    {
        return [
            'name' => ['label' => 'Nama Prospek', 'required' => true, 'keywords' => ['nama', 'name', 'contact', 'prospek', 'client']],
            'phone' => ['label' => 'Nomor Telepon / WhatsApp', 'required' => false, 'keywords' => ['telepon', 'phone', 'whatsapp', 'wa', 'hp', 'ponsel', 'mobile', 'telp']],
            'email' => ['label' => 'Alamat Email', 'required' => false, 'keywords' => ['email', 'surel', 'mail']],
            'company_name' => ['label' => 'Nama Perusahaan / Entitas', 'required' => false, 'keywords' => ['perusahaan', 'company', 'badan usaha', 'organisasi', 'instansi', 'pt', 'cv']],
            'job_title' => ['label' => 'Jabatan / Posisi Pekerjaan', 'required' => false, 'keywords' => ['jabatan', 'role', 'title', 'posisi', 'pekerjaan']],
            'city' => ['label' => 'Kota / Wilayah Domisili', 'required' => false, 'keywords' => ['kota', 'city', 'wilayah', 'daerah', 'kabupaten']],
            'address' => ['label' => 'Alamat Lengkap', 'required' => false, 'keywords' => ['alamat', 'address', 'domisili', 'lokasi']],
            'notes' => ['label' => 'Catatan Tambahan', 'required' => false, 'keywords' => ['catatan', 'notes', 'keterangan', 'deskripsi']],
        ];
    }

    /** Membaca header dan hingga $maxRows baris sampel dari berkas CSV atau XLSX. */
    public static function preview(UploadedFile $file, int $maxRows = 20): array
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $rows = ($extension === 'xlsx') ? SpreadsheetReader::readXlsx($file->getRealPath(), $maxRows + 1) : SpreadsheetReader::readCsv($file->getRealPath(), $maxRows + 1);
        if (empty($rows)) {
            return ['headers' => [], 'sample_rows' => [], 'total_preview_rows' => 0];
        }
        $headers = array_map('trim', array_shift($rows) ?? []);
        $sampleRows = array_slice($rows, 0, $maxRows);
        return ['headers' => $headers, 'sample_rows' => $sampleRows, 'total_preview_rows' => count($sampleRows)];
    }

    /** Memproses batch impor prospek dengan chunking dan checkpoint pemulihan (R11). */
    public static function processBatch(LeadImportBatch $batch, int $chunkSize = 50, ?int $limitRows = null): array
    {
        $filePath = Storage::disk('local')->path($batch->file_path);
        if (! file_exists($filePath)) {
            $batch->update(['status' => 'failed', 'error_message' => 'Berkas fisik impor tidak ditemukan.']);
            throw new \RuntimeException('Berkas fisik impor tidak ditemukan.');
        }

        $allRows = ($batch->extension === 'xlsx') ? SpreadsheetReader::readXlsx($filePath) : SpreadsheetReader::readCsv($filePath);
        if (empty($allRows)) {
            $batch->update(['status' => 'completed', 'finished_at' => now(), 'total_rows' => 0]);
            return ['total' => 0, 'imported' => 0, 'failed' => 0, 'failed_rows' => []];
        }

        $headers = array_map('trim', array_shift($allRows) ?? []);
        $indices = [];
        foreach ($batch->column_mapping as $target => $sourceHeader) {
            if ($sourceHeader !== '' && ($idx = array_search($sourceHeader, $headers, true)) !== false) {
                $indices[$target] = $idx;
            }
        }

        $total = count($allRows);
        $batch->total_rows = $total;
        $batch->save();

        $imported = (int) $batch->imported_rows;
        $failed = (int) $batch->failed_rows;
        $failedRows = is_array($batch->failed_details) ? $batch->failed_details : [];
        $startOffset = (int) $batch->checkpoint_offset;

        $blockedNumbers = GlobalBlock::where('tipe_blokir', 'whatsapp')->pluck('nilai_pengenal')->flip()->toArray();
        $blockedEmails = GlobalBlock::where('tipe_blokir', 'email')->pluck('nilai_pengenal')->flip()->toArray();
        $existingBusinesses = LeadBusiness::where('merek_id', $batch->merek_id)->pluck('id', 'nama')->toArray();
        $seenPhones = []; $seenEmails = [];

        $user = $batch->user;
        $brandId = $batch->merek_id;
        $sourceType = $batch->source_type;
        $legalBasis = $batch->legal_basis;

        for ($i = $startOffset; $i < $total; $i++) {
            if ($limitRows !== null && ($i - $startOffset) >= $limitRows) {
                break;
            }
            $row = $allRows[$i];
            $rowNum = $i + 2;
            $name = isset($indices['name']) ? trim((string)($row[$indices['name']] ?? '')) : '';
            $phone = isset($indices['phone']) ? trim((string)($row[$indices['phone']] ?? '')) : '';
            $email = isset($indices['email']) ? trim((string)($row[$indices['email']] ?? '')) : '';
            $jobTitle = isset($indices['job_title']) ? trim((string)($row[$indices['job_title']] ?? '')) : '';
            $companyName = isset($indices['company_name']) ? trim((string)($row[$indices['company_name']] ?? '')) : '';
            $city = isset($indices['city']) ? trim((string)($row[$indices['city']] ?? '')) : '';
            $address = isset($indices['address']) ? trim((string)($row[$indices['address']] ?? '')) : '';
            $notes = isset($indices['notes']) ? trim((string)($row[$indices['notes']] ?? '')) : '';

            if ($name === '') {
                $failed++;
                $failedRows[] = ['row' => $rowNum, 'name' => $name, 'phone' => $phone, 'email' => $email, 'reason' => 'Nama prospek wajib diisi.'];
            } else {
                $normPhone = ContactNormalizer::normalizePhone($phone);
                $normEmail = ContactNormalizer::normalizeEmail($email);

                if ($phone !== '' && ! $normPhone) {
                    $failed++;
                    $failedRows[] = ['row' => $rowNum, 'name' => $name, 'phone' => $phone, 'email' => $email, 'reason' => 'Format nomor telepon tidak valid.'];
                } elseif ($email !== '' && ! filter_var($normEmail, FILTER_VALIDATE_EMAIL)) {
                    $failed++;
                    $failedRows[] = ['row' => $rowNum, 'name' => $name, 'phone' => $phone, 'email' => $email, 'reason' => 'Format email tidak valid.'];
                } elseif (! $normPhone && ! $normEmail) {
                    $failed++;
                    $failedRows[] = ['row' => $rowNum, 'name' => $name, 'phone' => $phone, 'email' => $email, 'reason' => 'Wajib memiliki minimal satu nomor ponsel atau email valid.'];
                } elseif ($normPhone && isset($blockedNumbers[$normPhone])) {
                    $failed++;
                    $failedRows[] = ['row' => $rowNum, 'name' => $name, 'phone' => $phone, 'email' => $email, 'reason' => 'Nomor telepon terdaftar dalam Daftar Blokir Global.'];
                } elseif ($normEmail && isset($blockedEmails[$normEmail])) {
                    $failed++;
                    $failedRows[] = ['row' => $rowNum, 'name' => $name, 'phone' => $phone, 'email' => $email, 'reason' => 'Alamat email terdaftar dalam Daftar Blokir Global.'];
                } elseif ($normPhone && isset($seenPhones[$normPhone])) {
                    $failed++;
                    $failedRows[] = ['row' => $rowNum, 'name' => $name, 'phone' => $phone, 'email' => $email, 'reason' => "Nomor telepon duplikat dengan baris #{$seenPhones[$normPhone]}."];
                } elseif ($normEmail && isset($seenEmails[$normEmail])) {
                    $failed++;
                    $failedRows[] = ['row' => $rowNum, 'name' => $name, 'phone' => $phone, 'email' => $email, 'reason' => "Alamat email duplikat dengan baris #{$seenEmails[$normEmail]}."];
                } else {
                    $newBusinessCreated = null;
                    try {
                        DB::transaction(function () use (
                            $brandId, $user, $name, $jobTitle, $phone, $normPhone, $normEmail,
                            $companyName, $city, $address, $notes, $sourceType, $legalBasis,
                            &$existingBusinesses, &$newBusinessCreated
                        ) {
                            $businessId = null;
                            if ($companyName !== '') {
                                if (isset($existingBusinesses[$companyName])) {
                                    $businessId = $existingBusinesses[$companyName];
                                } else {
                                    $biz = LeadBusiness::create([
                                        'merek_id' => $brandId, 'nama' => $companyName, 'created_by' => $user->id,
                                        'slug' => Str::slug($companyName) . '-' . Str::random(5),
                                        'industry_category' => 'Umum / Korporat', 'city' => $city ?: null,
                                    ]);
                                    $businessId = $biz->id;
                                    $newBusinessCreated = ['name' => $companyName, 'id' => $businessId];
                                }
                            }

                            $lead = null;
                            if ($normPhone) {
                                $lead = Lead::where('merek_id', $brandId)
                                    ->where(function ($q) use ($normPhone, $phone) {
                                        $q->where('telepon_ternormalisasi', $normPhone)
                                            ->orWhere('telepon', $phone)
                                            ->orWhere('telepon', $normPhone);
                                    })->first();
                            }
                            if (! $lead && $normEmail) {
                                $lead = Lead::where('merek_id', $brandId)->where('email', $normEmail)->first();
                            }

                            if ($lead) {
                                $lead->update(array_filter([
                                    'nama' => $name,
                                    'perusahaan_prospek_id' => $businessId ?: $lead->perusahaan_prospek_id,
                                    'jabatan' => $jobTitle ?: $lead->jabatan,
                                    'kota' => $city ?: $lead->kota,
                                    'alamat' => $address ?: $lead->alamat,
                                    'catatan' => $notes ?: $lead->catatan,
                                ]));
                            } else {
                                $lead = Lead::create([
                                    'merek_id' => $brandId, 'perusahaan_prospek_id' => $businessId, 'nama' => $name,
                                    'job_title' => $jobTitle ?: null, 'phone' => $phone ?: null,
                                    'email' => $normEmail ?: null, 'city' => $city ?: null, 'address' => $address ?: null,
                                    'notes' => $notes ?: null, 'sumber' => $sourceType, 'dasar_hukum' => $legalBasis,
                                    'whatsapp_consent_status' => 'unverified', 'email_consent_status' => 'unverified',
                                    'created_by' => $user->id,
                                ]);
                                DuplicateDetector::detectForLead($lead);
                            }

                            LeadSource::create([
                                'merek_id' => $brandId, 'prospek_id' => $lead->id, 'source_type' => $sourceType,
                                'legal_basis' => $legalBasis, 'reference_name' => 'Berkas Impor Lead',
                                'detail_sumber' => ['created_via' => 'bulk_import'], 'recorded_by' => $user->id,
                                'acquired_at' => now(), 'created_by' => $user->id,
                            ]);
                        });

                        if ($newBusinessCreated) { $existingBusinesses[$newBusinessCreated['name']] = $newBusinessCreated['id']; }
                        if ($normPhone) { $seenPhones[$normPhone] = $rowNum; }
                        if ($normEmail) { $seenEmails[$normEmail] = $rowNum; }
                        $imported++;
                    } catch (\Throwable $e) {
                        Log::error("Kegagalan impor baris #{$rowNum}: " . $e->getMessage(), ['brand_id' => $brandId, 'row' => $rowNum]);
                        $failed++;
                        $failedRows[] = ['row' => $rowNum, 'name' => $name, 'phone' => $phone, 'email' => $email, 'reason' => 'Gagal menyimpan data karena kendala basis data.'];
                    }
                }
            }

            // Simpan checkpoint persisten setiap $chunkSize baris atau saat baris terakhir
            if (($i + 1) % $chunkSize === 0 || ($i + 1) === $total || ($limitRows !== null && ($i - $startOffset + 1) === $limitRows)) {
                $batch->update([
                    'checkpoint_offset' => $i + 1,
                    'processed_rows' => $i + 1,
                    'imported_rows' => $imported,
                    'failed_rows' => $failed,
                    'failed_details' => array_slice($failedRows, -100),
                ]);
            }
        }

        if ($limitRows !== null && $batch->checkpoint_offset < $total) {
            return ['total' => $total, 'imported' => $imported, 'failed' => $failed, 'failed_rows' => $failedRows];
        }

        $batch->update([
            'status' => 'completed',
            'finished_at' => now(),
            'checkpoint_offset' => $total,
            'processed_rows' => $total,
            'imported_rows' => $imported,
            'failed_rows' => $failed,
            'failed_details' => $failedRows,
        ]);

        Storage::disk('local')->delete($batch->file_path);

        AuditLog::record(
            action: 'import_leads',
            description: "Impor batch prospek: {$imported} berhasil, {$failed} gagal dari total {$total} baris",
            newValues: ['batch_id' => $batch->id, 'brand_id' => $brandId, 'total' => $total, 'imported' => $imported, 'failed' => $failed]
        );

        return ['total' => $total, 'imported' => $imported, 'failed' => $failed, 'failed_rows' => $failedRows];
    }

    /** Memproses impor prospek sinkron dengan pencatatan batch persisten (kompatibilitas). */
    public static function import(
        string $filePath,
        string $extension,
        int $brandId,
        string $sourceType,
        string $legalBasis,
        array $columnMapping,
        User $user
    ): array {
        $privatePath = 'imports/sync_' . Str::random(24) . '.' . $extension;
        Storage::disk('local')->put($privatePath, file_get_contents($filePath));

        $batch = LeadImportBatch::create([
            'uuid' => (string) Str::uuid(),
            'merek_id' => $brandId,
            'user_id' => $user->id,
            'file_path' => $privatePath,
            'original_filename' => basename($filePath),
            'extension' => $extension,
            'status' => 'processing',
            'source_type' => $sourceType,
            'legal_basis' => $legalBasis,
            'column_mapping' => $columnMapping,
            'started_at' => now(),
        ]);

        return self::processBatch($batch);
    }

    /** Menghasilkan output CSV aman dari formula injection untuk baris gagal impor. */
    public static function generateFailedReportCsv(array $failedRows): string
    {
        $output = fopen('php://temp', 'r+');
        fputcsv($output, ['Baris Berkas', 'Nama', 'Nomor Telepon', 'Email', 'Alasan Kegagalan']);
        foreach ($failedRows as $item) {
            fputcsv($output, [
                $item['row'] ?? '',
                SpreadsheetReader::sanitizeForCsv($item['name'] ?? ''),
                SpreadsheetReader::sanitizeForCsv($item['phone'] ?? ''),
                SpreadsheetReader::sanitizeForCsv($item['email'] ?? ''),
                SpreadsheetReader::sanitizeForCsv($item['reason'] ?? ''),
            ]);
        }
        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);
        return (string)$csv;
    }
}
