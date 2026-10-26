<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContentComplianceReview extends Model
{
    use HasFactory;

    /** Peninjauan kepatuhan bersifat append-only tanpa updated_at. */
    const UPDATED_AT = null;

    /** Nama tabel basis data Bahasa Indonesia. */
    protected $table = 'peninjauan_kepatuhan_konten';

    /** Kolom yang dapat diisi secara massal. */
    protected $fillable = [
        'template_pemasaran_id',
        'peninjau_id',
        'tindakan',
        'catatan_peninjauan',
        'hasil_checklist',
        'apakah_pengecualian',
        'kategori_alasan_pengecualian',
    ];

    /** Format tipe data atribut. */
    protected function casts(): array
    {
        return [
            'hasil_checklist' => 'array',
            'apakah_pengecualian' => 'boolean',
        ];
    }

    /** Relasi ke template pemasaran yang ditinjau. */
    public function template(): BelongsTo
    {
        return $this->belongsTo(MarketingTemplate::class, 'template_pemasaran_id');
    }

    /** Relasi ke peninjau (Manajer Pemasaran atau Pemilik Produk). */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'peninjau_id');
    }
}
