@extends('layouts.app')

@section('title', 'Smart Service - Solusi Pengelolaan Pemasaran & Operasional Bisnis')
@section('meta_description', 'Platform digital terintegrasi Smart Service untuk pengelolaan produk, kampanye pemasaran, dan koordinasi operasional layanan.')

@section('content')
<x-header />
@include('landing.partials.hero')
@include('landing.partials.tentang')
@include('landing.partials.produk')
@include('landing.partials.kontak')
<x-footer />
@endsection
