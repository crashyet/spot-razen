{{-- Kolom Utama: Deskripsi, Atribut Dinamis, Target Pasar, dan FAQ --}}
<div class="space-y-4">
    {{-- Deskripsi Produk --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 sm:p-5 shadow-xs space-y-3">
        <h3 class="text-sm font-bold text-[#0F172A] border-b border-[#E2E8F0] pb-2">{{ __('dashboard.product_description') }}</h3>
        <div class="text-xs sm:text-sm text-[#0F172A] leading-relaxed whitespace-pre-line">
            {{ $produk->description ?: __('dashboard.no_product_description') }}
        </div>
    </div>

    {{-- Atribut Khusus Dinamis --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 sm:p-5 shadow-xs">
        <h3 class="text-sm font-bold text-[#0F172A] border-b border-[#E2E8F0] pb-2 mb-3">
            {{ __('dashboard.dynamic_custom_attributes') }} ({{ $produk->productType->name ?? 'Tipe Produk' }})
        </h3>

        @if($produk->productType && $produk->productType->fields->isNotEmpty())
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs sm:text-sm">
                @foreach($produk->productType->fields as $field)
                    @php
                        $val = $produk->custom_field_values[$field->field_key] ?? null;
                    @endphp
                    <div class="p-2.5 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                        <dt class="text-[11px] font-semibold text-[#64748B] uppercase tracking-wider">{{ $field->name }}</dt>
                        <dd class="mt-1 font-medium text-[#0F172A]">
                            @if($val !== null && $val !== '')
                                {{ is_array($val) ? implode(', ', $val) : $val }}
                            @else
                                <span class="text-[#94A3B8] italic">{{ __('dashboard.empty_field_italic') }}</span>
                            @endif
                        </dd>
                    </div>
                @endforeach
            </dl>
        @else
            <p class="text-xs text-[#64748B]">{{ __('dashboard.no_dynamic_attributes') }}</p>
        @endif
    </div>

    {{-- Target Pasar & Wilayah Layanan --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 sm:p-5 shadow-xs grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <h4 class="text-xs font-bold uppercase tracking-wider text-[#64748B] mb-1">{{ __('dashboard.ideal_target_market') }}</h4>
            <p class="text-xs sm:text-sm text-[#0F172A]">{{ $produk->target_market ?: '-' }}</p>
        </div>
        <div>
            <h4 class="text-xs font-bold uppercase tracking-wider text-[#64748B] mb-1">{{ __('dashboard.service_area') }}</h4>
            <p class="text-xs sm:text-sm text-[#0F172A]">{{ $produk->service_area ?: '-' }}</p>
        </div>
        <div class="sm:col-span-2 pt-2 border-t border-[#E2E8F0]">
            <h4 class="text-xs font-bold uppercase tracking-wider text-[#64748B] mb-1">{{ __('dashboard.terms_and_conditions') }}</h4>
            <p class="text-xs sm:text-sm text-[#0F172A] whitespace-pre-line">{{ $produk->terms_conditions ?: '-' }}</p>
        </div>
    </div>

    {{-- Tanya Jawab Produk (FAQ) --}}
    @if(!empty($produk->faq))
        <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 sm:p-5 shadow-xs space-y-3">
            <h3 class="text-sm font-bold text-[#0F172A] border-b border-[#E2E8F0] pb-2">{{ __('dashboard.product_faq') }}</h3>
            <div class="space-y-2.5">
                @foreach($produk->faq as $faq)
                    <div class="p-3 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                        <h5 class="text-xs font-bold text-[#1D2F8C]">{{ $faq['question'] }}</h5>
                        <p class="text-xs text-[#0F172A] mt-1">{{ $faq['answer'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
