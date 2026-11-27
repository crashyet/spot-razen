{{-- FLOATING POP-UP CARD INFORMASI KONTAK (WIDGET STYLE) --}}
<div
    id="contact-floating-card"
    class="hidden absolute top-13 sm:top-16 right-2 sm:right-4 left-2 sm:left-auto z-40 w-auto sm:w-[360px] md:w-[380px] max-h-[calc(100%-4rem)] sm:max-h-[calc(100%-4.5rem)] bg-white rounded-2xl border border-[#CBD5E1] shadow-xl flex-col transition-all duration-200 ease-out origin-top-right overflow-hidden opacity-0 scale-95"
    role="dialog"
    aria-label="Informasi Kontak Prospek"
    aria-modal="false"
>
    {{-- Header Floating Card --}}
    <div class="px-4 py-3 border-b border-[#E2E8F0] flex items-center justify-between shrink-0 bg-slate-50/70">
        <div class="flex items-center gap-2.5 min-w-0">
            <div class="w-8 h-8 rounded-full bg-[#1D2F8C]/10 text-[#1D2F8C] flex items-center justify-center font-bold text-xs shrink-0">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
            </div>
            <div class="min-w-0">
                <h3 class="text-xs font-bold text-[#0F172A] uppercase tracking-wider">Info Kontak</h3>
                <p class="text-[11px] text-[#64748B] truncate">
                    {{ $activeLead->brand ? $activeLead->brand->nama : 'Razen Group' }}
                </p>
            </div>
        </div>
        <button
            type="button"
            data-action="close-contact-card"
            class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-200/60 flex items-center justify-center transition-colors cursor-pointer shrink-0"
            title="Tutup Info Kontak (Esc)"
            aria-label="Tutup Info Kontak"
        >
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    {{-- Konten Scrollable Floating Card --}}
    <div class="flex-1 overflow-y-auto p-4 space-y-3.5">
        {{-- Detail Profil --}}
        <div class="space-y-1.5 text-xs">
            <span class="text-[10px] font-bold text-[#94A3B8] uppercase block">Profil Kontak</span>
            <div class="bg-[#F8FAFC] p-3 rounded-xl border border-[#E2E8F0] space-y-2">
                <div class="flex justify-between items-start gap-2">
                    <span class="text-[#64748B] shrink-0">Nama Lengkap</span>
                    <span class="font-semibold text-[#0F172A] text-right">{{ $activeLead->nama }}</span>
                </div>
                <div class="flex justify-between items-start gap-2">
                    <span class="text-[#64748B] shrink-0">Nomor WA</span>
                    <span class="font-mono text-[#0F172A] text-right">{{ $activeLead->telepon }}</span>
                </div>
                @if($activeLead->email)
                    <div class="flex justify-between items-start gap-2">
                        <span class="text-[#64748B] shrink-0">Email</span>
                        <span class="font-mono text-[#0F172A] break-all text-right">{{ $activeLead->email }}</span>
                    </div>
                @endif
                @if($activeLead->kota)
                    <div class="flex justify-between items-start gap-2">
                        <span class="text-[#64748B] shrink-0">Kota/Wilayah</span>
                        <span class="text-[#0F172A] text-right">{{ $activeLead->kota }}</span>
                    </div>
                @endif
                <div class="flex justify-between items-start gap-2">
                    <span class="text-[#64748B] shrink-0">Izin Kontak WA</span>
                    <span class="font-semibold text-emerald-700 text-right">{{ strtoupper($activeLead->status_persetujuan_whatsapp ?: 'Granted') }}</span>
                </div>
            </div>
        </div>

        {{-- Atribusi Iklan --}}
        <div class="space-y-1.5 text-xs">
            <span class="text-[10px] font-bold text-[#94A3B8] uppercase block">Sumber Atribusi Iklan</span>
            <div class="bg-[#F8FAFC] p-3 rounded-xl border border-[#E2E8F0] space-y-2">
                <div class="flex justify-between items-start gap-2">
                    <span class="text-[#64748B] shrink-0">Google Click (GCLID)</span>
                    <span class="font-mono text-[11px] text-right {{ $activeLead->gclid ? 'text-emerald-700 font-bold' : 'text-slate-400' }}">
                        {{ $activeLead->gclid ? 'Tercatat (' . substr($activeLead->gclid, 0, 8) . '...)' : '-' }}
                    </span>
                </div>
                @if($activeLead->utm_source)
                    <div class="flex justify-between items-start gap-2">
                        <span class="text-[#64748B] shrink-0">UTM Source</span>
                        <span class="font-semibold text-[#0F172A] text-right">{{ $activeLead->utm_source }}</span>
                    </div>
                @endif
                @if($activeLead->utm_campaign)
                    <div class="flex justify-between items-start gap-2">
                        <span class="text-[#64748B] shrink-0">UTM Campaign</span>
                        <span class="font-semibold text-[#0F172A] text-right">{{ $activeLead->utm_campaign }}</span>
                    </div>
                @endif
                @if($activeLead->halaman_mendarat)
                    <div class="text-[11px] pt-1.5 border-t border-[#E2E8F0]">
                        <span class="text-[#64748B] block mb-0.5">Halaman Pertama:</span>
                        <span class="text-[#0F172A] font-mono break-all">{{ $activeLead->halaman_mendarat }}</span>
                    </div>
                @endif
            </div>
        </div>

        {{-- Produk yang Diminati --}}
        @if($activeLead->product)
            <div class="space-y-1.5 text-xs">
                <span class="text-[10px] font-bold text-[#94A3B8] uppercase block">Produk / Layanan</span>
                <div class="bg-indigo-50/50 p-3 rounded-xl border border-indigo-100 space-y-1.5">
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

        {{-- Riwayat Transaksi --}}
        <div class="space-y-1.5 text-xs">
            <span class="text-[10px] font-bold text-[#94A3B8] uppercase block">Riwayat Transaksi ({{ $orders->count() }})</span>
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
                                    {{ $ord->jumlah_pengingat > 0 ? 'Diingatkan ' . $ord->jumlah_pengingat . 'x' : 'Belum diingatkan' }}
                                </span>
                                <form method="POST" action="{{ route('staf_cs_sales.inbox.remind_order', [$activeLead->id_publik, $ord->id]) }}" class="inline" data-confirm="Kirimkan pengingat pembayaran WhatsApp untuk pesanan {{ $ord->nomor_pesanan }}?">
                                    @csrf
                                    <button type="submit" class="px-2 py-0.5 rounded bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-[10px] font-bold transition-colors cursor-pointer">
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

        {{-- Tombol Aksi Proposal Solusi --}}
        <div class="pt-2 border-t border-[#E2E8F0]">
            <a
                href="{{ route('staf_cs_sales.proposal.index', ['action' => 'create', 'lead_id' => $activeLead->id]) }}"
                class="w-full block text-center py-2 px-3 rounded-xl bg-[#1D2F8C] text-white hover:bg-[#15236b] text-xs font-semibold shadow-xs transition-colors"
            >
                + Buat Proposal Solusi
            </a>
        </div>
    </div>
</div>
