<?php

namespace App\Http\Controllers\ManajerPemasaran\Produk;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Product;
use App\Models\ProductKnowledgeDocument;
use App\Services\AIService;
use App\Services\DocumentTextExtractor;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PengetahuanProdukController extends Controller
{
    public function __construct(
        protected AIService $aiService,
        protected DocumentTextExtractor $extractor
    ) {}

    /** Menampilkan halaman basis pengetahuan produk untuk RAG AI (MP-04, CB-01). */
    public function index(Request $request, Product $produk): View
    {
        $this->authorize('view', $produk);

        $documents = $produk->knowledgeDocuments()
            ->with('uploader')
            ->latest()
            ->get();

        return view('manajer_pemasaran.produk.pengetahuan.index', compact('produk', 'documents'));
    }

    /** Mengunggah berkas PDF/DOCX atau teks pengetahuan baru dan mengindeksnya ke Qdrant Vector DB (MP-04). */
    public function store(Request $request, Product $produk): RedirectResponse
    {
        $this->authorize('update', $produk);

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'tipe_dokumen' => ['required', 'in:BROCHURE,FAQ,TERMS,PRICE_LIST,MANUAL'],
            'berlaku_hingga' => ['nullable', 'date'],
            'berkas' => ['nullable', 'file', 'mimes:pdf,docx,txt,md', 'max:10240'], // Maks 10 MB
            'teks_langsung' => ['nullable', 'string', 'max:100000'],
        ]);

        if (!$request->hasFile('berkas') && empty(trim((string)$request->input('teks_langsung')))) {
            return back()->withErrors(['berkas' => 'Harap unggah berkas (PDF/DOCX/TXT) atau masukkan isi teks pengetahuan secara langsung.'])->withInput();
        }

        $content = '';
        $filePath = null;
        $originalName = null;
        $fileSize = null;
        $mimeType = null;

        if ($request->hasFile('berkas')) {
            $file = $request->file('berkas');
            $originalName = $file->getClientOriginalName();
            $fileSize = $file->getSize();
            $mimeType = $file->getMimeType();

            // Simpan berkas ke storage privat
            $storedName = Str::random(24) . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs("knowledge_bases/product_{$produk->id}", $storedName, 'local');

            // Ekstrak teks dokumen
            $content = $this->extractor->extract($file);
        } else {
            $content = trim((string) $request->input('teks_langsung'));
            $mimeType = 'text/plain';
        }

        if (empty(trim($content))) {
            return back()->withErrors(['berkas' => 'Gagal mengekstrak teks dari dokumen atau berkas tidak memuat teks yang dapat dibaca.'])->withInput();
        }

        // Simpan rekaman basis pengetahuan
        $doc = ProductKnowledgeDocument::create([
            'merek_id' => $produk->merek_id,
            'produk_id' => $produk->id,
            'diunggah_oleh' => $request->user()?->id,
            'judul' => $validated['judul'],
            'tipe_dokumen' => $validated['tipe_dokumen'],
            'nama_berkas_asli' => $originalName,
            'jalur_berkas' => $filePath,
            'ukuran_berkas' => $fileSize,
            'tipe_mime' => $mimeType,
            'teks_konten' => $content,
            'status_indeks' => 'menunggu',
            'berlaku_hingga' => $validated['berlaku_hingga'] ?? null,
        ]);

        // Kirim ke FastAPI untuk dipecah menjadi chunk dan diindeks ke Qdrant
        $embedResult = $this->aiService->embedKnowledgeDocument([
            'brand_id' => (string) $produk->merek_id,
            'product_id' => (string) $produk->id,
            'doc_id' => "doc_{$doc->id}",
            'doc_title' => $doc->judul,
            'doc_type' => $doc->tipe_dokumen,
            'content_text' => $content,
            'valid_until' => $doc->berlaku_hingga?->format('Y-m-d'),
        ]);

        if ($embedResult['success'] ?? false) {
            $chunks = $embedResult['data']['chunks_indexed'] ?? 1;
            $doc->update([
                'status_indeks' => 'terindeks',
                'vektor_chunk_count' => $chunks,
                'terakhir_disinkronkan_pada' => now(),
                'pesan_error' => null,
            ]);

            AuditLog::record(
                action: 'embed_knowledge_document',
                auditable: $doc,
                description: "Dokumen pengetahuan '{$doc->judul}' berhasil diindeks ke Qdrant ({$chunks} potongan vektor)."
            );

            return redirect()->back()->with('status', "Dokumen '{$doc->judul}' berhasil diunggah dan diindeks ke AI Vector DB ({$chunks} potongan teks).");
        }

        // Jika integrasi FastAPI offline/gagal
        $errorMsg = $embedResult['error'] ?? 'Layanan FastAPI AI tidak merespons.';
        $doc->update([
            'status_indeks' => 'gagal',
            'pesan_error' => $errorMsg,
        ]);

        return redirect()->back()->with('status_warning', "Dokumen berhasil disimpan secara lokal, namun gagal disinkronkan ke AI Vector DB: {$errorMsg}");
    }

    /** Melakukan sinkronisasi ulang dokumen tertentu ke Qdrant Vector DB (MP-04). */
    public function sync(Request $request, Product $produk, ProductKnowledgeDocument $dokumen): RedirectResponse
    {
        $this->authorize('update', $produk);

        $embedResult = $this->aiService->embedKnowledgeDocument([
            'brand_id' => (string) $produk->merek_id,
            'product_id' => (string) $produk->id,
            'doc_id' => "doc_{$dokumen->id}",
            'doc_title' => $dokumen->judul,
            'doc_type' => $dokumen->tipe_dokumen,
            'content_text' => $dokumen->teks_konten,
            'valid_until' => $dokumen->berlaku_hingga?->format('Y-m-d'),
        ]);

        if ($embedResult['success'] ?? false) {
            $chunks = $embedResult['data']['chunks_indexed'] ?? 1;
            $dokumen->update([
                'status_indeks' => 'terindeks',
                'vektor_chunk_count' => $chunks,
                'terakhir_disinkronkan_pada' => now(),
                'pesan_error' => null,
            ]);

            return redirect()->back()->with('status', "Dokumen '{$dokumen->judul}' berhasil disinkronkan ulang ke Vector DB ({$chunks} chunk).");
        }

        $errorMsg = $embedResult['error'] ?? 'Layanan AI offline.';
        $dokumen->update([
            'status_indeks' => 'gagal',
            'pesan_error' => $errorMsg,
        ]);

        return redirect()->back()->with('status_warning', "Gagal menyinkronkan dokumen ke AI: {$errorMsg}");
    }

    /** Mengindeks seluruh FAQ produk yang ada ke Vector DB sebagai dokumen terstruktur (MP-04). */
    public function syncFaq(Request $request, Product $produk): RedirectResponse
    {
        $this->authorize('update', $produk);

        $faqs = $produk->faq;
        if (empty($faqs) || !is_array($faqs)) {
            return redirect()->back()->with('status_warning', 'Produk ini belum memiliki data FAQ untuk diindeks.');
        }

        $formattedText = "FAQ RESMI PRODUK: {$produk->name}\n\n";
        foreach ($faqs as $item) {
            if (!empty($item['question']) && !empty($item['answer'])) {
                $formattedText .= "Tanya: {$item['question']}\nJawab: {$item['answer']}\n\n";
            }
        }

        $docTitle = "FAQ Resmi - {$produk->name}";
        $doc = ProductKnowledgeDocument::updateOrCreate(
            [
                'produk_id' => $produk->id,
                'tipe_dokumen' => 'FAQ',
                'judul' => $docTitle,
            ],
            [
                'merek_id' => $produk->merek_id,
                'diunggah_oleh' => $request->user()?->id,
                'teks_konten' => $formattedText,
                'tipe_mime' => 'text/plain',
                'status_indeks' => 'menunggu',
            ]
        );

        $embedResult = $this->aiService->embedKnowledgeDocument([
            'brand_id' => (string) $produk->merek_id,
            'product_id' => (string) $produk->id,
            'doc_id' => "doc_{$doc->id}",
            'doc_title' => $docTitle,
            'doc_type' => 'FAQ',
            'content_text' => $formattedText,
        ]);

        if ($embedResult['success'] ?? false) {
            $chunks = $embedResult['data']['chunks_indexed'] ?? 1;
            $doc->update([
                'status_indeks' => 'terindeks',
                'vektor_chunk_count' => $chunks,
                'terakhir_disinkronkan_pada' => now(),
                'pesan_error' => null,
            ]);

            return redirect()->back()->with('status', "Seluruh FAQ produk berhasil diindeks ke AI Chatbot Vector DB ({$chunks} chunk).");
        }

        $errorMsg = $embedResult['error'] ?? 'Layanan AI offline.';
        $doc->update(['status_indeks' => 'gagal', 'pesan_error' => $errorMsg]);

        return redirect()->back()->with('status_warning', "FAQ disimpan, namun gagal disinkronkan ke AI: {$errorMsg}");
    }

    /** Menghapus dokumen pengetahuan dan membersihkan vektor embedding-nya di Qdrant (MP-04). */
    public function destroy(Request $request, Product $produk, ProductKnowledgeDocument $dokumen): RedirectResponse
    {
        $this->authorize('update', $produk);

        // Hapus embedding di Qdrant jika sebelumnya terindeks
        $this->aiService->deleteKnowledgeDocument([
            'brand_id' => (string) $produk->merek_id,
            'product_id' => (string) $produk->id,
            'doc_id' => "doc_{$dokumen->id}",
        ]);

        // Hapus berkas fisik jika ada
        if ($dokumen->jalur_berkas && Storage::disk('local')->exists($dokumen->jalur_berkas)) {
            Storage::disk('local')->delete($dokumen->jalur_berkas);
        }

        $title = $dokumen->judul;
        $dokumen->delete();

        AuditLog::record(
            action: 'delete_knowledge_document',
            auditable: $produk,
            description: "Menghapus dokumen pengetahuan '{$title}' dari produk {$produk->name}."
        );

        return redirect()->back()->with('status', "Dokumen '{$title}' dan seluruh data vektornya di AI berhasil dihapus.");
    }
}

