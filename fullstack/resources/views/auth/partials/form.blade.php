{{-- Konten Utama Formulir Login --}}
<div class="max-w-md mx-auto w-full my-auto py-8 sm:py-12 relative z-30">
    <div>
        <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-[#07194F]">
            Selamat Datang Kembali
        </h2>
        <p class="mt-2.5 text-sm sm:text-base leading-relaxed text-[#64748B]">
            Masukkan email dan kata sandi akun Smart Service Anda untuk melanjutkan.
        </p>
    </div>

    {{-- Notifikasi Status Sesi --}}
    @if (session('status'))
        <div class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-xs sm:text-sm text-emerald-800 flex items-start gap-3">
            <svg class="h-5 w-5 shrink-0 text-emerald-600 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <span>{{ session('status') }}</span>
        </div>
    @endif

    {{-- Notifikasi Error Login Dinamis (AJAX) --}}
    <div id="login-ajax-error" class="hidden mt-6 rounded-xl border border-rose-200 bg-rose-50 p-4 text-xs sm:text-sm text-rose-800 flex items-start gap-3" role="alert">
        <svg class="h-5 w-5 shrink-0 text-rose-600 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
        </svg>
        <span id="login-ajax-error-message"></span>
    </div>

    {{-- Formulir Autentikasi --}}
    <form id="login-form" class="mt-8 space-y-5" method="POST" action="{{ route('login') }}">
        @csrf

        {{-- Input Email --}}
        <div>
            <label for="email" class="block text-sm font-semibold text-[#07194F]">
                Email
            </label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="nama@email.com"
                required
                autocomplete="email"
                class="auth-input mt-2 block w-full rounded-xl border @error('email') border-red-400 bg-red-50/20 @else border-[#E2E8F0] bg-white @enderror px-4 py-3.5 text-sm sm:text-base text-[#0F172A] placeholder:text-[#94A3B8] transition focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C]"
            />
            @error('email')
                <p class="mt-2 text-xs sm:text-sm text-red-600 font-medium flex items-center gap-1.5">
                    <svg class="h-4 w-4 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        {{-- Input Kata Sandi dengan Tombol Toggle Mata --}}
        <div>
            <label for="password" class="block text-sm font-semibold text-[#07194F]">
                Kata Sandi
            </label>
            <div class="relative mt-2">
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan kata sandi"
                    required
                    autocomplete="current-password"
                    class="auth-input block w-full rounded-xl border @error('password') border-red-400 bg-red-50/20 @else border-[#E2E8F0] bg-white @enderror px-4 py-3.5 pr-12 text-sm sm:text-base text-[#0F172A] placeholder:text-[#94A3B8] transition focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C]"
                />
                <button
                    type="button"
                    id="toggle-password-btn"
                    class="absolute inset-y-0 right-0 flex items-center pr-4 text-[#94A3B8] hover:text-[#0F172A] transition-colors focus:outline-none"
                    aria-label="Tampilkan atau sembunyikan kata sandi"
                >
                    {{-- Ikon Mata Terbuka --}}
                    <svg id="eye-icon-open" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    {{-- Ikon Mata Tertutup --}}
                    <svg id="eye-icon-closed" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                    </svg>
                </button>
            </div>
            @error('password')
                <p class="mt-2 text-xs sm:text-sm text-red-600 font-medium flex items-center gap-1.5">
                    <svg class="h-4 w-4 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        {{-- Baris Ingat Saya & Lupa Kata Sandi --}}
        <div class="flex items-center justify-between text-xs sm:text-sm pt-0.5">
            <label class="flex items-center gap-2.5 cursor-pointer select-none text-[#64748B] hover:text-[#0F172A]">
                <input
                    type="checkbox"
                    name="remember"
                    id="remember"
                    value="1"
                    {{ old('remember') ? 'checked' : '' }}
                    class="h-4 w-4 rounded border-[#CBD5E1] text-[#1D2F8C] focus:ring-[#1D2F8C]"
                />
                <span>Ingat saya</span>
            </label>
            <span class="text-[#1D2F8C] hover:text-[#17266F] font-medium cursor-pointer">
                Lupa kata sandi?
            </span>
        </div>

        {{-- Tombol Aksi Masuk --}}
        <div class="pt-2">
            <button
                type="submit"
                id="login-submit-btn"
                class="inline-flex w-full items-center justify-center rounded-xl bg-[#1D2F8C] px-6 py-3.5 text-sm sm:text-base font-semibold text-white transition-colors hover:bg-[#17266F] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] focus:ring-offset-2 shadow-xs cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed"
            >
                <span id="login-spinner" class="hidden mr-2">
                    <svg class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                </span>
                <span id="login-btn-text">Masuk</span>
            </button>
        </div>

        {{-- Tautan Kembali ke Beranda Tepat di Bawah Tombol Masuk --}}
        <div class="pt-1 text-center">
            <a href="{{ route('landing') }}" class="inline-block text-xs sm:text-sm font-medium text-[#1D2F8C] hover:text-[#17266F] transition-colors">
                Kembali ke Beranda
            </a>
        </div>
    </form>
</div>
