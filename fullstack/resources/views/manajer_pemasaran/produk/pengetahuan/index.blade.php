@extends('layouts.dashboard')

@section('title', 'Basis Pengetahuan AI - ' . $produk->name)
@section('header-title', 'Basis Pengetahuan AI Produk')

@section('content')
<div class="space-y-5 max-w-6xl mx-auto">
    {{-- Header & Navigasi --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-1 border-b border-[#E2E8F0]">
        <div>
            <div class="flex items-center gap-2.5">
                <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[#0F172A]">
                    Basis Pengetahuan AI (RAG)
                </h2>
                <span class="px-2.5 py-0.5 rounded-md text-xs font-semibold bg-[#EAF0FF] text-[#1D2F8C] border border-[#d5e2ff]">
                    {{ $produk->name }}
                </span>
            </div>
            <p class="mt-1 text-xs sm:text-sm text-[#64748B]">
                Kelola dokumen brosur, FAQ, dan panduan produk yang diindeks ke Qdrant Vector DB untuk Chatbot WhatsApp (MP-04, CB-01).
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a
                href="{{ route('manajer_pemasaran.produk.show', $produk) }}"
                class="px-3.5 py-1.5 text-xs font-semibold rounded-lg bg-white border border-[#CBD5E1] text-[#0F172A] hover:bg-slate-50 transition-colors"
            >
                ← Kembali ke Produk
            </a>
            @if(!empty($produk->faq))
                <form action="{{ route('manajer_pemasaran.produk.pengetahuan.sync-faq', $produk) }}" method="POST">
                    @csrf
                    <button
                        type="submit"
                        class="px-3.5 py-1.5 text-xs font-semibold rounded-lg bg-emerald-600 text-white hover:bg-emerald-700 transition-colors cursor-pointer"
                        title="Indeks seluruh FAQ produk yang ada ke Vector DB"
                    >
                        ⚡ Sinkronkan FAQ ke AI
                    </button>
                </form>
            @endif
        </div>
    </div>

    {{-- Notifikasi --}}
    @if(session('status'))
        <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs sm:text-sm text-emerald-800 flex items-center justify-between">
            <span>✅ {{ session('status') }}</span>
        </div>
    @endif

    @if(session('status_warning'))
        <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-xs sm:text-sm text-amber-900 flex items-center justify-between">
            <span>⚠️ {{ session('status_warning') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-xs text-red-800 space-y-1">
            <strong>Terjadi kesalahan validasi:</strong>
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Kartu Ringkasan Metrik Knowledge Base --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        <div class="p-4 rounded-xl bg-white border border-[#E2E8F0] shadow-xs">
            <span class="text-[11px] font-bold text-[#64748B] uppercase tracking-wider block">Total Dokumen</span>
            <span class="text-2xl font-bold text-[#0F172A] mt-1 block">{{ $documents->count() }}</span>
        </div>
        <div class="p-4 rounded-xl bg-white border border-[#E2E8F0] shadow-xs">
            <span class="text-[11px] font-bold text-[#64748B] uppercase tracking-wider block">Dokumen Terindeks di AI</span>
            <span class="text-2xl font-bold text-emerald-600 mt-1 block">
                {{ $documents->where('status_indeks', 'terindeks')->count() }}
            </span>
        </div>
        <div class="p-4 rounded-xl bg-white border border-[#E2E8F0] shadow-xs">
            <span class="text-[11px] font-bold text-[#64748B] uppercase tracking-wider block">Total Potongan Vektor (Chunks)</span>
            <span class="text-2xl font-bold text-[#1D2F8C] mt-1 block">
                {{ $documents->sum('vektor_chunk_count') }}
            </span>
        </div>
    </div>

    {{-- Formulir Unggah Dokumen Baru --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 sm:p-5 shadow-xs space-y-4">
        <div class="border-b border-[#E2E8F0] pb-3">
            <h3 class="text-sm font-bold text-[#0F172A]">Unggah Materi Pengetahuan Baru</h3>
            <p class="text-xs text-[#64748B] mt-0.5">
                Unggah dokumen PDF brosur, file Word (.docx), berkas teks (.txt/.md), atau ketik teks langsung. Sistem akan mengekstrak isinya dan mengirimkannya ke FastAPI untuk diindeks ke Qdrant.
            </p>
        </div>

        <form action="{{ route('manajer_pemasaran.produk.pengetahuan.store', $produk) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label for="judul" class="block text-xs font-bold text-[#0F172A] mb-1">
                        Judul Dokumen <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        name="judul"
                        id="judul"
                        value="{{ old('judul') }}"
                        required
                        placeholder="Contoh: Brosur Lengkap Paket Umroh Ramadhan 2026.pdf"
                        class="w-full px-3 py-2 text-xs rounded-lg border border-[#CBD5E1] focus:ring-2 focus:ring-[#1D2F8C] focus:border-transparent outline-none"
                    >
                </div>

                <div>
                    <label for="tipe_dokumen" class="block text-xs font-bold text-[#0F172A] mb-1">
                        Tipe Materi <span class="text-red-500">*</span>
                    </label>
                    <select
                        name="tipe_dokumen"
                        id="tipe_dokumen"
                        required
                        class="w-full px-3 py-2 text-xs rounded-lg border border-[#CBD5E1] focus:ring-2 focus:ring-[#1D2F8C] focus:border-transparent outline-none bg-white"
                    >
                        <option value="BROCHURE" {{ old('tipe_dokumen') === 'BROCHURE' ? 'selected' : '' }}>Brosur & Katalog</option>
                        <option value="FAQ" {{ old('tipe_dokumen') === 'FAQ' ? 'selected' : '' }}>FAQ & Tanya Jawab</option>
                        <option value="PRICE_LIST" {{ old('tipe_dokumen') === 'PRICE_LIST' ? 'selected' : '' }}>Daftar Harga / Paket</option>
                        <option value="TERMS" {{ old('tipe_dokumen') === 'TERMS' ? 'selected' : '' }}>Syarat & Ketentuan</option>
                        <option value="MANUAL" {{ old('tipe_dokumen') === 'MANUAL' ? 'selected' : '' }}>Panduan Teknis / Manual</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="berkas" class="block text-xs font-bold text-[#0F172A] mb-1">
                        Unggah Berkas (PDF, DOCX, TXT, MD)
                    </label>
                    <input
                        type="file"
                        name="berkas"
                        id="berkas"
                        accept=".pdf,.docx,.txt,.md"
                        class="w-full px-3 py-1.5 text-xs rounded-lg border border-[#CBD5E1] file:mr-3 file:py-1 file:px-2.5 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-[#EAF0FF] file:text-[#1D2F8C] hover:file:bg-[#dbe6fd] cursor-pointer"
                    >
                    <p class="text-[11px] text-[#64748B] mt-1">Maksimal ukuran berkas 10 MB. Teks akan diekstrak otomatis.</p>
                </div>

                <div>
                    <label for="berlaku_hingga" class="block text-xs font-bold text-[#0F172A] mb-1">
                        Masa Berlaku Pengetahuan (Opsional)
                    </label>
                    <input
                        type="date"
                        name="berlaku_hingga"
                        id="berlaku_hingga"
                        value="{{ old('berlaku_hingga') }}"
                        class="w-full px-3 py-2 text-xs rounded-lg border border-[#CBD5E1] focus:ring-2 focus:ring-[#1D2F8C] focus:border-transparent outline-none bg-white"
                    >
                    <p class="text-[11px] text-[#64748B] mt-1">Kosongkan jika materi berlaku permanen tanpa tanggal kedaluwarsa.</p>
                </div>
            </div>

            <div>
                <label for="teks_langsung" class="block text-xs font-bold text-[#0F172A] mb-1">
                    Atau Masukkan Isi Teks Pengetahuan Langsung (Opsional jika mengunggah berkas)
                </label>
                <textarea
                    name="teks_langsung"
                    id="teks_langsung"
                    rows="4"
                    placeholder="Tuliskan informasi penting seputar produk, syarat dokumen, fasilitas kamar, atau tata cara pemesanan yang ingin dipahami oleh Chatbot AI..."
                    class="w-full px-3 py-2 text-xs rounded-lg border border-[#CBD5E1] focus:ring-2 focus:ring-[#1D2F8C] focus:border-transparent outline-none"
                >{{ old('teks_langsung') }}</textarea>
            </div>

            <div class="flex justify-end pt-2">
                <button
                    type="submit"
                    class="px-4 py-2 text-xs font-semibold rounded-lg bg-[#1D2F8C] text-white hover:bg-[#17266F] transition-colors cursor-pointer flex items-center gap-1.5"
                >
                    <span>🚀 Unggah & Indeks ke Vector DB AI</span>
                </button>
            </div>
        </form>
    </div>

    {{-- Daftar Dokumen Pengetahuan Terdaftar --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
        <div class="p-4 border-b border-[#E2E8F0] flex items-center justify-between">
            <h3 class="text-sm font-bold text-[#0F172A]">Daftar Dokumen Pengetahuan Terdaftar</h3>
            <span class="text-xs text-[#64748B]">{{ $documents->count() }} dokumen</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-[#0F172A]">
                <thead class="bg-[#F8FAFC] text-[11px] font-bold text-[#64748B] uppercase tracking-wider border-b border-[#E2E8F0]">
                    <tr>
                        <th class="py-3 px-4">Judul & Tipe Materi</th>
                        <th class="py-3 px-4">Sumber / Berkas</th>
                        <th class="py-3 px-4">Status Vektor Qdrant</th>
                        <th class="py-3 px-4">Terakhir Sinkron</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse($documents as $doc)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="py-3 px-4">
                                <span class="font-bold text-[#0F172A] block">{{ $doc->judul }}</span>
                                <span class="inline-block mt-0.5 px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-[#475569]">
                                    {{ $doc->tipe_dokumen }}
                                </span>
                                @if($doc->berlaku_hingga)
                                    <span class="text-[10px] text-[#64748B] ml-1">
                                        (Berlaku s/d {{ $doc->berlaku_hingga->format('d/m/Y') }})
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                @if($doc->nama_berkas_asli)
                                    <span class="font-mono text-[11px] text-[#1D2F8C] block truncate max-w-[200px]">
                                        📄 {{ $doc->nama_berkas_asli }}
                                    </span>
                                    <span class="text-[10px] text-[#64748B]">
                                        {{ number_format(($doc->ukuran_berkas ?? 0) / 1024, 1) }} KB
                                    </span>
                                @else
                                    <span class="text-[#64748B] italic">Teks Langsung</span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                @if($doc->status_indeks === 'terindeks')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Terindeks ({{ $doc->vektor_chunk_count }} chunk)
                                    </span>
                                @elseif($doc->status_indeks === 'menunggu')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                        Menunggu Indeks
                                    </span>
                                @else
                                    <div>
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-red-50 text-red-700 border border-red-200">
                                            Gagal
                                        </span>
                                        @if($doc->pesan_error)
                                            <p class="text-[10px] text-red-600 mt-0.5 max-w-[200px] truncate" title="{{ $doc->pesan_error }}">
                                                {{ $doc->pesan_error }}
                                            </p>
                                        @endif
                                    </div>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-[#64748B]">
                                {{ $doc->terakhir_disinkronkan_pada ? $doc->terakhir_disinkronkan_pada->format('d M Y, H:i') : 'Belum pernah' }}
                            </td>
                            <td class="py-3 px-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <form action="{{ route('manajer_pemasaran.produk.pengetahuan.sync', [$produk, $doc]) }}" method="POST">
                                        @csrf
                                        <button
                                            type="submit"
                                            class="px-2.5 py-1 text-[11px] font-semibold rounded bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#dbe6fd] transition-colors cursor-pointer"
                                            title="Kirim ulang berkas ke Qdrant Vector DB"
                                        >
                                            🔄 Sinkron Ulang
                                        </button>
                                    </form>

                                    <form action="{{ route('manajer_pemasaran.produk.pengetahuan.destroy', [$produk, $doc]) }}" method="POST" data-confirm="Hapus dokumen ini dan seluruh data vektornya dari AI?">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="px-2.5 py-1 text-[11px] font-semibold rounded bg-red-50 text-red-600 hover:bg-red-100 transition-colors cursor-pointer"
                                            title="Hapus dokumen"
                                        >
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-[#64748B]">
                                <div class="max-w-sm mx-auto space-y-1">
                                    <span class="text-2xl block">📚</span>
                                    <p class="font-semibold text-[#0F172A]">Belum Ada Dokumen Pengetahuan</p>
                                    <p class="text-xs">Unggah brosur atau materi panduan produk agar Chatbot AI dapat menjawab pertanyaan pelanggan secara cerdas dan akurat.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

