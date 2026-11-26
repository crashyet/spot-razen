@extends('layouts.dashboard')

@section('title', 'Ubah Kampanye - ' . $kampanye->name)
@section('header-title', 'Ubah Kampanye')

@section('content')
<div class="space-y-4 max-w-5xl mx-auto">
    <div class="flex items-center justify-between pb-1">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[#0F172A]">
                Ubah Kampanye: {{ $kampanye->name }}
            </h2>
            <p class="mt-1 text-xs sm:text-sm text-[#64748B]">
                Brand: <span class="font-semibold text-[#0F172A]">{{ $kampanye->brand->name ?? '—' }}</span> | Produk: <span class="font-semibold text-[#1D2F8C]">{{ $kampanye->product->name ?? '—' }}</span>
            </p>
        </div>
        <a
            href="{{ route('manajer_pemasaran.kampanye.show', $kampanye) }}"
            class="h-10 px-3.5 inline-flex items-center justify-center text-xs font-semibold rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors shadow-2xs whitespace-nowrap"
        >
            {{ __('dashboard.back') }}
        </a>
    </div>

    <form action="{{ route('manajer_pemasaran.kampanye.update', $kampanye) }}" method="POST">
        @method('PUT')
        @include('manajer_pemasaran.kampanye.partials.form', ['kampanye' => $kampanye])
    </form>
</div>
@endsection
