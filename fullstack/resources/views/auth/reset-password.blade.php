@extends('layouts.app')

@section('title', __('auth.reset_meta_title'))
@section('meta_description', __('auth.reset_meta_description'))

@section('content')
<main class="relative min-h-screen min-h-[100dvh] w-full flex flex-col justify-between bg-[#f4f7fe] overflow-x-hidden selection:bg-[#006dff] selection:text-white">

    {{-- Background Dekoratif: Pastel Identik Kartu Produk (#f4f7fe) dengan Efek Mengilap Lembut di Kanan Bawah --}}
    <div class="pointer-events-none absolute inset-0 z-0 overflow-hidden" aria-hidden="true">
        {{-- Warna Dasar Pastel Identik Kartu Produk (#f4f7fe) --}}
        <div class="absolute inset-0 bg-[#f4f7fe]"></div>

        {{-- Efek Mengilap Halus di Pojok Kanan Bawah (Radial Gradient Putih Kebiruan Opacity Rendah) --}}
        <div class="absolute bottom-0 right-0 w-[55vw] h-[55vh] max-w-[700px] max-h-[600px] bg-[radial-gradient(ellipse_at_bottom_right,rgba(255,255,255,0.85)_0%,rgba(212,223,248,0.45)_35%,transparent_70%)]"></div>

        {{-- Pola Grid Kotak Samar Minimalis --}}
        <div class="absolute inset-0 bg-[linear-gradient(to_right,rgba(14,65,151,0.03)_1px,transparent_1px),linear-gradient(to_bottom,rgba(14,65,151,0.03)_1px,transparent_1px)] bg-[size:85px_85px] sm:bg-[size:105px_105px]"></div>
    </div>

    {{-- Header Minimalis: Logo RazenFlow di Kiri & Language Switcher di Kanan --}}
    @php
        $currentLocale = app()->getLocale();
        $targetLocale = $currentLocale === 'en' ? 'id' : 'en';
    @endphp
    <header class="relative z-20 w-full px-5 sm:px-10 lg:px-14 py-5 sm:py-7 flex items-center justify-between">
        {{-- Kiri: Logo Resmi RazenFlow --}}
        <a href="{{ route('landing') }}" class="inline-flex items-center group focus:outline-none" aria-label="RazenFlow Beranda">
            <img src="{{ asset('images/branding/RazenFlow_logo_background_removed.png') }}"
                 alt="RazenFlow"
                 class="h-8 sm:h-9 w-auto object-contain transition-transform group-hover:scale-102">
        </a>

        {{-- Kanan: Language Switcher ID/EN --}}
        <a href="{{ route('locale.switch', $targetLocale) }}"
           id="language-switcher-btn"
           class="inline-flex items-center gap-2 h-9 px-3 sm:px-3.5 rounded-full border border-[#d4dff8] bg-white/90 hover:bg-white text-xs font-semibold text-[#0e4197] hover:text-[#006dff] hover:border-[#006dff]/40 backdrop-blur-xs transition-all duration-200 shadow-2xs focus:outline-none cursor-pointer"
           title="{{ $currentLocale === 'en' ? __('auth.switch_to_id') : __('auth.switch_to_en') }}"
           aria-label="{{ $currentLocale === 'en' ? __('auth.switch_to_id') : __('auth.switch_to_en') }}">
            @if($currentLocale === 'en')
                <img src="{{ asset('images/flags/en.svg') }}" alt="English" class="w-4 h-4 rounded-full object-cover shrink-0 shadow-2xs">
                <span class="tracking-wider font-bold">EN</span>
            @else
                <img src="{{ asset('images/flags/id.svg') }}" alt="Bahasa Indonesia" class="w-4 h-4 rounded-full object-cover shrink-0 shadow-2xs">
                <span class="tracking-wider font-bold">ID</span>
            @endif
            <svg class="h-3 w-3 text-[#4e5f76]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
        </a>
    </header>

    {{-- Area Formulir Buat Kata Sandi Baru di Tengah --}}
    <div class="relative z-10 flex-1 flex items-center justify-center px-4 py-6 sm:py-10">
        <div class="w-full max-w-[460px] sm:max-w-[480px] bg-white rounded-3xl sm:rounded-[28px] border border-[#d4dff8] p-7 sm:p-10 shadow-[0_12px_36px_rgba(14,65,151,0.08)]">

            {{-- Header Kartu: Judul dan Deskripsi --}}
            <div class="text-center">
                <h1 class="text-2xl sm:text-[26px] font-extrabold tracking-tight text-[#07194F]">
                    {{ __('auth.reset_password_title') }}
                </h1>
                <p class="mt-2 text-xs sm:text-sm text-[#4e5f76] leading-relaxed max-w-[340px] mx-auto">
                    {{ __('auth.reset_password_desc') }}
                </p>
            </div>

            {{-- Notifikasi Error Validasi / Token Tidak Valid --}}
            @if ($errors->any())
                <div class="mt-5 rounded-xl border border-rose-200 bg-rose-50 p-3.5 text-xs text-rose-800 flex items-start gap-2.5" role="alert">
                    <svg class="h-4 w-4 shrink-0 text-rose-600 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            {{-- Formulir Reset Kata Sandi --}}
            <form id="reset-password-form" method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-4">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                {{-- Field Email --}}
                <div>
                    <label for="email" class="block text-xs sm:text-sm font-semibold text-[#07194F] mb-1.5">
                        {{ __('auth.email_label') }}
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', $email ?? request('email')) }}"
                            required
                            autocomplete="email"
                            placeholder="{{ __('auth.email_placeholder') }}"
                            class="w-full h-11 sm:h-12 pl-10 pr-4 rounded-xl border @error('email') border-red-400 bg-red-50/20 @else border-[#d4dff8] bg-white @enderror text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#006dff] focus:ring-2 focus:ring-[#006dff]/20 transition-all outline-none"
                        >
                    </div>
                    @error('email')
                        <p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Field Kata Sandi Baru --}}
                <div>
                    <label for="password" class="block text-xs sm:text-sm font-semibold text-[#07194F] mb-1.5">
                        {{ __('auth.new_password_label') }}
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            autocomplete="new-password"
                            placeholder="{{ __('auth.new_password_placeholder') }}"
                            class="w-full h-11 sm:h-12 pl-10 pr-11 rounded-xl border @error('password') border-red-400 bg-red-50/20 @else border-[#d4dff8] bg-white @enderror text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#006dff] focus:ring-2 focus:ring-[#006dff]/20 transition-all outline-none"
                        >
                        <button
                            type="button"
                            id="toggle-new-password-btn"
                            class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600 transition-colors focus:outline-none cursor-pointer"
                            aria-label="Tampilkan atau sembunyikan kata sandi baru"
                        >
                            <svg id="eye-icon-open-new" class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg id="eye-icon-closed-new" class="h-4.5 w-4.5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Field Konfirmasi Kata Sandi --}}
                <div>
                    <label for="password_confirmation" class="block text-xs sm:text-sm font-semibold text-[#07194F] mb-1.5">
                        {{ __('auth.confirm_password_label') }}
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            required
                            autocomplete="new-password"
                            placeholder="{{ __('auth.confirm_password_placeholder') }}"
                            class="w-full h-11 sm:h-12 pl-10 pr-11 rounded-xl border border-[#d4dff8] bg-white text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#006dff] focus:ring-2 focus:ring-[#006dff]/20 transition-all outline-none"
                        >
                        <button
                            type="button"
                            id="toggle-confirm-password-btn"
                            class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600 transition-colors focus:outline-none cursor-pointer"
                            aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi"
                        >
                            <svg id="eye-icon-open-confirm" class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg id="eye-icon-closed-confirm" class="h-4.5 w-4.5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Tombol Simpan Kata Sandi --}}
                <div class="pt-2">
                    <button
                        type="submit"
                        id="reset-password-btn"
                        class="inline-flex w-full h-11 sm:h-12 items-center justify-center rounded-xl bg-[#006dff] hover:bg-[#0059d6] px-6 text-sm sm:text-base font-semibold text-white shadow-xs transition-colors cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed text-center"
                    >
                        <span>{{ __('auth.save_new_password_btn') }}</span>
                    </button>
                </div>

                {{-- Tautan Kembali ke Login --}}
                <div class="pt-3 text-center">
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center text-xs sm:text-sm font-medium text-[#006dff] hover:text-[#0052cc] transition-colors">
                        <span>{{ __('auth.back_to_login') }}</span>
                    </a>
                </div>
            </form>

        </div>
    </div>

    {{-- Footer Kosong untuk Keseimbangan Spasi --}}
    <div class="relative z-10 py-2 sm:py-3" aria-hidden="true"></div>

</main>
@endsection
