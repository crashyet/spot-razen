<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', 'Sistem Pengenalan dan Operasional Terpadu Smart Service')">
    <title>@yield('title', config('app.name', 'Smart Service') . ' - Sistem Layanan Terpadu')</title>
    {{-- Favicon Resmi Smart Service (Ikon Globe SVG) --}}
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    @fonts

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-full flex flex-col bg-white text-[#0F172A] antialiased selection:bg-[#1D2F8C] selection:text-white">
    @hasSection('layout')
        @yield('layout')
    @else
        @yield('content')
    @endif
</body>
</html>
