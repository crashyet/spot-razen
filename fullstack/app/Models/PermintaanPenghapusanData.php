<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermintaanPenghapusanData extends Model
{
    use HasFactory;

    /** Nama tabel basis data Bahasa Indonesia. */
    protected $table = 'permintaan_penghapusan_data';

    /** Kolom yang dapat diisi secara massal. */
    protected $fillable = [
        'nomor_tiket',
        'prospek_id',
        'merek_id',
        'nama_pemohon',
        'email_pemohon',
        'telepon_pemohon',
        'alasan_penghapusan',
        'status',
        'apakah_identitas_terverifikasi',
        'apakah_ada_transaksi_finansial',
        'tindakan_disetujui',
        'catatan_peninjau',
        'diajukan_oleh_id',
        'ditinjau_oleh_id',
        'disetujui_pada',
        'dieksekusi_pada',
    ];

    /** Casting tipe data atribut. */
    protected function casts(): array
    {
        return [
            'apakah_identitas_terverifikasi' => 'boolean',
            'apakah_ada_transaksi_finansial' => 'boolean',
            'disetujui_pada' => 'datetime',
            'dieksekusi_pada' => 'datetime',
        ];
    }

    /** Relasi ke model Prospek yang dimohonkan penghapusan. */
    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class, 'prospek_id');
    }

    /** Relasi ke model Brand pemilik data prospek. */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'merek_id');
    }

    /** Relasi ke user yang mencatat pengajuan permohonan. */
    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diajukan_oleh_id');
    }

    /** Relasi ke user / DPO yang meninjau dan mengeksekusi permohonan. */
    public function reviewedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ditinjau_oleh_id');
    }

    /** Menghasilkan nomor tiket unik untuk permintaan penghapusan data PDP. */
    public static function generateTicketNumber(): string
    {
        $prefix = 'PDP-' . date('Ymd') . '-';
        $random = strtoupper(bin2hex(random_bytes(2)));

        return $prefix . $random;
    }
}

