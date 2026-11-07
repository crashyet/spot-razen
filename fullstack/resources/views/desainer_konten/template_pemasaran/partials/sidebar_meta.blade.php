{{-- Metadata Samping Template Pemasaran --}}
<div class="lg:col-span-1 space-y-4">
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
            @if($template->latestSpeedReport)
                <div class="pt-2 border-t border-[#E2E8F0]">
                    <dt class="text-[#64748B] text-xs">Performa Mobile (LP-10)</dt>
                    <dd class="mt-1 flex items-center justify-between">
                        <span class="font-bold text-xs text-[#0F172A]">Skor: {{ $template->latestSpeedReport->skor_kecepatan }}/100</span>
                        <a href="{{ route('desainer_konten.template_pemasaran.kecepatan.show', $template) }}" class="text-[11px] font-semibold text-[#1D2F8C] hover:underline">
                            LCP {{ number_format($template->latestSpeedReport->waktu_lcp, 2) }}s &rarr;
                        </a>
                    </dd>
                </div>
            @endif
        </dl>
    </div>
</div>

