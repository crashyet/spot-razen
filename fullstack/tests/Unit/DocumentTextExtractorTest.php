<?php

namespace Tests\Unit;

use App\Services\DocumentTextExtractor;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class DocumentTextExtractorTest extends TestCase
{
    protected DocumentTextExtractor $extractor;

    protected function setUp(): void
    {
        parent::setUp();
        $this->extractor = new DocumentTextExtractor();
    }

    /** Menguji ekstraksi berkas teks biasa (.txt). */
    public function test_extracts_plain_text(): void
    {
        $file = UploadedFile::fake()->createWithContent(
            'panduan.txt',
            "Halo Dunia!\n\nIni adalah panduan produk layanan SPOT."
        );

        $text = $this->extractor->extract($file);

        $this->assertStringContainsString('Halo Dunia!', $text);
        $this->assertStringContainsString('panduan produk layanan SPOT', $text);
    }

    /** Menguji ekstraksi berkas markdown (.md). */
    public function test_extracts_markdown_file(): void
    {
        $file = UploadedFile::fake()->createWithContent(
            'brosur.md',
            "# Paket Umroh VIP\n- Hotel Bintang 5\n- Maskapai Garuda"
        );

        $text = $this->extractor->extract($file);

        $this->assertStringContainsString('# Paket Umroh VIP', $text);
        $this->assertStringContainsString('Hotel Bintang 5', $text);
    }

    /** Menguji penanganan berkas kosong atau tidak ada. */
    public function test_handles_non_existent_file(): void
    {
        $text = $this->extractor->extract('/path/tidak/ditemukan.txt');
        $this->assertEquals('', $text);
    }
}

