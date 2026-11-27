{{-- Pratinjau Teks Konten & Riwayat Peninjauan Kepatuhan --}}
<div class="space-y-5">
    {{-- Card 1: Tinjauan Teks & Salinan Materi --}}
    <div class="bg-white border border-[#E2E8F0] rounded-xl overflow-hidden shadow-xs">
        <div class="px-5 py-4 border-b border-[#E2E8F0] bg-slate-50/50 flex items-center justify-between">
            <h2 class="text-xs sm:text-sm font-bold text-[#0F172A]">Tinjauan Teks & Salinan Materi</h2>
            <a
                href="{{ route('desainer_konten.template_pemasaran.preview', $template) }}"
                target="_blank"
                class="h-8 px-3 inline-flex items-center justify-center text-xs font-semibold rounded-lg text-[#1D2F8C] bg-[#EAF0FF] hover:bg-[#D5E2FF] transition-colors shadow-2xs whitespace-nowrap"
            >
                Buka Pratinjau Interaktif ↗
            </a>
        </div>

        <div class="p-5 space-y-4 text-xs">
            @if(!empty($template->tajuk_utama))
                <div>
                    <span class="font-semibold text-[#64748B] block mb-1">Tajuk Utama (Headline):</span>
                    <div class="p-3 bg-slate-50 rounded-xl border border-[#E2E8F0] text-sm font-bold text-[#0F172A]">
                        {{ $template->tajuk_utama }}
                    </div>
                </div>
            @endif

            @if(!empty($template->isi_konten))
                <div>
                    <span class="font-semibold text-[#64748B] block mb-1">Isi Konten:</span>
                    <div class="p-3.5 bg-slate-50 rounded-xl border border-[#E2E8F0] text-[#0F172A] whitespace-pre-line leading-relaxed">
                        {{ $template->isi_konten }}
                    </div>
                </div>
            @endif

            @if(!empty($template->ajakan_bertindak))
                <div class="flex items-center justify-between pt-2 border-t border-[#E2E8F0]">
                    <span class="font-semibold text-[#64748B]">Teks Tombol Aksi (CTA):</span>
                    <span class="px-3 py-1.5 rounded-lg text-xs font-bold text-white bg-[#1D2F8C]">
                        {{ $template->ajakan_bertindak }}
                    </span>
                </div>
            @endif

            {{-- Susunan Blok Visual Landing Page --}}
            @if(is_array($template->susunan_blok) && count($template->susunan_blok) > 0)
                <div class="pt-3 border-t border-[#E2E8F0] space-y-2.5">
                    <span class="font-semibold text-[#64748B] block">
                        Susunan Blok Komponen Landing Page ({{ count($template->susunan_blok) }} Bagian):
                    </span>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        @foreach($template->susunan_blok as $idx => $b)
                            @php
                                $tipeNama = match($b['tipe'] ?? '') {
                                    'hero' => 'Sorotan Utama (Hero)',
                                    'manfaat' => 'Manfaat Produk',
                                    'galeri' => 'Galeri Produk',
                                    'testimoni' => 'Testimoni Pelanggan',
                                    'harga' => 'Daftar Harga / Paket',
                                    'faq' => 'Tanya Jawab (FAQ)',
                                    'hitung_mundur' => 'Hitung Mundur',
                                    'cta' => 'Tombol Ajakan (CTA)',
                                    default => ucwords(str_replace('_', ' ', $b['tipe'] ?? 'Bagian Konten'))
                                };
                                $judulBlok = $b['data']['judul'] ?? $b['judul'] ?? 'Bagian Konten Standar';
                                $deskripsiBlok = $b['data']['deskripsi'] ?? $b['konten'] ?? null;
                            @endphp
                            <div class="p-3 rounded-lg bg-slate-50 border border-[#E2E8F0]">
                                <div class="flex items-center justify-between text-[10px] font-bold text-[#1D2F8C] uppercase tracking-wider mb-1">
                                    <span>Bagian {{ $idx + 1 }}: {{ $tipeNama }}</span>
                                </div>
                                <div class="text-xs font-bold text-[#0F172A]">{{ $judulBlok }}</div>
                                @if(!empty($deskripsiBlok))
                                    <div class="text-[11px] text-[#64748B] mt-0.5 line-clamp-2">{{ $deskripsiBlok }}</div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Card 2: Riwayat Keputusan Peninjauan --}}
    <div class="bg-white border border-[#E2E8F0] rounded-xl overflow-hidden shadow-xs">
        <div class="px-5 py-4 border-b border-[#E2E8F0] bg-slate-50/50">
            <h2 class="text-xs sm:text-sm font-bold text-[#0F172A]">Riwayat Catatan Peninjauan Kepatuhan</h2>
        </div>
        <div class="divide-y divide-[#E2E8F0]">
            @forelse($template->complianceReviews as $rev)
                <div class="p-4 text-xs space-y-1.5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-[#0F172A]">{{ $rev->reviewer->nama_lengkap ?? $rev->reviewer->name ?? 'Peninjau' }}</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-semibold
                                @if($rev->tindakan === 'approve') bg-emerald-50 text-emerald-700 border border-emerald-200
                                @elseif($rev->tindakan === 'grant_exception') bg-purple-50 text-purple-700 border border-purple-200
                                @else bg-rose-50 text-rose-700 border border-rose-200 @endif">
                                {{ match($rev->tindakan) {
                                    'approve' => 'DISETUJUI',
                                    'grant_exception' => 'DISPENSASI',
                                    default => 'MINTA REVISI'
                                } }}
                            </span>
                            @if($rev->apakah_pengecualian)
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                    Dispensasi: {{ ucwords(str_replace('_', ' ', $rev->kategori_alasan_pengecualian)) }}
                                </span>
                            @endif
                        </div>
                        <span class="text-[11px] text-[#64748B]">{{ $rev->created_at ? $rev->created_at->format('d M Y, H:i') : '-' }}</span>
                    </div>
                    <p class="text-[#334155] leading-relaxed">{{ $rev->catatan_peninjauan }}</p>
                </div>
            @empty
                <div class="p-4 text-center text-xs text-[#64748B]">
                    Belum ada riwayat peninjauan kepatuhan tercatat untuk materi ini.
                </div>
            @endforelse
        </div>
    </div>
</div>
