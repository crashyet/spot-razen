{{-- Form Keputusan Peninjauan Resmi & Dispensasi Klaim (Pemisahan Peran SRS: Hanya Manajer Pemasaran / Super Admin) --}}
@php
    $canReview = auth()->user()?->can('review', $template) ?? false;
    $canApprove = auth()->user()?->can('approve', $template) ?? false;
    $canGrantException = auth()->user()?->can('grantException', $template) ?? false;
@endphp

@if($canReview || $canApprove || $canGrantException)
<div class="bg-white border border-[#E2E8F0] rounded-xl p-5 sm:p-6 shadow-xs">
    <h2 class="text-xs sm:text-sm font-bold text-[#0F172A] mb-4 pb-2 border-b border-[#E2E8F0]">
        Catat Keputusan Peninjauan Resmi
    </h2>

    <form action="{{ route('desainer_konten.kepatuhan_konten.review', $template) }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block text-xs font-semibold text-[#64748B] mb-2">
                Tindakan Peninjauan <span class="text-rose-500">*</span>
            </label>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                {{-- 1. Minta Revisi --}}
                @if($canReview)
                    <label class="flex items-start gap-3 p-3.5 rounded-xl border border-[#CBD5E1] bg-white cursor-pointer hover:bg-slate-50 transition-colors">
                        <input
                            type="radio"
                            name="tindakan"
                            value="request_revision"
                            checked
                            class="mt-0.5 text-[#1D2F8C] focus:ring-[#1D2F8C] shrink-0"
                        >
                        <div class="space-y-0.5">
                            <span class="block text-xs font-bold text-[#0F172A]">Minta Revisi</span>
                            <span class="block text-[11px] text-[#64748B] leading-snug">
                                Kembalikan materi ke desainer dengan catatan perbaikan
                            </span>
                        </div>
                    </label>
                @endif

                {{-- 2. Setujui Publikasi --}}
                @if($canApprove)
                    <label class="flex items-start gap-3 p-3.5 rounded-xl border {{ $template->status_kepatuhan === 'flagged' ? 'border-slate-200 bg-slate-50 opacity-60 cursor-not-allowed' : 'border-[#CBD5E1] bg-white cursor-pointer hover:bg-slate-50' }} transition-colors">
                        <input
                            type="radio"
                            name="tindakan"
                            value="approve"
                            {{ $template->status_kepatuhan === 'flagged' ? 'disabled' : '' }}
                            class="mt-0.5 text-[#1D2F8C] focus:ring-[#1D2F8C] shrink-0"
                        >
                        <div class="space-y-0.5">
                            <span class="block text-xs font-bold {{ $template->status_kepatuhan === 'flagged' ? 'text-slate-500' : 'text-[#0F172A]' }}">
                                Setujui Publikasi
                            </span>
                            <span class="block text-[11px] {{ $template->status_kepatuhan === 'flagged' ? 'text-rose-600 font-medium' : 'text-[#64748B]' }} leading-snug">
                                @if($template->status_kepatuhan === 'flagged')
                                    Terkunci: terdapat pelanggaran klaim atau penafian belum lengkap
                                @else
                                    Materi lolos dan siap untuk dipublikasikan
                                @endif
                            </span>
                        </div>
                    </label>
                @endif

                {{-- 3. Beri Dispensasi Sah (Jika Memiliki Hak) --}}
                @if($canGrantException)
                    <label class="flex items-start gap-3 p-3.5 rounded-xl border border-purple-200 bg-purple-50/40 cursor-pointer hover:bg-purple-50 transition-colors">
                        <input
                            type="radio"
                            name="tindakan"
                            value="grant_exception"
                            class="mt-0.5 text-purple-700 focus:ring-purple-700 shrink-0"
                        >
                        <div class="space-y-0.5">
                            <span class="block text-xs font-bold text-purple-900">Beri Dispensasi Sah</span>
                            <span class="block text-[11px] text-purple-700 leading-snug">
                                Khusus Pemilik Produk / Otoritas Sah
                            </span>
                        </div>
                    </label>
                @endif
            </div>
        </div>

        {{-- Kolom Alasan Pengecualian (Tampil Dinamis via JavaScript saat grant_exception dipilih) --}}
        <div id="kolom-dispensasi" class="hidden p-4 rounded-xl bg-purple-50 border border-purple-200 space-y-2">
            <label for="kategori_alasan_pengecualian" class="block text-xs font-bold text-purple-900">
                Kategori Alasan Pengecualian Resmi <span class="text-rose-500">*</span>
            </label>
            <select
                id="kategori_alasan_pengecualian"
                name="kategori_alasan_pengecualian"
                class="w-full h-10 px-3 text-xs rounded-xl border border-purple-300 bg-white text-purple-950 focus:outline-none focus:ring-2 focus:ring-purple-700"
            >
                <option value="">Pilih Kategori Alasan Sah...</option>
                <option value="persetujuan_pemilik_produk">Persetujuan Resmi Pemilik Produk</option>
                <option value="dokumen_hukum_tervalidasi">Dokumen Hukum & Legal Terverifikasi</option>
                <option value="izin_khusus_direksi">Izin Khusus Direksi / Manajemen Eksekutif</option>
                <option value="konteks_edukasi_non_komersial">Konteks Edukasi Non-Komersial</option>
            </select>
        </div>

        {{-- Catatan Peninjauan / Alasan Lengkap --}}
        <div>
            <label for="catatan_peninjauan" class="block text-xs font-semibold text-[#64748B] mb-1.5">
                Catatan Peninjauan / Alasan Lengkap <span class="text-rose-500">*</span>
            </label>
            <textarea
                id="catatan_peninjauan"
                name="catatan_peninjauan"
                rows="3"
                required
                placeholder="Tuliskan catatan revisi, dasar persetujuan, atau pertimbangan hukum pemberian dispensasi..."
                class="w-full p-3 text-xs rounded-xl border border-[#CBD5E1] bg-white text-[#0F172A] placeholder-[#94A3B8] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] focus:border-[#1D2F8C] transition-all"
            ></textarea>
            @error('catatan_peninjauan')
                <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-end pt-1">
            <button
                type="submit"
                class="h-10 px-5 inline-flex items-center justify-center rounded-xl text-xs font-bold text-white bg-[#1D2F8C] hover:bg-[#152369] transition-colors shadow-xs cursor-pointer whitespace-nowrap"
            >
                Simpan Keputusan Peninjauan
            </button>
        </div>
    </form>
</div>
@else
<div class="bg-slate-50 border border-[#E2E8F0] rounded-xl p-4 sm:p-5 text-xs text-[#475569] flex items-start gap-3">
    <svg class="w-5 h-5 text-[#1D2F8C] shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
    </svg>
    <div>
        <p class="font-bold text-[#0F172A]">Persetujuan Publikasi Memerlukan Peninjauan Manajer Pemasaran</p>
        <p class="mt-0.5 leading-relaxed">Sesuai kebijakan pemisahan peran (SRS), penyusun materi tidak dapat menyetujui publikasi materinya sendiri. Ajukan materi yang telah lolos pemeriksaan agar ditinjau dan disetujui oleh Manajer Pemasaran.</p>
    </div>
</div>
@endif
