@extends('layouts.app')

@section('title', 'Hubungi Kami - Konsultasi & Layanan Resmi PT. Razen Smart Service')
@section('meta_description', 'Hubungi tim operasional PT. Razen Smart Service. Dapatkan informasi detail mengenai produk, kemitraan layanan, dan konsultasi operasional bisnis terpadu.')

@section('content')
<x-header />

<main class="min-h-screen pt-28 sm:pt-32 pb-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Header Halaman --}}
        <div class="max-w-3xl mb-8 sm:mb-10">
            <h1 class="text-3xl sm:text-4xl font-extrabold text-[#07194F] tracking-tight mb-2">
                Hubungi Kami
            </h1>
            <p class="text-base text-slate-600">
                Konsultasi dan layanan informasi resmi PT. Razen Smart Service.
            </p>
        </div>

        {{-- Flash Feedback Sukses Nyata Setelah Backend Memproses --}}
        @if(session('success'))
            <div class="mb-8 p-4 sm:p-5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-start gap-3 shadow-xs">
                <svg class="w-6 h-6 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div class="text-sm">
                    <strong class="font-bold block mb-0.5">Permintaan Berhasil Terkirim!</strong>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        {{-- Grid 2 Kolom: Kiri Info Resmi, Kanan Formulir --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
            
            {{-- KOLOM KIRI: Informasi Kontak Resmi --}}
            <div class="lg:col-span-5 space-y-6">
                
                <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-6">
                    <h2 class="text-lg font-bold text-[#07194F] border-b border-slate-100 pb-3">
                        Kantor Operasional & Informasi
                    </h2>

                    {{-- Alamat --}}
                    <div class="flex items-start gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-[#1D2F8C]/10 flex items-center justify-center shrink-0 text-[#1D2F8C]">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div>
                            <span class="block text-xs font-semibold text-slate-400 uppercase tracking-wider">Alamat Kantor</span>
                            <p class="text-sm font-medium text-slate-800 mt-1 leading-relaxed">
                                Kantor Pojok, Jl. Kusbini No. H55, Klitren, Kec. Gondokusuman, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55222
                            </p>
                        </div>
                    </div>

                    {{-- WhatsApp & Telepon --}}
                    <div class="flex items-start gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center shrink-0 text-emerald-600">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/>
                            </svg>
                        </div>
                        <div>
                            <span class="block text-xs font-semibold text-slate-400 uppercase tracking-wider">WhatsApp & Telepon Resmi</span>
                            <a href="https://wa.me/6281225888805" target="_blank" rel="noopener noreferrer" class="text-sm font-semibold text-[#1D2F8C] hover:underline mt-1 block">
                                +62 812-2588-8805
                            </a>
                        </div>
                    </div>

                    {{-- Email --}}
                    <div class="flex items-start gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center shrink-0 text-[#1D2F8C]">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <span class="block text-xs font-semibold text-slate-400 uppercase tracking-wider">Email Korespondensi</span>
                            <a href="mailto:official@razen.co.id" class="text-sm font-semibold text-[#1D2F8C] hover:underline mt-1 block">
                                official@razen.co.id
                            </a>
                        </div>
                    </div>

                    {{-- Jam Operasional --}}
                    <div class="flex items-start gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-purple-50 flex items-center justify-center shrink-0 text-purple-700">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <span class="block text-xs font-semibold text-slate-400 uppercase tracking-wider">Waktu Pelayanan</span>
                            <p class="text-sm font-medium text-slate-800 mt-1">
                                Senin – Jumat: 08:30 – 17:00 WIB
                            </p>
                        </div>
                    </div>

                </div>

            </div>

            {{-- KOLOM KANAN: Formulir Kontak Nyata --}}
            <div class="lg:col-span-7">
                <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 lg:p-10 shadow-xs">
                    <h2 class="text-xl font-bold text-[#07194F] mb-1">
                        Kirimkan Pesan atau Penawaran
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500 mb-6">
                        Silakan isi formulir di bawah ini. Tim kami akan segera menindaklanjuti pesan Anda.
                    </p>

                    <form action="{{ route('landing.kontak.store') }}" method="POST" class="space-y-4 sm:space-y-5">
                        @csrf

                        <div>
                            <label for="nama" class="block text-xs font-semibold text-slate-700">Nama Lengkap *</label>
                            <input
                                type="text"
                                id="nama"
                                name="nama"
                                value="{{ old('nama') }}"
                                required
                                placeholder="Contoh: Hendra Wijaya"
                                class="mt-1.5 w-full rounded-xl border {{ $errors->has('nama') ? 'border-red-400 bg-red-50/30' : 'border-slate-200' }} px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-[#1D2F8C] focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
                            >
                            @error('nama')
                                <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="email" class="block text-xs font-semibold text-slate-700">Alamat Email *</label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    placeholder="Contoh: hendra@perusahaan.com"
                                    class="mt-1.5 w-full rounded-xl border {{ $errors->has('email') ? 'border-red-400 bg-red-50/30' : 'border-slate-200' }} px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-[#1D2F8C] focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
                                >
                                @error('email')
                                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="telepon" class="block text-xs font-semibold text-slate-700">Nomor Telepon / WhatsApp *</label>
                                <input
                                    type="text"
                                    id="telepon"
                                    name="telepon"
                                    value="{{ old('telepon') }}"
                                    required
                                    placeholder="Contoh: 08123456789"
                                    class="mt-1.5 w-full rounded-xl border {{ $errors->has('telepon') ? 'border-red-400 bg-red-50/30' : 'border-slate-200' }} px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-[#1D2F8C] focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
                                >
                                @error('telepon')
                                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="pesan" class="block text-xs font-semibold text-slate-700">Rincian Kebutuhan atau Pertanyaan *</label>
                            <textarea
                                id="pesan"
                                name="pesan"
                                rows="4"
                                required
                                placeholder="Jelaskan jenis layanan atau kebutuhan bisnis Anda..."
                                class="mt-1.5 w-full rounded-xl border {{ $errors->has('pesan') ? 'border-red-400 bg-red-50/30' : 'border-slate-200' }} px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-[#1D2F8C] focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
                            >{{ old('pesan') }}</textarea>
                            @error('pesan')
                                <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="pt-2">
                            <button
                                type="submit"
                                class="w-full sm:w-auto inline-flex items-center justify-center rounded-xl bg-[#1D2F8C] px-8 py-3.5 text-sm font-semibold text-white transition-all hover:bg-[#17266F] hover:shadow-md focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] focus:ring-offset-2 cursor-pointer"
                            >
                                Kirim Pesan Sekarang
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>

    </div>
</main>

<x-footer />
<x-widget-chatbot />
@endsection
