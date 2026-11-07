@php
    $textMuted = $isDark ? 'text-slate-200' : 'text-slate-600';
    $boxBg = $isDark ? 'bg-white/15 border-white/20 text-white' : 'bg-white border-slate-200 text-slate-900 shadow-xs';
    $targetTime = !empty($b['waktu_target']) ? $b['waktu_target'] : now()->addDays(3)->format('Y-m-d H:i:s');
@endphp

<div class="space-y-6 max-w-2xl mx-auto" data-countdown-container data-target="{{ $targetTime }}" data-expired-message="{{ $b['pesan_selesai'] ?? 'Promo telah berakhir.' }}">
    <div class="space-y-2">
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

    {{-- Kotak Timer Hitung Mundur --}}
    <div class="grid grid-cols-4 gap-2 sm:gap-4 max-w-md mx-auto" data-countdown-boxes>
        <div class="p-3 sm:p-4 rounded-2xl border text-center {{ $boxBg }}">
            <span class="block text-xl sm:text-3xl font-extrabold text-[#1D2F8C]" data-countdown-unit="days">00</span>
            <span class="text-[10px] sm:text-xs font-semibold uppercase tracking-wider {{ $textMuted }}">Hari</span>
        </div>
        <div class="p-3 sm:p-4 rounded-2xl border text-center {{ $boxBg }}">
            <span class="block text-xl sm:text-3xl font-extrabold text-[#1D2F8C]" data-countdown-unit="hours">00</span>
            <span class="text-[10px] sm:text-xs font-semibold uppercase tracking-wider {{ $textMuted }}">Jam</span>
        </div>
        <div class="p-3 sm:p-4 rounded-2xl border text-center {{ $boxBg }}">
            <span class="block text-xl sm:text-3xl font-extrabold text-[#1D2F8C]" data-countdown-unit="minutes">00</span>
            <span class="text-[10px] sm:text-xs font-semibold uppercase tracking-wider {{ $textMuted }}">Menit</span>
        </div>
        <div class="p-3 sm:p-4 rounded-2xl border text-center {{ $boxBg }}">
            <span class="block text-xl sm:text-3xl font-extrabold text-[#1D2F8C]" data-countdown-unit="seconds">00</span>
            <span class="text-[10px] sm:text-xs font-semibold uppercase tracking-wider {{ $textMuted }}">Detik</span>
        </div>
    </div>

    <div class="hidden p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs font-semibold text-amber-900" data-countdown-expired>
        {{ $b['pesan_selesai'] ?? 'Promo telah berakhir.' }}
    </div>

    @if (!empty($b['teks_tombol']))
        <div class="pt-2">
            <a href="{{ $b['tautan_tombol'] }}" class="inline-flex items-center justify-center px-6 py-3 rounded-xl font-bold text-xs sm:text-sm text-white bg-[#1D2F8C] hover:bg-[#17266F] shadow-md transition-all">
                {{ $b['teks_tombol'] }}
            </a>
        </div>
    @endif
</div>

