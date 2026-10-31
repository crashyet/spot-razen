@extends('layouts.dashboard')

@section('title', 'Aktivasi Autentikasi Dua Faktor - RazenFlow')
@section('header-title', 'Keamanan Akun & 2FA')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    {{-- Banner Notifikasi --}}
    @if (session('status_warning'))
        <div class="flex items-start gap-3 p-4 bg-amber-50 border border-amber-200 text-amber-900 rounded-2xl text-xs sm:text-sm shadow-xs">
            <svg class="w-5 h-5 shrink-0 text-amber-600 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <p class="font-medium leading-relaxed">{{ session('status_warning') }}</p>
        </div>
    @endif

    @if (session('status_success'))
        <div class="flex items-start gap-3 p-4 bg-emerald-50 border border-emerald-200 text-emerald-900 rounded-2xl text-xs sm:text-sm shadow-xs">
            <svg class="w-5 h-5 shrink-0 text-emerald-600 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <p class="font-medium leading-relaxed">{{ session('status_success') }}</p>
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl text-xs sm:text-sm shadow-xs">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- KONDISI 1: Aktivasi Berhasil - Tampilkan Recovery Codes (Satu Kali Saja) --}}
    @if (session('plain_recovery_codes'))
        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-xs space-y-6">
            <div class="flex items-start gap-3.5 pb-5 border-b border-slate-100">
                <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center shrink-0 text-emerald-700">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-base sm:text-lg font-bold text-slate-900">2FA Berhasil Diaktifkan</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Langkah Terakhir: Simpan kode pemulihan darurat Anda.</p>
                </div>
            </div>

            <div class="p-4 sm:p-5 bg-amber-50/70 border border-amber-200 rounded-xl space-y-3">
                <div class="flex items-center gap-2 text-amber-900 text-xs sm:text-sm font-bold">
                    <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                    <span>Simpan Kode Pemulihan Darurat</span>
                </div>
                <p class="text-xs text-amber-800 leading-relaxed">
                    Kode di bawah hanya ditampilkan <strong>satu kali ini saja</strong> dan tidak dapat dilihat kembali. Simpan kode ini di tempat yang aman (seperti password manager) untuk digunakan jika Anda kehilangan akses ke perangkat autentikator.
                </p>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 pt-2 select-all font-mono text-xs font-bold text-slate-800 text-center">
                    @foreach (session('plain_recovery_codes') as $code)
                        <div class="p-2.5 bg-white rounded-lg border border-amber-200 shadow-2xs">{{ $code }}</div>
                    @endforeach
                </div>
            </div>

            <div class="pt-2 flex flex-col sm:flex-row items-center justify-between gap-3">
                <span class="text-xs text-slate-500">Pastikan kode telah dicatat sebelum melanjutkan.</span>
                <a
                    href="{{ route('super_admin.dashboard') }}"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-2.5 bg-[#1D2F8C] hover:bg-[#15236b] text-white text-xs sm:text-sm font-semibold rounded-xl shadow-xs transition cursor-pointer"
                >
                    <span>Lanjutkan ke Dashboard</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>
            </div>
        </div>

    {{-- KONDISI 2: Belum Enrollment - Tampilkan Alur Pindai QR & Konfirmasi --}}
    @elseif (! $user->hasTwoFactorEnabled())
        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-xs space-y-6">
            {{-- Header Alur Aktivasi --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-slate-100">
                <div>
                    <span class="inline-block text-[11px] font-semibold uppercase tracking-wider text-[#1D2F8C] mb-1">
                        KEAMANAN SUPER ADMIN (S17)
                    </span>
                    <h1 class="text-lg sm:text-xl font-bold text-slate-900">Aktivasi Autentikasi Dua Faktor (2FA)</h1>
                    <p class="text-xs text-slate-500 mt-0.5">Lindungi akun administratif Anda dengan verifikasi berbasis TOTP.</p>
                </div>
                <div class="shrink-0">
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button
                            type="submit"
                            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 hover:text-rose-600 hover:bg-slate-50 transition cursor-pointer"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span>Keluar (Logout)</span>
                        </button>
                    </form>
                </div>
            </div>

            {{-- Langkah 1: Pindai Kode QR Lokal --}}
            <div class="space-y-4">
                <div class="flex items-center gap-2">
                    <span class="flex items-center justify-center w-6 h-6 rounded-full bg-[#1D2F8C] text-white font-bold text-xs">1</span>
                    <h2 class="text-sm font-bold text-slate-900">Pindai Kode QR</h2>
                </div>

                <div class="p-5 bg-slate-50 border border-slate-200 rounded-2xl flex flex-col sm:flex-row items-center gap-6">
                    {{-- Kode QR SVG Lokal --}}
                    <div class="bg-white p-3 rounded-xl border border-slate-200 shadow-2xs shrink-0 flex items-center justify-center">
                        @if (! empty($qrCodeSvg))
                            <div class="w-48 h-48 flex items-center justify-center overflow-hidden">
                                {!! $qrCodeSvg !!}
                            </div>
                        @else
                            <div class="w-48 h-48 flex items-center justify-center text-xs text-slate-400">QR Code Error</div>
                        @endif
                    </div>

                    {{-- Panduan Pindai --}}
                    <div class="space-y-3 text-left flex-1 min-w-0">
                        <p class="text-xs text-slate-700 leading-relaxed">
                            Buka aplikasi autentikator di ponsel Anda (misalnya <strong>Google Authenticator</strong>, <strong>Microsoft Authenticator</strong>, atau <strong>Bitwarden</strong>), lalu arahkan kamera ke kode QR di samping.
                        </p>

                        {{-- Opsi Kunci Manual Tersembunyi Default --}}
                        <details class="text-xs text-slate-700 pt-1">
                            <summary class="font-semibold text-[#1D2F8C] hover:underline cursor-pointer select-none">
                                Tidak bisa memindai? Gunakan kunci manual
                            </summary>
                            <div class="mt-3 p-3.5 bg-white border border-slate-200 rounded-xl space-y-2">
                                <span class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider">
                                    Kunci Rahasia Manual
                                </span>
                                <div class="font-mono font-bold tracking-widest text-xs sm:text-sm text-[#0F172A] select-all bg-slate-50 px-3 py-2 rounded-lg border border-slate-200 break-all text-center">
                                    {{ $secret }}
                                </div>
                                <p class="text-[11px] text-slate-500 leading-normal">
                                    Pilih opsi <em>"Enter a setup key"</em> pada aplikasi autentikator Anda, masukkan akun <strong class="text-slate-700">{{ $user->email }}</strong>, dan ketik kunci di atas.
                                </p>
                            </div>
                        </details>

                        {{-- Opsi Pembatalan & Kunci Baru --}}
                        <div class="pt-2">
                            <form action="{{ route('two_factor.reset_pending') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-[11px] text-slate-500 hover:text-rose-600 underline transition cursor-pointer">
                                    Batalkan kunci ini dan buat kunci baru
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Langkah 2: Masukkan Kode 6-Digit --}}
            <div class="space-y-4 pt-4 border-t border-slate-100">
                <div class="flex items-center gap-2">
                    <span class="flex items-center justify-center w-6 h-6 rounded-full bg-[#1D2F8C] text-white font-bold text-xs">2</span>
                    <h2 class="text-sm font-bold text-slate-900">Masukkan Kode Verifikasi</h2>
                </div>

                <form action="{{ route('two_factor.confirm') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="code" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Kode Autentikasi 6-Digit *
                        </label>
                        <input
                            type="text"
                            name="code"
                            id="code"
                            inputmode="numeric"
                            pattern="[0-9]*"
                            maxlength="6"
                            placeholder="000000"
                            autocomplete="one-time-code"
                            required
                            class="w-full sm:w-60 px-4 py-2.5 text-center text-xl sm:text-2xl font-mono tracking-widest text-[#0F172A] bg-white border {{ $errors->has('code') ? 'border-rose-400 bg-rose-50/20' : 'border-slate-300' }} rounded-xl focus:border-[#1D2F8C] focus:ring-2 focus:ring-[#1D2F8C]/20 focus:outline-none transition"
                        >
                        @error('code')
                            <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                        @enderror
                        <p class="text-[11px] text-slate-500 mt-1">Masukkan 6 digit angka yang tampil pada aplikasi autentikator Anda saat ini.</p>
                    </div>

                    <div class="pt-1">
                        <button
                            type="submit"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-[#1D2F8C] hover:bg-[#15236b] text-white font-semibold text-xs sm:text-sm px-7 py-3 rounded-xl shadow-xs transition cursor-pointer"
                        >
                            <span>Konfirmasi & Aktifkan 2FA</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

    {{-- KONDISI 3: 2FA Sudah Aktif --}}
    @else
        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-xs space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-slate-100">
                <div>
                    <h2 class="text-base sm:text-lg font-bold text-slate-900">Autentikasi Dua Faktor (TOTP)</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Akun Anda telah diamankan menggunakan standar RFC 6238.</p>
                </div>
                <div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        2FA Aktif
                    </span>
                </div>
            </div>

            {{-- Pengaturan Kode Pemulihan --}}
            <div class="p-4 sm:p-5 bg-slate-50 border border-slate-200 rounded-xl space-y-3">
                <h3 class="text-xs font-bold text-slate-900">Perbarui Kode Pemulihan</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Jika Anda merasa kode pemulihan darurat Anda pernah hilang atau terekspos, Anda dapat membuat ulang 8 kode baru. Tindakan ini memerlukan konfirmasi kata sandi Anda.
                </p>
                <form action="{{ route('two_factor.regenerate_recovery') }}" method="POST" class="space-y-3 pt-2">
                    @csrf
                    <div>
                        <label for="password_regen" class="block text-xs font-semibold text-slate-700 mb-1">Konfirmasi Kata Sandi</label>
                        <input
                            type="password"
                            id="password_regen"
                            name="password"
                            required
                            placeholder="Masukkan kata sandi akun Anda"
                            class="w-full sm:w-80 px-3.5 py-2 text-xs border border-slate-300 rounded-xl bg-white focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none"
                        >
                    </div>
                    <button
                        type="submit"
                        class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-xs font-semibold transition cursor-pointer"
                    >
                        Buat Kode Pemulihan Baru
                    </button>
                </form>
            </div>

            {{-- Kebijakan Nonaktifkan --}}
            <div class="p-4 sm:p-5 bg-slate-50 border border-slate-200 rounded-xl space-y-2">
                <h3 class="text-xs font-bold text-slate-900">Kebijakan Keamanan Peran</h3>
                @if ($user->isTwoFactorRequired())
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Sebagai <strong>Super Admin</strong>, kebijakan kepatuhan keamanan sistem (S17) mewajibkan 2FA selalu aktif demi melindungi integritas seluruh ekosistem RazenFlow. Anda tidak dapat menonaktifkan fitur ini.
                    </p>
                @else
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Anda dapat menonaktifkan autentikasi dua faktor jika diperlukan, namun hal ini tidak disarankan demi keamanan akun Anda.
                    </p>
                    <form action="{{ route('two_factor.disable') }}" method="POST" class="pt-2">
                        @csrf
                        <button
                            type="submit"
                            class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-semibold transition cursor-pointer"
                        >
                            Nonaktifkan 2FA
                        </button>
                    </form>
                @endif
            </div>
        </div>
    @endif

</div>
@endsection
