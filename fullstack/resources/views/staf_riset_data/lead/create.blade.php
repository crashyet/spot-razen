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
        <a href="{{ route('staf_riset_data.lead.index') }}" class="h-10 px-3.5 inline-flex items-center justify-center text-xs font-semibold rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors shadow-2xs whitespace-nowrap">
            {{ __('dashboard.back') }}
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
