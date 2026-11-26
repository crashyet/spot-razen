{{-- Kolom Samping: Informasi Kepemilikan, Ringkasan Varian, dan Basis Pengetahuan AI --}}
<div class="space-y-4">
    {{-- Informasi Kepemilikan --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 shadow-xs space-y-3 text-xs">
        <h3 class="font-bold text-[#0F172A] border-b border-[#E2E8F0] pb-2">{{ __('dashboard.ownership_info') }}</h3>
        <div>
            <span class="block text-[#64748B]">{{ __('dashboard.owning_brand') }}:</span>
            <span class="font-semibold text-[#0F172A]">{{ $produk->brand->name ?? '—' }}</span>
        </div>
        <div>
            <span class="block text-[#64748B]">{{ __('dashboard.person_in_charge') }}:</span>
            <span class="font-semibold text-[#0F172A]">{{ $produk->owner->name ?? __('dashboard.not_assigned') }}</span>
        </div>
        <div>
            <span class="block text-[#64748B]">{{ __('dashboard.slug_url') }}:</span>
            <code class="font-mono text-[11px] text-[#1D2F8C] break-all">{{ $produk->slug }}</code>
        </div>
        <div>
            <span class="block text-[#64748B]">{{ __('dashboard.created_at_label') }}:</span>
            <span class="text-[#0F172A]">{{ $produk->created_at?->format('d M Y, H:i') }}</span>
        </div>
        <div>
            <span class="block text-[#64748B] mb-1">{{ __('dashboard.ai_bot_language') }}:</span>
            <div class="flex flex-wrap gap-1">
                @php
                    $langLabels = ['id' => 'ID', 'en' => 'EN', 'ar' => 'AR', 'zh' => 'ZH', 'ja' => 'JA', 'ms' => 'MS'];
                @endphp
                @forelse($produk->bahasa_aktif ?? ['id'] as $lang)
                    <span class="px-2 py-0.5 rounded-md bg-[#EAF0FF] text-[#1D2F8C] font-semibold text-[11px]">
                        {{ $langLabels[$lang] ?? strtoupper($lang) }}
                    </span>
                @empty
                    <span class="px-2 py-0.5 rounded-md bg-gray-100 text-gray-700 text-[11px]">ID</span>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Ringkasan Varian & Paket --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 shadow-xs space-y-3">
        <div class="flex items-center justify-between border-b border-[#E2E8F0] pb-2">
            <h3 class="font-bold text-xs sm:text-sm text-[#0F172A]">{{ __('dashboard.variants_and_packages') }}</h3>
            <a href="{{ route('manajer_pemasaran.produk.varian.index', [$produk, 'action' => 'create']) }}" class="text-xs font-semibold text-[#1D2F8C] hover:underline">{{ __('dashboard.add_variant_shortcut') }}</a>
        </div>

        <div class="space-y-2">
            @forelse($produk->variants as $variant)
                <div class="p-2.5 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] text-xs flex items-center justify-between gap-3">
                    <div class="min-w-0 flex-1">
                        <span class="font-bold text-[#0F172A] block truncate">{{ $variant->name }}</span>
                        @if(!empty($variant->sku))
                            <span class="text-[11px] font-mono text-[#64748B] block truncate">SKU: {{ $variant->sku }}</span>
                        @endif
                    </div>
                    <div class="text-right shrink-0">
                        <span class="whitespace-nowrap font-bold text-[#1D2F8C] block">Rp {{ number_format($variant->price, 0, ',', '.') }}</span>
                        <span class="text-[10px] font-medium {{ $variant->isAvailable() ? 'text-emerald-600' : 'text-rose-600 font-semibold' }}">
                            {{ $variant->isAvailable() ? __('dashboard.available') : __('dashboard.unavailable_or_out') }}
                        </span>
                    </div>
                </div>
            @empty
                <p class="text-xs text-[#64748B] text-center py-2">{{ __('dashboard.no_variants_summary') }}</p>
            @endforelse
        </div>
    </div>

    {{-- Basis Pengetahuan AI --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 shadow-xs space-y-3">
        <div class="flex items-center justify-between border-b border-[#E2E8F0] pb-2">
            <h3 class="font-bold text-xs sm:text-sm text-[#0F172A] flex items-center gap-1.5">
                <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
                <span>{{ __('dashboard.ai_knowledge_base') }}</span>
            </h3>
            <a href="{{ route('manajer_pemasaran.produk.pengetahuan.index', $produk) }}" class="text-xs font-semibold text-[#1D2F8C] hover:underline">{{ __('dashboard.manage_and_upload') }}</a>
        </div>

        <div class="text-xs space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-[#64748B]">{{ __('dashboard.indexed_documents') }}:</span>
                <span class="font-bold text-emerald-600">{{ __('dashboard.indexed_files', ['count' => $produk->knowledgeDocuments->where('status_indeks', 'terindeks')->count()]) }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-[#64748B]">{{ __('dashboard.total_vector_chunks') }}:</span>
                <span class="font-semibold text-[#0F172A]">{{ __('dashboard.vector_chunks', ['count' => $produk->knowledgeDocuments->sum('vektor_chunk_count')]) }}</span>
            </div>

            @if($produk->knowledgeDocuments->isNotEmpty())
                <div class="pt-2 border-t border-[#E2E8F0] space-y-1.5">
                    @foreach($produk->knowledgeDocuments->take(3) as $kdoc)
                        <div class="p-2 rounded bg-[#F8FAFC] border border-[#E2E8F0] text-[11px] flex items-center justify-between">
                            <span class="truncate max-w-[170px] text-[#0F172A]" title="{{ $kdoc->judul }}">{{ $kdoc->judul }}</span>
                            <span class="px-1.5 py-0.2 rounded text-[10px] {{ $kdoc->isIndexed() ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $kdoc->isIndexed() ? 'AI Ready' : $kdoc->status_indeks }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-[11px] text-[#64748B] pt-1">
                    {{ __('dashboard.no_knowledge_docs') }}
                </p>
            @endif

            <div class="pt-2">
                <a
                    href="{{ route('manajer_pemasaran.produk.pengetahuan.index', $produk) }}"
                    class="w-full block text-center px-3 py-1.5 text-xs font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors"
                >
                    {{ __('dashboard.upload_doc_sync_faq') }}
                </a>
            </div>
        </div>
    </div>
</div>
