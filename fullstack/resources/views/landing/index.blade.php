@extends('layouts.app')

@section('title', 'RazenFlow - Platform Digital Terintegrasi PT. Razen Smart Service')
@section('meta_description', 'Platform digital terintegrasi Smart Service untuk pengelolaan produk, kampanye pemasaran, dan koordinasi operasional layanan PT. Razen Smart Service.')

@section('content')
<x-header />

{{-- Hero Section & Logo Razen Berjalan (PROTECTED COMPONENTS - DILARANG DIUBAH) --}}
@include('landing.partials.hero')

{{-- Section Tentang Kami --}}
@include('landing.partials.tentang')

{{-- Section Produk Unggulan --}}
@include('landing.partials.produk')

{{-- SATU SECTION GABUNGAN: Klien & Mitra Beserta Sertifikat Perusahaan --}}
@include('landing.partials.klien-mitra')

{{-- Footer --}}
<x-footer />

{{-- Floating Chatbot Widget --}}
<x-widget-chatbot />
@endsection
