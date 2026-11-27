{{-- Metadata Samping Template Pemasaran --}}
<div class="lg:col-span-1 space-y-5">
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-5 shadow-xs">
        <h3 class="text-xs sm:text-sm font-bold text-[#0F172A] border-b border-[#E2E8F0] pb-2 mb-3">
            Identitas & Relasi Template
        </h3>
        <dl class="space-y-3 text-xs sm:text-sm">
            <div>
                <dt class="text-[#64748B] text-xs">Merek Pemilik</dt>
                <dd class="font-bold text-[#0F172A] mt-0.5">{{ $template->brand->nama }}</dd>
            </div>
            <div>
                <dt class="text-[#64748B] text-xs">Produk Terkait</dt>
                <dd class="font-semibold text-[#0F172A] mt-0.5">{{ $template->product->nama ?? 'Aset Merek Umum' }}</dd>
            </div>
            <div>
                <dt class="text-[#64748B] text-xs">Kampanye</dt>
                <dd class="font-semibold text-[#0F172A] mt-0.5">{{ $template->campaign->nama ?? 'Seluruh Kampanye' }}</dd>
            </div>
            <div>
                <dt class="text-[#64748B] text-xs">Versi Aktif</dt>
                <dd class="font-mono font-bold text-[#1D2F8C] mt-0.5">Versi {{ $template->versi }}</dd>
            </div>
            <div>
                <dt class="text-[#64748B] text-xs">Dibuat Oleh</dt>
                <dd class="text-[#0F172A] mt-0.5">{{ $template->creator->name ?? 'Sistem' }} ({{ $template->created_at->format('d M Y') }})</dd>
            </div>
            @if($template->reviewer)
                <div>
                    <dt class="text-[#64748B] text-xs">Ditinjau Oleh</dt>
                    <dd class="text-[#0F172A] mt-0.5">{{ $template->reviewer->name }} ({{ $template->ditinjau_pada?->format('d M Y') }})</dd>
                </div>
            @endif

            {{-- Bagian Performa Mobile --}}
            <div class="pt-3 border-t border-[#E2E8F0] space-y-2.5">
                <div class="flex items-center justify-between">
                    <dt class="text-[#64748B] text-xs font-semibold">Performa Mobile</dt>
                    @php
                        $speedRep = $template->latestSpeedReport;
                        $hasValidSpeed = $speedRep && $speedRep->status !== 'belum_terukur' && $speedRep->waktu_lcp !== null && $speedRep->skor_kecepatan !== null;
                    @endphp
                    @if($hasValidSpeed)
                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold border {{ $speedRep->apakahLolosLcp() ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-rose-50 text-rose-700 border-rose-200' }}">
                            {{ $speedRep->skor_kecepatan }}/100 • LCP {{ number_format($speedRep->waktu_lcp, 2) }}s
                        </span>
                    @else
                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                            Belum Diukur
                        </span>
                    @endif
                </div>

                <a
                    href="{{ route('desainer_konten.template_pemasaran.kecepatan.show', $template) }}"
                    class="w-full h-8 px-3 inline-flex items-center justify-center gap-1.5 rounded-lg text-xs font-semibold text-[#1D2F8C] bg-[#EAF0FF] hover:bg-[#D5E2FF] transition-colors shadow-2xs whitespace-nowrap"
                >
                    <span>Lihat Audit Kecepatan</span>
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>
        </dl>
    </div>
</div>
