@extends('layouts.dashboard')

@section('title', 'Dokumen Proposal - ' . $proposal->proposal_number)

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    {{-- Notifikasi Status & Error --}}
    @if (session('status'))
        <div class="p-4 rounded-xl bg-[#EAF0FF] border border-[#1D2F8C]/20 text-[#1D2F8C] text-xs sm:text-sm font-medium flex items-center justify-between">
            <span>{{ session('status') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs sm:text-sm font-medium flex items-center justify-between">
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- Header Dokumen & Tombol Navigasi --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="mb-3">
                <a href="{{ route('staf_cs_sales.proposal.index') }}" class="h-10 px-3.5 inline-flex items-center justify-center text-xs font-semibold rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors shadow-2xs whitespace-nowrap">
                    {{ __('dashboard.back') }}
                </a>
            </div>
            <div class="flex items-center gap-3">
                <h1 class="text-xl sm:text-2xl font-bold text-[#0F172A] tracking-tight">{{ $proposal->proposal_number }}</h1>
                @php
                    $badgeStyle = match ($proposal->status) {
                        'draft' => 'bg-slate-100 text-slate-700',
                        'submitted' => 'bg-[#EAF0FF] text-[#1D2F8C]',
                        'approved' => 'bg-[#EAF0FF] text-[#1D2F8C] border border-[#1D2F8C]/30',
                        'presented' => 'bg-indigo-50 text-indigo-700',
                        'accepted' => 'bg-[#1D2F8C] text-white',
                        'rejected' => 'bg-rose-50 text-rose-700',
                        default => 'bg-slate-100 text-slate-700',
                    };
                    $statusLabel = match ($proposal->status) {
                        'draft' => 'Draf',
                        'submitted' => 'Menunggu Review Manajer',
                        'approved' => 'Disetujui Manajer (Terkunci)',
                        'presented' => 'Telah Dipresentasikan',
                        'accepted' => 'Deal Won (Diterima)',
                        'rejected' => 'Deal Lost (Ditolak)',
                        default => ucfirst($proposal->status),
                    };
                @endphp
                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $badgeStyle }}">
                    {{ $statusLabel }}
                </span>
                <span class="text-xs text-[#64748B] font-medium">Versi {{ $proposal->version }}</span>
            </div>
            <p class="text-xs sm:text-sm text-[#64748B] mt-1">{{ $proposal->title }}</p>
        </div>

        {{-- Aksi Kontekstual Berdasarkan Status --}}
        <div class="flex flex-wrap items-center gap-2">
            @if ($proposal->status === 'draft')
                <a
                    href="{{ route('staf_cs_sales.proposal.index', ['action' => 'edit', 'edit_id' => $proposal->id]) }}"
                    class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-[#0F172A] text-xs sm:text-sm font-semibold transition-colors"
                >
                    {{ __('dashboard.edit') }}
                </a>
                <form method="POST" action="{{ route('staf_cs_sales.proposal.submit', $proposal) }}" data-confirm="Ajukan dokumen proposal ini untuk ditinjau oleh Manajer Pemasaran?" class="inline">
                    @csrf
                    <button
                        type="submit"
                        class="px-4 py-2 rounded-xl bg-[#1D2F8C] hover:bg-[#17266F] text-white text-xs sm:text-sm font-semibold transition-colors shadow-xs"
                    >
                        Ajukan ke Manajer
                    </button>
                </form>
            @elseif ($proposal->status === 'approved')
                <form method="POST" action="{{ route('staf_cs_sales.proposal.present', $proposal) }}" data-confirm="Tandai proposal penawaran ini telah dipresentasikan atau dikirim kepada prospek?" class="inline">
                    @csrf
                    <button
                        type="submit"
                        class="px-4 py-2 rounded-xl bg-[#1D2F8C] hover:bg-[#17266F] text-white text-xs sm:text-sm font-semibold transition-colors shadow-xs"
                    >
                        Tandai Dipresentasikan
                    </button>
                </form>
            @elseif ($proposal->status === 'presented')
                <form method="POST" action="{{ route('staf_cs_sales.proposal.result', $proposal) }}" data-confirm="Catat keputusan prospek: MENERIMA penawaran (Deal Won)?" class="inline">
                    @csrf
                    <input type="hidden" name="result" value="accepted">
                    <button
                        type="submit"
                        class="px-3.5 py-2 rounded-xl bg-[#1D2F8C] hover:bg-[#17266F] text-white text-xs sm:text-sm font-semibold transition-colors shadow-xs"
                    >
                        Deal Won
                    </button>
                </form>
                <form method="POST" action="{{ route('staf_cs_sales.proposal.result', $proposal) }}" data-confirm="Catat keputusan prospek: MENOLAK penawaran (Deal Lost)?" class="inline">
                    @csrf
                    <input type="hidden" name="result" value="rejected">
                    <button
                        type="submit"
                        class="px-3.5 py-2 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-800 text-xs sm:text-sm font-semibold transition-colors"
                    >
                        Deal Lost
                    </button>
                </form>
            @endif
        </div>
    </div>

    {{-- Kartu Tautan Publik Interaktif & Pengiriman WhatsApp (PR-04, PR-05, PR-06: Hanya tampil setelah disetujui) --}}
    @if ($proposal->isApprovedForClient())
        <div class="bg-gradient-to-r from-slate-900 to-indigo-950 text-white rounded-2xl p-5 shadow-sm border border-slate-800 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="space-y-1">
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-teal-500/20 text-teal-300 border border-teal-500/30 uppercase tracking-wider">
                        Portal Klien (PR-06)
                    </span>
                    @if ($proposal->jumlah_dilihat > 0)
                        <span class="text-xs text-emerald-400 font-semibold flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            Dilihat {{ $proposal->jumlah_dilihat }}x (Terakhir: {{ $proposal->dibuka_terakhir_pada?->diffForHumans() }})
                        </span>
                    @else
                        <span class="text-xs text-slate-400">Belum dibuka oleh klien</span>
                    @endif
                </div>
                <p class="text-xs text-slate-300">Tautan publik untuk klien meninjau, merespons, atau menyetujui penawaran:</p>
                <div class="flex items-center gap-2">
                    <code class="px-2.5 py-1 bg-black/40 rounded-lg text-xs text-teal-300 font-mono select-all">
                        {{ $proposal->getPublicUrl() }}
                    </code>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('public.proposal.show', $proposal->id_publik) }}" target="_blank" class="px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-semibold transition-colors flex items-center gap-1.5 border border-white/10">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    Buka Portal
                </a>
                <a href="{{ route('public.proposal.print', $proposal->id_publik) }}" target="_blank" class="px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-semibold transition-colors flex items-center gap-1.5 border border-white/10">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Format PDF
                </a>
                <form method="POST" action="{{ route('staf_cs_sales.proposal.send_whatsapp', $proposal) }}" class="inline" data-confirm="Kirimkan tautan resmi proposal ini langsung ke nomor WhatsApp prospek ({{ $proposal->lead?->telepon }})?">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.669-.699c.969.587 1.93.931 3.238.931 3.181 0 5.767-2.586 5.768-5.766 0-3.18-2.586-5.767-5.768-5.767zm0-2c4.288 0 7.768 3.48 7.768 7.767 0 4.288-3.48 7.768-7.768 7.768-1.378 0-2.671-.362-3.791-1.002l-4.24 1.11 1.13-4.129c-.718-1.168-1.137-2.529-1.137-3.979 0-4.288 3.48-7.767 7.768-7.767z"/></svg>
                        Kirim via WhatsApp
                    </button>
                </form>
            </div>
        </div>
    @else
        <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs sm:text-sm flex items-start gap-3">
            <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
            <div>
                <p class="font-bold">Portal Klien, Surat Penawaran Resmi (PDF), dan Pengiriman WhatsApp Belum Tersedia</p>
                <p class="text-xs text-amber-800 mt-0.5">Ajukan proposal ke Manajer Pemasaran terlebih dahulu. Tautan portal klien dan cetak surat resmi akan otomatis terbuka setelah proposal disetujui.</p>
            </div>
        </div>
    @endif

    {{-- Ringkasan Identitas Dokumen --}}
    <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 shadow-xs grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
        <div>
            <span class="text-[#64748B] block">Prospek / Perusahaan:</span>
            <span class="font-bold text-[#0F172A] text-sm">{{ $proposal->lead->name }}</span>
            <span class="text-[11px] text-[#64748B] block">{{ $proposal->lead->business?->name ?? 'Independen' }}</span>
        </div>
        <div>
            <span class="text-[#64748B] block">Brand Resmi:</span>
            <span class="font-bold text-[#1D2F8C] text-sm">{{ $proposal->brand->name }}</span>
        </div>
        <div>
            <span class="text-[#64748B] block">Sales PIC:</span>
            <span class="font-medium text-[#0F172A] text-sm">{{ $proposal->assignedSales?->name ?? 'Belum Ditugaskan' }}</span>
            <span class="text-[11px] text-[#64748B] block">Penyusun: {{ $proposal->author?->name }}</span>
        </div>
        <div>
            <span class="text-[#64748B] block">Masa Berlaku:</span>
            <span class="font-medium text-[#0F172A] text-sm">{{ $proposal->proposal_date?->format('d M Y') }}</span>
            <span class="text-[11px] text-[#64748B] block">s/d {{ $proposal->valid_until?->format('d M Y') ?? 'Tidak Ditentukan' }}</span>
        </div>
    </div>

    {{-- Tabel Rincian Item Penawaran --}}
    <div class="bg-white border border-[#E2E8F0] rounded-2xl overflow-hidden shadow-xs">
        <div class="p-4 sm:p-5 border-b border-[#E2E8F0] flex items-center justify-between">
            <h2 class="text-sm font-bold text-[#0F172A]">Rincian Solusi Produk & Harga Penawaran</h2>
            <span class="text-xs text-[#64748B]">{{ $proposal->items->count() }} item penawaran</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[#64748B] font-semibold">
                    <tr>
                        <th class="px-4 py-3">#</th>
                        <th class="px-4 py-3">Produk & Varian</th>
                        <th class="px-4 py-3">Solusi & Kebutuhan</th>
                        <th class="px-4 py-3 text-center">Qty</th>
                        <th class="px-4 py-3 text-right">Harga Satuan</th>
                        <th class="px-4 py-3 text-right">Diskon</th>
                        <th class="px-4 py-3 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0] text-[#0F172A]">
                    @foreach ($proposal->items as $idx => $item)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-4 py-3 text-[#64748B]">{{ $idx + 1 }}</td>
                            <td class="px-4 py-3 font-medium">
                                {{ $item->product->name }}
                                @if ($item->variant)
                                    <span class="block text-[11px] text-[#64748B]">Varian: {{ $item->variant->name }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 max-w-xs">
                                <span>{{ $item->solution_description }}</span>
                                @if ($item->need)
                                    <span class="block text-[11px] text-[#1D2F8C]">Riset: {{ Str::limit($item->need->need_statement, 50) }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center font-medium">{{ $item->quantity }}</td>
                            <td class="px-4 py-3 text-right">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right text-[#64748B]">{{ (float)$item->discount_percentage }}%</td>
                            <td class="px-4 py-3 text-right font-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Ringkasan Total Penawaran --}}
        <div class="p-4 sm:p-5 bg-[#F8FAFC] border-t border-[#E2E8F0] flex flex-col items-end space-y-1.5 text-xs sm:text-sm">
            <div class="flex items-center justify-between w-64 text-[#64748B]">
                <span>Total Item:</span>
                <span class="font-semibold text-[#0F172A]">Rp {{ number_format($proposal->total_original_value, 0, ',', '.') }}</span>
            </div>
            <div class="flex items-center justify-between w-64 text-[#64748B]">
                <span>Potongan Diskon Global:</span>
                <span class="font-semibold text-rose-600">- Rp {{ number_format($proposal->discount_amount, 0, ',', '.') }}</span>
            </div>
            <div class="flex items-center justify-between w-64 text-[#64748B]">
                <span>Pajak / PPN ({{ rtrim(rtrim(number_format($proposal->tax_percentage, 2, '.', ''), '0'), '.') }}%):</span>
                <span class="font-semibold text-[#0F172A]">+ Rp {{ number_format($proposal->jumlah_pajak, 0, ',', '.') }}</span>
            </div>
            <div class="flex items-center justify-between w-64 pt-2 border-t border-[#E2E8F0] text-sm sm:text-base font-bold">
                <span class="text-[#0F172A]">Nilai Penawaran:</span>
                <span class="text-[#1D2F8C]">Rp {{ number_format($proposal->final_offered_value, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    {{-- Ringkasan Eksekutif & Syarat Ketentuan --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 shadow-xs space-y-2">
            <h3 class="text-xs font-bold uppercase tracking-wider text-[#64748B]">Ringkasan Eksekutif Penawaran</h3>
            <p class="text-xs sm:text-sm text-[#0F172A] whitespace-pre-line leading-relaxed">
                {{ $proposal->executive_summary ?: 'Tidak ada ringkasan khusus yang dicantumkan.' }}
            </p>
        </div>
        <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 shadow-xs space-y-2">
            <h3 class="text-xs font-bold uppercase tracking-wider text-[#64748B]">Syarat & Ketentuan Pembayaran</h3>
            <p class="text-xs sm:text-sm text-[#0F172A] whitespace-pre-line leading-relaxed">
                {{ $proposal->terms_and_conditions ?: 'Mengikuti syarat dan ketentuan standar perusahaan.' }}
            </p>
        </div>
    </div>

    {{-- Riwayat Keputusan Tinjauan Manajer --}}
    @if ($proposal->reviews->isNotEmpty())
        <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 shadow-xs space-y-3">
            <h2 class="text-sm font-bold text-[#0F172A] border-b border-[#E2E8F0] pb-2">Riwayat Tinjauan Manajer Pemasaran</h2>
            <div class="space-y-3">
                @foreach ($proposal->reviews as $rev)
                    <div class="p-3.5 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] text-xs space-y-1">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-[#0F172A]">
                                {{ $rev->reviewer?->name }} &bull;
                                @php
                                    $actionLabel = match ($rev->action) {
                                        'approved' => 'Menyetujui Proposal',
                                        'request_revision' => 'Meminta Revisi',
                                        'rejected' => 'Menolak Proposal',
                                        default => ucfirst($rev->action),
                                    };
                                @endphp
                                <span class="font-semibold text-[#1D2F8C]">{{ $actionLabel }}</span>
                                (Versi {{ $rev->proposal_version }})
                            </span>
                            <span class="text-[#64748B] text-[11px]">{{ $rev->created_at?->format('d M Y H:i') }}</span>
                        </div>
                        @if ($rev->review_notes)
                            <p class="text-[#0F172A] mt-1 italic">"{{ $rev->review_notes }}"</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
