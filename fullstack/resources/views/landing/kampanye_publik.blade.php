@extends('layouts.app')

@section('title', $template->judul . ' - ' . ($template->brand->nama ?? 'Smart Service'))
@section('meta_description', $template->tajuk_utama ?? 'Kampanye Pemasaran Resmi')

@section('content')
<article class="min-h-screen bg-white">
    {{-- Header Mini Brand --}}
    <header class="border-b border-slate-100 py-4 px-6 max-w-6xl mx-auto flex items-center justify-between">
        <div class="flex items-center gap-3">
            @if ($template->brand && $template->brand->logo)
                <img src="{{ $template->brand->logo }}" alt="{{ $template->brand->nama }}" loading="eager" decoding="async" class="h-8 w-auto object-contain">
            @else
                <span class="text-base font-bold text-[#1D2F8C]">{{ $template->brand->nama ?? 'Razen Smart Service' }}</span>
            @endif
        </div>

        @php
            $isAuthorizedStaff = auth()->check() && (
                auth()->user()->hasRole('desainer_konten') ||
                auth()->user()->hasRole('super_admin') ||
                (method_exists(auth()->user(), 'can') && auth()->user()->can('view', $template))
            );
            $fromDetail = request('from') === 'detail';
        @endphp

        @if ($isAuthorizedStaff && $fromDetail)
            <a
                href="{{ route('desainer_konten.template_pemasaran.show', $template) }}"
                class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#1D2F8C] hover:text-[#152369] transition-colors"
            >
                Kembali ke Detail Template
            </a>
        @else
            <a href="{{ route('landing') }}" class="text-xs text-slate-500 hover:text-slate-900 font-medium transition-colors">
                Kembali ke Beranda
            </a>
        @endif
    </header>

    {{-- Hero Section Template --}}
    <section class="py-12 sm:py-20 px-6 max-w-4xl mx-auto text-center">
        @if ($template->tajuk_utama)
            <p class="text-xs sm:text-sm font-semibold uppercase tracking-wider text-[#1D2F8C] mb-3">
                {{ $template->tajuk_utama }}
            </p>
        @endif
        <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight">
            {{ $template->judul }}
        </h1>
        <div class="mt-6 text-sm sm:text-base text-slate-600 leading-relaxed max-w-2xl mx-auto whitespace-pre-line">
            {{ $template->isi_konten }}
        </div>

        @if ($template->ajakan_bertindak)
            <div class="mt-8">
                <a
                    href="{{ $template->product ? route('landing.produk.show', $template->product->slug) : route('landing') . '#hubungi-kami' }}"
                    class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-[#1D2F8C] hover:bg-[#15236b] text-white font-semibold text-sm shadow-md hover:shadow-lg transition-all"
                >
                    {{ $template->ajakan_bertindak }}
                </a>
            </div>
        @endif
    </section>

    {{-- Susunan Blok Visual Nyata --}}
    @if (!empty($template->susunan_blok) && is_array($template->susunan_blok))
        <div class="space-y-0" id="landing-blocks-container">
            @foreach ($template->susunan_blok as $blok)
                <x-landing-blocks.renderer :block="$blok" :template="$template" />
            @endforeach
        </div>
    @endif

    {{-- Item FAQ --}}
    @if (!empty($template->item_faq) && is_array($template->item_faq))
        <section class="py-12 px-6 max-w-3xl mx-auto">
            <h2 class="text-xl font-bold text-slate-900 text-center mb-8">Pertanyaan yang Sering Diajukan</h2>
            <div class="space-y-4">
                @foreach ($template->item_faq as $faq)
                    <div class="p-4 rounded-xl border border-slate-200">
                        <h3 class="text-sm font-semibold text-slate-900 mb-1">{{ $faq['pertanyaan'] ?? '' }}</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">{{ $faq['jawaban'] ?? '' }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</article>
@endsection
