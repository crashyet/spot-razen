@extends('layouts.app')

@section('title', 'Tantangan Autentikasi Dua Faktor - Smart Service')

@section('content')
<main class="min-h-screen w-full flex items-center justify-center p-4 bg-slate-50">
    <div class="w-full max-w-md bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-blue-50 text-[#1D2F8C] mb-3">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Verifikasi Dua Faktor</h1>
            <p class="text-xs text-slate-500 mt-1">Masukkan kode 6-digit dari aplikasi autentikator Anda atau gunakan kode pemulihan.</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 p-3.5 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-xs">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('two_factor.verify') }}" method="POST" id="form-2fa" class="space-y-4">
            @csrf

            <div id="totp-container" class="space-y-1.5">
                <label for="code" class="block text-xs font-semibold text-slate-700">Kode Autentikasi (TOTP)</label>
                <input
                    type="text"
                    name="code"
                    id="code"
                    inputmode="numeric"
                    autocomplete="one-time-code"
                    placeholder="Contoh: 123456"
                    maxlength="6"
                    class="w-full px-3.5 py-2.5 text-center text-lg tracking-widest font-mono bg-white border border-slate-300 rounded-xl text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] focus:border-transparent transition-all"
                    autofocus
                >
            </div>

            <div id="recovery-container" class="space-y-1.5 hidden">
                <label for="recovery_code" class="block text-xs font-semibold text-slate-700">Kode Pemulihan Darurat</label>
                <input
                    type="text"
                    name="recovery_code"
                    id="recovery_code"
                    placeholder="Contoh: XXXXX-XXXXX"
                    class="w-full px-3.5 py-2.5 text-center text-sm font-mono uppercase bg-white border border-slate-300 rounded-xl text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] focus:border-transparent transition-all"
                >
            </div>

            <button
                type="submit"
                class="w-full py-2.5 px-4 bg-[#1D2F8C] hover:bg-[#15236b] text-white rounded-xl text-sm font-semibold shadow-sm transition-all focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#1D2F8C] cursor-pointer"
            >
                Verifikasi Masuk
            </button>
        </form>

        <div class="mt-4 pt-4 border-t border-slate-100 text-center">
            <button
                type="button"
                id="toggle-recovery"
                class="text-xs text-[#1D2F8C] hover:underline font-medium cursor-pointer"
            >
                Gunakan Kode Pemulihan
            </button>
        </div>
    </div>
</main>
@endsection

