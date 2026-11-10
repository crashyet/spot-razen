@extends('layouts.dashboard')

@section('title', 'Notifikasi Internal - Smart Service')
@section('header-title', 'Pusat Notifikasi Internal')

@section('content')
<div class="space-y-5 max-w-4xl mx-auto">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-1">
        <div>
            <span class="text-xs font-semibold text-[#1D2F8C] uppercase tracking-wider block">Pemberitahuan Sistem (AK-04)</span>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 mt-0.5">
                Notifikasi Internal
            </h2>
            <p class="mt-1 text-xs sm:text-sm text-slate-500 max-w-none">
                Peringatan prospek panas, batas SLA respons, dan informasi sistem terpadu.
            </p>
        </div>
        @if($unreadCount > 0)
            <form action="{{ route('notifikasi.read_all') }}" method="POST">
                @csrf
                <button
                    type="submit"
                    class="px-3.5 py-2 text-xs font-semibold rounded-lg bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors cursor-pointer flex items-center gap-1.5"
                >
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <span>Tandai Semua Dibaca</span>
                </button>
            </form>
        @endif
    </div>

    @if(session('status'))
        <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs sm:text-sm text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    {{-- Tab Filter --}}
    <div class="flex items-center gap-2 border-b border-slate-200 pb-2">
        <a
            href="{{ route('notifikasi.index') }}"
            class="px-3 py-1.5 text-xs font-semibold rounded-lg {{ !request('status') ? 'bg-[#1D2F8C] text-white' : 'text-slate-600 hover:bg-slate-100' }}"
        >
            Semua
        </a>
        <a
            href="{{ route('notifikasi.index', ['status' => 'unread']) }}"
            class="px-3 py-1.5 text-xs font-semibold rounded-lg flex items-center gap-1.5 {{ request('status') === 'unread' ? 'bg-[#1D2F8C] text-white' : 'text-slate-600 hover:bg-slate-100' }}"
        >
            <span>Belum Dibaca</span>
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
                $data = $notif->data;
                $isUnread = is_null($notif->read_at);
                $tipe = $data['tipe'] ?? 'info';
                $badgeColor = match($tipe) {
                    'lead_panas' => 'bg-rose-50 text-rose-700 border-rose-200',
                    'sla_warning' => 'bg-amber-50 text-amber-700 border-amber-200',
                    'system_error' => 'bg-red-100 text-red-900 border-red-300 font-bold',
                    default => 'bg-blue-50 text-blue-700 border-blue-200',
                };
            @endphp
            <div class="bg-white rounded-xl border {{ $isUnread ? 'border-[#1D2F8C]/40 bg-blue-50/10' : 'border-slate-200' }} p-4 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold border {{ $badgeColor }}">
                            {{ strtoupper(str_replace('_', ' ', $tipe)) }}
                        </span>
                        <h4 class="text-xs sm:text-sm font-bold text-slate-900">{{ $data['judul'] ?? 'Pemberitahuan Sistem' }}</h4>
                        @if($isUnread)
                            <span class="w-2 h-2 rounded-full bg-[#1D2F8C]" title="Belum dibaca"></span>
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
                            href="{{ $data['tautan'] }}"
                            class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#dbe6fd] transition-colors"
                        >
                            Buka Detail
                        </a>
                    @endif
                    @if($isUnread)
                        <form action="{{ route('notifikasi.read', $notif->id) }}" method="POST">
                            @csrf
                            <button
                                type="submit"
                                class="p-1.5 text-xs font-medium rounded-lg text-slate-500 hover:text-emerald-700 hover:bg-emerald-50 transition-colors cursor-pointer"
                                title="Tandai dibaca"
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
            <div class="p-8 text-center bg-white rounded-xl border border-slate-200 text-slate-400 italic text-xs">
                Tidak ada notifikasi saat ini.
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
