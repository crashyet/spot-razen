<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MarketingTemplateVersion extends Model
{
    use HasFactory;

    /** Nama tabel basis data Bahasa Indonesia. */
    protected $table = 'versi_template_pemasaran';

    /** Kolom yang dapat diisi secara massal. */
    protected $fillable = [
        'template_pemasaran_id',
        'nomor_versi',
        'judul',
        'tajuk_utama',
        'ajakan_bertindak',
        'isi_konten',
        'susunan_blok',
        'item_faq',
        'catatan_perubahan',
        'dibuat_oleh_id',
    ];

    /** Format tipe data atribut. */
    protected function casts(): array
    {
        return [
            'nomor_versi' => 'integer',
            'susunan_blok' => 'array',
            'item_faq' => 'array',
        ];
    }

    /** Relasi ke template pemasaran induk. */
    public function template(): BelongsTo
    {
        return $this->belongsTo(MarketingTemplate::class, 'template_pemasaran_id');
    }

    /** Relasi ke pengguna pembuat versi ini. */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh_id');
    }

    /** Alias relasi pembuat revisi (Bahasa Indonesia). */
    public function pembuatRevisi(): BelongsTo
    {
        return $this->creator();
    }

    /** Accessor untuk memuat snapshot konten secara terpadu. */
    public function getSnapshotKontenAttribute(): array
    {
        return [
            'judul' => $this->judul,
            'tajuk_utama' => $this->tajuk_utama,
            'isi_konten' => $this->isi_konten,
            'susunan_blok' => $this->susunan_blok,
            'item_faq' => $this->item_faq,
        ];
    }
}
