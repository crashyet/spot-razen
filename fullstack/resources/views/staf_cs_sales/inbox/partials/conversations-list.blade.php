{{-- PANEL KIRI: DAFTAR PERCAKAPAN (CARD INBOX CHAT INDEPENDEN, 300-340px) --}}
<div class="{{ request()->routeIs('staf_cs_sales.inbox.show') ? 'hidden md:flex' : 'flex' }} w-full md:w-[300px] lg:w-[320px] xl:w-[340px] bg-white rounded-2xl border border-[#E2E8F0] shadow-2xs flex-col shrink-0 overflow-hidden">
    {{-- Header Panel Kontak --}}
    <div class="p-3.5 border-b border-[#E2E8F0] space-y-3 bg-white shrink-0">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-[#0F172A]">Inbox Chat</h2>
                <p class="text-[11px] text-[#64748B]">Obrolan real-time via WhatsApp</p>
            </div>
            <a href="{{ route('staf_cs_sales.komunikasi.index') }}" class="text-xs text-[#1D2F8C] hover:underline font-semibold" title="Buka Riwayat Tabel Komunikasi">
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
                class="w-full bg-[#F8FAFC] border border-[#CBD5E1] rounded-xl pl-9 pr-8 py-2 text-xs text-[#0F172A] focus:outline-none focus:border-[#1D2F8C] focus:bg-white transition-colors"
            >
            <svg class="w-4 h-4 text-[#94A3B8] absolute left-2.5 top-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            @if($search)
                <a href="{{ route('staf_cs_sales.inbox.index', ['tab' => $tab]) }}" class="absolute right-2.5 top-2.5 text-[#94A3B8] hover:text-[#0F172A] text-xs font-bold" title="Hapus Pencarian">&times;</a>
            @endif
        </form>

        {{-- Filter Tab --}}
        <div class="flex items-center gap-1.5 pt-0.5 overflow-x-auto pb-0.5">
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
                            <h3 class="text-xs font-bold text-[#0F172A] truncate">
                                {{ $leadItem->nama }}
                            </h3>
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
        <div class="p-2 border-t border-[#E2E8F0] bg-[#F8FAFC] shrink-0">
            {{ $leads->links('pagination::simple-tailwind') }}
        </div>
    @endif
</div>
