{{-- AREA PERCAKAPAN AKTIF (ACTIVE CHAT WINDOW) --}}
@php
    $statusBadgeClass = match($activeLead->status) {
        'need_followup' => 'bg-amber-100 text-amber-800 border-amber-200',
        'new' => 'bg-blue-100 text-blue-800 border-blue-200',
        'qualified' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
        'won' => 'bg-green-100 text-green-800 border-green-200',
        'lost' => 'bg-rose-100 text-rose-800 border-rose-200',
        default => 'bg-slate-100 text-slate-700 border-slate-200',
    };
@endphp
<div class="flex-1 flex flex-col h-full overflow-hidden min-w-0">
    {{-- Header Thread Chat Aktif --}}
    <div class="p-2.5 sm:p-3.5 bg-white border-b border-[#E2E8F0] flex items-center justify-between gap-2 sm:gap-3 shrink-0 shadow-xs">
        <div class="flex items-center gap-2 sm:gap-2.5 min-w-0 flex-1">
            {{-- Tombol Kembali ke Daftar Obrolan (Khusus Layar Mobile) --}}
            <a
                href="{{ route('staf_cs_sales.inbox.index', request()->only(['tab', 'search'])) }}"
                class="md:hidden p-1.5 -ml-1 text-slate-500 hover:text-slate-800 rounded-lg hover:bg-slate-100 transition-colors shrink-0"
                title="Kembali ke Daftar Kontak"
            >
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <div class="hidden sm:flex w-10 h-10 rounded-full bg-[#1D2F8C] text-white items-center justify-center font-bold text-xs shrink-0">
                {{ strtoupper(substr($activeLead->nama, 0, 2)) }}
            </div>
            <div class="min-w-0 flex-1">
                <div class="flex items-center gap-1.5 sm:gap-2">
                    <h2 class="text-xs sm:text-sm font-bold text-[#0F172A] truncate">{{ $activeLead->nama }}</h2>
                    <span class="hidden sm:inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold border shrink-0 {{ $statusBadgeClass }}">
                        {{ strtoupper(str_replace('_', ' ', $activeLead->status)) }}
                    </span>
                </div>
                <div class="flex items-center gap-1.5 sm:gap-2 text-xs text-[#64748B] mt-0.5 truncate">
                    <span class="flex items-center gap-1 font-mono text-[10px] sm:text-[11px] shrink-0">
                        <svg class="w-3 h-3 text-emerald-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.699c.96.541 1.961.828 2.796.828 3.182 0 5.768-2.587 5.768-5.766.001-3.182-2.585-5.814-5.768-5.814zm0 10.377c-.77 0-1.637-.253-2.327-.662l-.167-.099-1.58.415.422-1.541-.109-.174c-.456-.729-.698-1.516-.697-2.316.001-2.427 1.975-4.401 4.404-4.401 2.427 0 4.402 1.974 4.403 4.401-.001 2.427-1.976 4.377-4.456 4.377z"/></svg>
                        {{ $activeLead->telepon }}
                    </span>
                    <span class="hidden sm:inline">&bull;</span>
                    <span class="hidden sm:inline text-[11px] truncate">PIC: {{ $activeLead->assignedTo ? $activeLead->assignedTo->name : 'Belum Ditugaskan' }}</span>
                </div>
            </div>
        </div>

        {{-- Aksi Kanan: Status Dropdown & Tombol Info Kontak Drawer --}}
        <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
            {{-- Form Cepat Ubah Status --}}
            <form method="POST" action="{{ route('staf_cs_sales.inbox.status', $activeLead->id_publik) }}" class="flex items-center">
                @csrf
                <select
                    name="status"
                    onchange="this.form.submit()"
                    class="text-xs bg-[#F8FAFC] border border-[#CBD5E1] rounded-lg px-2 sm:px-2.5 py-1.5 text-[#0F172A] font-semibold focus:outline-none focus:border-[#1D2F8C] max-w-[112px] sm:max-w-[145px] truncate"
                    title="Perbarui Status Prospek Langsung"
                >
                    <option value="new" {{ $activeLead->status === 'new' ? 'selected' : '' }}>Baru</option>
                    <option value="need_followup" {{ $activeLead->status === 'need_followup' ? 'selected' : '' }}>Tindak Lanjut</option>
                    <option value="qualified" {{ $activeLead->status === 'qualified' ? 'selected' : '' }}>Terkualifikasi</option>
                    <option value="proposal" {{ $activeLead->status === 'proposal' ? 'selected' : '' }}>Proposal</option>
                    <option value="negotiation" {{ $activeLead->status === 'negotiation' ? 'selected' : '' }}>Negosiasi</option>
                    <option value="won" {{ $activeLead->status === 'won' ? 'selected' : '' }}>Menang (Won)</option>
                    <option value="lost" {{ $activeLead->status === 'lost' ? 'selected' : '' }}>Gugur (Lost)</option>
                </select>
            </form>

            {{-- Tombol Buka Floating Info Kontak Card --}}
            <button
                type="button"
                id="btn-toggle-contact-card"
                data-action="toggle-contact-card"
                class="px-2 sm:px-3 py-1.5 rounded-lg border border-[#E2E8F0] bg-white text-xs font-semibold text-[#0F172A] hover:bg-slate-50 hover:border-[#CBD5E1] flex items-center gap-1.5 shadow-2xs transition-colors cursor-pointer shrink-0"
                title="Lihat Profil & Atribusi Kontak"
                aria-expanded="false"
                aria-controls="contact-floating-card"
            >
                <svg class="w-4 h-4 text-[#1D2F8C]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <span class="hidden sm:inline">Info Kontak</span>
            </button>
        </div>
    </div>

    {{-- Area Percakapan Obrolan (Bubbles) --}}
    <div id="chat-messages-container" class="flex-1 overflow-y-auto p-4 sm:p-5 space-y-3 bg-[#F8FAFC]/60">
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
                $cleanText = preg_replace('/^(Pesan Masuk(?: \(Chat Web\))?:\s*|Pesan Keluar \(WA\):\s*|Balasan Bot:\s*)/i', '', (string)$text);
            @endphp

            @if($isIncoming)
                {{-- Bubble Pesan Masuk dari Pelanggan (Sisi Kiri) --}}
                <div class="flex items-start gap-2.5 max-w-[85%] md:max-w-[70%]">
                    <div class="w-8 h-8 rounded-full bg-emerald-600 text-white flex items-center justify-center font-bold text-[11px] shrink-0 mt-0.5">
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
                <div class="my-2 mx-auto max-w-[90%] md:max-w-[80%] bg-amber-50 border border-amber-200 rounded-xl p-2.5 text-xs text-amber-900 flex items-start gap-2 shadow-2xs">
                    <svg class="w-4 h-4 text-amber-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <div class="flex-1">
                        <span class="font-bold block text-[11px]">Sinyal Eskalasi AI ke CS Manusia</span>
                        <p class="text-[11px] text-amber-800">{!! nl2br(e($cleanText)) !!}</p>
                    </div>
                    <span class="text-[10px] text-amber-600 whitespace-nowrap">{{ $msg->waktu_interaksi ? $msg->waktu_interaksi->format('H:i') : '' }}</span>
                </div>
            @elseif($isBot)
                {{-- Bubble Balasan Otomatis Bot AI (Sisi Kanan - Nuansa Slate/Indigo) --}}
                <div class="flex items-start gap-2.5 max-w-[85%] md:max-w-[70%] ml-auto justify-end">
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
                    <div class="w-8 h-8 rounded-full bg-[#1D2F8C]/10 text-[#1D2F8C] flex items-center justify-center shrink-0 mt-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                </div>
            @else
                {{-- Bubble Balasan CS Manusia (Sisi Kanan - Biru Razen) --}}
                <div class="flex items-start gap-2.5 max-w-[85%] md:max-w-[70%] ml-auto justify-end">
                    <div class="bg-[#1D2F8C] text-white rounded-2xl rounded-tr-xs p-3 text-xs space-y-1 shadow-xs">
                        <div class="flex items-center justify-between gap-3 text-[10px] text-indigo-200 font-semibold mb-0.5">
                            <span>{{ $msg->nama_kontak ?: 'Staf CS' }}</span>
                            <span class="text-indigo-200 font-normal">{{ $msg->waktu_interaksi ? $msg->waktu_interaksi->format('H:i') : '' }}</span>
                        </div>
                        <p class="leading-relaxed whitespace-pre-wrap">{!! nl2br(e($cleanText)) !!}</p>
                        @if (str_starts_with((string) $msg->ringkasan, 'Pengiriman Ditolak'))
                            {{-- Pesan yang ditolak gateway tidak boleh tampil sebagai terkirim --}}
                            <div class="text-right text-[10px] font-semibold flex items-center justify-end gap-1">
                                <span class="px-1.5 py-0.5 rounded-md bg-red-500/90 text-white">Gagal terkirim</span>
                            </div>
                        @else
                            <div class="text-right text-[10px] text-indigo-200 flex items-center justify-end gap-1">
                                <span>Terkirim</span>
                                <svg class="w-3.5 h-3.5 text-indigo-300 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                        @endif
                    </div>
                    <div class="w-8 h-8 rounded-full bg-[#1D2F8C] text-white flex items-center justify-center font-bold text-[11px] shrink-0 mt-0.5">
                        CS
                    </div>
                </div>
            @endif
        @empty
            <div class="text-center py-16 text-[#94A3B8]">
                <p class="text-xs font-semibold">Belum ada percakapan tercatat untuk prospek ini.</p>
                <p class="text-[11px] mt-1">Ketikkan balasan di bawah untuk memulai interaksi langsung via WhatsApp.</p>
            </div>
        @endforelse
    </div>

    {{-- Baris Input Kirim Balasan (Composer Footer) --}}
    <div class="p-3.5 bg-white border-t border-[#E2E8F0] space-y-2.5 shrink-0">
        {{-- Toolbar Balasan Cepat & Mode AI --}}
        <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-2 pb-0.5 text-xs">
            <div class="flex items-center gap-1.5 overflow-x-auto min-w-0">
                <span class="text-[11px] text-[#94A3B8] font-semibold flex items-center gap-1 shrink-0">
                    <span>Balasan:</span>
                </span>
                @foreach($quickReplies->take(4) as $qr)
                    <button
                        type="button"
                        data-action="insert-quick-reply"
                        data-content="{{ $qr->konten }}"
                        class="px-2 py-0.5 rounded-md bg-slate-100 hover:bg-[#EAF0FF] hover:text-[#1D2F8C] text-slate-700 text-[11px] font-medium whitespace-nowrap transition-colors border border-slate-200/60 cursor-pointer"
                        title="{{ $qr->konten }}"
                    >
                        /{{ $qr->pintasan }} ({{ $qr->judul }})
                    </button>
                @endforeach
                <a href="{{ route('staf_cs_sales.balasan_cepat.index') }}" class="text-[11px] text-[#1D2F8C] hover:underline whitespace-nowrap ml-1 font-semibold">
                    + Kelola
                </a>
            </div>

            {{-- Tombol Draf Balasan AI & Koreksi Bot --}}
            <div class="flex items-center gap-1.5 shrink-0">
                <button
                    type="button"
                    id="btn-ai-draft"
                    data-action="ai-draft"
                    data-url="{{ route('staf_cs_sales.inbox.ai_draft', $activeLead->id_publik) }}"
                    class="px-2.5 py-1 rounded-md bg-purple-50 hover:bg-purple-100 text-purple-700 text-[11px] font-semibold transition-colors border border-purple-200 flex items-center gap-1.5 cursor-pointer"
                    title="Gunakan AI untuk menyusun draf balasan yang dapat disesuaikan sebelum dikirim"
                >
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                    <span>Draf Balasan AI</span>
                </button>

                <button
                    type="button"
                    data-action="correct-ai"
                    data-url="{{ route('staf_cs_sales.inbox.correct_ai', $activeLead->id_publik) }}"
                    class="px-2 py-1 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-700 text-[11px] font-semibold transition-colors border border-amber-200 flex items-center gap-1.5 cursor-pointer"
                    title="Koreksi respons bot dan simpan ke basis pengetahuan RAG"
                >
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    <span>Koreksi Bot</span>
                </button>
            </div>
        </div>

        {{-- Form Input Pesan & Tombol Kirim --}}
        <form id="chat-reply-form" method="POST" action="{{ route('staf_cs_sales.inbox.send', $activeLead->id_publik) }}" class="flex items-center gap-2.5">
            @csrf
            <div class="flex-1 relative">
                <textarea
                    id="chat-message-input"
                    name="message"
                    rows="2"
                    placeholder="Ketik balasan WhatsApp… (Enter kirim, Shift+Enter baris baru)"
                    class="block w-full bg-[#F8FAFC] border border-[#CBD5E1] rounded-xl px-3.5 py-2 text-xs text-[#0F172A] focus:outline-none focus:border-[#1D2F8C] focus:bg-white resize-none transition-colors"
                    required
                ></textarea>
            </div>

            <button
                type="submit"
                id="btn-send-message"
                class="inline-flex items-center justify-center gap-1.5 px-3 sm:px-4.5 py-2.5 rounded-xl bg-[#1D2F8C] hover:bg-[#152369] text-white font-semibold text-xs transition-colors shadow-xs shrink-0 h-[42px] cursor-pointer"
            >
                <span>Kirim</span>
                <svg class="w-3.5 h-3.5 rotate-90 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                </svg>
            </button>
        </form>

        {{-- Status Kepatuhan & OutboundGateway Protection Info --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-0.5 text-[10px] text-[#94A3B8]">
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
