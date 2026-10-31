<?php

namespace App\Services;

use DOMDocument;
use DOMXPath;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class AssetSecurityService
{
    /** Allowlist MIME yang sah beserta pemetaan ekstensi penyimpanannya (S03). */
    protected array $allowedMimes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/svg+xml' => 'svg',
        'application/pdf' => 'pdf',
        'font/ttf' => 'ttf',
        'application/x-font-ttf' => 'ttf',
        'font/otf' => 'otf',
        'application/x-font-opentype' => 'otf',
        'font/woff' => 'woff',
        'font/woff2' => 'woff2',
    ];

    /** Memvalidasi file upload secara ketat dan menghasilkan nama file penyimpanan aman. */
    public function validateAndStore(UploadedFile $file, string $directory, string $disk = 'public'): string
    {
        $mime = $file->getMimeType();

        if (! array_key_exists($mime, $this->allowedMimes)) {
            abort(422, 'Tipe konten berkas tidak diizinkan atau tidak sesuai format sah.');
        }

        // Verifikasi integritas gambar biner untuk mencegah MIME sniffing
        if (in_array($mime, ['image/jpeg', 'image/png', 'image/webp'])) {
            $imageInfo = @getimagesize($file->getRealPath());
            if ($imageInfo === false) {
                abort(422, 'Berkas gambar biner rusak atau tidak valid.');
            }
        }

        // Sanitasi dan validasi parser untuk berkas SVG
        if ($mime === 'image/svg+xml' || strtolower($file->getClientOriginalExtension()) === 'svg') {
            $this->validateSvgContent($file);
        }

        $safeExtension = $this->allowedMimes[$mime];
        $safeFileName = Str::random(40) . '.' . $safeExtension;

        return $file->storeAs($directory, $safeFileName, $disk);
    }

    /** Memvalidasi berkas SVG berbasis parser DOM dan menolak konten aktif (S03). */
    public function validateSvgContent(UploadedFile $file): void
    {
        $raw = file_get_contents($file->getRealPath());
        if ($raw === false || trim($raw) === '') {
            abort(422, 'Berkas SVG kosong atau tidak terbaca.');
        }

        // Tolak deklarasi entitas eksternal (XXE injection)
        if (preg_match('/<!ENTITY|SYSTEM|PUBLIC/i', $raw)) {
            abort(422, 'Berkas SVG mengandung entitas eksternal yang dilarang.');
        }

        $dom = new DOMDocument();
        $dom->preserveWhiteSpace = false;
        $dom->formatOutput = false;

        $previousErrors = libxml_use_internal_errors(true);
        $loaded = $dom->loadXML($raw, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        libxml_use_internal_errors($previousErrors);

        if (! $loaded || $dom->documentElement === null || strtolower($dom->documentElement->tagName) !== 'svg') {
            abort(422, 'Struktur XML SVG tidak valid.');
        }

        // Tolak elemen aktif berbahaya
        $disallowedTags = ['script', 'foreignobject', 'iframe', 'object', 'embed', 'animate', 'set', 'applet', 'meta', 'link'];
        foreach ($disallowedTags as $tag) {
            if ($dom->getElementsByTagName($tag)->length > 0) {
                abort(422, "Berkas SVG mengandung elemen aktif '<{$tag}>' yang dilarang.");
            }
        }

        // Periksa seluruh atribut terhadap event handler (on*) dan skema URI aktif
        $xpath = new DOMXPath($dom);
        $nodes = $xpath->query('//*');
        foreach ($nodes as $node) {
            if ($node->hasAttributes()) {
                foreach ($node->attributes as $attr) {
                    $attrName = strtolower($attr->name);
                    $attrVal = strtolower(trim($attr->value));

                    if (str_starts_with($attrName, 'on')) {
                        abort(422, "Berkas SVG mengandung event handler '{$attrName}' yang dilarang.");
                    }

                    if (str_contains($attrVal, 'javascript:') || str_contains($attrVal, 'data:text/html') || str_contains($attrVal, 'vbscript:')) {
                        abort(422, 'Berkas SVG mengandung skema URI aktif yang dilarang.');
                    }
                }
            }
        }
    }
}

