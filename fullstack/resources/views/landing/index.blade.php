@extends('layouts.app')

@section('title', __('landing.meta.title'))
@section('meta_description', __('landing.meta.description'))

@section('content')
{{-- 1. Navbar --}}
<x-header />

<main id="landing-main" class="relative overflow-x-clip">
    {{-- Objek Connected Flow Node Tunggal RazenFlow (Hero Flight + Scroll Motion Path) --}}
    @include('landing.partials.connected-flow-node')

    {{-- 2. Hero Section & Marquee Ekosistem (Mengisi Viewport Desktop Layar Pertama) --}}
    <div id="hero-viewport-container" class="relative flex flex-col justify-between lg:min-h-screen">
        {{-- 2. Hero Section --}}
        @include('landing.partials.hero')

        {{-- 3. Marquee Ekosistem Terpisah (Strip Horizontal di Bagian Bawah Viewport) --}}
        @include('landing.partials.ekosistem-logos')
    </div>

    {{-- Blok Terhubung Motion Path: Connected Flow Node --}}
    <div id="flow-node-track-container" class="relative">
        {{-- Jalur Garis Motion Path SVG: Jalur Dasar Putus-Putus & Jalur Aktif Biru Menyala --}}
        <svg id="flow-node-svg" class="absolute inset-0 w-full h-full pointer-events-none z-0" preserveAspectRatio="none">
            <defs>
                {{-- SVG Mask untuk Mengungkap Garis Putus-Putus Biru Aktif Tepat di Belakang Node --}}
                <mask id="active-path-mask" maskUnits="userSpaceOnUse" x="0" y="0" width="100%" height="100%">
                    <path id="flow-node-active-mask" fill="none" stroke="#ffffff" stroke-width="12" stroke-linecap="round" d="" />
                </mask>
            </defs>
            {{-- 1. Jalur Dasar (Garis Putus-Putus Abu-Abu Pucat 1.5px - Belum Dilewati) --}}
            <path id="flow-node-path" fill="none" stroke="#cbd5e1" stroke-width="1.5" stroke-dasharray="6 6" stroke-linecap="round" opacity="0.85" d="" />
            {{-- 2. Jalur Aktif (Garis Putus-Putus Biru RazenFlow Mengikuti Progres Node) --}}
            <path id="flow-node-active-path" fill="none" stroke="#006dff" stroke-width="1.5" stroke-dasharray="6 6" stroke-linecap="round" mask="url(#active-path-mask)" opacity="0" d="" class="flow-node-active-glow" />
            {{-- 3. Titik-Titik Biru Mengalir di Sepanjang Jalur Aktif (Flowing Dots) --}}
            <g id="flow-node-dots-group" class="pointer-events-none" aria-hidden="true"></g>
            {{-- 4. Titik Penanda Belokan (Turn Markers & End Marker) --}}
            <g id="flow-node-turn-markers" class="pointer-events-none" aria-hidden="true"></g>
        </svg>

        {{-- 4. Tentang Kami --}}
        @include('landing.partials.tentang')

        {{-- 5. Produk & Layanan (5 Sticky Stacking Cards) --}}
        @include('landing.partials.produk')

        {{-- 6. Klien & Mitra Strategis --}}
        @include('landing.partials.klien-mitra')

        {{-- 8. FAQ (Multi-Open Accordion) --}}
        @include('landing.partials.pertanyaan_umum')

        {{-- 9. Konsultasi / Final CTA --}}
        @include('landing.partials.cta')

        {{-- 10. Footer Resmi --}}
        <x-footer />
    </div>
</main>

{{-- Floating Chatbot Widget --}}
<x-widget-chatbot />
@endsection
