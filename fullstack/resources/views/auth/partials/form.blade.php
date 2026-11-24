{{-- Kartu Formulir Login Terpusat Minimalis --}}
<div class="w-full max-w-[460px] sm:max-w-[480px] bg-white rounded-3xl sm:rounded-[28px] border border-[#d4dff8] p-7 sm:p-10 shadow-[0_12px_36px_rgba(14,65,151,0.08)]">

    {{-- Header Kartu: Langsung Judul Halaman dan Deskripsi --}}
    <div class="text-center">
        {{-- Judul Halaman --}}
        <h1 class="text-2xl sm:text-[26px] font-extrabold tracking-tight text-[#07194F]">
            {{ __('auth.title') }}
        </h1>

        {{-- Deskripsi Sambutan --}}
        <p class="mt-2 text-xs sm:text-sm text-[#4e5f76] leading-relaxed max-w-[340px] mx-auto">
            {{ __('auth.desc') }}
        </p>
    </div>

    {{-- Notifikasi Status Sesi --}}
    @if (session('status'))
        <div class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 p-3.5 text-xs text-emerald-800 flex items-start gap-2.5">
            <svg class="h-4 w-4 shrink-0 text-emerald-600 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <span>{{ session('status') }}</span>
        </div>
    @endif

    {{-- Notifikasi Error Login Dinamis (AJAX) --}}
    <div id="login-ajax-error" class="hidden mt-5 rounded-xl border border-rose-200 bg-rose-50 p-3.5 text-xs text-rose-800 flex items-start gap-2.5" role="alert">
        <svg class="h-4 w-4 shrink-0 text-rose-600 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
        </svg>
        <span id="login-ajax-error-message"></span>
    </div>

    {{-- Formulir Login Utama --}}
    <form id="login-form" method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
        @csrf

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
                    value="{{ old('email') }}"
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

        {{-- Field Kata Sandi --}}
        <div>
            <label for="password" class="block text-xs sm:text-sm font-semibold text-[#07194F] mb-1.5">
                {{ __('auth.password_label') }}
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
                    autocomplete="current-password"
                    placeholder="{{ __('auth.password_placeholder') }}"
                    class="w-full h-11 sm:h-12 pl-10 pr-11 rounded-xl border @error('password') border-red-400 bg-red-50/20 @else border-[#d4dff8] bg-white @enderror text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#006dff] focus:ring-2 focus:ring-[#006dff]/20 transition-all outline-none"
                >
                <button
                    type="button"
                    id="toggle-password-btn"
                    class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600 transition-colors focus:outline-none cursor-pointer"
                    aria-label="Tampilkan atau sembunyikan kata sandi"
                >
                    <svg id="eye-icon-open" class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg id="eye-icon-closed" class="h-4.5 w-4.5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                    </svg>
                </button>
            </div>
            @error('password')
                <p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>
            @enderror
        </div>

        {{-- Row: Ingat Saya & Lupa Kata Sandi --}}
        <div class="flex items-center justify-between text-xs sm:text-sm pt-0.5">
            <label class="flex items-center gap-2 cursor-pointer select-none text-[#64748B] hover:text-[#0F172A]">
                <input
                    type="checkbox"
                    name="remember"
                    id="remember"
                    value="1"
                    {{ old('remember') ? 'checked' : '' }}
                    class="h-4 w-4 rounded border-[#CBD5E1] text-[#006dff] focus:ring-[#006dff]"
                >
                <span>{{ __('auth.remember_me') }}</span>
            </label>
            <a href="{{ route('password.request') }}" id="forgot-password-link" class="text-[#006dff] hover:text-[#0052cc] font-medium transition-colors">
                {{ __('auth.forgot_password') }}
            </a>
        </div>

        {{-- Tombol Aksi Masuk --}}
        <div class="pt-2">
            <button
                type="submit"
                id="login-submit-btn"
                class="inline-flex w-full h-11 sm:h-12 items-center justify-center rounded-xl bg-[#006dff] hover:bg-[#0059d6] px-6 text-sm sm:text-base font-semibold text-white shadow-xs transition-colors cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed text-center"
            >
                <span id="login-spinner" class="hidden mr-2">
                    <svg class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                </span>
                <span id="login-btn-text">{{ __('auth.submit_btn') }}</span>
            </button>
        </div>

        {{-- Tautan Kembali ke Beranda --}}
        <div class="pt-3 text-center">
            <a href="{{ route('landing') }}" class="inline-flex items-center justify-center text-xs sm:text-sm font-medium text-[#006dff] hover:text-[#0052cc] transition-colors">
                <span>{{ __('auth.back_to_home') }}</span>
            </a>
        </div>
    </form>

</div>
