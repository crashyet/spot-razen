{{-- Banner Status Audit & Hasil Pemindaian Otomatis --}}
<div class="space-y-6">
    <div class="bg-white border border-[#E2E8F0] rounded-xl p-5 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="text-xs font-semibold text-[#64748B] uppercase tracking-wider block mb-1">Status Kepatuhan Saat Ini</span>
                <div class="flex items-center gap-3">
                    @if($template->status_kepatuhan === 'passed')
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            Lolos Aturan Kepatuhan
                        </span>
                    @elseif($template->status_kepatuhan === 'exception_granted')
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-purple-50 text-purple-700 border border-purple-200">
                            Dispensasi Pengecualian Disetujui
                        </span>
                    @else
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                            Ditemukan Pelanggaran Klaim
                        </span>
                    @endif

                    @if(isset($hasilPemeriksaan['skor_risiko_ai']))
                        @php
                            $score = $hasilPemeriksaan['skor_risiko_ai'];
                            $badgeClass = $score < 20 ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($score < 50 ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-red-50 text-red-700 border-red-200');
                        @endphp
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold border {{ $badgeClass }}">
                            Skor Risiko AI: {{ $score }}/100
                        </span>
                    @endif

                    <span class="text-xs text-[#64748B]">
                        {{ $hasilPemeriksaan['total_aturan_diperiksa'] ?? 0 }} aturan merek diperiksa
                    </span>
                </div>
            </div>

            <div class="text-xs text-[#64748B]">
                <div>Merek: <strong class="text-[#0F172A]">{{ $template->brand->nama ?? $template->brand->nama_merek ?? '-' }}</strong></div>
                <div>Status Template: <strong class="text-[#0F172A]">{{ ucfirst(str_replace('_', ' ', $template->status)) }}</strong></div>
            </div>
        </div>
    </div>

    {{-- Rincian Hasil Pemindaian Otomatis --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- Temuan Klaim Terlarang & Pelanggaran Regulasi AI --}}
        <div class="bg-white border border-[#E2E8F0] rounded-xl p-5 shadow-xs">
            <h2 class="text-sm font-bold text-[#0F172A] mb-3 flex items-center justify-between">
                <span>Temuan Klaim Terlarang (Merek & AI)</span>
                <span class="px-2 py-0.5 rounded text-xs font-bold {{ empty($hasilPemeriksaan['frasa_terlarang_ditemukan']) ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                    {{ count($hasilPemeriksaan['frasa_terlarang_ditemukan']) }} Temuan
                </span>
            </h2>

            @if(empty($hasilPemeriksaan['frasa_terlarang_ditemukan']))
                <p class="text-xs text-emerald-700 bg-emerald-50 p-3 rounded-lg border border-emerald-200">
                    Tidak ditemukan kata atau frasa terlarang dalam konten materi ini.
                </p>
            @else
                <div class="space-y-2">
                    @foreach($hasilPemeriksaan['frasa_terlarang_ditemukan'] as $t)
                        <div class="p-3 rounded-lg bg-rose-50 border border-rose-200 text-xs">
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-800">
                                    Bagian: {{ $t['bagian'] ?? 'Konten Utama' }}
                                </span>
                                @if(!empty($t['kategori']))
                                    <span class="text-[10px] font-semibold text-rose-600">
                                        {{ $t['kategori'] }}
                                    </span>
                                @endif
                            </div>
                            <div class="font-bold text-rose-900">"{{ $t['frasa'] }}"</div>
                            <div class="text-[11px] text-rose-700 mt-0.5">Sumber Aturan: {{ $t['sumber_aturan'] }}</div>
                            @if(!empty($t['suggested_fix']))
                                <div class="text-[11px] text-slate-700 mt-1 font-medium bg-white/70 p-1.5 rounded border border-rose-100">
                                    Saran Perbaikan: {{ $t['suggested_fix'] }}
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Penafian Wajib / Disclaimer --}}
        <div class="bg-white border border-[#E2E8F0] rounded-xl p-5 shadow-xs">
            <h2 class="text-sm font-bold text-[#0F172A] mb-3 flex items-center justify-between">
                <span>Penafian / Disclaimer Wajib</span>
                <span class="px-2 py-0.5 rounded text-xs font-bold {{ empty($hasilPemeriksaan['penafian_hilang']) ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                    {{ count($hasilPemeriksaan['penafian_hilang']) }} Belum Lengkap
                </span>
            </h2>

            @if(empty($hasilPemeriksaan['penafian_hilang']))
                <p class="text-xs text-emerald-700 bg-emerald-50 p-3 rounded-lg border border-emerald-200">
                    Seluruh kalimat penafian dan teks wajib merek telah tercantum di dalam konten.
                </p>
            @else
                <div class="space-y-2">
                    @foreach($hasilPemeriksaan['penafian_hilang'] as $h)
                        <div class="p-3 rounded-lg bg-amber-50 border border-amber-200 text-xs">
                            @if(!empty($h['bagian']))
                                <div class="mb-1">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800">
                                        Bagian: {{ $h['bagian'] }}
                                    </span>
                                </div>
                            @endif
                            <div class="font-bold text-amber-900">Belum ditemukan: "{{ $h['penafian'] }}"</div>
                            <div class="text-[11px] text-amber-700 mt-0.5">Wajib menurut: {{ $h['sumber_aturan'] }}</div>
                            @if(!empty($h['suggested_fix']))
                                <div class="text-[11px] text-slate-700 mt-1 font-medium bg-white/70 p-1.5 rounded border border-amber-100">
                                    Saran Perbaikan: {{ $h['suggested_fix'] }}
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- Rekomendasi Perbaikan Teks Otomatis dari AI --}}
    @if(!empty($hasilPemeriksaan['saran_revisi_ai']))
        <div class="bg-white border border-[#E2E8F0] rounded-xl p-5 shadow-xs space-y-2">
            <h3 class="text-sm font-bold text-[#1D2F8C] flex items-center gap-1.5">
                <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
                <span>Rekomendasi Revisi Konten Otomatis (AI Compliance Fix)</span>
            </h3>
            <p class="text-xs text-[#64748B]">
                Berikut adalah draf teks yang telah disesuaikan agar lolos audit kepatuhan kebijakan periklanan Meta & regulasi perizinan:
            </p>
            <div class="p-3.5 rounded-lg bg-[#F8FAFC] border border-[#CBD5E1] font-mono text-xs text-[#0F172A] whitespace-pre-line leading-relaxed">
                {{ $hasilPemeriksaan['saran_revisi_ai'] }}
            </div>
        </div>
    @endif
</div>
