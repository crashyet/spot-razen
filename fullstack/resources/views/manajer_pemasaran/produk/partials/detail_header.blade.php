{{-- Header Detail Master Produk dengan Identitas & Tombol Aksi --}}
<div class="space-y-3 pb-1">
    {{-- Breadcrumb Navigasi Kembali ke Daftar Master Produk --}}
    <div>
        <a
            href="{{ route('manajer_pemasaran.produk.index') }}"
            class="inline-flex items-center gap-1.5 text-xs text-[#1D2F8C] hover:underline font-semibold"
        >
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            <span>{{ __('dashboard.back') }} ke {{ __('dashboard.audit.obj_product') }}</span>
        </a>
    </div>

    {{-- Judul Master Produk & Toolbar Tombol Aksi Terpadu --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div class="space-y-1">
            <div class="flex flex-wrap items-center gap-2.5">
                <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[#0F172A]">
                    {{ $produk->name }}
                </h2>
                @if($produk->status === 'active')
                    <span class="px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        {{ __('dashboard.status_active') }}
                    </span>
                @elseif($produk->status === 'draft')
                    <span class="px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 text-[#64748B] border border-slate-200">
                        {{ __('dashboard.status_draft') }}
                    </span>
                @elseif($produk->status === 'paused')
                    <span class="px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                        {{ __('dashboard.status_paused') }}
                    </span>
                @else
                    <span class="px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-red-50 text-red-700 border border-red-200">
                        {{ __('dashboard.status_archived') }}
                    </span>
                @endif
            </div>
            <p class="text-xs sm:text-sm text-[#64748B]">
                {{ __('dashboard.owning_brand') }}: <span class="font-semibold text-[#0F172A]">{{ $produk->brand->name ?? '—' }}</span> | {{ __('dashboard.audit.obj_product_type') }}: <span class="font-semibold text-[#1D2F8C]">{{ $produk->productType->name ?? '—' }}</span>
            </p>
        </div>

        {{-- Toolbar Tombol Fitur Pendukung & Aksi Utama --}}
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a
                href="{{ route('manajer_pemasaran.produk.varian.index', $produk) }}"
                class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 text-xs font-semibold rounded-xl bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#dbe6fd] transition-colors"
            >
                <span>{{ __('dashboard.manage_variants') }}</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] bg-[#1D2F8C] text-white">{{ $produk->variants->count() }}</span>
            </a>
            <a
                href="{{ route('manajer_pemasaran.produk.pengetahuan.index', $produk) }}"
                class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 text-xs font-semibold rounded-xl bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#dbe6fd] transition-colors"
            >
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
                <span>{{ __('dashboard.ai_knowledge_base') }}</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] bg-[#1D2F8C] text-white">{{ $produk->knowledgeDocuments->count() }}</span>
            </a>
            <a
                href="{{ route('manajer_pemasaran.produk.saran-segmen.index', $produk) }}"
                class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 text-xs font-semibold rounded-xl bg-indigo-50 text-indigo-700 border border-indigo-200 hover:bg-indigo-100 transition-colors"
            >
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                <span>{{ __('dashboard.ai_segment_suggestions') }}</span>
            </a>
            <button
                type="button"
                data-modal-open="modal-ubah-master-produk-{{ $produk->slug }}"
                class="inline-flex items-center justify-center gap-1.5 px-4 py-2 text-xs font-semibold rounded-xl bg-[#1D2F8C] text-white hover:bg-[#17266F] shadow-xs transition-colors cursor-pointer"
            >
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                <span>{{ __('dashboard.edit_product') }}</span>
            </button>
        </div>
    </div>
</div>
