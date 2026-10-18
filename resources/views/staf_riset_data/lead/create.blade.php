@extends('layouts.dashboard')

@section('title', 'Pendaftaran Prospek Baru - Smart Service')
@section('header-title', 'Tambah Prospek')

@section('content')
<div class="max-w-4xl mx-auto space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-bold text-[#0F172A]">Pendaftaran Prospek Baru</h2>
            <p class="text-xs text-[#64748B]">Lengkapi informasi profil, kanal kontak, dan dasar hukum perolehan data.</p>
        </div>
        <a href="{{ route('staf_riset_data.lead.index') }}" class="px-3 py-1.5 rounded-lg bg-[#EAF0FF] text-xs font-semibold text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors">
            Kembali
        </a>
    </div>

    <div class="bg-white rounded-xl border border-[#E2E8F0] p-5 shadow-xs">
        <form method="POST" action="{{ route('staf_riset_data.lead.store') }}">
            @csrf
            @include('staf_riset_data.lead.partials.form', [
                'lead' => null,
                'brands' => $brands,
                'businesses' => $businesses,
                'products' => $products,
                'campaigns' => $campaigns,
            ])
        </form>
    </div>
</div>
@endsection
