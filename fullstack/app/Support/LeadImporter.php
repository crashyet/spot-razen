<?php

namespace App\Support;

use App\Models\AuditLog;
use App\Models\GlobalBlock;
use App\Models\Lead;
use App\Models\LeadBusiness;
use App\Models\LeadSource;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class LeadImporter
{
    /** Metadata definisi atribut profil prospek yang dapat dipetakan saat impor. */
    public static function getMappableFields(): array
    {
        return [
            'name' => [
                'label' => 'Nama Prospek',
                'required' => true,
                'keywords' => ['nama', 'name', 'contact', 'prospek', 'client'],
            ],
            'phone' => [
                'label' => 'Nomor Telepon / WhatsApp',
                'required' => false,
                'keywords' => ['telepon', 'phone', 'whatsapp', 'wa', 'hp', 'ponsel', 'mobile', 'telp'],
            ],
            'email' => [
                'label' => 'Alamat Email',
                'required' => false,
                'keywords' => ['email', 'surel', 'mail'],
            ],
            'company_name' => [
                'label' => 'Nama Perusahaan / Entitas',
                'required' => false,
                'keywords' => ['perusahaan', 'company', 'badan usaha', 'organisasi', 'instansi', 'pt', 'cv'],
            ],
            'job_title' => [
                'label' => 'Jabatan / Posisi Pekerjaan',
                'required' => false,
                'keywords' => ['jabatan', 'role', 'title', 'posisi', 'pekerjaan'],
            ],
            'city' => [
                'label' => 'Kota / Wilayah Domisili',
                'required' => false,
                'keywords' => ['kota', 'city', 'wilayah', 'daerah', 'kabupaten'],
            ],
            'address' => [
                'label' => 'Alamat Lengkap',
                'required' => false,
                'keywords' => ['alamat', 'address', 'domisili', 'lokasi'],
            ],
            'notes' => [
                'label' => 'Catatan Tambahan',
                'required' => false,
                'keywords' => ['catatan', 'notes', 'keterangan', 'deskripsi'],
            ],
        ];
    }

    /** Membaca header dan hingga $maxRows baris sampel dari berkas CSV atau XLSX. */
    public static function preview(UploadedFile $file, int $maxRows = 20): array
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $rows = ($extension === 'xlsx')
            ? SpreadsheetReader::readXlsx($file->getRealPath(), $maxRows + 1)
            : SpreadsheetReader::readCsv($file->getRealPath(), $maxRows + 1);

        if (empty($rows)) {
            return [
                'headers' => [],
                'sample_rows' => [],
                'total_preview_rows' => 0,
            ];
        }

        $headers = array_map('trim', array_shift($rows) ?? []);
        $sampleRows = array_slice($rows, 0, $maxRows);

        return [
            'headers' => $headers,
            'sample_rows' => $sampleRows,
            'total_preview_rows' => count($sampleRows),
        ];
    }

    /** Memproses impor batch prospek dengan validasi baris, deduplikasi, dan isolasi brand. */
    public static function import(
        string $filePath,
        string $extension,
        int $brandId,
        string $sourceType,
        string $legalBasis,
        array $columnMapping,
        User $user
    ): array {
        $allRows = ($extension === 'xlsx')
            ? SpreadsheetReader::readXlsx($filePath)
            : SpreadsheetReader::readCsv($filePath);

        if (empty($allRows)) {
            return ['total' => 0, 'imported' => 0, 'failed' => 0, 'failed_rows' => []];
        }

        $headers = array_map('trim', array_shift($allRows) ?? []);
        $mappedIndices = [];
        foreach ($columnMapping as $targetField => $sourceHeader) {
            if ($sourceHeader === '') {
                continue;
            }
            $idx = array_search($sourceHeader, $headers, true);
            if ($idx !== false) {
                $mappedIndices[$targetField] = $idx;
            }
        }

        $total = 0;
        $imported = 0;
        $failed = 0;
        $failedRows = [];

        // Data penapisan blokir global aktif dalam memori
        $blockedNumbers = GlobalBlock::where('tipe_blokir', 'whatsapp')->pluck('nilai_pengenal')->flip()->toArray();
        $blockedEmails = GlobalBlock::where('tipe_blokir', 'email')->pluck('nilai_pengenal')->flip()->toArray();
        $blockedDomains = GlobalBlock::where('tipe_blokir', 'domain')->pluck('nilai_pengenal')->flip()->toArray();

        // Cache entitas perusahaan yang telah ada pada brand terkait
        $existingBusinesses = LeadBusiness::where('merek_id', $brandId)->pluck('id', 'nama')->toArray();

        // Penelusuran duplikasi data kontak dalam berkas yang sama (intra-file deduplication)
        $seenPhonesInFile = [];
        $seenEmailsInFile = [];

        foreach ($allRows as $rowIndex => $row) {
            $total++;
            $rowNumber = $rowIndex + 2;

            $name = isset($mappedIndices['name']) ? trim((string)($row[$mappedIndices['name']] ?? '')) : '';
            $phone = isset($mappedIndices['phone']) ? trim((string)($row[$mappedIndices['phone']] ?? '')) : '';
            $email = isset($mappedIndices['email']) ? trim((string)($row[$mappedIndices['email']] ?? '')) : '';
            $jobTitle = isset($mappedIndices['job_title']) ? trim((string)($row[$mappedIndices['job_title']] ?? '')) : '';
            $companyName = isset($mappedIndices['company_name']) ? trim((string)($row[$mappedIndices['company_name']] ?? '')) : '';
            $city = isset($mappedIndices['city']) ? trim((string)($row[$mappedIndices['city']] ?? '')) : '';
            $address = isset($mappedIndices['address']) ? trim((string)($row[$mappedIndices['address']] ?? '')) : '';
            $notes = isset($mappedIndices['notes']) ? trim((string)($row[$mappedIndices['notes']] ?? '')) : '';

            // 1. Validasi nama prospek wajib terisi
            if ($name === '') {
                $failed++;
                $failedRows[] = ['row' => $rowNumber, 'name' => $name, 'phone' => $phone, 'email' => $email, 'reason' => 'Nama prospek wajib diisi.'];
                continue;
            }

            // 2. Normalisasi kontak nomor telepon
            $normalizedPhone = ContactNormalizer::normalizePhone($phone);
            if ($phone !== '' && ! $normalizedPhone) {
                $failed++;
                $failedRows[] = ['row' => $rowNumber, 'name' => $name, 'phone' => $phone, 'email' => $email, 'reason' => 'Format nomor telepon tidak valid.'];
                continue;
            }

            // 3. Normalisasi kontak email
            $normalizedEmail = ContactNormalizer::normalizeEmail($email);
            if ($email !== '' && ! filter_var($normalizedEmail, FILTER_VALIDATE_EMAIL)) {
                $failed++;
                $failedRows[] = ['row' => $rowNumber, 'name' => $name, 'phone' => $phone, 'email' => $email, 'reason' => 'Format email tidak valid.'];
                continue;
            }

            // 4. Minimal satu kontak aktif wajib tersedia
            if (! $normalizedPhone && ! $normalizedEmail) {
                $failed++;
                $failedRows[] = ['row' => $rowNumber, 'name' => $name, 'phone' => $phone, 'email' => $email, 'reason' => 'Wajib memiliki minimal satu nomor ponsel atau email valid.'];
                continue;
            }

            // 5. Cek Daftar Blokir Global (Telepon, Email, Domain)
            if ($normalizedPhone && isset($blockedNumbers[$normalizedPhone])) {
                $failed++;
                $failedRows[] = ['row' => $rowNumber, 'name' => $name, 'phone' => $phone, 'email' => $email, 'reason' => 'Nomor telepon terdaftar dalam Daftar Blokir Global.'];
                continue;
            }

            if ($normalizedEmail) {
                if (isset($blockedEmails[$normalizedEmail])) {
                    $failed++;
                    $failedRows[] = ['row' => $rowNumber, 'name' => $name, 'phone' => $phone, 'email' => $email, 'reason' => 'Alamat email terdaftar dalam Daftar Blokir Global.'];
                    continue;
                }
                $domain = explode('@', $normalizedEmail)[1] ?? '';
                if ($domain && isset($blockedDomains[$domain])) {
                    $failed++;
                    $failedRows[] = ['row' => $rowNumber, 'name' => $name, 'phone' => $phone, 'email' => $email, 'reason' => "Domain email '@{$domain}' terdaftar dalam Daftar Blokir Global."];
                    continue;
                }
            }

            // 6. Cek duplikasi kontak dalam berkas yang sama
            if ($normalizedPhone && isset($seenPhonesInFile[$normalizedPhone])) {
                $failed++;
                $failedRows[] = ['row' => $rowNumber, 'name' => $name, 'phone' => $phone, 'email' => $email, 'reason' => "Nomor telepon duplikat dengan baris #{$seenPhonesInFile[$normalizedPhone]} pada berkas ini."];
                continue;
            }
            if ($normalizedEmail && isset($seenEmailsInFile[$normalizedEmail])) {
                $failed++;
                $failedRows[] = ['row' => $rowNumber, 'name' => $name, 'phone' => $phone, 'email' => $email, 'reason' => "Alamat email duplikat dengan baris #{$seenEmailsInFile[$normalizedEmail]} pada berkas ini."];
                continue;
            }

            // 7. Eksekusi penyimpanan baris valid dalam transaksi aman
            $newBusinessCreated = null;
            try {
                DB::transaction(function () use (
                    $brandId,
                    $user,
                    $name,
                    $jobTitle,
                    $phone,
                    $normalizedEmail,
                    $companyName,
                    $city,
                    $address,
                    $notes,
                    $sourceType,
                    $legalBasis,
                    &$existingBusinesses,
                    &$newBusinessCreated
                ) {
                    $businessId = null;
                    if ($companyName !== '') {
                        if (isset($existingBusinesses[$companyName])) {
                            $businessId = $existingBusinesses[$companyName];
                        } else {
                            $business = LeadBusiness::create([
                                'brand_id' => $brandId,
                                'created_by' => $user->id,
                                'name' => $companyName,
                                'slug' => Str::slug($companyName) . '-' . Str::random(5),
                                'industry_category' => 'Umum / Korporat',
                                'city' => $city ?: null,
                            ]);
                            $businessId = $business->id;
                            $newBusinessCreated = ['name' => $companyName, 'id' => $businessId];
                        }
                    }

                    $lead = Lead::create([
                        'brand_id' => $brandId,
                        'business_id' => $businessId,
                        'created_by' => $user->id,
                        'name' => $name,
                        'job_title' => $jobTitle ?: null,
                        'phone' => $phone ?: null,
                        'email' => $normalizedEmail ?: null,
                        'city' => $city ?: null,
                        'address' => $address ?: null,
                        'notes' => $notes ?: null,
                        'whatsapp_consent_status' => 'unverified',
                        'email_consent_status' => 'unverified',
                    ]);

                    LeadSource::create([
                        'brand_id' => $brandId,
                        'lead_id' => $lead->id,
                        'recorded_by' => $user->id,
                        'source_type' => $sourceType,
                        'reference_name' => 'Berkas Impor Lead',
                        'legal_basis' => $legalBasis,
                        'notes' => 'Diimpor melalui berkas batch pada ' . now()->translatedFormat('d M Y H:i'),
                        'acquired_at' => now(),
                    ]);

                    DuplicateDetector::detectForLead($lead);
                });

                // Perbarui cache perusahaan hanya setelah transaksi baris sukses (mencegah ghost cache saat rollback)
                if ($newBusinessCreated) {
                    $existingBusinesses[$newBusinessCreated['name']] = $newBusinessCreated['id'];
                }

                // Catat penelusuran duplikasi file internal
                if ($normalizedPhone) {
                    $seenPhonesInFile[$normalizedPhone] = $rowNumber;
                }
                if ($normalizedEmail) {
                    $seenEmailsInFile[$normalizedEmail] = $rowNumber;
                }

                $imported++;
            } catch (\Throwable $e) {
                // Catat detail teknis ke log internal secara aman tanpa membocorkan ke pengguna/CSV
                Log::error("Kegagalan impor baris #{$rowNumber} prospek: " . $e->getMessage(), [
                    'brand_id' => $brandId,
                    'row' => $rowNumber,
                ]);

                $failed++;
                $failedRows[] = [
                    'row' => $rowNumber,
                    'name' => $name,
                    'phone' => $phone,
                    'email' => $email,
                    'reason' => 'Gagal menyimpan data karena kendala integritas basis data.',
                ];
            }
        }

        AuditLog::record(
            action: 'import_leads',
            description: "Impor batch prospek: {$imported} berhasil, {$failed} gagal dari total {$total} baris",
            newValues: ['brand_id' => $brandId, 'total' => $total, 'imported' => $imported, 'failed' => $failed]
        );

        return [
            'total' => $total,
            'imported' => $imported,
            'failed' => $failed,
            'failed_rows' => $failedRows,
        ];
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

    /** Membersihkan karakter awal untuk mencegah CSV Formula Injection. */
    public static function sanitizeForCsv(?string $value): string
    {
        return SpreadsheetReader::sanitizeForCsv($value);
    }
}
