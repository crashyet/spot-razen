@extends('layouts.app')

@section('title', __('landing.meta.title'))
@section('meta_description', __('landing.meta.description'))

@section('content')
<x-header />

{{-- Area Terpadu Hero & Produk: Memungkinkan Gelombang Titik Meluas Halus ke Belakang Heading Produk Tanpa Clipping --}}
<div class="relative w-full bg-white dark:bg-[linear-gradient(180deg,#071126_0%,#071126_45%,#061024_55%,#060E20_65%,#060C1B_75%,#070A16_85%,#090A0D_100%)] overflow-x-clip">
    {{-- Hero Section Full-Screen Desktop --}}
    @include('landing.partials.hero')

    {{-- Section Produk Unggulan --}}
    @include('landing.partials.produk')
</div>

{{-- Footer --}}
<x-footer />

{{-- Floating Chatbot Widget & Dark Mode Toggle --}}
<x-widget-chatbot />
@endsection
