@extends('layouts.app')

@section('layout')
<div class="min-h-screen flex bg-[#F8FAFC] relative">

    {{-- Backdrop Overlay untuk Drawer Sidebar pada Layar Mobile --}}
    <div
        id="mobile-sidebar-backdrop"
        class="fixed inset-0 z-30 bg-slate-900/40 backdrop-blur-xs transition-opacity duration-200 hidden opacity-0 lg:hidden"
        aria-hidden="true"
    ></div>

    {{-- Pemilihan Sidebar Dinamis Berdasarkan Role Terautentikasi --}}
    @php
        $authUser = auth()->user();
        $isSetupPending = $authUser && $authUser->isTwoFactorRequired() && ! $authUser->hasTwoFactorEnabled();
        $role = $authUser?->role;
        $sidebarView = match($role) {
            'super_admin' => 'super_admin.layouts.sidebar',
            'manajer_pemasaran' => 'manajer_pemasaran.layouts.sidebar',
            'staf_riset_data' => 'staf_riset_data.layouts.sidebar',
            'staf_cs_sales' => 'staf_cs_sales.layouts.sidebar',
            'desainer_konten' => 'desainer_konten.layouts.sidebar',
            default => null,
        };
    @endphp

    @if (! $isSetupPending && $sidebarView && view()->exists($sidebarView))
        @include($sidebarView)
    @endif

    {{-- Area Utama: Header Bersama & Konten Dashboard --}}
    <div class="flex-1 flex flex-col min-w-0 min-h-screen">
        {{-- Header Bersama --}}
        @include('components.dashboard.header')

        {{-- Konten Halaman --}}
        <main class="flex-1 p-4 sm:p-5 lg:p-6">
            @yield('content')
        </main>
    </div>

    {{-- Modal konfirmasi global Smart Service --}}
    <x-confirm-modal />
</div>
@endsection
