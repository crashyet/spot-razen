@extends('layouts.dashboard')

@section('title', 'Live Chat CS Inbox Terpadu - Smart Service')

@section('content')
<div class="h-[calc(100vh-5rem)] flex flex-col -m-4 sm:-m-5 lg:-m-6 bg-slate-100/60 overflow-hidden">
    {{-- Alert Notifikasi Status / Error --}}
    @if (session('status'))
        <div class="bg-emerald-50 border-b border-emerald-200 px-4 py-2.5 text-xs text-emerald-800 font-medium flex items-center justify-between z-20 shrink-0">
            <span class="flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                {{ session('status') }}
            </span>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">&times;</button>
        </div>
    @endif
    @if (session('error') || $errors->any())
        <div class="bg-rose-50 border-b border-rose-200 px-4 py-2.5 text-xs text-rose-800 font-medium flex items-center justify-between z-20 shrink-0">
            <span class="flex items-center gap-2">
                <svg class="w-4 h-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('error') ?: $errors->first() }}
            </span>
            <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700">&times;</button>
        </div>
    @endif

    {{-- Main 3-Column Split View --}}
    <div class="flex-1 flex overflow-hidden">
        {{-- KOLOM 1: DAFTAR KONTAK OBROLAN (LEAD CONVERSATIONS LIST) --}}
        <div class="w-80 md:w-88 lg:w-96 bg-white border-r border-[#E2E8F0] flex flex-col shrink-0">
            {{-- Header Kolom Kontak --}}
            <div class="p-3.5 border-b border-[#E2E8F0] space-y-3 bg-white">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-base font-bold text-[#0F172A] flex items-center gap-2">
                            <span>Inbox Chat</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#1D2F8C] text-white">CS-01</span>
                        </h1>
                        <p class="text-[11px] text-[#64748B]">Obrolan real-time via WhatsApp</p>
                    </div>
                    <a href="{{ route('staf_cs_sales.komunikasi.index') }}" class="text-xs text-[#1D2F8C] hover:underline font-medium" title="Buka Riwayat Tabel">
                        Log Manual &rarr;
                    </a>
                </div>

                {{-- Form Pencarian Kontak --}}
                <form method="GET" action="{{ route('staf_cs_sales.inbox.index') }}" class="relative">
                    <input type="hidden" name="tab" value="{{ $tab }}">
                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Cari nama atau nomor telepon..."
                        class="w-full bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl pl-9 pr-8 py-1.5 text-xs text-[#0F172A] focus:outline-none focus:border-[#1D2F8C] focus:bg-white transition-colors"
                    >
                    <svg class="w-4 h-4 text-[#94A3B8] absolute left-2.5 top-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    @if($search)
                        <a href="{{ route('staf_cs_sales.inbox.index', ['tab' => $tab]) }}" class="absolute right-2.5 top-2 text-[#94A3B8] hover:text-[#0F172A] text-xs font-bold">&times;</a>
                    @endif
                </form>

                {{-- Filter Tab --}}
                <div class="flex items-center gap-1.5 pt-1 overflow-x-auto pb-1">
                    <a
                        href="{{ route('staf_cs_sales.inbox.index', ['tab' => 'all', 'search' => $search]) }}"
                        class="px-2.5 py-1 rounded-lg text-xs font-semibold whitespace-nowrap transition-colors {{ $tab === 'all' ? 'bg-[#1D2F8C] text-white shadow-xs' : 'bg-slate-100 text-[#64748B] hover:bg-slate-200' }}"
                    >
                        Semua
                    </a>
                    <a
                        href="{{ route('staf_cs_sales.inbox.index', ['tab' => 'need_followup', 'search' => $search]) }}"
                        class="px-2.5 py-1 rounded-lg text-xs font-semibold whitespace-nowrap transition-colors flex items-center gap-1.5 {{ $tab === 'need_followup' ? 'bg-amber-600 text-white shadow-xs' : 'bg-amber-50 text-amber-700 hover:bg-amber-100 border border-amber-200' }}"
                    >
                        <span>Tindak Lanjut</span>
                        @if($totalNeedFollowup > 0)
                            <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $tab === 'need_followup' ? 'bg-white text-amber-700 font-bold' : 'bg-amber-600 text-white font-bold' }}">
                                {{ $totalNeedFollowup }}
                            </span>
                        @endif
                    </a>
                    <a
                        href="{{ route('staf_cs_sales.inbox.index', ['tab' => 'my_leads', 'search' => $search]) }}"
                        class="px-2.5 py-1 rounded-lg text-xs font-semibold whitespace-nowrap transition-colors flex items-center gap-1.5 {{ $tab === 'my_leads' ? 'bg-[#1D2F8C] text-white shadow-xs' : 'bg-slate-100 text-[#64748B] hover:bg-slate-200' }}"
                    >
                        <span>Milik Saya</span>
                        @if($myLeadsCount > 0)
                            <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $tab === 'my_leads' ? 'bg-white text-[#1D2F8C] font-bold' : 'bg-slate-300 text-slate-700' }}">
                                {{ $myLeadsCount }}
                            </span>
                        @endif
                    </a>
                </div>
            </div>

            {{-- List Kontak Percakapan --}}
            <div class="flex-1 overflow-y-auto divide-y divide-[#F1F5F9]">
                @forelse($leads as $leadItem)
                    @php
                        $isActive = $activeLead && $activeLead->id === $leadItem->id;
                        $lastMsg = $leadItem->interactions->sortByDesc('waktu_interaksi')->first();
                        $statusBadgeClass = match($leadItem->status) {
                            'need_followup' => 'bg-amber-100 text-amber-800 border-amber-200',
                            'new' => 'bg-blue-100 text-blue-800 border-blue-200',
                            'qualified' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                            'won' => 'bg-green-100 text-green-800 border-green-200',
                            'lost' => 'bg-rose-100 text-rose-800 border-rose-200',
                            default => 'bg-slate-100 text-slate-700 border-slate-200',
                        };
                    @endphp
                    <a
                        href="{{ route('staf_cs_sales.inbox.show', array_merge(['lead' => $leadItem->id_publik], request()->only(['tab', 'search']))) }}"
                        class="block p-3 transition-colors relative {{ $isActive ? 'bg-[#EAF0FF]/80 border-l-4 border-l-[#1D2F8C]' : 'hover:bg-slate-50' }}"
                    >
                        <div class="flex items-start gap-3">
                            {{-- Inisial Avatar --}}
                            <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-xs shrink-0 {{ $isActive ? 'bg-[#1D2F8C] text-white' : 'bg-slate-200 text-slate-700' }}">
                                {{ strtoupper(substr($leadItem->nama, 0, 2)) }}
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between mb-1">
                                    <h2 class="text-xs font-bold text-[#0F172A] truncate">
                                        {{ $leadItem->nama }}
                                    </h2>
                                    <span class="text-[10px] text-[#94A3B8] whitespace-nowrap ml-1">
                                        {{ $lastMsg && $lastMsg->waktu_interaksi ? $lastMsg->waktu_interaksi->diffForHumans(null, true) : '' }}
                                    </span>
                                </div>

                                {{-- Snippet Pesan Terakhir --}}
                                <p class="text-[11px] text-[#64748B] truncate mb-1.5">
                                    {{ $lastMsg ? $lastMsg->ringkasan : 'Belum ada pesan obrolan.' }}
                                </p>

                                {{-- Tag & Status --}}
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <span class="px-1.5 py-0.5 rounded text-[9px] font-semibold border {{ $statusBadgeClass }}">
                                        {{ strtoupper(str_replace('_', ' ', $leadItem->status)) }}
                                    </span>
                                    @if($leadItem->product)
                                        <span class="px-1.5 py-0.5 rounded text-[9px] font-medium bg-slate-100 text-slate-600 truncate max-w-[110px]" title="{{ $leadItem->product->nama }}">
                                            {{ $leadItem->product->nama }}
                                        </span>
                                    @endif
                                    @if($leadItem->unread_count > 0)
                                        <span class="ml-auto inline-flex items-center justify-center w-4 h-4 rounded-full bg-rose-500 text-white text-[9px] font-bold">
                                            {{ $leadItem->unread_count }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="p-8 text-center text-[#94A3B8]">
                        <svg class="w-10 h-10 mx-auto mb-2 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                        <p class="text-xs font-semibold">Tidak ada percakapan ditemukan.</p>
                        <p class="text-[11px] mt-0.5">Kontak masuk dari WhatsApp atau kampanye akan tampil di sini.</p>
                    </div>
                @endforelse
            </div>

            {{-- Paginasi Kolom Kontak --}}
            @if($leads->hasPages())
                <div class="p-2 border-t border-[#E2E8F0] bg-[#F8FAFC]">
                    {{ $leads->links('pagination::simple-tailwind') }}
                </div>
            @endif
        </div>

        {{-- KOLOM 2: AREA THREAD PERCAKAPAN CHAT (ACTIVE CHAT WINDOW) --}}
        @if($activeLead)
            <div class="flex-1 flex flex-col bg-slate-50 overflow-hidden">
                {{-- Header Thread Chat Aktif --}}
                <div class="p-3.5 bg-white border-b border-[#E2E8F0] flex items-center justify-between shrink-0 shadow-xs">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-[#1D2F8C] text-white flex items-center justify-center font-bold text-xs shrink-0">
                            {{ strtoupper(substr($activeLead->nama, 0, 2)) }}
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h2 class="text-sm font-bold text-[#0F172A]">{{ $activeLead->nama }}</h2>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $statusBadgeClass }}">
                                    {{ strtoupper(str_replace('_', ' ', $activeLead->status)) }}
                                </span>
                            </div>
                            <div class="flex items-center gap-2 text-xs text-[#64748B] mt-0.5">
                                <span class="flex items-center gap-1 font-mono text-[11px]">
                                    <svg class="w-3 h-3 text-emerald-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.699c.96.541 1.961.828 2.796.828 3.182 0 5.768-2.587 5.768-5.766.001-3.182-2.585-5.814-5.768-5.814zm0 10.377c-.77 0-1.637-.253-2.327-.662l-.167-.099-1.58.415.422-1.541-.109-.174c-.456-.729-.698-1.516-.697-2.316.001-2.427 1.975-4.401 4.404-4.401 2.427 0 4.402 1.974 4.403 4.401-.001 2.427-1.976 4.377-4.456 4.377z"/></svg>
                                    {{ $activeLead->telepon }}
                                </span>
                                <span>&bull;</span>
                                <span class="text-[11px]">PIC: {{ $activeLead->assignedTo ? $activeLead->assignedTo->name : 'Belum Ditugaskan' }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Tombol Aksi Cepat Header --}}
                    <div class="flex items-center gap-2">
                        {{-- Form Cepat Ubah Status --}}
                        <form method="POST" action="{{ route('staf_cs_sales.inbox.status', $activeLead->id_publik) }}" class="flex items-center gap-1">
                            @csrf
                            <select
                                name="status"
                                onchange="this.form.submit()"
                                class="text-xs bg-[#F8FAFC] border border-[#CBD5E1] rounded-lg px-2.5 py-1 text-[#0F172A] font-semibold focus:outline-none focus:border-[#1D2F8C]"
                                title="Perbarui Status Prospek Langsung"
                            >
                                <option value="new" {{ $activeLead->status === 'new' ? 'selected' : '' }}>Baru (New)</option>
                                <option value="need_followup" {{ $activeLead->status === 'need_followup' ? 'selected' : '' }}>Perlu Tindak Lanjut</option>
                                <option value="qualified" {{ $activeLead->status === 'qualified' ? 'selected' : '' }}>Terkualifikasi (Qualified)</option>
                                <option value="proposal" {{ $activeLead->status === 'proposal' ? 'selected' : '' }}>Tahap Proposal</option>
                                <option value="negotiation" {{ $activeLead->status === 'negotiation' ? 'selected' : '' }}>Negosiasi</option>
                                <option value="won" {{ $activeLead->status === 'won' ? 'selected' : '' }}>Menang (Won)</option>
                                <option value="lost" {{ $activeLead->status === 'lost' ? 'selected' : '' }}>Gugur (Lost)</option>
                            </select>
                        </form>

                        {{-- Tombol Toggle Panel Intelijen Kanan --}}
                        <button
                            type="button"
                            onclick="toggleIntelPanel()"
                            class="px-2.5 py-1 rounded-lg border border-[#E2E8F0] bg-white text-xs font-semibold text-[#0F172A] hover:bg-slate-50 flex items-center gap-1.5 shadow-2xs"
                        >
                            <svg class="w-3.5 h-3.5 text-[#1D2F8C]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Info Detail</span>
                        </button>
                    </div>
                </div>

                {{-- Area Percakapan Obrolan (Bubbles) --}}
                <div id="chat-messages-container" class="flex-1 overflow-y-auto p-4 space-y-3 bg-[#F8FAFC]/50">
                    <div class="text-center my-2">
                        <span class="px-3 py-1 rounded-full bg-slate-200/70 text-[10px] font-semibold text-slate-600">
                            Awal Riwayat Komunikasi &bull; Percakapan Terenkripsi
                        </span>
                    </div>

                    @forelse($messages as $msg)
                        @php
                            $text = $msg->ringkasan;
                            $isIncoming = str_starts_with(strtolower((string)$text), 'pesan masuk');
                            $isBot = str_contains(strtolower((string)$msg->nama_kontak), 'bot');
                            $isEscalation = str_contains(strtolower((string)$msg->nama_kontak), 'eskalasi');

                            // Bersihkan prefix ringkasan agar tampil rapi layaknya chat
                            $cleanText = preg_replace('/^(Pesan Masuk:\s*|Pesan Keluar \(WA\):\s*|Balasan Bot:\s*)/i', '', (string)$text);
                        @endphp

                        @if($isIncoming)
                            {{-- Bubble Pesan Masuk dari Pelanggan (Sisi Kiri) --}}
                            <div class="flex items-start gap-2 max-w-[80%] md:max-w-[70%]">
                                <div class="w-7 h-7 rounded-full bg-emerald-600 text-white flex items-center justify-center font-bold text-[10px] shrink-0 mt-1">
                                    {{ strtoupper(substr($activeLead->nama, 0, 1)) }}
                                </div>
                                <div class="bg-white border border-[#E2E8F0] rounded-2xl rounded-tl-xs p-3 shadow-2xs text-xs text-[#0F172A] space-y-1">
                                    <div class="flex items-center justify-between gap-3 text-[10px] text-emerald-700 font-bold mb-0.5">
                                        <span>{{ $activeLead->nama }}</span>
                                        <span class="text-[#94A3B8] font-normal">{{ $msg->waktu_interaksi ? $msg->waktu_interaksi->format('H:i') : '' }}</span>
                                    </div>
                                    <p class="leading-relaxed whitespace-pre-wrap">{!! nl2br(e($cleanText)) !!}</p>
                                </div>
                            </div>
                        @elseif($isEscalation)
                            {{-- Bubble Alert Khusus Eskalasi Handover (Tengah / Warning) --}}
                            <div class="my-2 mx-auto max-w-[85%] bg-amber-50 border border-amber-200 rounded-xl p-2.5 text-xs text-amber-900 flex items-start gap-2 shadow-2xs">
                                <svg class="w-4 h-4 text-amber-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                <div class="flex-1">
                                    <span class="font-bold block text-[11px]">Sinyal Eskalasi AI ke CS Manusia (CB-04)</span>
                                    <p class="text-[11px] text-amber-800">{!! nl2br(e($cleanText)) !!}</p>
                                </div>
                                <span class="text-[10px] text-amber-600 whitespace-nowrap">{{ $msg->waktu_interaksi ? $msg->waktu_interaksi->format('H:i') : '' }}</span>
                            </div>
                        @elseif($isBot)
                            {{-- Bubble Balasan Otomatis Bot AI (Sisi Kanan - Nuansa Slate/Indigo) --}}
                            <div class="flex items-start gap-2 max-w-[80%] md:max-w-[70%] ml-auto justify-end">
                                <div class="bg-[#F1F5F9] border border-[#CBD5E1] rounded-2xl rounded-tr-xs p-3 text-xs text-[#1E293B] space-y-1 shadow-2xs">
                                    <div class="flex items-center justify-between gap-3 text-[10px] font-bold text-[#1D2F8C] mb-0.5">
                                        <span class="flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                            </svg>
                                            <span>Razen AI Virtual Assistant</span>
                                        </span>
                                        <span class="text-[#94A3B8] font-normal">{{ $msg->waktu_interaksi ? $msg->waktu_interaksi->format('H:i') : '' }}</span>
                                    </div>
                                    <p class="leading-relaxed whitespace-pre-wrap">{!! nl2br(e($cleanText)) !!}</p>
                                </div>
                                <div class="w-7 h-7 rounded-full bg-[#1D2F8C]/10 text-[#1D2F8C] flex items-center justify-center shrink-0 mt-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                            </div>
                        @else
                            {{-- Bubble Balasan CS Manusia (Sisi Kanan - Indigo Penuh) --}}
                            <div class="flex items-start gap-2 max-w-[80%] md:max-w-[70%] ml-auto justify-end">
                                <div class="bg-[#1D2F8C] text-white rounded-2xl rounded-tr-xs p-3 text-xs space-y-1 shadow-xs">
                                    <div class="flex items-center justify-between gap-3 text-[10px] text-indigo-200 font-semibold mb-0.5">
                                        <span>{{ $msg->nama_kontak ?: 'Staf CS' }}</span>
                                        <span class="text-indigo-200 font-normal">{{ $msg->waktu_interaksi ? $msg->waktu_interaksi->format('H:i') : '' }}</span>
                                    </div>
                                    <p class="leading-relaxed whitespace-pre-wrap">{!! nl2br(e($cleanText)) !!}</p>
                                    <div class="text-right text-[10px] text-indigo-200 flex items-center justify-end gap-1">
                                        <span>Terkirim</span>
                                        <svg class="w-3.5 h-3.5 text-indigo-300 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                </div>
                                <div class="w-7 h-7 rounded-full bg-[#1D2F8C] text-white flex items-center justify-center font-bold text-[10px] shrink-0 mt-1">
                                    CS
                                </div>
                            </div>
                        @endif
                    @empty
                        <div class="text-center py-12 text-[#94A3B8]">
                            <p class="text-xs">Belum ada percakapan tercatat untuk prospek ini.</p>
                            <p class="text-[11px] mt-1">Ketikkan balasan di bawah untuk memulai interaksi via WhatsApp.</p>
                        </div>
                    @endforelse
                </div>

                {{-- Baris Input Kirim Balasan (Chat Footer) --}}
                <div class="p-3 bg-white border-t border-[#E2E8F0] space-y-2 shrink-0">
                    {{-- Pustaka Balasan Cepat & Mode Dibantu AI (CB-10, CB-11) --}}
                    <div class="flex items-center justify-between gap-1.5 overflow-x-auto pb-1 text-xs">
                        <div class="flex items-center gap-1.5 overflow-x-auto">
                            <span class="text-[11px] text-[#94A3B8] font-semibold flex items-center gap-1 shrink-0">
                                <span>Balasan:</span>
                            </span>
                            @foreach($quickReplies->take(4) as $qr)
                                <button
                                    type="button"
                                    onclick="insertQuickReply(@js($qr->konten))"
                                    class="px-2 py-0.5 rounded-md bg-slate-100 hover:bg-[#EAF0FF] hover:text-[#1D2F8C] text-slate-700 text-[11px] font-medium whitespace-nowrap transition-colors border border-slate-200/60"
                                    title="{{ $qr->konten }}"
                                >
                                    /{{ $qr->pintasan }} ({{ $qr->judul }})
                                </button>
                            @endforeach
                            <a href="{{ route('staf_cs_sales.balasan_cepat.index') }}" class="text-[11px] text-[#1D2F8C] hover:underline whitespace-nowrap ml-1 font-semibold">
                                + Kelola
                            </a>
                        </div>

                        {{-- Tombol Mode Dibantu AI & Koreksi Knowledge (CB-10, CB-11) --}}
                        <div class="flex items-center gap-1.5 shrink-0">
                            <button
                                type="button"
                                id="btn-ai-draft"
                                onclick="requestAiDraft('{{ route('staf_cs_sales.inbox.ai_draft', $activeLead->id_publik) }}')"
                                class="px-2.5 py-1 rounded-md bg-purple-50 hover:bg-purple-100 text-purple-700 text-[11px] font-semibold transition-colors border border-purple-200 flex items-center gap-1.5"
                                title="Gunakan AI untuk menyusun draf balasan yang bisa Anda edit sebelum kirim (CB-10)"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                                <span>Draf Balasan AI</span>
                            </button>

                            <button
                                type="button"
                                onclick="openCorrectionModal('{{ route('staf_cs_sales.inbox.correct_ai', $activeLead->id_publik) }}')"
                                class="px-2 py-1 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-700 text-[11px] font-semibold transition-colors border border-amber-200 flex items-center gap-1.5"
                                title="Koreksi jawaban bot dan simpan ke basis pengetahuan RAG (CB-11)"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                                <span>Koreksi Bot</span>
                            </button>
                        </div>
                    </div>

                    {{-- Form Input Pesan --}}
                    <form id="chat-reply-form" method="POST" action="{{ route('staf_cs_sales.inbox.send', $activeLead->id_publik) }}" class="flex items-end gap-2">
                        @csrf
                        <div class="flex-1 relative">
                            <textarea
                                id="chat-message-input"
                                name="message"
                                rows="2"
                                placeholder="Ketik pesan balasan WhatsApp... (Tekan Enter untuk kirim, Shift+Enter untuk baris baru)"
                                class="w-full bg-[#F8FAFC] border border-[#CBD5E1] rounded-xl px-3 py-2 text-xs text-[#0F172A] focus:outline-none focus:border-[#1D2F8C] focus:bg-white resize-none transition-colors"
                                required
                            ></textarea>
                        </div>

                        <button
                            type="submit"
                            id="btn-send-message"
                            class="px-4 py-2.5 rounded-xl bg-[#1D2F8C] text-white font-semibold text-xs hover:bg-[#15236b] transition-colors flex items-center gap-1.5 shadow-xs shrink-0 h-[42px]"
                        >
                            <span>Kirim</span>
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                            </svg>
                        </button>
                    </form>

                    {{-- Status Kepatuhan & OutboundGateway Protection Info --}}
                    <div class="flex items-center justify-between text-[10px] text-[#94A3B8]">
                        <span class="flex items-center gap-1 text-emerald-700 font-medium">
                            <svg class="w-3 h-3 text-emerald-600 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                            Dilindungi OutboundGateway &bull; Jam Kerja & Kuota Tervalidasi
                        </span>
                        <span>Nomor Tujuan: {{ $activeLead->telepon }}</span>
                    </div>
                </div>
            </div>

            {{-- KOLOM 3: PANEL INTELIJEN & DETAIL PROSPEK (LEAD INTELLIGENCE SIDEBAR) --}}
            <div id="intel-panel" class="w-80 bg-white border-l border-[#E2E8F0] overflow-y-auto p-4 space-y-4 shrink-0 hidden xl:block transition-all duration-200">
                <div class="flex items-center justify-between border-b border-[#E2E8F0] pb-3">
                    <h2 class="text-xs font-bold text-[#0F172A] uppercase tracking-wider">Intelijen & Atribusi</h2>
                    <span class="text-[10px] px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-mono">ID: {{ substr($activeLead->id_publik, 0, 8) }}</span>
                </div>

                {{-- Detail Profil --}}
                <div class="space-y-2 text-xs">
                    <label class="text-[10px] font-bold text-[#94A3B8] uppercase block">Profil Kontak</label>
                    <div class="bg-[#F8FAFC] p-2.5 rounded-xl border border-[#E2E8F0] space-y-1.5">
                        <div class="flex justify-between">
                            <span class="text-[#64748B]">Nama Lengkap</span>
                            <span class="font-semibold text-[#0F172A]">{{ $activeLead->nama }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-[#64748B]">Nomor WA</span>
                            <span class="font-mono text-[#0F172A]">{{ $activeLead->telepon }}</span>
                        </div>
                        @if($activeLead->email)
                            <div class="flex justify-between">
                                <span class="text-[#64748B]">Email</span>
                                <span class="font-mono text-[#0F172A] truncate max-w-[150px]">{{ $activeLead->email }}</span>
                            </div>
                        @endif
                        @if($activeLead->kota)
                            <div class="flex justify-between">
                                <span class="text-[#64748B]">Kota/Wilayah</span>
                                <span class="text-[#0F172A]">{{ $activeLead->kota }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between">
                            <span class="text-[#64748B]">Izin Kontak WA</span>
                            <span class="font-semibold text-emerald-700">{{ strtoupper($activeLead->status_persetujuan_whatsapp ?: 'Granted') }}</span>
                        </div>
                    </div>
                </div>

                {{-- Atribusi Iklan (Sprint 3: AD-03) --}}
                <div class="space-y-2 text-xs">
                    <label class="text-[10px] font-bold text-[#94A3B8] uppercase block">Sumber Atribusi Iklan</label>
                    <div class="bg-[#F8FAFC] p-2.5 rounded-xl border border-[#E2E8F0] space-y-1.5">
                        <div class="flex justify-between">
                            <span class="text-[#64748B]">Google Click (GCLID)</span>
                            <span class="font-mono text-[11px] {{ $activeLead->gclid ? 'text-emerald-700 font-bold' : 'text-slate-400' }}">
                                {{ $activeLead->gclid ? 'Tercatat (' . substr($activeLead->gclid, 0, 8) . '...)' : '-' }}
                            </span>
                        </div>
                        @if($activeLead->utm_source)
                            <div class="flex justify-between">
                                <span class="text-[#64748B]">UTM Source</span>
                                <span class="font-semibold text-[#0F172A]">{{ $activeLead->utm_source }}</span>
                            </div>
                        @endif
                        @if($activeLead->utm_campaign)
                            <div class="flex justify-between">
                                <span class="text-[#64748B]">UTM Campaign</span>
                                <span class="font-semibold text-[#0F172A]">{{ $activeLead->utm_campaign }}</span>
                            </div>
                        @endif
                        @if($activeLead->halaman_mendarat)
                            <div class="text-[11px]">
                                <span class="text-[#64748B] block mb-0.5">Halaman Pertama:</span>
                                <span class="text-[#0F172A] font-mono break-all">{{ $activeLead->halaman_mendarat }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Produk yang Diminati --}}
                @if($activeLead->product)
                    <div class="space-y-2 text-xs">
                        <label class="text-[10px] font-bold text-[#94A3B8] uppercase block">Produk / Layanan</label>
                        <div class="bg-indigo-50/50 p-2.5 rounded-xl border border-indigo-100 space-y-1.5">
                            <span class="font-bold text-[#1D2F8C] block">{{ $activeLead->product->nama }}</span>
                            <p class="text-[11px] text-slate-600 line-clamp-2">{{ $activeLead->product->deskripsi }}</p>
                            @if($activeLead->product->variants->isNotEmpty())
                                <div class="mt-2 pt-2 border-t border-indigo-100 text-[11px] space-y-1">
                                    <span class="font-semibold text-[#1D2F8C] block text-[10px] uppercase">Varian Resmi:</span>
                                    @foreach($activeLead->product->variants as $var)
                                        <div class="flex justify-between text-slate-700">
                                            <span>{{ $var->nama }}</span>
                                            <span class="font-semibold">Rp {{ number_format((float)$var->harga, 0, ',', '.') }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                {{-- Riwayat Pesanan Prospek --}}
                <div class="space-y-2 text-xs">
                    <label class="text-[10px] font-bold text-[#94A3B8] uppercase block">Riwayat Transaksi ({{ $orders->count() }})</label>
                    <div class="space-y-1.5">
                        @forelse($orders as $ord)
                            <div class="bg-white p-2.5 rounded-xl border border-[#E2E8F0] space-y-1 text-[11px]">
                                <div class="flex justify-between items-center">
                                    <span class="font-mono font-bold text-[#0F172A]">{{ $ord->nomor_pesanan }}</span>
                                    <span class="px-1.5 py-0.5 rounded text-[9px] font-bold {{ $ord->status === 'dibayar' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                        {{ strtoupper(str_replace('_', ' ', $ord->status)) }}
                                    </span>
                                </div>
                                <div class="flex justify-between text-slate-600">
                                    <span>{{ $ord->variant ? $ord->variant->nama : 'Paket Standar' }}</span>
                                    <span class="font-bold text-[#0F172A]">Rp {{ number_format((float)$ord->total_harga, 0, ',', '.') }}</span>
                                </div>
                                @if($ord->status === 'menunggu_pembayaran')
                                    <div class="pt-1 flex items-center justify-between border-t border-slate-100">
                                        <span class="text-[10px] text-slate-400">
                                            @if($ord->jumlah_pengingat > 0)
                                                Diingatkan {{ $ord->jumlah_pengingat }}x
                                            @else
                                                Belum diingatkan
                                            @endif
                                        </span>
                                        <form method="POST" action="{{ route('staf_cs_sales.inbox.remind_order', [$activeLead->id_publik, $ord->id]) }}" class="inline" data-confirm="Kirimkan pengingat pembayaran WhatsApp untuk pesanan {{ $ord->nomor_pesanan }}?">
                                            @csrf
                                            <button type="submit" class="px-2 py-0.5 rounded bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-[10px] font-bold transition-colors">
                                                Kirim Pengingat WA
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="bg-[#F8FAFC] p-3 rounded-xl border border-dashed border-[#CBD5E1] text-center text-[11px] text-[#94A3B8]">
                                Belum ada pesanan dibuat untuk prospek ini.
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- Tombol Aksi Lanjutan CS --}}
                <div class="pt-2 border-t border-[#E2E8F0] space-y-2">
                    <a
                        href="{{ route('staf_cs_sales.proposal.index', ['action' => 'create', 'lead_id' => $activeLead->id]) }}"
                        class="w-full block text-center py-2 px-3 rounded-xl bg-white border border-[#1D2F8C] text-[#1D2F8C] text-xs font-semibold hover:bg-[#EAF0FF] transition-colors"
                    >
                        + Buat Proposal Solusi
                    </a>
                </div>
            </div>
        @else
            {{-- State Kosong Jika Belum Ada Chat yang Dipilih --}}
            <div class="flex-1 flex flex-col items-center justify-center p-8 text-center bg-slate-50">
                <div class="w-16 h-16 rounded-2xl bg-[#EAF0FF] text-[#1D2F8C] flex items-center justify-center mb-3 shadow-xs">
                    <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                </div>
                <h2 class="text-base font-bold text-[#0F172A] mb-1">Pilih Percakapan Prospek</h2>
                <p class="text-xs text-[#64748B] max-w-sm">Pilih salah satu kontak di panel kiri untuk membuka riwayat obrolan dan merespons pesan WhatsApp secara langsung.</p>
            </div>
        @endif
    </div>
</div>

{{-- Skrip Interaktivitas Inbox CS --}}
<script>
    // Scroll otomatis ke dasar obrolan saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
        const chatContainer = document.getElementById('chat-messages-container');
        if (chatContainer) {
            chatContainer.scrollTop = chatContainer.scrollHeight;
        }

        // Enter untuk kirim, Shift+Enter untuk baris baru
        const msgInput = document.getElementById('chat-message-input');
        if (msgInput) {
            msgInput.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    if (this.value.trim().length > 0) {
                        document.getElementById('chat-reply-form').submit();
                    }
                }
            });
        }
    });

    // Sisipkan teks balasan cepat ke textarea
    function insertQuickReply(text) {
        const input = document.getElementById('chat-message-input');
        if (input) {
            input.value = text;
            input.focus();
        }
    }

    // Toggle tampilan panel intelijen kanan pada layar sedang/kecil
    function toggleIntelPanel() {
        const panel = document.getElementById('intel-panel');
        if (panel) {
            panel.classList.toggle('hidden');
        }
    }

    // Permintaan draf balasan AI (Mode Dibantu AI - CB-10)
    async function requestAiDraft(url) {
        const btn = document.getElementById('btn-ai-draft');
        const input = document.getElementById('chat-message-input');
        if (!btn || !input) return;

        const originalText = btn.innerHTML;
        btn.innerHTML = '<span class="animate-pulse">Menyusun...</span>';
        btn.disabled = true;

        try {
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            });
            const data = await res.json();
            if (data.success && data.draft_reply) {
                input.value = data.draft_reply;
                input.focus();
            } else {
                alert('Gagal menyusun draf: ' + (data.error || 'Terjadi kesalahan sistem'));
            }
        } catch (err) {
            alert('Koneksi ke AI Service gagal.');
        } finally {
            btn.innerHTML = originalText;
            btn.disabled = false;
        }
    }

    // Dialog prompt koreksi jawaban bot ke Knowledge Base (CB-11)
    async function openCorrectionModal(url) {
        const question = prompt("Masukkan pertanyaan atau topik yang dijawab keliru oleh bot:");
        if (!question) return;

        const answer = prompt("Masukkan jawaban resmi/koreksi yang benar:");
        if (!answer) return;

        try {
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    pertanyaan: question,
                    jawaban_benar: answer
                })
            });
            const data = await res.json();
            if (data.success) {
                alert('Koreksi berhasil disimpan ke basis pengetahuan RAG!');
            } else {
                alert('Gagal menyimpan koreksi: ' + (data.message || 'Terjadi kesalahan'));
            }
        } catch (err) {
            alert('Gagal menghubungi server.');
        }
    }
</script>
@endsection
