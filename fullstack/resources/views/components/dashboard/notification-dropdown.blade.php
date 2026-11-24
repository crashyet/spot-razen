@php
    $headerUnreadCount = auth()->user()?->unreadNotifications()->count() ?? 0;
    $headerNotifications = auth()->user()?->notifications()->latest()->take(5)->get() ?? collect();
@endphp

<div class="relative" id="header-notification-container">
    {{-- Tombol Pemicu Dropdown Notifikasi --}}
    <button
        type="button"
        id="header-notification-btn"
        class="p-2 rounded-xl text-[#64748B] hover:text-[#0F172A] hover:bg-slate-100 transition-colors focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] relative inline-flex items-center justify-center cursor-pointer"
        title="Notifikasi"
        aria-label="Notifikasi sistem"
        aria-expanded="false"
        aria-haspopup="true"
    >
        <svg class="h-5 w-5 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
        </svg>
        @if($headerUnreadCount > 0)
            <span class="pointer-events-none absolute top-1 right-1 flex h-4 min-w-4 px-1 items-center justify-center rounded-full bg-rose-600 text-[10px] font-bold text-white shadow-xs">
                {{ $headerUnreadCount > 99 ? '99+' : $headerUnreadCount }}
            </span>
        @endif
    </button>

    {{-- Panel Dropdown Notifikasi --}}
    <div
        id="header-notification-dropdown"
        class="hidden absolute right-0 mt-2 w-80 sm:w-96 rounded-2xl bg-white border border-[#E2E8F0] shadow-xl z-50 text-left overflow-hidden transition-all duration-150"
        role="dialog"
        aria-label="Daftar Notifikasi"
    >
        {{-- Header Dropdown --}}
        <div class="px-4 py-3 border-b border-[#E2E8F0] flex items-center justify-between gap-2 bg-slate-50/60">
            <div class="flex items-center gap-2">
                <h3 class="text-sm font-bold text-[#0F172A]">{{ __('dashboard.notifications') }}</h3>
                @if($headerUnreadCount > 0)
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-[#EAF0FF] text-[#1D2F8C]">
                        {{ $headerUnreadCount }} {{ __('dashboard.new') }}
                    </span>
                @endif
            </div>
            @if($headerUnreadCount > 0)
                <form action="{{ route('notifikasi.read_all') }}" method="POST">
                    @csrf
                    <button
                        type="submit"
                        class="text-xs font-semibold text-[#1D2F8C] hover:text-[#152369] transition-colors cursor-pointer"
                    >
                        {{ __('dashboard.mark_all_read') }}
                    </button>
                </form>
            @endif
        </div>

        {{-- Daftar Notifikasi (Maksimal 5 Terbaru) --}}
        <div class="max-h-[380px] overflow-y-auto divide-y divide-slate-100">
            @forelse($headerNotifications as $notif)
                @php
                    $data = $notif->data ?? [];
                    $isUnread = is_null($notif->read_at);
                    $tipe = $data['tipe'] ?? 'info';
                    $iconBg = match($tipe) {
                        'lead_panas' => 'bg-rose-50 text-rose-600',
                        'sla_warning' => 'bg-amber-50 text-amber-600',
                        'system_error' => 'bg-red-50 text-red-600',
                        default => 'bg-[#EAF0FF] text-[#1D2F8C]',
                    };
                @endphp
                <a
                    href="{{ route('notifikasi.open', $notif->id) }}"
                    class="flex items-start gap-3 p-3.5 hover:bg-slate-50 transition-colors group {{ $isUnread ? 'bg-blue-50/25' : '' }}"
                >
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl {{ $iconBg }} mt-0.5">
                        @if($tipe === 'lead_panas')
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z" />
                            </svg>
                        @elseif($tipe === 'sla_warning')
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        @elseif($tipe === 'system_error')
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        @else
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between gap-1.5">
                            <p class="text-xs font-bold text-[#0F172A] truncate group-hover:text-[#1D2F8C] transition-colors">
                                {{ $data['judul'] ?? 'Pemberitahuan Sistem' }}
                            </p>
                            @if($isUnread)
                                <span class="h-2 w-2 rounded-full bg-[#1D2F8C] shrink-0" title="Belum dibaca"></span>
                            @endif
                        </div>
                        <p class="text-xs text-[#64748B] line-clamp-2 mt-0.5 leading-relaxed">
                            {{ $data['pesan'] ?? '' }}
                        </p>
                        <span class="text-[11px] text-[#94A3B8] block mt-1">
                            {{ \Carbon\Carbon::parse($data['waktu'] ?? $notif->created_at)->diffForHumans() }}
                        </span>
                    </div>
                </a>
            @empty
                <div class="py-10 px-4 text-center">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-400 mx-auto mb-2">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                    </div>
                    <p class="text-xs text-[#64748B] font-medium">{{ __('dashboard.no_notifications') }}</p>
                </div>
            @endforelse
        </div>

        {{-- Footer Dropdown --}}
        <div class="p-2.5 bg-slate-50/80 border-t border-[#E2E8F0] text-center">
            <a
                href="{{ route('notifikasi.index') }}"
                class="block py-1.5 px-3 rounded-xl text-xs font-semibold text-[#1D2F8C] hover:bg-[#EAF0FF]/60 transition-colors"
            >
                {{ __('dashboard.view_all_notifications') }}
            </a>
        </div>
    </div>
</div>
