{{-- Komponen Detail Lengkap Dokumen Riset Prospek --}}
<div class="space-y-6">
    {{-- Ringkasan Skor dan Status --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        {{-- Card Skor Kecocokan --}}
        <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 shadow-xs flex flex-col justify-between">
            <span class="text-xs font-semibold text-[#64748B] uppercase tracking-wider">Skor Kecocokan Prospek</span>
            <div class="my-3 flex items-baseline gap-2">
                <span class="text-3xl sm:text-4xl font-extrabold {{ ($research->fit_score ?? 0) >= 70 ? 'text-[#1D2F8C]' : 'text-[#0F172A]' }}">
                    {{ $research->fit_score !== null ? number_format($research->fit_score, 1) : '-' }}%
                </span>
                <span class="text-xs font-medium text-[#64748B]">dari 100%</span>
            </div>
            <div class="text-[11px] text-[#64748B]">
                Versi Bobot: <span class="font-semibold text-[#0F172A]">v{{ $research->scoring_version }}</span> ({{ ucfirst($research->scoring_scope_type) }})
            </div>
        </div>

        {{-- Card Identitas Prospek --}}
        <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 shadow-xs">
            <span class="text-xs font-semibold text-[#64748B] uppercase tracking-wider">Identitas Prospek</span>
            <div class="mt-2.5 space-y-1">
                <div class="text-sm sm:text-base font-bold text-[#0F172A]">{{ $research->lead->name }}</div>
                @if ($research->lead->job_title)
                    <div class="text-xs text-[#64748B]">{{ $research->lead->job_title }}</div>
                @endif
                <div class="text-xs font-medium text-[#1D2F8C]">
                    {{ $research->lead->business ? $research->lead->business->name : 'Kontak Individu' }}
                </div>
                <div class="text-[11px] text-[#64748B]">Brand: <span class="font-medium text-[#0F172A]">{{ $research->brand->name }}</span></div>
            </div>
        </div>

        {{-- Card Dokumen & Analis --}}
        <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 shadow-xs">
            <span class="text-xs font-semibold text-[#64748B] uppercase tracking-wider">Informasi Dokumen</span>
            <div class="mt-2.5 space-y-1.5 text-xs text-[#64748B]">
                <div>Nomor: <strong class="text-[#0F172A] font-mono">{{ $research->research_number }}</strong></div>
                <div>Versi Dokumen: <strong class="text-[#0F172A]">v{{ $research->version }}</strong></div>
                <div>Tanggal Riset: <span class="text-[#0F172A]">{{ $research->research_date->format('d M Y') }}</span></div>
                <div>Analis: <span class="text-[#0F172A] font-medium">{{ $research->analyst->name }}</span></div>
            </div>
        </div>
    </div>

    {{-- Rincian Pembobotan Skor --}}
    @if (!empty($research->scoring_breakdown))
        <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 shadow-xs">
            <h3 class="text-xs font-bold text-[#64748B] uppercase tracking-wider mb-3">Rincian Komponen Bobot Skor</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                @foreach ($research->scoring_breakdown as $item)
                    <div class="p-3 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0]">
                        <div class="text-[11px] font-semibold text-[#64748B] truncate">{{ $item['factor_label'] ?? $item['factor_key'] }}</div>
                        <div class="text-base font-bold text-[#1D2F8C] mt-1">{{ number_format($item['weighted_score'] ?? 0, 1) }}%</div>
                        <div class="text-[10px] text-[#94A3B8]">Bobot: {{ $item['weight_percentage'] }}% &bull; Capaian: {{ number_format($item['raw_score'] ?? 0, 0) }}%</div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Kuesioner Analisis --}}
    <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 shadow-xs">
        <h3 class="text-sm font-bold text-[#0F172A] border-b border-[#E2E8F0] pb-2.5 mb-4">Jawaban Analisis Kuesioner</h3>
        <div class="space-y-4">
            @forelse ($research->answers as $ans)
                <div class="p-3.5 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0]">
                    <div class="text-xs font-semibold text-[#0F172A] mb-1.5">
                        {{ $ans->question ? $ans->question->question_text : 'Pertanyaan' }}
                    </div>
                    <div class="text-xs sm:text-sm text-[#334155] whitespace-pre-line bg-white p-2.5 rounded-lg border border-[#E2E8F0]">
                        {{ $ans->answer_text ?: 'Belum diisi' }}
                    </div>
                    @if ($ans->score_value !== null)
                        <div class="mt-1.5 text-[11px] font-medium text-[#1D2F8C]">
                            Nilai Capaian: {{ number_format($ans->score_value, 1) }}%
                        </div>
                    @endif
                </div>
            @empty
                <p class="text-xs text-[#94A3B8] italic">Belum ada jawaban kuesioner yang tersimpan.</p>
            @endforelse
        </div>
    </div>

    {{-- Kebutuhan dan Fakta Terverifikasi --}}
    <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 shadow-xs">
        <h3 class="text-sm font-bold text-[#0F172A] border-b border-[#E2E8F0] pb-2.5 mb-4">Daftar Kebutuhan, Fakta, & Asumsi</h3>
        <div class="space-y-3">
            @forelse ($research->needs as $need)
                <div class="p-3.5 rounded-xl border border-[#E2E8F0] {{ $need->statement_type === 'fact' ? 'bg-[#F8FAFC]' : 'bg-slate-50' }}">
                    <div class="flex items-center gap-2 mb-1.5">
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $need->statement_type === 'fact' ? 'bg-[#EAF0FF] text-[#1D2F8C]' : 'bg-amber-50 text-amber-700' }}">
                            {{ $need->statement_type === 'fact' ? 'Fakta Terbukti' : 'Asumsi' }}
                        </span>
                        <span class="px-2 py-0.5 rounded text-[10px] font-medium bg-slate-200 text-slate-700">
                            {{ ucfirst($need->category) }}
                        </span>
                        <span class="text-[11px] text-[#64748B]">
                            Prioritas: <strong class="text-[#0F172A]">{{ ucfirst($need->priority_level) }}</strong>
                        </span>
                        <span class="text-[11px] text-[#64748B]">
                            Keyakinan: <strong class="text-[#0F172A]">{{ ucfirst($need->confidence_level) }}</strong>
                        </span>
                    </div>
                    <p class="text-xs sm:text-sm text-[#0F172A] font-medium">{{ $need->need_statement }}</p>
                    @if ($need->evidence_summary)
                        <div class="mt-2 text-[11px] text-[#64748B] flex items-center gap-1.5">
                            <span class="font-semibold text-[#0F172A]">Rujukan Bukti:</span>
                            <span>{{ $need->evidence_summary }}</span>
                        </div>
                    @endif
                </div>
            @empty
                <p class="text-xs text-[#94A3B8] italic">Belum ada kebutuhan atau fakta yang dicatat.</p>
            @endforelse
        </div>
    </div>

    {{-- Sumber Data & Referensi --}}
    <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 shadow-xs">
        <h3 class="text-sm font-bold text-[#0F172A] border-b border-[#E2E8F0] pb-2.5 mb-4">Sumber Referensi & Bukti Sitasi</h3>
        <div class="space-y-3">
            @forelse ($research->sources as $source)
                <div class="p-3.5 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] text-xs">
                    <div class="flex items-center justify-between gap-2 mb-1">
                        <span class="font-bold text-[#0F172A]">{{ $source->title }}</span>
                        <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-700">
                            {{ ucfirst(str_replace('_', ' ', $source->source_type)) }}
                        </span>
                    </div>
                    <div class="text-[#1D2F8C] truncate font-mono text-[11px] mb-1.5">{{ $source->url_or_reference }}</div>
                    <div class="p-2.5 rounded-lg bg-white border border-[#E2E8F0] text-[#475569] italic text-[11px]">
                        &ldquo;{{ $source->extracted_data_snippet }}&rdquo;
                    </div>
                    <div class="mt-2 text-[10px] text-[#94A3B8]">
                        Diambil: {{ $source->retrieval_date->format('d M Y') }} &bull; Kredibilitas: {{ ucfirst($source->credibility_score) }}
                    </div>
                </div>
            @empty
                <p class="text-xs text-[#94A3B8] italic">Belum ada sumber referensi yang dicatat.</p>
            @endforelse
        </div>
    </div>

    {{-- Rekomendasi Solusi Produk --}}
    <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 shadow-xs">
        <h3 class="text-sm font-bold text-[#0F172A] border-b border-[#E2E8F0] pb-2.5 mb-4">Rekomendasi Produk Brand</h3>
        <div class="space-y-3">
            @forelse ($research->productRecommendations as $rec)
                <div class="p-4 rounded-xl border border-[#E2E8F0] {{ $rec->is_active ? 'bg-[#F8FAFC]' : 'bg-slate-50 opacity-60' }}">
                    <div class="flex items-center justify-between gap-2 mb-1">
                        <div class="text-xs sm:text-sm font-bold text-[#0F172A]">
                            {{ $rec->product ? $rec->product->name : '-' }}
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-[#EAF0FF] text-[#1D2F8C]">
                                Prioritas {{ $rec->priority_score }}
                            </span>
                            @if (!$rec->is_active)
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-200 text-slate-600">
                                    Dibatalkan
                                </span>
                            @endif
                        </div>
                    </div>
                    <p class="text-xs text-[#475569] mt-1">{{ $rec->match_reason }}</p>
                    @if ($rec->estimated_value)
                        <div class="mt-2 text-xs font-semibold text-[#1D2F8C]">
                            Estimasi Nilai: Rp {{ number_format($rec->estimated_value, 0, ',', '.') }}
                        </div>
                    @endif
                </div>
            @empty
                <p class="text-xs text-[#94A3B8] italic">Belum ada rekomendasi produk yang dibuat.</p>
            @endforelse
        </div>
    </div>

    {{-- Riwayat Peninjauan & Snapshot --}}
    @if ($research->reviews->isNotEmpty())
        <div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 shadow-xs">
            <h3 class="text-sm font-bold text-[#0F172A] border-b border-[#E2E8F0] pb-2.5 mb-4">Riwayat Peninjauan Dokumen</h3>
            <div class="space-y-3">
                @foreach ($research->reviews as $rev)
                    <div class="p-3.5 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] text-xs">
                        <div class="flex items-center justify-between gap-2 mb-1">
                            <div class="font-bold text-[#0F172A]">
                                {{ $rev->reviewer ? $rev->reviewer->name : 'Peninjau' }}
                            </div>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $rev->action === 'approved' ? 'bg-[#1D2F8C] text-white' : ($rev->action === 'request_revision' ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-800') }}">
                                {{ $rev->action }}
                            </span>
                        </div>
                        @if ($rev->review_notes)
                            <p class="text-[#475569] mt-1">{{ $rev->review_notes }}</p>
                        @endif
                        <div class="mt-2 text-[10px] text-[#94A3B8]">
                            {{ $rev->created_at->format('d M Y H:i') }} &bull; Versi Dokumen: v{{ $rev->document_version }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
