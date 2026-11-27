@extends('layouts.dashboard')

@section('title', 'Live Chat Inbox - RazenFlow')

@section('content')
<div class="space-y-4">
    {{-- Header Halaman --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-[#0F172A] tracking-tight">Live Chat Inbox</h1>
            <p class="text-xs sm:text-sm text-[#64748B] mt-1">Kelola percakapan prospek, tanggapi pertanyaan, dan lanjutkan ke penawaran.</p>
        </div>
    </div>

    {{-- Alert Notifikasi Status / Error --}}
    @if (session('status'))
        <div class="alert-box bg-emerald-50 border border-emerald-200 px-4 py-2.5 rounded-xl text-xs text-emerald-800 font-medium flex items-center justify-between shadow-2xs">
            <span class="flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                {{ session('status') }}
            </span>
            <button type="button" data-action="dismiss-alert" class="text-emerald-500 hover:text-emerald-700 cursor-pointer" title="Tutup Notifikasi">&times;</button>
        </div>
    @endif
    @if (session('error') || $errors->any())
        <div class="alert-box bg-rose-50 border border-rose-200 px-4 py-2.5 rounded-xl text-xs text-rose-800 font-medium flex items-center justify-between shadow-2xs">
            <span class="flex items-center gap-2">
                <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('error') ?: $errors->first() }}
            </span>
            <button type="button" data-action="dismiss-alert" class="text-rose-500 hover:text-rose-700 cursor-pointer" title="Tutup Notifikasi">&times;</button>
        </div>
    @endif

    {{-- Workspace Chat: Dua Card Terpisah Berdampingan (Gap 16-20px) --}}
    <div class="flex flex-col md:flex-row gap-4 sm:gap-5 h-[calc(100vh-12.5rem)] min-h-[580px] items-stretch">
        {{-- CARD PERTAMA: INBOX CHAT (KIRI, 300-340px) --}}
        @include('staf_cs_sales.inbox.partials.conversations-list')

        {{-- CARD KEDUA: AREA PERCAKAPAN (KANAN, MENGISI SISA LEBAR) --}}
        @if($activeLead)
            <div class="{{ request()->routeIs('staf_cs_sales.inbox.show') ? 'flex' : 'hidden md:flex' }} flex-1 flex-col bg-white rounded-2xl border border-[#E2E8F0] shadow-2xs overflow-hidden relative min-w-0">
                @include('staf_cs_sales.inbox.partials.chat-panel')
                @include('staf_cs_sales.inbox.partials.lead-info')
            </div>
        @else
            {{-- State Kosong Jika Belum Ada Chat yang Dipilih --}}
            <div class="hidden md:flex flex-1 flex-col items-center justify-center p-8 text-center bg-white rounded-2xl border border-[#E2E8F0] shadow-2xs">
                <div class="w-16 h-16 rounded-2xl bg-[#EAF0FF] text-[#1D2F8C] flex items-center justify-center mb-3 shadow-xs">
                    <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                </div>
                <h2 class="text-base font-bold text-[#0F172A] mb-1">Pilih Percakapan Prospek</h2>
                <p class="text-xs text-[#64748B] max-w-sm">Pilih salah satu kontak di panel kiri untuk membuka riwayat obrolan dan merespons pesan WhatsApp secara langsung.</p>
            </div>
        @endif
    </div>
</div>
@endsection
