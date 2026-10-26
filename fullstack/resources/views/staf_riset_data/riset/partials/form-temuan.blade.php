{{-- Bagian Kebutuhan, Bukti Data, dan Rekomendasi Produk --}}
<div class="space-y-6">
    {{-- 1. Kebutuhan dan Fakta Prospek --}}
    <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 sm:p-6 shadow-xs">
        <div class="border-b border-[#E2E8F0] pb-3 mb-4">
            <h2 class="text-base font-bold text-[#0F172A]">Identifikasi Kebutuhan & Fakta</h2>
            <p class="text-xs text-[#64748B] mt-0.5">Klasifikasikan temuan antara fakta terbukti dengan asumsi awal beserta derajat keyakinan.</p>
        </div>

        <div class="space-y-4">
            @php $existingNeeds = $research->needs->isEmpty() ? [null] : $research->needs; @endphp
            @foreach ($existingNeeds as $index => $need)
                <div class="p-4 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] space-y-3">
                    <input type="hidden" name="needs[{{ $index }}][id]" value="{{ $need?->id }}">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-[11px] font-semibold text-[#0F172A] mb-1">Jenis Pernyataan</label>
                            <select name="needs[{{ $index }}][statement_type]" class="w-full px-2.5 py-1.5 text-xs bg-white border border-[#E2E8F0] rounded-lg text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C]">
                                <option value="fact" {{ ($need?->statement_type ?? 'fact') === 'fact' ? 'selected' : '' }}>Fakta Terbukti</option>
                                <option value="assumption" {{ ($need?->statement_type ?? '') === 'assumption' ? 'selected' : '' }}>Asumsi / Hipotesis</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-[#0F172A] mb-1">Kategori</label>
                            <select name="needs[{{ $index }}][category]" class="w-full px-2.5 py-1.5 text-xs bg-white border border-[#E2E8F0] rounded-lg text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C]">
                                <option value="problem" {{ ($need?->category ?? 'problem') === 'problem' ? 'selected' : '' }}>Kendala Operasional</option>
                                <option value="urgency" {{ ($need?->category ?? '') === 'urgency' ? 'selected' : '' }}>Urgensi Solusi</option>
                                <option value="growth_goal" {{ ($need?->category ?? '') === 'growth_goal' ? 'selected' : '' }}>Target Pertumbuhan</option>
                                <option value="budget" {{ ($need?->category ?? '') === 'budget' ? 'selected' : '' }}>Alokasi Anggaran</option>
                                <option value="technical" {{ ($need?->category ?? '') === 'technical' ? 'selected' : '' }}>Kesiapan Teknis</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-[#0F172A] mb-1">Tingkat Keyakinan</label>
                            <select name="needs[{{ $index }}][confidence_level]" class="w-full px-2.5 py-1.5 text-xs bg-white border border-[#E2E8F0] rounded-lg text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C]">
                                <option value="high" {{ ($need?->confidence_level ?? 'high') === 'high' ? 'selected' : '' }}>Tinggi</option>
                                <option value="medium" {{ ($need?->confidence_level ?? '') === 'medium' ? 'selected' : '' }}>Sedang</option>
                                <option value="low" {{ ($need?->confidence_level ?? '') === 'low' ? 'selected' : '' }}>Rendah</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-[#0F172A] mb-1">Pernyataan Kebutuhan / Temuan</label>
                        <textarea name="needs[{{ $index }}][need_statement]" rows="2" placeholder="Deskripsikan masalah, kebutuhan, atau fakta konkret prospek..." class="w-full px-3 py-2 text-xs bg-white border border-[#E2E8F0] rounded-lg text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C]">{{ $need?->need_statement }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-semibold text-[#0F172A] mb-1">Ringkasan Bukti Pendukung</label>
                            <input type="text" name="needs[{{ $index }}][evidence_summary]" value="{{ $need?->evidence_summary }}" placeholder="Contoh: Dokumen laporan tahunan 2025 hal. 42" class="w-full px-3 py-1.5 text-xs bg-white border border-[#E2E8F0] rounded-lg text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C]">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-[#0F172A] mb-1">Status Validasi</label>
                            <select name="needs[{{ $index }}][validation_status]" class="w-full px-2.5 py-1.5 text-xs bg-white border border-[#E2E8F0] rounded-lg text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C]">
                                <option value="verified" {{ ($need?->validation_status ?? 'verified') === 'verified' ? 'selected' : '' }}>Terverifikasi (Valid)</option>
                                <option value="unverified" {{ ($need?->validation_status ?? '') === 'unverified' ? 'selected' : '' }}>Belum Diverifikasi</option>
                                <option value="disproved" {{ ($need?->validation_status ?? '') === 'disproved' ? 'selected' : '' }}>Terbantahkan</option>
                            </select>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- 2. Sumber Referensi dan Bukti Data --}}
    <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 sm:p-6 shadow-xs">
        <div class="border-b border-[#E2E8F0] pb-3 mb-4">
            <h2 class="text-base font-bold text-[#0F172A]">Sumber Referensi & Bukti Fakta</h2>
            <p class="text-xs text-[#64748B] mt-0.5">Catat sitasi dokumen resmi, situs web, atau laporan yang membuktikan temuan fakta riset.</p>
        </div>

        <div class="space-y-4">
            @php $existingSources = $research->sources->isEmpty() ? [null] : $research->sources; @endphp
            @foreach ($existingSources as $index => $source)
                <div class="p-4 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] space-y-3">
                    <input type="hidden" name="sources[{{ $index }}][id]" value="{{ $source?->id }}">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-[11px] font-semibold text-[#0F172A] mb-1">Jenis Sumber</label>
                            <select name="sources[{{ $index }}][source_type]" class="w-full px-2.5 py-1.5 text-xs bg-white border border-[#E2E8F0] rounded-lg text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C]">
                                <option value="official_website" {{ ($source?->source_type ?? 'official_website') === 'official_website' ? 'selected' : '' }}>Situs Resmi Perusahaan</option>
                                <option value="annual_report" {{ ($source?->source_type ?? '') === 'annual_report' ? 'selected' : '' }}>Laporan Tahunan / Keuangan</option>
                                <option value="news_press" {{ ($source?->source_type ?? '') === 'news_press' ? 'selected' : '' }}>Berita / Siaran Pers</option>
                                <option value="direct_interview" {{ ($source?->source_type ?? '') === 'direct_interview' ? 'selected' : '' }}>Wawancara Langsung</option>
                                <option value="social_media" {{ ($source?->source_type ?? '') === 'social_media' ? 'selected' : '' }}>Media Sosial Resmi</option>
                                <option value="other" {{ ($source?->source_type ?? '') === 'other' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-[#0F172A] mb-1">Judul Sumber / Dokumen</label>
                            <input type="text" name="sources[{{ $index }}][title]" value="{{ $source?->title }}" placeholder="Contoh: Profil Perusahaan 2025" class="w-full px-3 py-1.5 text-xs bg-white border border-[#E2E8F0] rounded-lg text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C]">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-[#0F172A] mb-1">Tanggal Pengambilan</label>
                            <input type="date" name="sources[{{ $index }}][retrieval_date]" value="{{ $source?->retrieval_date?->toDateString() ?? date('Y-m-d') }}" class="w-full px-3 py-1.5 text-xs bg-white border border-[#E2E8F0] rounded-lg text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C]">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-[#0F172A] mb-1">Tautan URL atau Rujukan Sitasi</label>
                        <input type="text" name="sources[{{ $index }}][url_or_reference]" value="{{ $source?->url_or_reference }}" placeholder="https://... atau Sitasi Buku Laporan" class="w-full px-3 py-1.5 text-xs bg-white border border-[#E2E8F0] rounded-lg text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C]">
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-[#0F172A] mb-1">Kutipan Fakta Data Mentah</label>
                        <textarea name="sources[{{ $index }}][extracted_data_snippet]" rows="2" placeholder="Kutipan kalimat atau data konkret yang diambil dari sumber..." class="w-full px-3 py-2 text-xs bg-white border border-[#E2E8F0] rounded-lg text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C]">{{ $source?->extracted_data_snippet }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-semibold text-[#0F172A] mb-1">Tautkan ke Kebutuhan (Opsional)</label>
                            <select name="sources[{{ $index }}][need_id]" class="w-full px-2.5 py-1.5 text-xs bg-white border border-[#E2E8F0] rounded-lg text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C]">
                                <option value="">-- Umum untuk Riset Ini --</option>
                                @foreach ($research->needs as $rn)
                                    <option value="{{ $rn->id }}" {{ $source?->need_id == $rn->id ? 'selected' : '' }}>{{ Str::limit($rn->need_statement, 60) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-[#0F172A] mb-1">Derajat Kredibilitas</label>
                            <select name="sources[{{ $index }}][credibility_score]" class="w-full px-2.5 py-1.5 text-xs bg-white border border-[#E2E8F0] rounded-lg text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C]">
                                <option value="high" {{ ($source?->credibility_score ?? 'high') === 'high' ? 'selected' : '' }}>Tinggi (Dokumen Resmi / Laporan Langsung)</option>
                                <option value="medium" {{ ($source?->credibility_score ?? '') === 'medium' ? 'selected' : '' }}>Sedang (Pemberitaan Media)</option>
                                <option value="low" {{ ($source?->credibility_score ?? '') === 'low' ? 'selected' : '' }}>Rendah (Pihak Ketiga / Estimasi)</option>
                            </select>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- 3. Rekomendasi Solusi Produk Brand --}}
    <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 sm:p-6 shadow-xs">
        <div class="border-b border-[#E2E8F0] pb-3 mb-4">
            <h2 class="text-base font-bold text-[#0F172A]">Rekomendasi Solusi Produk</h2>
            <p class="text-xs text-[#64748B] mt-0.5">Produk aktif milik Brand <span class="font-semibold text-[#1D2F8C]">{{ $research->brand->name }}</span> yang menjawab kebutuhan prospek.</p>
        </div>

        <div class="space-y-4">
            @php $existingRecs = $research->productRecommendations->isEmpty() ? [null] : $research->productRecommendations; @endphp
            @foreach ($existingRecs as $index => $rec)
                <div class="p-4 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] space-y-3">
                    <input type="hidden" name="recommendations[{{ $index }}][id]" value="{{ $rec?->id }}">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-semibold text-[#0F172A] mb-1">Pilih Produk</label>
                            <select name="recommendations[{{ $index }}][product_id]" class="w-full px-2.5 py-1.5 text-xs bg-white border border-[#E2E8F0] rounded-lg text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C]">
                                <option value="">-- Pilih Produk Brand --</option>
                                @foreach ($products as $prod)
                                    <option value="{{ $prod->id }}" {{ $rec?->product_id == $prod->id ? 'selected' : '' }}>{{ $prod->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-[#0F172A] mb-1">Tautkan ke Kebutuhan Terkait (Opsional)</label>
                            <select name="recommendations[{{ $index }}][need_id]" class="w-full px-2.5 py-1.5 text-xs bg-white border border-[#E2E8F0] rounded-lg text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C]">
                                <option value="">-- Rekomendasi Umum Riset --</option>
                                @foreach ($research->needs as $rn)
                                    <option value="{{ $rn->id }}" {{ $rec?->need_id == $rn->id ? 'selected' : '' }}>{{ Str::limit($rn->need_statement, 60) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-[#0F172A] mb-1">Alasan Kecocokan Solusi</label>
                        <textarea name="recommendations[{{ $index }}][match_reason]" rows="2" placeholder="Jelaskan bagaimana produk ini menyelesaikan kebutuhan prospek..." class="w-full px-3 py-2 text-xs bg-white border border-[#E2E8F0] rounded-lg text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C]">{{ $rec?->match_reason }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-[11px] font-semibold text-[#0F172A] mb-1">Estimasi Nilai Potensial (Rp)</label>
                            <input type="number" step="1000" name="recommendations[{{ $index }}][estimated_value]" value="{{ $rec?->estimated_value }}" placeholder="Contoh: 50000000" class="w-full px-3 py-1.5 text-xs bg-white border border-[#E2E8F0] rounded-lg text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C]">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-[#0F172A] mb-1">Prioritas Rekomendasi</label>
                            <select name="recommendations[{{ $index }}][priority_score]" class="w-full px-2.5 py-1.5 text-xs bg-white border border-[#E2E8F0] rounded-lg text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C]">
                                <option value="1" {{ ($rec?->priority_score ?? 1) == 1 ? 'selected' : '' }}>Prioritas 1 (Utama)</option>
                                <option value="2" {{ ($rec?->priority_score ?? 1) == 2 ? 'selected' : '' }}>Prioritas 2 (Pelengkap)</option>
                                <option value="3" {{ ($rec?->priority_score ?? 1) == 3 ? 'selected' : '' }}>Prioritas 3 (Opsional)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-[#0F172A] mb-1">Status Rekomendasi</label>
                            <select name="recommendations[{{ $index }}][is_active]" class="w-full px-2.5 py-1.5 text-xs bg-white border border-[#E2E8F0] rounded-lg text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C]">
                                <option value="1" {{ ($rec?->is_active ?? true) ? 'selected' : '' }}>Aktif Direkomendasikan</option>
                                <option value="0" {{ ($rec && !$rec->is_active) ? 'selected' : '' }}>Nonaktif / Dibatalkan</option>
                            </select>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
