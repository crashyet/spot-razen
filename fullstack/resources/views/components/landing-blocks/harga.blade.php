@php
    $textMuted = $isDark ? 'text-slate-200' : 'text-slate-600';
    $orderRoute = ($template && $template->product) ? route('landing.produk.show', $template->product->slug) : route('landing.produk.index');
@endphp

<div class="space-y-8">
    <div class="space-y-2 max-w-2xl mx-auto">
        @if (!empty($b['judul']))
            <h2 class="text-xl sm:text-3xl font-extrabold tracking-tight {{ $isDark ? 'text-white' : 'text-slate-900' }}">
                {{ $b['judul'] }}
            </h2>
        @endif
        @if (!empty($b['konten']))
            <p class="text-xs sm:text-sm {{ $textMuted }} leading-relaxed">
                {{ $b['konten'] }}
            </p>
        @endif
    </div>

    @if (!empty($b['items']))
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 text-left items-stretch">
            @foreach ($b['items'] as $pkg)
                @php
                    $isFeatured = (bool) ($pkg['unggulan'] ?? false);
                    $cardBorder = $isFeatured ? 'ring-2 ring-[#1D2F8C] shadow-lg' : 'border-slate-200 shadow-xs';
                    $btnStyle = $isFeatured ? 'bg-[#1D2F8C] text-white hover:bg-[#17266F]' : ($isDark ? 'bg-white/20 text-white hover:bg-white/30' : 'bg-slate-100 text-slate-800 hover:bg-slate-200');
                @endphp
                <div class="p-6 rounded-2xl border flex flex-col justify-between transition-all {{ $isDark ? 'bg-white/10 border-white/15 text-white' : 'bg-white text-slate-900' }} {{ $cardBorder }}">
                    <div class="space-y-4">
                        @if ($isFeatured)
                            <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-[#1D2F8C] text-white">
                                Paket Unggulan
                            </span>
                        @endif
                        <div>
                            <h3 class="font-bold text-base sm:text-lg">{{ $pkg['nama'] ?? 'Paket' }}</h3>
                            <div class="mt-2 flex items-baseline gap-1">
                                <span class="text-2xl sm:text-3xl font-extrabold tracking-tight">{{ $pkg['harga'] ?? 'Rp 0' }}</span>
                                @if (!empty($pkg['periode']))
                                    <span class="text-xs {{ $textMuted }}">/ {{ $pkg['periode'] }}</span>
                                @endif
                            </div>
                        </div>

                        @if (!empty($pkg['fitur']) && is_array($pkg['fitur']))
                            <ul class="space-y-2 pt-4 border-t {{ $isDark ? 'border-white/10' : 'border-slate-100' }} text-xs">
                                @foreach ($pkg['fitur'] as $fitur)
                                    <li class="flex items-start gap-2">
                                        <svg class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                        <span class="{{ $textMuted }}">{{ $fitur }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <div class="pt-6">
                        <a href="{{ $pkg['tautan_tombol'] ?? $orderRoute }}" class="w-full inline-flex items-center justify-center px-4 py-2.5 rounded-xl font-semibold text-xs sm:text-sm transition-all shadow-xs {{ $btnStyle }}">
                            {{ $pkg['teks_tombol'] ?? 'Pilih Layanan Ini' }}
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

