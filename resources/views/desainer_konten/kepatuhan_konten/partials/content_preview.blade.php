{{-- Pratinjau Teks Konten & Riwayat Peninjauan Kepatuhan --}}
<div class="space-y-6">
    <div class="bg-white border border-[#E2E8F0] rounded-xl overflow-hidden shadow-xs">
        <div class="px-6 py-4 border-b border-[#E2E8F0] bg-slate-50/50 flex items-center justify-between">
            <h2 class="text-sm font-bold text-[#0F172A]">Tinjauan Teks & Salinan Materi</h2>
            <a href="{{ route('desainer_konten.template_pemasaran.preview', $template) }}" target="_blank" class="text-xs font-semibold text-[#1D2F8C] hover:underline">
                Buka Pratinjau Interaktif
            </a>
        </div>
        <div class="p-6 space-y-4 text-xs">
            <div>
                <span class="font-semibold text-[#64748B] block mb-1">Tajuk Utama (Headline):</span>
                <p class="p-3 bg-slate-50 rounded-lg border border-[#E2E8F0] text-sm font-medium text-[#0F172A]">{{ $template->tajuk_utama ?? '-' }}</p>
            </div>
            @if(!empty($template->isi_konten))
                <div>
                    <span class="font-semibold text-[#64748B] block mb-1">Isi Konten:</span>
                    <div class="p-3 bg-slate-50 rounded-lg border border-[#E2E8F0] text-[#0F172A] whitespace-pre-wrap">{{ $template->isi_konten }}</div>
                </div>
            @endif
            @if(!empty($template->ajakan_bertindak))
                <div>
                    <span class="font-semibold text-[#64748B] block mb-1">Ajakan Bertindak (CTA):</span>
                    <span class="inline-block px-3 py-1 bg-[#1D2F8C] text-white rounded font-medium">{{ $template->ajakan_bertindak }}</span>
                </div>
            @endif
        </div>
    </div>

    {{-- Riwayat Keputusan Peninjauan --}}
    <div class="bg-white border border-[#E2E8F0] rounded-xl overflow-hidden shadow-xs">
        <div class="px-6 py-4 border-b border-[#E2E8F0] bg-slate-50/50">
            <h2 class="text-sm font-bold text-[#0F172A]">Riwayat Catatan Peninjauan Kepatuhan</h2>
        </div>
        <div class="divide-y divide-[#E2E8F0]">
            @forelse($template->complianceReviews as $rev)
                <div class="p-4 text-xs space-y-1">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-[#0F172A]">{{ $rev->reviewer->nama_lengkap ?? $rev->reviewer->name ?? 'Peninjau' }}</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-semibold
                                @if($rev->tindakan === 'approve') bg-emerald-50 text-emerald-700
                                @elseif($rev->tindakan === 'grant_exception') bg-purple-50 text-purple-700
                                @else bg-rose-50 text-rose-700 @endif">
                                {{ strtoupper(str_replace('_', ' ', $rev->tindakan)) }}
                            </span>
                            @if($rev->apakah_pengecualian)
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-amber-50 text-amber-800">
                                    Dispensasi: {{ ucfirst(str_replace('_', ' ', $rev->kategori_alasan_pengecualian)) }}
                                </span>
                            @endif
                        </div>
                        <span class="text-[#64748B]">{{ $rev->created_at ? $rev->created_at->format('d M Y, H:i') : '-' }}</span>
                    </div>
                    <p class="text-[#334155] pl-1">{{ $rev->catatan_peninjauan }}</p>
                </div>
            @empty
                <div class="p-6 text-center text-xs text-[#64748B]">
                    Belum ada riwayat peninjauan kepatuhan tercatat.
                </div>
            @endforelse
        </div>
    </div>
</div>
