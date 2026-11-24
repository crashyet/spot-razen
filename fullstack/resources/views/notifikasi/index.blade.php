@extends('layouts.dashboard')

@section('title', __('modules.notifications.title') . ' - Smart Service')
@section('header-title', __('modules.notifications.title'))

@section('content')
<div class="space-y-6">

    {{-- Header Halaman --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-1">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900">
                {{ __('modules.notifications.title') }}
            </h1>
        </div>
        @if($unreadCount > 0)
            <form action="{{ route('notifikasi.read_all') }}" method="POST">
                @csrf
                <button
                    type="submit"
                    class="px-3.5 py-2 text-xs font-semibold rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors cursor-pointer flex items-center gap-1.5 shadow-xs"
                >
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <span>{{ __('modules.notifications.mark_all_read') }}</span>
                </button>
            </form>
        @endif
    </div>

    @if(session('status'))
        <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs sm:text-sm text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    {{-- Tab Filter Status --}}
    <div class="flex items-center gap-2 border-b border-slate-200 pb-2">
        <a
            href="{{ route('notifikasi.index') }}"
            class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-colors {{ !request('status') ? 'bg-[#1D2F8C] text-white' : 'text-slate-600 hover:bg-slate-100' }}"
        >
            {{ __('modules.notifications.all') }}
        </a>
        <a
            href="{{ route('notifikasi.index', ['status' => 'unread']) }}"
            class="px-3 py-1.5 text-xs font-semibold rounded-lg flex items-center gap-1.5 transition-colors {{ request('status') === 'unread' ? 'bg-[#1D2F8C] text-white' : 'text-slate-600 hover:bg-slate-100' }}"
        >
            <span>{{ __('modules.notifications.unread') }}</span>
            @if($unreadCount > 0)
                <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ request('status') === 'unread' ? 'bg-white text-[#1D2F8C]' : 'bg-rose-500 text-white' }}">
                    {{ $unreadCount }}
                </span>
            @endif
        </a>
    </div>

    {{-- Daftar Notifikasi --}}
    <div class="space-y-3">
        @forelse($notifications as $notif)
            @php
                $data = $notif->data ?? [];
                $isUnread = is_null($notif->read_at);
                $tipe = $data['tipe'] ?? 'info';
                $badgeColor = match($tipe) {
                    'lead_panas' => 'bg-rose-50 text-rose-700 border-rose-200',
                    'sla_warning' => 'bg-amber-50 text-amber-700 border-amber-200',
                    'system_error' => 'bg-red-100 text-red-900 border-red-300 font-bold',
                    default => 'bg-blue-50 text-blue-700 border-blue-200',
                };
            @endphp
            <div class="bg-white rounded-2xl border {{ $isUnread ? 'border-[#1D2F8C]/40 bg-blue-50/10' : 'border-slate-200' }} p-4 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="space-y-1 min-w-0 flex-1">
                    <div class="flex items-center gap-2">
                        <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold border {{ $badgeColor }}">
                            {{ strtoupper(str_replace('_', ' ', $tipe)) }}
                        </span>
                        <h4 class="text-xs sm:text-sm font-bold text-slate-900">{{ $data['judul'] ?? __('modules.notifications.system_notice') }}</h4>
                        @if($isUnread)
                            <span class="w-2 h-2 rounded-full bg-[#1D2F8C]" title="{{ __('modules.notifications.unread') }}"></span>
                        @endif
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed">{{ $data['pesan'] ?? '' }}</p>
                    <span class="text-[11px] text-slate-400 block pt-0.5">
                        {{ \Carbon\Carbon::parse($data['waktu'] ?? $notif->created_at)->diffForHumans() }}
                    </span>
                </div>
                <div class="flex items-center gap-2 shrink-0 pt-2 sm:pt-0">
                    @if(!empty($data['tautan']))
                        <a
                            href="{{ route('notifikasi.open', $notif->id) }}"
                            class="px-3.5 py-1.5 text-xs font-semibold rounded-xl bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#dbe6fd] transition-colors"
                        >
                            {{ __('modules.notifications.open_detail') }}
                        </a>
                    @endif
                    @if($isUnread)
                        <form action="{{ route('notifikasi.read', $notif->id) }}" method="POST">
                            @csrf
                            <button
                                type="submit"
                                class="p-2 text-xs font-medium rounded-xl text-slate-500 hover:text-emerald-700 hover:bg-emerald-50 transition-colors cursor-pointer"
                                title="{{ __('modules.notifications.mark_as_read') }}"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="py-12 px-4 text-center bg-white rounded-2xl border border-slate-200">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 mx-auto mb-3">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                </div>
                <p class="text-sm text-slate-500 font-medium">{{ __('modules.notifications.empty') }}</p>
            </div>
        @endforelse

        @if($notifications->hasPages())
            <div class="pt-2">
                {{ $notifications->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
