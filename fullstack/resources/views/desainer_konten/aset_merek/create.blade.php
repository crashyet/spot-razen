@extends('layouts.dashboard')

@section('title', 'Tambah Aset Merek - Smart Service')
@section('header-title', 'Tambah Aset Merek Baru')

@section('content')
<div class="space-y-5 max-w-4xl mx-auto">
    {{-- Header Form --}}
    @include('desainer_konten.aset_merek.partials.header', [
        'title' => 'Tambah Aset Merek Baru',
        'subtitle' => 'Unggah berkas aset visual atau daftarkan palet warna dan aturan klaim baru.',
        'actionRoute' => route('desainer_konten.aset_merek.index'),
        'actionLabel' => 'Kembali ke Daftar',
    ])

    {{-- Form Kontainer --}}
    <form
        method="POST"
        action="{{ route('desainer_konten.aset_merek.store') }}"
        enctype="multipart/form-data"
        class="bg-white rounded-xl border border-[#E2E8F0] p-5 sm:p-6 shadow-xs space-y-5"
    >
        @csrf

        @include('desainer_konten.aset_merek.partials.form')

        {{-- Tombol Aksi Form --}}
        <div class="pt-4 border-t border-[#E2E8F0] flex items-center justify-end gap-3">
            <a
                href="{{ route('desainer_konten.aset_merek.index') }}"
                class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold text-[#1D2F8C] bg-[#EAF0FF] hover:bg-[#D5E2FF] transition-colors"
            >
                Batal
            </a>
            <button
                type="submit"
                class="px-5 py-2 rounded-xl text-xs sm:text-sm font-semibold text-white bg-[#1D2F8C] hover:bg-[#17266F] transition-colors cursor-pointer shadow-xs"
            >
                Simpan Aset Merek
            </button>
        </div>
    </form>
</div>
@endsection
