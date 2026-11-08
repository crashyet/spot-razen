@extends('layouts.app')

@section('title', 'Hubungi Kami - Konsultasi & Layanan Resmi PT. Razen Smart Service')
@section('meta_description', 'Hubungi tim operasional PT. Razen Smart Service. Dapatkan informasi detail mengenai produk, kemitraan layanan, dan konsultasi operasional bisnis terpadu.')

@section('content')
<x-header />

<main class="min-h-screen pt-28 sm:pt-32 pb-20 bg-slate-50 dark:bg-[#090A0D] transition-colors duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Flash Feedback Sukses Nyata Setelah Backend Memproses (D02) --}}
        @if(session('success') || session('status_kontak'))
            <div class="mb-8 p-4 sm:p-5 rounded-2xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 flex items-start gap-3 shadow-xs">
                <svg class="w-6 h-6 text-emerald-600 dark:text-emerald-400 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div class="text-sm">
                    <strong class="font-bold block mb-0.5">Permintaan Berhasil Terkirim!</strong>
                    {{ session('success') ?? session('status_kontak') }}
                </div>
            </div>
        @endif

        {{-- Grid Dua Kolom: Formulir Pesan & Kartu Panel Solid Navy --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-stretch">

            {{-- Kolom Kiri: Formulir Pesan Kontak --}}
            <div class="lg:col-span-7 flex flex-col justify-between bg-white dark:bg-[#0E172B] rounded-3xl border border-slate-200/90 dark:border-slate-800 p-6 sm:p-8 lg:p-10 shadow-xs transition-colors">
                <div>
                    {{-- Header Formulir --}}
                    <span class="block text-xs font-semibold uppercase tracking-wider text-[#1D2F8C] dark:text-[#60A5FA] mb-2">
                        HUBUNGI KAMI
                    </span>
                    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight text-slate-900 dark:text-white mb-3">
                        Komunikasi Lancar, Solusi Terintegrasi.
                    </h1>
                    <p class="text-slate-600 dark:text-slate-300 text-sm sm:text-base max-w-xl mb-6">
                        Hubungi tim kami untuk konsultasi dan solusi operasional bisnis Anda.
                    </p>

                    {{-- Formulir Kontak Resmi --}}
                    <form action="{{ route('landing.kontak.store') }}" method="POST" class="space-y-4">
                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="nama" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
                                    Nama Lengkap *
                                </label>
                                <input
                                    type="text"
                                    id="nama"
                                    name="nama"
                                    value="{{ old('nama') }}"
                                    required
                                    placeholder="Contoh: Hendra Wijaya"
                                    class="w-full rounded-xl bg-slate-50/70 dark:bg-slate-900 border {{ $errors->has('nama') ? 'border-rose-300 dark:border-rose-500/80 bg-rose-50/30 dark:bg-rose-950/20' : 'border-slate-300 dark:border-slate-700' }} px-3.5 py-2.5 text-sm text-[#0F172A] dark:text-slate-100 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:bg-white dark:focus:bg-slate-900 focus:border-[#1D2F8C] dark:focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-[#1D2F8C] dark:focus:ring-blue-500 transition"
                                >
                                @error('nama')
                                    <p class="text-xs text-rose-600 dark:text-rose-400 mt-1 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="telepon" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
                                    Nomor Telepon / WhatsApp *
                                </label>
                                <input
                                    type="tel"
                                    id="telepon"
                                    name="telepon"
                                    value="{{ old('telepon') }}"
                                    required
                                    placeholder="Contoh: 08123456789"
                                    class="w-full rounded-xl bg-slate-50/70 dark:bg-slate-900 border {{ $errors->has('telepon') ? 'border-rose-300 dark:border-rose-500/80 bg-rose-50/30 dark:bg-rose-950/20' : 'border-slate-300 dark:border-slate-700' }} px-3.5 py-2.5 text-sm text-[#0F172A] dark:text-slate-100 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:bg-white dark:focus:bg-slate-900 focus:border-[#1D2F8C] dark:focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-[#1D2F8C] dark:focus:ring-blue-500 transition"
                                >
                                @error('telepon')
                                    <p class="text-xs text-rose-600 dark:text-rose-400 mt-1 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label for="email" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
                                    Alamat Email *
                                </label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    placeholder="Contoh: hendra@perusahaan.com"
                                    class="w-full rounded-xl bg-slate-50/70 dark:bg-slate-900 border {{ $errors->has('email') ? 'border-rose-300 dark:border-rose-500/80 bg-rose-50/30 dark:bg-rose-950/20' : 'border-slate-300 dark:border-slate-700' }} px-3.5 py-2.5 text-sm text-[#0F172A] dark:text-slate-100 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:bg-white dark:focus:bg-slate-900 focus:border-[#1D2F8C] dark:focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-[#1D2F8C] dark:focus:ring-blue-500 transition"
                                >
                                @error('email')
                                    <p class="text-xs text-rose-600 dark:text-rose-400 mt-1 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label for="subjek" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
                                    Subjek Pesan
                                </label>
                                <input
                                    type="text"
                                    id="subjek"
                                    name="subjek"
                                    value="{{ old('subjek') }}"
                                    placeholder="Topik atau Kebutuhan Layanan"
                                    class="w-full rounded-xl bg-slate-50/70 dark:bg-slate-900 border {{ $errors->has('subjek') ? 'border-rose-300 dark:border-rose-500/80 bg-rose-50/30 dark:bg-rose-950/20' : 'border-slate-300 dark:border-slate-700' }} px-3.5 py-2.5 text-sm text-[#0F172A] dark:text-slate-100 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:bg-white dark:focus:bg-slate-900 focus:border-[#1D2F8C] dark:focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-[#1D2F8C] dark:focus:ring-blue-500 transition"
                                >
                                @error('subjek')
                                    <p class="text-xs text-rose-600 dark:text-rose-400 mt-1 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label for="pesan" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
                                    Isi Pesan *
                                </label>
                                <textarea
                                    id="pesan"
                                    name="pesan"
                                    rows="4"
                                    required
                                    placeholder="Tuliskan pesan atau pertanyaan Anda di sini..."
                                    class="w-full rounded-xl bg-slate-50/70 dark:bg-slate-900 border {{ $errors->has('pesan') ? 'border-rose-300 dark:border-rose-500/80 bg-rose-50/30 dark:bg-rose-950/20' : 'border-slate-300 dark:border-slate-700' }} px-3.5 py-2.5 text-sm text-[#0F172A] dark:text-slate-100 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:bg-white dark:focus:bg-slate-900 focus:border-[#1D2F8C] dark:focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-[#1D2F8C] dark:focus:ring-blue-500 transition"
                                >{{ old('pesan') }}</textarea>
                                @error('pesan')
                                    <p class="text-xs text-rose-600 dark:text-rose-400 mt-1 font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- Tombol Kirim Pesan --}}
                        <div class="pt-2">
                            <button
                                type="submit"
                                class="flex items-center justify-center gap-2 bg-[#1D2F8C] dark:bg-blue-600 hover:bg-[#15236b] dark:hover:bg-blue-700 text-white font-semibold text-sm px-8 py-3.5 rounded-xl shadow-md transition-all w-full sm:w-auto cursor-pointer"
                            >
                                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                <span>Kirim Pesan</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Kolom Kanan: Kartu Informasi Kontak Solid Navy --}}
            <div class="lg:col-span-5">
                <div class="bg-[#1D2F8C] text-white rounded-3xl border border-transparent dark:border-slate-800 p-6 sm:p-8 lg:p-10 flex flex-col justify-between h-full shadow-xl">
                    {{-- Bagian Atas Kartu Kontak --}}
                    <div>
                        <span class="block text-blue-200 text-xs font-semibold uppercase tracking-wider mb-2">
                            INFORMASI KONTAK
                        </span>
                        <h2 class="text-2xl font-bold text-white mb-6 pb-6 border-b border-white/15">
                            Layanan Dukungan & Kemitraan
                        </h2>

                        {{-- Daftar Informasi Kontak --}}
                        <div class="space-y-6">
                            {{-- Kantor Utama --}}
                            <div class="flex items-start gap-3.5">
                                <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                </div>
                                <div>
                                    <span class="block text-xs font-semibold uppercase tracking-wider text-blue-200">
                                        Kantor Operasional
                                    </span>
                                    <p class="text-sm font-medium text-white leading-relaxed mt-0.5">
                                        Kantor Pojok, Jl. Kusbini No. H55, Klitren, Kec. Gondokusuman, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55222
                                    </p>
                                </div>
                            </div>

                            {{-- Email Dukungan --}}
                            <div class="flex items-start gap-3.5">
                                <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <div>
                                    <span class="block text-xs font-semibold uppercase tracking-wider text-blue-200">
                                        Surel Bantuan
                                    </span>
                                    <p class="text-sm font-medium text-white leading-relaxed mt-0.5">
                                        <a href="mailto:official@razen.co.id" class="text-white hover:underline">official@razen.co.id</a> / <a href="mailto:support@smartservice.id" class="text-white hover:underline">support@smartservice.id</a>
                                    </p>
                                </div>
                            </div>

                            {{-- Layanan Pelanggan --}}
                            <div class="flex items-start gap-3.5">
                                <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                </div>
                                <div>
                                    <span class="block text-xs font-semibold uppercase tracking-wider text-blue-200">
                                        Hubungi Kami
                                    </span>
                                    <p class="text-sm font-medium text-white leading-relaxed mt-0.5">
                                        <a href="https://wa.me/6281225888805" target="_blank" rel="noopener noreferrer" class="text-white hover:underline">+62 812-2588-8805</a> / +62 21 2002 2012 (Senin &ndash; Jumat, 08.00 &ndash; 17.00 WIB)
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Bagian Bawah Kartu Kontak (Footer Sosial Media) --}}
                    <div class="pt-6 border-t border-white/15 flex items-center justify-between mt-8">
                        <span class="text-sm text-blue-200 font-medium">Ikuti kami:</span>
                        <div class="flex items-center gap-2">
                            {{-- Facebook --}}
                            <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="flex items-center justify-center w-8 h-8 rounded-full bg-white/15 text-white hover:bg-white hover:text-[#1D2F8C] transition-all">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            </a>
                            {{-- X / Twitter --}}
                            <a href="https://x.com" target="_blank" rel="noopener noreferrer" aria-label="X" class="flex items-center justify-center w-8 h-8 rounded-full bg-white/15 text-white hover:bg-white hover:text-[#1D2F8C] transition-all">
                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                            </a>
                            {{-- Instagram --}}
                            <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="flex items-center justify-center w-8 h-8 rounded-full bg-white/15 text-white hover:bg-white hover:text-[#1D2F8C] transition-all">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            </a>
                            {{-- YouTube --}}
                            <a href="https://youtube.com" target="_blank" rel="noopener noreferrer" aria-label="YouTube" class="flex items-center justify-center w-8 h-8 rounded-full bg-white/15 text-white hover:bg-white hover:text-[#1D2F8C] transition-all">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
</main>

<x-footer />
<x-widget-chatbot />
@endsection
