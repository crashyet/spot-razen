{{-- Banner Status Audit & Hasil Pemindaian Otomatis --}}
<div class="space-y-5">
    {{-- Card Status Kepatuhan Saat Ini (Hasil Audit di Atas, Informasi Template di Bawah) --}}
    <div class="bg-white border border-[#E2E8F0] rounded-xl p-5 shadow-xs space-y-4">
        {{-- Bagian Atas: Hasil Audit Kepatuhan --}}
        <div class="space-y-2.5">
            <span class="text-xs font-semibold text-[#64748B] uppercase tracking-wider block">
                Status Kepatuhan Saat Ini
            </span>

            <div class="flex flex-wrap items-center gap-2">
                @if($template->status_kepatuhan === 'passed')
                    <span class="px-3 py-1 rounded-md text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 whitespace-nowrap">
                        Lolos Aturan Kepatuhan
                    </span>
                @elseif($template->status_kepatuhan === 'exception_granted')
                    <span class="px-3 py-1 rounded-md text-xs font-bold bg-purple-50 text-purple-700 border border-purple-200 whitespace-nowrap">
                        Dispensasi Pengecualian Disetujui
                    </span>
                @else
                    @if(!empty($hasilPemeriksaan['frasa_terlarang_ditemukan']))
                        <span class="px-3 py-1 rounded-md text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200 whitespace-nowrap">
                            Ditemukan Pelanggaran Klaim
                        </span>
                    @else
                        <span class="px-3 py-1 rounded-md text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200 whitespace-nowrap">
                            Penafian Wajib Belum Lengkap
                        </span>
                    @endif
                @endif

                @if(isset($hasilPemeriksaan['skor_risiko_ai']))
                    @php
                        $score = $hasilPemeriksaan['skor_risiko_ai'];
                        $badgeClass = $score < 20 ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($score < 50 ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-rose-50 text-rose-700 border-rose-200');
                    @endphp
                    <span class="px-2.5 py-1 rounded-md text-xs font-bold border {{ $badgeClass }} whitespace-nowrap">
                        Skor Risiko AI: {{ $score }}/100
                    </span>
                    <span class="px-2.5 py-1 rounded-md text-xs font-medium bg-slate-100 text-[#0F172A] border border-slate-200 whitespace-nowrap">
                        {{ $score === 0 ? 'Teks Narasi Aman dari Klaim Menyesatkan' : ($score < 20 ? 'Risiko Teks Rendah' : ($score < 50 ? 'Risiko Teks Sedang' : 'Risiko Teks Tinggi')) }}
                    </span>
                @endif

                <span class="px-2.5 py-1 rounded-md text-xs font-medium bg-slate-50 text-[#64748B] border border-slate-200 whitespace-nowrap">
                    {{ $hasilPemeriksaan['total_aturan_diperiksa'] ?? 0 }} aturan merek diperiksa
                </span>

                @if(!empty($hasilPemeriksaan['tervalidasi_dari_cache']))
                    <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                        Hasil Audit Tersimpan
                    </span>
                @endif
            </div>

            @if($template->status_kepatuhan === 'flagged' && isset($hasilPemeriksaan['skor_risiko_ai']) && $hasilPemeriksaan['skor_risiko_ai'] === 0 && !empty($hasilPemeriksaan['penafian_hilang']))
                <p class="text-[11px] text-[#64748B] leading-relaxed pt-1">
                    Catatan: Hasil analisis AI pada narasi teks materi dinilai aman (0/100). Status kepatuhan ditandai perlu perbaikan karena regulasi mewajibkan pencantuman nomor izin resmi/penafian pada bagian materi.
                </p>
            @endif
        </div>

        {{-- Divider Horizontal Tipis --}}
        <div class="border-t border-[#E2E8F0] pt-3.5">
            {{-- Bagian Bawah: Informasi Template (2 Kolom Proporsional, 1 Kolom Mobile) --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div>
                    <span class="text-[#64748B] font-semibold block mb-0.5">Merek Pemilik</span>
                    <span class="text-sm font-bold text-[#0F172A] block">
                        {{ $template->brand->nama ?? $template->brand->nama_merek ?? '-' }}
                    </span>
                </div>
                <div>
                    <span class="text-[#64748B] font-semibold block mb-0.5">Status Template</span>
                    <span class="text-sm font-bold text-[#0F172A] block">
                        {{ match($template->status) {
                            'approved' => 'Disetujui',
                            'submitted' => 'Diajukan',
                            'revision_requested' => 'Perlu Revisi',
                            'published' => 'Dipublikasikan',
                            default => 'Draf'
                        } }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- Rincian Hasil Pemindaian Otomatis (2 Kolom Seimbang) --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 items-start">
        {{-- Card 1: Temuan Klaim Terlarang (Merek & AI) --}}
        <div class="bg-white border border-[#E2E8F0] rounded-xl p-5 shadow-xs space-y-3.5">
            <div class="flex items-center justify-between pb-2 border-b border-[#E2E8F0]">
                <h2 class="text-xs sm:text-sm font-bold text-[#0F172A]">Temuan Klaim Terlarang (Merek & AI)</h2>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border {{ empty($hasilPemeriksaan['frasa_terlarang_ditemukan']) ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-rose-50 text-rose-700 border-rose-200' }}">
                    {{ count($hasilPemeriksaan['frasa_terlarang_ditemukan']) }} Temuan
                </span>
            </div>

            @if(empty($hasilPemeriksaan['frasa_terlarang_ditemukan']))
                <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800 leading-relaxed">
                    Tidak ditemukan kata atau frasa klaim terlarang dalam narasi materi ini.
                </div>
            @else
                <div class="space-y-3">
                    @foreach($hasilPemeriksaan['frasa_terlarang_ditemukan'] as $t)
                        @php
                            $sumberBersih = preg_replace('/\s*\([A-Z]{2,3}-\d{2}\)/', '', $t['sumber_aturan'] ?? 'Kebijakan Periklanan Merek');
                        @endphp
                        <div class="p-3.5 rounded-xl bg-rose-50/60 border border-rose-200 text-xs space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-800">
                                    Bagian: {{ $t['bagian'] ?? 'Konten Utama' }}
                                </span>
                                @if(!empty($t['kategori']))
                                    <span class="text-[10px] font-semibold text-rose-600">
                                        {{ $t['kategori'] }}
                                    </span>
                                @endif
                            </div>
                            <div class="font-bold text-rose-900 text-xs sm:text-sm">
                                "{{ $t['frasa'] }}"
                            </div>
                            <div class="text-[11px] text-[#475569]">
                                Dasar Aturan: <span class="font-medium text-[#0F172A]">{{ $sumberBersih }}</span>
                            </div>
                            @if(!empty($t['suggested_fix']))
                                <div class="text-[11px] text-[#0F172A] bg-white p-2.5 rounded-lg border border-rose-100 leading-relaxed">
                                    <strong class="text-rose-700 block mb-0.5">Saran Perbaikan:</strong>
                                    {{ $t['suggested_fix'] }}
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Card 2: Penafian Wajib / Disclaimer --}}
        <div class="bg-white border border-[#E2E8F0] rounded-xl p-5 shadow-xs space-y-3.5">
            <div class="flex items-center justify-between pb-2 border-b border-[#E2E8F0]">
                <h2 class="text-xs sm:text-sm font-bold text-[#0F172A]">Penafian / Disclaimer Wajib</h2>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border {{ empty($hasilPemeriksaan['penafian_hilang']) ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
                    {{ count($hasilPemeriksaan['penafian_hilang']) }} Belum Lengkap
                </span>
            </div>

            @if(empty($hasilPemeriksaan['penafian_hilang']))
                <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800 leading-relaxed">
                    Seluruh kalimat penafian dan klausul legalitas wajib merek telah tercantum dalam materi.
                </div>
            @else
                <div class="space-y-3">
                    @foreach($hasilPemeriksaan['penafian_hilang'] as $h)
                        @php
                            $sumberBersih = preg_replace('/\s*\([A-Z]{2,3}-\d{2}\)/', '', $h['sumber_aturan'] ?? 'Regulasi & Kebijakan Merek');
                        @endphp
                        <div class="p-3.5 rounded-xl bg-amber-50/60 border border-amber-200 text-xs space-y-1.5">
                            @if(!empty($h['bagian']))
                                <div class="flex items-center justify-between gap-2">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800">
                                        Bagian: {{ $h['bagian'] }}
                                    </span>
                                </div>
                            @endif
                            <div class="font-bold text-amber-900 text-xs sm:text-sm">
                                Persyaratan: "{{ $h['penafian'] }}"
                            </div>
                            <div class="text-[11px] text-[#475569]">
                                Dasar Aturan: <span class="font-medium text-[#0F172A]">{{ $sumberBersih }}</span>
                            </div>
                            @if(!empty($h['suggested_fix']))
                                <div class="text-[11px] text-[#0F172A] bg-white p-2.5 rounded-lg border border-amber-100 leading-relaxed">
                                    <strong class="text-amber-700 block mb-0.5">Rekomendasi Perbaikan:</strong>
                                    {{ $h['suggested_fix'] }}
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
            <h3 class="text-xs sm:text-sm font-bold text-[#1D2F8C] flex items-center gap-1.5">
                <svg class="w-4 h-4 text-[#1D2F8C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
                <span>Rekomendasi Revisi Konten Otomatis (AI Compliance Fix)</span>
            </h3>
            <p class="text-xs text-[#64748B]">
                Berikut adalah draf teks yang telah disesuaikan agar lolos audit kepatuhan kebijakan periklanan dan regulasi perizinan:
            </p>
            <div class="p-3.5 rounded-xl bg-slate-50 border border-[#CBD5E1] font-mono text-xs text-[#0F172A] whitespace-pre-line leading-relaxed">
                {{ $hasilPemeriksaan['saran_revisi_ai'] }}
            </div>
        </div>
    @endif
</div>
