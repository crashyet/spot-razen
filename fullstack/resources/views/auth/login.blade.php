@extends('layouts.app')

@section('title', 'Masuk Sistem - Smart Service')
@section('meta_description', 'Portal Masuk Sistem Terpadu Smart Service untuk Pengelolaan Pemasaran dan Operasional.')

@section('content')
<main class="login-wrapper min-h-screen min-h-[100dvh] w-full flex flex-col md:flex-row relative bg-white overflow-x-hidden">

    {{-- Panel Kiri: Branding & Identitas Smart Service (38% Desktop) --}}
    @include('auth.partials.visual')

    {{-- Panel Kanan: Form Login (50% Desktop, Putih) --}}
    <div class="login-form-panel relative w-full md:w-1/2 bg-white flex flex-col justify-between p-6 sm:p-12 lg:p-16 xl:p-20 z-10">

        {{-- Baris Atas Desktop: Pengalih Bahasa --}}
        <div class="flex items-center justify-end relative z-30">
            <div class="inline-flex items-center gap-1.5 text-xs font-medium text-[#64748B] hover:text-[#0F172A] transition-colors cursor-pointer select-none">
                <span>Bahasa Indonesia</span>
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
            </div>
        </div>

        {{-- Formulir Login Utama --}}
        @include('auth.partials.form')

    </div>

    {{-- Modal Autentikasi 2FA Super Admin (S17) --}}
    @include('auth.partials.two-factor-modal')

</main>
@endsection
