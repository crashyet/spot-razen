@extends('layouts.app')

@section('title', __('landing.about.meta_title'))
@section('meta_description', __('landing.about.subtitle'))

@section('content')
<x-header />

<main class="min-h-screen relative pt-24 sm:pt-28 pb-12 sm:pb-16 bg-white dark:bg-[linear-gradient(180deg,#071126_0%,#061024_20%,#060E20_45%,#070A16_70%,#090A0D_100%)] transition-colors duration-200 overflow-hidden">
    {{-- Soft Blue Ambient Glow — Khusus Light Mode (Menyebar secara halus di belakang header Tentang Kami) --}}
    <div class="absolute top-16 left-1/2 -translate-x-1/2 w-[760px] sm:w-[940px] h-[360px] rounded-full bg-[radial-gradient(ellipse_at_center,rgba(59,130,246,0.12)_0%,rgba(191,219,254,0.05)_50%,transparent_75%)] pointer-events-none blur-3xl dark:hidden" aria-hidden="true"></div>

    <div class="relative z-10">
        {{-- Section 1: Profil & Kapabilitas RazenFlow --}}
        @include('landing.partials.tentang')

        {{-- Section 2: Klien & Mitra Strategis Beserta Panel Sertifikasi --}}
        @include('landing.partials.klien-mitra')
    </div>
</main>

{{-- Footer --}}
<x-footer />

{{-- Floating Chatbot Widget & Dark Mode Toggle --}}
<x-widget-chatbot />
@endsection

