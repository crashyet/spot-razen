@extends('layouts.dashboard')

@section('title', 'Ubah Aset Merek - Smart Service')
@section('header-title', 'Ubah Aset Merek')

@section('content')
<div class="space-y-5 max-w-4xl mx-auto">
    {{-- Header Form --}}
    @include('desainer_konten.aset_merek.partials.header', [
        'title' => 'Ubah Metadata Aset Merek',
        'subtitle' => 'Perbarui spesifikasi, berkas visual, atau aturan klaim untuk: ' . $asset->nama_aset,
        'actionRoute' => route('desainer_konten.aset_merek.show', $asset),
        'actionLabel' => 'Kembali ke Detail',
    ])

    {{-- Form Kontainer --}}
    <form
        method="POST"
        action="{{ route('desainer_konten.aset_merek.update', $asset) }}"
        enctype="multipart/form-data"
        class="bg-white rounded-xl border border-[#E2E8F0] p-5 sm:p-6 shadow-xs space-y-5"
    >
        @csrf
        @method('PUT')

        @include('desainer_konten.aset_merek.partials.form', ['asset' => $asset])

        {{-- Tombol Aksi Form --}}
        <div class="pt-4 border-t border-[#E2E8F0] flex items-center justify-end gap-3">
            <a
                href="{{ route('desainer_konten.aset_merek.show', $asset) }}"
                class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold text-[#1D2F8C] bg-[#EAF0FF] hover:bg-[#D5E2FF] transition-colors"
            >
                Batal
            </a>
            <button
                type="submit"
                class="px-5 py-2 rounded-xl text-xs sm:text-sm font-semibold text-white bg-[#1D2F8C] hover:bg-[#17266F] transition-colors cursor-pointer shadow-xs"
            >
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
