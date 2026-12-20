@extends('layouts.dashboard')

@section('title', 'Tinjau Proposal - ' . $proposal->proposal_number)

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    {{-- Notifikasi Status --}}
    @if (session('status'))
        <div class="p-4 rounded-xl bg-[#EAF0FF] border border-[#1D2F8C]/20 text-[#1D2F8C] text-xs sm:text-sm font-medium flex items-center justify-between">
            <span>{{ session('status') }}</span>
        </div>
    @endif

    {{-- Error Validasi --}}
    @if ($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs sm:text-sm">
            <span class="font-bold block mb-1">Gagal memproses tindakan:</span>
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Header Halaman --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="mb-3">
                <a href="{{ route('manajer_pemasaran.peninjauan_proposal.index') }}" class="h-10 px-3.5 inline-flex items-center justify-center text-xs font-semibold rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors shadow-2xs whitespace-nowrap">
                    {{ __('dashboard.back') }}
                </a>
            </div>
            <div class="flex items-center gap-3">
                <h1 class="text-xl sm:text-2xl font-bold text-[#0F172A] tracking-tight">{{ $proposal->proposal_number }}</h1>
                @php
                    $badgeStyle = match ($proposal->status) {
                        'submitted' => 'bg-[#EAF0FF] text-[#1D2F8C] border border-[#1D2F8C]/30 font-bold',
                        'approved' => 'bg-[#EAF0FF] text-[#1D2F8C]',
                        'draft' => 'bg-slate-100 text-slate-700',
                        'rejected' => 'bg-rose-50 text-rose-700',
                        default => 'bg-slate-100 text-slate-700',
                    };
                    $statusLabel = match ($proposal->status) {
                        'submitted' => 'Menunggu Review Manajer',
                        'approved' => 'Disetujui (Terkunci)',
                        'draft' => 'Draf / Dalam Perbaikan',
                        'rejected' => 'Ditolak',
                        default => ucfirst($proposal->status),
                    };
                @endphp
                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $badgeStyle }}">
                    {{ $statusLabel }}
                </span>
                <span class="text-xs text-[#64748B]">Versi {{ $proposal->version }}</span>
            </div>
            <p class="text-xs sm:text-sm text-[#64748B] mt-1">{{ $proposal->title }}</p>
        </div>
    </div>

    {{-- Ringkasan Identitas --}}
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
            <span class="text-[#64748B] block">Penyusun & Tanggal:</span>
            <span class="font-medium text-[#0F172A] text-sm">{{ $proposal->author?->name }}</span>
            <span class="text-[11px] text-[#64748B] block">{{ $proposal->proposal_date?->format('d M Y') }}</span>
        </div>
        <div>
            <span class="text-[#64748B] block">Rujukan Riset Approved:</span>
            <span class="font-medium text-[#0F172A] text-sm">{{ $proposal->research?->research_number ?? 'Draf Mandiri / Tanpa Riset' }}</span>
            <span class="text-[11px] text-[#1D2F8C] font-semibold block">Skor: {{ $proposal->research?->fit_score ?? '-' }}</span>
        </div>
    </div>

    {{-- Form Keputusan Review Manajer --}}
    @if ($proposal->status === 'submitted')
        <div class="bg-white border-2 border-[#1D2F8C]/20 rounded-2xl p-5 shadow-xs space-y-4">
            <h2 class="text-sm font-bold text-[#0F172A] border-b border-[#E2E8F0] pb-2">
                Keputusan Peninjauan Manajer Pemasaran
            </h2>

            <form method="POST" action="{{ route('manajer_pemasaran.peninjauan_proposal.review', $proposal) }}" data-confirm="Simpan keputusan peninjauan untuk proposal ini?" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-semibold text-[#0F172A] mb-2">Pilih Keputusan: <span class="text-rose-500">*</span></label>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <label class="flex items-center gap-2 p-3 rounded-xl border border-[#E2E8F0] hover:bg-slate-50 cursor-pointer">
                            <input type="radio" name="action" value="approved" required class="text-[#1D2F8C] focus:ring-[#1D2F8C]">
                            <span class="text-xs font-bold text-[#1D2F8C]">Setujui Proposal</span>
                        </label>
                        <label class="flex items-center gap-2 p-3 rounded-xl border border-[#E2E8F0] hover:bg-slate-50 cursor-pointer">
                            <input type="radio" name="action" value="request_revision" required class="text-amber-600 focus:ring-amber-500">
                            <span class="text-xs font-bold text-amber-800">Minta Revisi (Draf v{{ $proposal->version + 1 }})</span>
                        </label>
                        <label class="flex items-center gap-2 p-3 rounded-xl border border-[#E2E8F0] hover:bg-slate-50 cursor-pointer">
                            <input type="radio" name="action" value="rejected" required class="text-rose-600 focus:ring-rose-500">
                            <span class="text-xs font-bold text-rose-700">Tolak Proposal</span>
                        </label>
                    </div>
                </div>

                <div>
                    <label for="review_notes" class="block text-xs font-semibold text-[#0F172A] mb-1">Catatan Peninjauan / Alasan Keputusan</label>
                    <textarea
                        name="review_notes"
                        id="review_notes"
                        rows="3"
                        placeholder="Tuliskan catatan khusus atau instruksi penyesuaian jika meminta revisi..."
                        class="w-full text-xs sm:text-sm px-3 py-2 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#1D2F8C]/20 focus:border-[#1D2F8C]"
                    ></textarea>
                </div>

                <div class="flex justify-end">
                    <button
                        type="submit"
                        class="px-5 py-2.5 rounded-xl bg-[#1D2F8C] hover:bg-[#17266F] text-white text-xs sm:text-sm font-semibold transition-colors shadow-xs"
                    >
                        Proses Keputusan
                    </button>
                </div>
            </form>
        </div>
    @endif

    {{-- Penugasan Staf Sales PIC --}}
    <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 shadow-xs space-y-3">
        <h2 class="text-sm font-bold text-[#0F172A] border-b border-[#E2E8F0] pb-2">Penugasan Staf Sales PIC</h2>
        <form method="POST" action="{{ route('manajer_pemasaran.peninjauan_proposal.assign_sales', $proposal) }}" class="flex flex-col sm:flex-row items-end gap-3">
            @csrf
            <div class="flex-1 w-full">
                <label for="assigned_user_id" class="block text-xs font-semibold text-[#0F172A] mb-1">Sales PIC Ditugaskan:</label>
                <select name="assigned_user_id" id="assigned_user_id" class="w-full text-xs sm:text-sm px-3 py-2 rounded-xl border border-[#E2E8F0] bg-white">
                    @foreach ($availableSales as $s)
                        <option value="{{ $s->id }}" {{ $proposal->assigned_user_id == $s->id ? 'selected' : '' }}>
                            {{ $s->name }} ({{ $s->email }})
                        </option>
                    @endforeach
                </select>
            </div>
            <button
                type="submit"
                class="px-4 py-2 rounded-xl bg-[#EAF0FF] hover:bg-[#d8e4fe] text-[#1D2F8C] text-xs sm:text-sm font-semibold transition-colors shrink-0"
            >
                Simpan Penugasan
            </button>
        </form>
    </div>

    {{-- Rincian Item Penawaran --}}
    <div class="bg-white border border-[#E2E8F0] rounded-2xl overflow-hidden shadow-xs">
        <div class="p-4 sm:p-5 border-b border-[#E2E8F0] flex items-center justify-between">
            <h2 class="text-sm font-bold text-[#0F172A]">Rincian Solusi Produk & Nilai Penawaran</h2>
            <span class="text-xs text-[#64748B]">{{ $proposal->items->count() }} item</span>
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
                                    <span class="block text-[11px] text-[#1D2F8C]">Kebutuhan: {{ Str::limit($item->need->need_statement, 50) }}</span>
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

        <div class="p-4 sm:p-5 bg-[#F8FAFC] border-t border-[#E2E8F0] flex flex-col items-end space-y-1.5 text-xs sm:text-sm">
            <div class="flex items-center justify-between w-64 text-[#64748B]">
                <span>Total Item:</span>
                <span class="font-semibold text-[#0F172A]">Rp {{ number_format($proposal->total_original_value, 0, ',', '.') }}</span>
            </div>
            <div class="flex items-center justify-between w-64 text-[#64748B]">
                <span>Diskon Global:</span>
                <span class="font-semibold text-rose-600">- Rp {{ number_format($proposal->discount_amount, 0, ',', '.') }}</span>
            </div>
            <div class="flex items-center justify-between w-64 text-[#64748B]">
                <span>Pajak / PPN ({{ rtrim(rtrim(number_format($proposal->tax_percentage, 2, '.', ''), '0'), '.') }}%):</span>
                <span class="font-semibold text-[#0F172A]">+ Rp {{ number_format($proposal->jumlah_pajak, 0, ',', '.') }}</span>
            </div>
            <div class="flex items-center justify-between w-64 pt-2 border-t border-[#E2E8F0] text-sm sm:text-base font-bold">
                <span class="text-[#0F172A]">Nilai Akhir:</span>
                <span class="text-[#1D2F8C]">Rp {{ number_format($proposal->final_offered_value, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    {{-- Riwayat Keputusan Sebelumnya --}}
    @if ($proposal->reviews->isNotEmpty())
        <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 shadow-xs space-y-3">
            <h2 class="text-sm font-bold text-[#0F172A] border-b border-[#E2E8F0] pb-2">Riwayat Keputusan Tinjauan Dokumen</h2>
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
