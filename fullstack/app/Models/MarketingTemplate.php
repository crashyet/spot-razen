<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class MarketingTemplate extends Model
{
    use HasFactory, SoftDeletes;

    /** Nama tabel basis data Bahasa Indonesia. */
    protected $table = 'template_pemasaran';

    /** Kolom yang dapat diisi secara massal. */
    protected $fillable = [
        'id_publik',
        'merek_id',
        'produk_id',
        'kampanye_id',
        'kategori',
        'judul',
        'slug',
        'tajuk_utama',
        'isi_konten',
        'ajakan_bertindak',
        'item_faq',
        'susunan_blok',
        'meta_template_id',
        'meta_kategori',
        'meta_status',
        'meta_bahasa',
        'meta_variabel',
        'meta_alasan_penolakan',
        'meta_disinkronkan_pada',
        'versi',
        'status',
        'status_kepatuhan',
        'catatan_kepatuhan',
        'dibuat_oleh_id',
        'ditinjau_oleh_id',
        'ditinjau_pada',
    ];

    /** Format tipe data atribut. */
    protected function casts(): array
    {
        return [
            'item_faq' => 'array',
            'susunan_blok' => 'array',
            'meta_variabel' => 'array',
            'meta_disinkronkan_pada' => 'datetime',
            'versi' => 'integer',
            'ditinjau_pada' => 'datetime',
        ];
    }

    /** Gunakan id_publik untuk route model binding. */
    public function getRouteKeyName(): string
    {
        return 'id_publik';
    }

    /** Boot method untuk set id_publik otomatis. */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (MarketingTemplate $template) {
            if (empty($template->id_publik)) {
                $template->id_publik = (string) Str::uuid();
            }
        });
    }

    /** Relasi ke model Brand pemilik template. */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'merek_id');
    }

    /** Relasi ke produk terkait jika ada. */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'produk_id');
    }

    /** Relasi ke kampanye terkait jika ada. */
    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class, 'kampanye_id');
    }

    /** Relasi ke pembuat template. */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh_id');
    }

    /** Relasi ke peninjau template. */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ditinjau_oleh_id');
    }

    /** Relasi ke riwayat versi template. */
    public function versions(): HasMany
    {
        return $this->hasMany(MarketingTemplateVersion::class, 'template_pemasaran_id')->orderByDesc('nomor_versi');
    }

    /** Relasi ke riwayat peninjauan kepatuhan konten. */
    public function complianceReviews(): HasMany
    {
        return $this->hasMany(ContentComplianceReview::class, 'template_pemasaran_id')->latest();
    }

    /** Alias accessor versi aktif untuk kompatibilitas tampilan. */
    public function getVersiAktifAttribute(): int
    {
        return $this->versi ?? 1;
    }

    /** Alias relasi ke merek (Bahasa Indonesia). */
    public function merek(): BelongsTo
    {
        return $this->brand();
    }

    /** Alias relasi ke produk (Bahasa Indonesia). */
    public function produk(): BelongsTo
    {
        return $this->product();
    }

    /** Alias relasi ke riwayat peninjauan kepatuhan (Bahasa Indonesia). */
    public function peninjauanKepatuhan(): HasMany
    {
        return $this->complianceReviews();
    }

    /** Relasi ke riwayat laporan kecepatan landing page (LP-10). */
    public function speedReports(): HasMany
    {
        return $this->hasMany(LandingPageSpeedReport::class, 'template_pemasaran_id')->latest('id');
    }

    /** Relasi ke laporan kecepatan landing page terbaru (LP-10). */
    public function latestSpeedReport(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(LandingPageSpeedReport::class, 'template_pemasaran_id')->latestOfMany();
    }

    /** Menghitung hash integritas konten untuk mengikat versi dan persetujuan (U07). */
    public function hitungHashKonten(): string
    {
        $payload = [
            'merek_id' => $this->merek_id,
            'produk_id' => $this->produk_id,
            'judul' => $this->judul,
            'tajuk_utama' => $this->tajuk_utama,
            'isi_konten' => $this->isi_konten,
            'ajakan_bertindak' => $this->ajakan_bertindak,
            'susunan_blok' => $this->susunan_blok,
            'item_faq' => $this->item_faq,
        ];

        return hash('sha256', json_encode($payload));
    }
}
