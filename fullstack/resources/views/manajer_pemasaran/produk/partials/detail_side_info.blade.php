@php
    $hasCustomAttributes = false;
    $customFieldsWithValues = [];
    if ($produk->productType && $produk->productType->fields->isNotEmpty()) {
        foreach ($produk->productType->fields as $field) {
            $val = $produk->custom_field_values[$field->field_key] ?? null;
            if ($val !== null && $val !== '' && $val !== []) {
                $hasCustomAttributes = true;
                $customFieldsWithValues[] = ['field' => $field, 'value' => $val];
            }
        }
    }
@endphp

{{-- Kolom Kanan: Informasi Kepemilikan (Dipadatkan), Basis Pengetahuan AI, dan Informasi Tambahan Dinamis --}}
<div class="space-y-4">
    {{-- Informasi Kepemilikan: Layout Grid 2 Kolom Padat & Rapi --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 sm:p-5 shadow-xs space-y-2.5 text-xs">
        <h3 class="text-sm font-bold text-[#0F172A] border-b border-[#E2E8F0] pb-1.5">{{ __('marketing_products.ownership_info') }}</h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-2 pt-0.5">
            <div>
                <span class="block text-[11px] font-medium text-[#64748B]">{{ __('marketing_products.owning_brand') }}</span>
                <span class="font-semibold text-[#0F172A] text-xs sm:text-sm">{{ $produk->brand->name ?? '—' }}</span>
            </div>
            <div>
                <span class="block text-[11px] font-medium text-[#64748B]">{{ __('marketing_products.person_in_charge') }}</span>
                <span class="font-semibold text-[#0F172A] text-xs sm:text-sm">{{ $produk->owner->name ?? __('marketing_products.not_assigned') }}</span>
            </div>
            <div>
                <span class="block text-[11px] font-medium text-[#64748B]">{{ __('marketing_products.created_at') }}</span>
                <span class="font-semibold text-[#0F172A]">{{ $produk->created_at?->format('d M Y, H:i') }}</span>
            </div>
            <div>
                <span class="block text-[11px] font-medium text-[#64748B] mb-0.5">{{ __('marketing_products.ai_bot_language') }}</span>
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
            <div class="sm:col-span-2 pt-2 border-t border-[#E2E8F0]/70">
                <span class="block text-[11px] font-medium text-[#64748B]">{{ __('marketing_products.slug_url') }}</span>
                <code class="font-mono text-[11px] text-[#1D2F8C] break-all leading-relaxed">{{ $produk->slug }}</code>
            </div>
        </div>
    </div>

    {{-- Basis Pengetahuan AI --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 sm:p-5 shadow-xs space-y-3">
        <div class="flex items-center justify-between border-b border-[#E2E8F0] pb-2">
            <h3 class="font-bold text-sm text-[#0F172A] flex items-center gap-1.5">
                <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
                <span>{{ __('marketing_products.ai_knowledge_base') }}</span>
            </h3>
            <a href="{{ route('manajer_pemasaran.produk.pengetahuan.index', $produk) }}" class="text-xs font-semibold text-[#1D2F8C] hover:underline">
                {{ __('marketing_products.manage_knowledge') }}
            </a>
        </div>

        <div class="text-xs space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-[#64748B]">{{ __('marketing_products.total_documents') }}:</span>
                <span class="font-bold text-[#0F172A]">{{ __('marketing_products.document_count', ['count' => $produk->knowledgeDocuments->count()]) }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-[#64748B]">{{ __('marketing_products.ready_documents') }}:</span>
                <span class="font-bold text-[#0F172A]">
                    {{ __('marketing_products.ready_count', ['count' => $produk->knowledgeDocuments->where('status_indeks', 'terindeks')->count()]) }}
                </span>
            </div>

            @if($produk->knowledgeDocuments->isNotEmpty())
                <div class="pt-2 border-t border-[#E2E8F0] space-y-1.5">
                    @foreach($produk->knowledgeDocuments->take(3) as $kdoc)
                        <div class="p-2 rounded bg-[#F8FAFC] border border-[#E2E8F0] text-[11px] flex items-center justify-between gap-2">
                            <span class="truncate max-w-[160px] text-[#0F172A]" title="{{ $kdoc->judul }}">{{ $kdoc->judul }}</span>
                            <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold {{ $kdoc->isIndexed() ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $kdoc->isIndexed() ? __('marketing_products.status_ready') : __('marketing_products.status_processing') }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-[11px] text-[#64748B] pt-1">
                    {{ __('marketing_products.no_knowledge_materials') }}
                </p>
            @endif

            <div class="pt-2">
                <a
                    href="{{ route('manajer_pemasaran.produk.pengetahuan.index', $produk) }}"
                    class="w-full block text-center px-3 py-1.5 text-xs font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors"
                >
                    {{ __('marketing_products.manage_knowledge') }}
                </a>
            </div>
        </div>
    </div>

    {{-- Informasi Tambahan (Atribut Dinamis jika tersedia) --}}
    @if($hasCustomAttributes)
        <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 sm:p-5 shadow-xs">
            <h3 class="text-sm font-bold text-[#0F172A] border-b border-[#E2E8F0] pb-2 mb-3">
                {{ __('marketing_products.additional_info') }}
            </h3>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs sm:text-sm">
                @foreach($customFieldsWithValues as $item)
                    <div class="p-2.5 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                        <dt class="text-[11px] font-semibold text-[#64748B] uppercase tracking-wider">{{ $item['field']->name }}</dt>
                        <dd class="mt-1 font-medium text-[#0F172A]">
                            {{ is_array($item['value']) ? implode(', ', $item['value']) : $item['value'] }}
                        </dd>
                    </div>
                @endforeach
            </dl>
        </div>
    @endif
</div>
