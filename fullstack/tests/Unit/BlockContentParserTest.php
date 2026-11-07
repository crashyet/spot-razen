<?php

namespace Tests\Unit;

use App\Support\BlockContentParser;
use PHPUnit\Framework\TestCase;

class BlockContentParserTest extends TestCase
{
    /** Uji sanitasi URL berbahaya protokol javascript dan data. */
    public function test_sanitize_url_blocks_malicious_protocols(): void
    {
        $this->assertEquals('#', BlockContentParser::sanitizeUrl('javascript:alert(1)'));
        $this->assertEquals('#', BlockContentParser::sanitizeUrl('JAVASCRIPT:alert(1)'));
        $this->assertEquals('#', BlockContentParser::sanitizeUrl('data:text/html;base64,...'));
        $this->assertEquals('#', BlockContentParser::sanitizeUrl('vbscript:msgbox(1)'));
        $this->assertEquals('#', BlockContentParser::sanitizeUrl(''));
        $this->assertEquals('#', BlockContentParser::sanitizeUrl(null));

        $this->assertEquals('https://example.com', BlockContentParser::sanitizeUrl('https://example.com'));
        $this->assertEquals('/produk/layanan', BlockContentParser::sanitizeUrl('/produk/layanan'));
        $this->assertEquals('#pesan', BlockContentParser::sanitizeUrl('#pesan'));
    }

    /** Uji normalisasi struktur data blok dengan gaya default. */
    public function test_normalize_provides_consistent_defaults(): void
    {
        $raw = [
            'tipe' => 'hero',
            'judul' => 'Solusi Cerdas',
        ];

        $normalized = BlockContentParser::normalize($raw);

        $this->assertEquals('hero', $normalized['tipe']);
        $this->assertEquals('Solusi Cerdas', $normalized['judul']);
        $this->assertEquals('putih', $normalized['gaya']['warna_latar']);
        $this->assertEquals('tengah', $normalized['gaya']['perataan']);
        $this->assertEquals('normal', $normalized['gaya']['spasi']);
    }

    /** Uji parsing teks berulang multi-baris untuk manfaat dan faq. */
    public function test_parsing_structured_lines(): void
    {
        $manfaatBlok = [
            'tipe' => 'manfaat',
            'item_data' => "Hemat Biaya | Potong pengeluaran hingga 50%\nCepat | Siap pakai dalam 1 hari",
        ];
        $normManfaat = BlockContentParser::normalize($manfaatBlok);
        $this->assertCount(2, $normManfaat['items']);
        $this->assertEquals('Hemat Biaya', $normManfaat['items'][0]['judul']);
        $this->assertEquals('Potong pengeluaran hingga 50%', $normManfaat['items'][0]['deskripsi']);

        $faqBlok = [
            'tipe' => 'faq',
            'item_data' => "Apa itu RazenFlow? | Platform otomasi terpadu.\nBagaimana cara bayar? | Lewat transfer dan QRIS.",
        ];
        $normFaq = BlockContentParser::normalize($faqBlok);
        $this->assertCount(2, $normFaq['items']);
        $this->assertEquals('Apa itu RazenFlow?', $normFaq['items'][0]['pertanyaan']);
        $this->assertEquals('Platform otomasi terpadu.', $normFaq['items'][0]['jawaban']);
    }
}

