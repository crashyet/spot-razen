<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth bg-white dark:bg-[#090A0D]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', 'Sistem Pengenalan dan Operasional Terpadu Smart Service')">
    <title>@yield('title', 'RazenFlow - Solusi Pengelolaan Operasional Bisnis')</title>
    {{-- Favicon resmi RazenFlow --}}
    <link rel="icon" type="image/png" href="{{ asset('images/branding/razenflow_simbol_transparan.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/branding/razenflow_simbol_transparan.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/branding/razenflow_simbol_transparan.png') }}">

    {{-- Resource Hints untuk Optimalisasi LCP & Kecepatan Mobile (LP-10) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="dns-prefetch" href="https://fonts.googleapis.com">

    @fonts

    {{-- Script Inisialisasi Tema Cepat Sebelum Render --}}
    <script src="{{ asset('js/theme-init.js') }}"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
    {{-- SPOT Tracker untuk Pelacakan Atribusi Iklan & UTM (AD-03) --}}
    <script src="{{ asset('js/spot-tracker.js') }}" defer></script>
</head>
<body class="min-h-full flex flex-col bg-white dark:bg-[#090A0D] text-[#0F172A] dark:text-slate-100 antialiased selection:bg-[#1D2F8C] selection:text-white transition-colors duration-200">
    @hasSection('layout')
        @yield('layout')
    @else
        @yield('content')
    @endif

    {{-- Banner Persetujuan Cookie & Pelacakan (AD-07) --}}
    <x-cookie-consent />
</body>
</html>
