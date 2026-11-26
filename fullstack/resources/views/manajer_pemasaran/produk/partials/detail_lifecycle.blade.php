{{-- Kontrol Status Penawaran & Aksi Cepat Produk dalam Satu Area Terpadu --}}
<div class="bg-white rounded-xl border border-[#E2E8F0] p-3.5 sm:p-4 shadow-xs">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
        {{-- Kiri: Status Penawaran & Kelompok Tindakan Status --}}
        <div class="flex flex-wrap items-center gap-2.5">
            <div class="flex items-center gap-2 sm:pr-2.5 sm:border-r sm:border-[#E2E8F0]">
                <span class="text-xs font-bold uppercase tracking-wider text-[#64748B] whitespace-nowrap">{{ __('marketing_products.offering_status') }}:</span>
                @if($produk->status === 'active')
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 whitespace-nowrap">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span>{{ __('marketing_products.status_active') }}
                    </span>
                @elseif($produk->status === 'draft')
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200 whitespace-nowrap">
                        {{ __('marketing_products.status_draft') }}
                    </span>
                @elseif($produk->status === 'paused')
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200 whitespace-nowrap">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1.5"></span>{{ __('marketing_products.status_paused') }}
                    </span>
                @else
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200 whitespace-nowrap">
                        {{ __('marketing_products.status_archived') }}
                    </span>
                @endif
            </div>

            {{-- Tombol Tindakan Status Penawaran --}}
            <div class="flex flex-wrap items-center gap-1.5">
                @if($produk->status !== 'active')
                    <form action="{{ route('manajer_pemasaran.produk.toggle-status', $produk) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="target_status" value="active">
                        <button
                            type="submit"
                            @if(!empty($missingFields)) disabled title="{{ __('dashboard.missing_required_attributes') }}" @endif
                            class="h-8 px-3 text-xs font-semibold rounded-lg bg-emerald-600 text-white hover:bg-emerald-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors cursor-pointer whitespace-nowrap"
                        >
                            {{ __('marketing_products.activate_product') }}
                        </button>
                    </form>
                @endif

                @if($produk->status === 'active')
                    <form action="{{ route('manajer_pemasaran.produk.toggle-status', $produk) }}" method="POST" data-confirm="{{ __('marketing_products.confirm_pause') }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="target_status" value="paused">
                        <button
                            type="submit"
                            class="h-8 px-3 text-xs font-semibold rounded-lg bg-amber-50 border border-amber-200 text-amber-700 hover:bg-amber-100 transition-colors cursor-pointer whitespace-nowrap"
                        >
                            {{ __('marketing_products.pause_offering') }}
                        </button>
                    </form>
                @endif

                @if($produk->status !== 'draft' && $produk->status !== 'archived')
                    <form action="{{ route('manajer_pemasaran.produk.toggle-status', $produk) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="target_status" value="draft">
                        <button
                            type="submit"
                            class="h-8 px-3 text-xs font-semibold rounded-lg border border-[#CBD5E1] text-[#64748B] hover:text-[#0F172A] hover:bg-slate-50 transition-colors cursor-pointer whitespace-nowrap"
                        >
                            {{ __('marketing_products.revert_to_draft') }}
                        </button>
                    </form>
                @endif

                @if($produk->status !== 'archived')
                    <form action="{{ route('manajer_pemasaran.produk.toggle-status', $produk) }}" method="POST" data-confirm="{{ __('marketing_products.confirm_archive') }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="target_status" value="archived">
                        <button
                            type="submit"
                            class="h-8 px-3 text-xs font-semibold rounded-lg bg-rose-50 border border-rose-200 text-rose-700 hover:bg-rose-100 transition-colors cursor-pointer whitespace-nowrap"
                        >
                            {{ __('marketing_products.archive_product') }}
                        </button>
                    </form>
                @endif
            </div>
        </div>

        {{-- Kanan: Aksi Produk (Kelola Varian, Basis Pengetahuan AI, Saran Segmen AI) --}}
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a
                href="{{ route('manajer_pemasaran.produk.varian.index', $produk) }}"
                class="h-9 px-3.5 inline-flex items-center justify-center gap-1.5 text-xs font-semibold rounded-xl bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#dbe6fd] transition-colors whitespace-nowrap"
            >
                <span>{{ __('marketing_products.manage_variants') }}</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] bg-[#1D2F8C] text-white">{{ $produk->variants->count() }}</span>
            </a>

            <a
                href="{{ route('manajer_pemasaran.produk.pengetahuan.index', $produk) }}"
                class="h-9 px-3.5 inline-flex items-center justify-center gap-1.5 text-xs font-semibold rounded-xl bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#dbe6fd] transition-colors whitespace-nowrap"
            >
                <svg class="w-4 h-4 shrink-0 text-[#1D2F8C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
                <span>{{ __('marketing_products.ai_knowledge_base') }}</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] bg-[#1D2F8C] text-white">{{ $produk->knowledgeDocuments->count() }}</span>
            </a>

            <a
                href="{{ route('manajer_pemasaran.produk.saran-segmen.index', $produk) }}"
                class="h-9 px-3.5 inline-flex items-center justify-center gap-1.5 text-xs font-semibold rounded-xl bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#dbe6fd] transition-colors whitespace-nowrap"
            >
                <svg class="w-4 h-4 shrink-0 text-[#1D2F8C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                <span>{{ __('marketing_products.ai_segment_suggestions') }}</span>
            </a>
        </div>
    </div>

    @if(!empty($missingFields))
        <div class="mt-3 p-3 rounded-lg bg-amber-50 border border-amber-200 text-xs text-amber-800">
            <span class="font-semibold block mb-0.5">{{ __('dashboard.missing_required_attributes') }}:</span>
            <span class="text-amber-900">{{ implode(', ', $missingFields) }}</span>
        </div>
    @endif
</div>
