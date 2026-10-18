@extends('layouts.dashboard')

@section('title', 'Buat Template Pemasaran Baru - Smart Service')
@section('header-title', 'Buat Template Pemasaran Baru')

@section('content')
<div class="space-y-5 max-w-4xl mx-auto">
    @include('desainer_konten.template_pemasaran.partials.header', [
        'title' => 'Buat Template Pemasaran Baru',
        'subtitle' => 'Konfigurasikan judul, susunan blok tanpa coding, dan narasi penawaran promosi.',
        'actionRoute' => route('desainer_konten.template_pemasaran.index'),
        'actionLabel' => 'Kembali ke Daftar',
    ])

    <form
        method="POST"
        action="{{ route('desainer_konten.template_pemasaran.store') }}"
        class="bg-white rounded-xl border border-[#E2E8F0] p-5 sm:p-6 shadow-xs space-y-5"
    >
        @csrf

        @include('desainer_konten.template_pemasaran.partials.form')

        <div class="pt-4 border-t border-[#E2E8F0] flex items-center justify-end gap-3">
            <a
                href="{{ route('desainer_konten.template_pemasaran.index') }}"
                class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold text-[#1D2F8C] bg-[#EAF0FF] hover:bg-[#D5E2FF] transition-colors"
            >
                Batal
            </a>
            <button
                type="submit"
                class="px-5 py-2 rounded-xl text-xs sm:text-sm font-semibold text-white bg-[#1D2F8C] hover:bg-[#17266F] transition-colors cursor-pointer shadow-xs"
            >
                Simpan Sebagai Versi 1
            </button>
        </div>
    </form>
</div>
@endsection
