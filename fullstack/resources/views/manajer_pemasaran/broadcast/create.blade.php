@extends('layouts.dashboard')

@section('title', 'Buat Kampanye Broadcast - SPOT')
@section('header-title', 'Buat Kampanye Broadcast Baru (BC-03)')

@section('content')
<div class="space-y-6 max-w-4xl mx-auto">

    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('manajer_pemasaran.broadcast.index') }}" class="h-10 px-3.5 inline-flex items-center justify-center text-xs font-semibold rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors shadow-2xs whitespace-nowrap mb-3">
                {{ __('dashboard.back') }}
            </a>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900">
                Konfigurasi Broadcast & Pemanasan (Warmup)
            </h2>
            <p class="text-xs sm:text-sm text-slate-500">
                Pilih segmen prospek, atur konten pesan, serta tentukan rentang jeda acak (jitter) dan ambang batas keselamatan nomor.
            </p>
        </div>
    </div>

    @if($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 text-xs rounded-xl space-y-1">
            <div class="font-bold">Mohon perbaiki kesalahan berikut:</div>
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('manajer_pemasaran.broadcast.store') }}" method="POST" class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-6">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            {{-- Merek / Brand --}}
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                    Merek / Brand <span class="text-rose-500">*</span>
                </label>
                <select name="merek_id" required class="w-full text-xs sm:text-sm border border-slate-300 rounded-xl px-3 py-2.5 focus:ring-2 focus:ring-blue-600 focus:border-blue-600">
                    <option value="">Pilih Brand...</option>
                    @foreach($brands as $b)
                        <option value="{{ $b->id }}" {{ old('merek_id') == $b->id ? 'selected' : '' }}>{{ $b->nama }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Segmen Sasaran (SG-04) --}}
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                    Segmen Sasaran
                </label>
                <select name="segmen_id" class="w-full text-xs sm:text-sm border border-slate-300 rounded-xl px-3 py-2.5 focus:ring-2 focus:ring-blue-600 focus:border-blue-600">
                    <option value="">Semua Prospek Merek (Tanpa Segmen Khusus)</option>
                    @foreach($segments as $s)
                        <option value="{{ $s->id }}" {{ old('segmen_id') == $s->id ? 'selected' : '' }}>
                            {{ $s->nama }} ({{ $s->jumlah_anggota ?? 0 }} prospek)
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            {{-- Nama Kampanye --}}
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                    Nama Kampanye <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="nama" value="{{ old('nama') }}" required placeholder="Contoh: Promo Akhir Bulan Konsultasi Pajak" class="w-full text-xs sm:text-sm border border-slate-300 rounded-xl px-3 py-2.5 focus:ring-2 focus:ring-blue-600 focus:border-blue-600">
            </div>

            {{-- Kanal Pengiriman --}}
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                    Kanal Pengiriman <span class="text-rose-500">*</span>
                </label>
                <select name="kanal" required class="w-full text-xs sm:text-sm border border-slate-300 rounded-xl px-3 py-2.5 focus:ring-2 focus:ring-blue-600 focus:border-blue-600">
                    <option value="whatsapp" {{ old('kanal', 'whatsapp') == 'whatsapp' ? 'selected' : '' }}>WhatsApp Resmi (Gateway Terproteksi)</option>
                    <option value="email" {{ old('kanal') == 'email' ? 'selected' : '' }}>Email Pemasaran</option>
                </select>
            </div>
        </div>

        {{-- Template Pemasaran Terverifikasi --}}
        <div>
            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                Template Pemasaran (Opsional)
            </label>
            <select name="template_pemasaran_id" id="template_select" onchange="applyTemplate()" class="w-full text-xs sm:text-sm border border-slate-300 rounded-xl px-3 py-2.5 focus:ring-2 focus:ring-blue-600 focus:border-blue-600">
                <option value="">Pilih Template Terverifikasi atau Ketik Bebas di Bawah...</option>
                @foreach($templates as $t)
                    <option value="{{ $t->id }}" data-content="{{ $t->isi_konten }}">{{ $t->judul }} (v{{ $t->versi }})</option>
                @endforeach
            </select>
        </div>

        {{-- Pesan Broadcast --}}
        <div>
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-1.5">
                <div class="flex items-center gap-2">
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider">
                        Isi Pesan Siaran <span class="text-rose-500">*</span>
                    </label>
                    <button
                        type="button"
                        onclick="openAiCopyModal()"
                        class="px-2.5 py-1 text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200 hover:bg-indigo-100 rounded-lg flex items-center gap-1.5 transition"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        <span>Saran AI (BC-06)</span>
                    </button>
                </div>
                <div class="flex flex-wrap gap-1">
                    <button type="button" onclick="insertTag('{nama}')" class="px-2 py-0.5 text-[11px] bg-slate-100 hover:bg-slate-200 text-slate-700 rounded font-mono">+ {nama}</button>
                    <button type="button" onclick="insertTag('{merek}')" class="px-2 py-0.5 text-[11px] bg-slate-100 hover:bg-slate-200 text-slate-700 rounded font-mono">+ {merek}</button>
                    <button type="button" onclick="insertTag('{perusahaan}')" class="px-2 py-0.5 text-[11px] bg-slate-100 hover:bg-slate-200 text-slate-700 rounded font-mono">+ {perusahaan}</button>
                    <button type="button" onclick="insertTag('{kota}')" class="px-2 py-0.5 text-[11px] bg-slate-100 hover:bg-slate-200 text-slate-700 rounded font-mono">+ {kota}</button>
                </div>
            </div>
            <textarea name="pesan" id="pesan_area" rows="6" required placeholder="Halo Kak {nama}, kami dari {merek} ingin menginformasikan promo spesial khusus bagi pebisnis di {kota}..." class="w-full text-xs sm:text-sm border border-slate-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 font-mono">{{ old('pesan') }}</textarea>
            <p class="text-[11px] text-slate-400 mt-1">Placeholder di atas akan otomatis digantikan dengan data asli prospek saat pengiriman.</p>
        </div>

        {{-- Opsi Uji A/B Subjek & Isi Pesan (BC-10) --}}
        <div class="border border-purple-200 bg-purple-50/40 rounded-2xl p-5 space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <input type="checkbox" name="apakah_ab_test" value="1" id="ab_test_toggle" onchange="toggleAbTest(this)" {{ old('apakah_ab_test') ? 'checked' : '' }} class="h-4 w-4 text-purple-600 focus:ring-purple-500 rounded border-slate-300">
                    <div>
                        <label for="ab_test_toggle" class="text-xs sm:text-sm font-bold text-purple-950 cursor-pointer flex items-center gap-1.5">
                            <span>Aktifkan Uji A/B (Split Test Subjek & Isi Pesan - BC-10)</span>
                        </label>
                        <p class="text-[11px] text-purple-700">Bandingkan performa dua variasi pesan berbeda ke segmen prospek secara acak/seimbang.</p>
                    </div>
                </div>
                <span class="text-[11px] font-semibold text-purple-700 uppercase bg-purple-100 px-2 py-0.5 rounded-full">Fase 3 Ready</span>
            </div>

            <div id="ab_test_fields" class="{{ old('apakah_ab_test') ? '' : 'hidden' }} space-y-4 pt-3 border-t border-purple-200/60">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    {{-- Varian A --}}
                    <div class="bg-white p-4 rounded-xl border border-purple-200 shadow-xs space-y-2.5">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-800 flex items-center gap-1">
                                <span class="h-2 w-2 rounded-full bg-blue-600"></span>
                                Varian A (Kontrol)
                            </span>
                            <span class="text-[11px] font-mono text-slate-500">Rasio: <span id="label_ratio_a">50%</span></span>
                        </div>
                        <div>
                            <label class="block text-[11px] font-medium text-slate-600 mb-1">Subjek / Header A</label>
                            <input type="text" name="subjek_a" value="{{ old('subjek_a') }}" placeholder="Cth: Penawaran Khusus Bisnis Anda" class="w-full text-xs border border-slate-300 rounded-lg px-2.5 py-1.5">
                        </div>
                        <div>
                            <label class="block text-[11px] font-medium text-slate-600 mb-1">Isi Pesan Varian A (Opsional jika sama dengan di atas)</label>
                            <textarea name="pesan_a" rows="3" placeholder="Gunakan isi pesan utama jika dikosongkan..." class="w-full text-xs border border-slate-300 rounded-lg p-2 font-mono">{{ old('pesan_a') }}</textarea>
                        </div>
                    </div>

                    {{-- Varian B --}}
                    <div class="bg-white p-4 rounded-xl border border-purple-200 shadow-xs space-y-2.5">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-800 flex items-center gap-1">
                                <span class="h-2 w-2 rounded-full bg-purple-600"></span>
                                Varian B (Eksperimen)
                            </span>
                            <span class="text-[11px] font-mono text-slate-500">Rasio: <span id="label_ratio_b">50%</span></span>
                        </div>
                        <div>
                            <label class="block text-[11px] font-medium text-slate-600 mb-1">Subjek / Header B</label>
                            <input type="text" name="subjek_b" value="{{ old('subjek_b') }}" placeholder="Cth: [Penting] Solusi Efisiensi Biaya Operasional" class="w-full text-xs border border-slate-300 rounded-lg px-2.5 py-1.5">
                        </div>
                        <div>
                            <label class="block text-[11px] font-medium text-slate-600 mb-1">Isi Pesan Varian B <span class="text-rose-500">*</span></label>
                            <textarea name="pesan_b" id="pesan_b_area" rows="3" placeholder="Ketik naskah variasi eksperimen B..." class="w-full text-xs border border-slate-300 rounded-lg p-2 font-mono">{{ old('pesan_b') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Slider Pembagian Rasio --}}
                <div class="bg-white p-3 rounded-xl border border-purple-200">
                    <div class="flex justify-between items-center text-xs font-semibold text-slate-700 mb-1">
                        <span>Pembagian Proporsi Penerima</span>
                        <span class="text-purple-700 font-mono"><span id="val_a">50</span>% Varian A : <span id="val_b">50</span>% Varian B</span>
                    </div>
                    <input type="range" name="rasio_varian_a" id="rasio_slider" min="10" max="90" value="{{ old('rasio_varian_a', 50) }}" oninput="updateRatio(this.value)" class="w-full accent-purple-600">
                </div>
            </div>
        </div>

        {{-- Konfigurasi Pemanasan & Perlindungan (BC-03, BC-08) --}}
        <div class="border-t border-slate-200 pt-5">
            <h4 class="text-xs font-bold uppercase tracking-wider text-[#1D2F8C] mb-3 flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
                Parameter Pacing & Circuit Breaker Anti-Banned
            </h4>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                {{-- Kuota Harian --}}
                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">
                        Kuota Pemanasan (Pesan/Hari)
                    </label>
                    <input type="number" name="kuota_harian" value="{{ old('kuota_harian', 50) }}" min="1" max="5000" class="w-full text-xs border border-slate-300 rounded-lg px-2.5 py-2 focus:ring-1 focus:ring-blue-600">
                    <span class="text-[10px] text-slate-400">Rekomendasi warmup: 20-100</span>
                </div>

                {{-- Jeda Min Detik --}}
                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">
                        Jeda Acak Min (Detik)
                    </label>
                    <input type="number" name="jeda_min_detik" value="{{ old('jeda_min_detik', 15) }}" min="1" max="300" class="w-full text-xs border border-slate-300 rounded-lg px-2.5 py-2 focus:ring-1 focus:ring-blue-600">
                    <span class="text-[10px] text-slate-400">Standar aman: 15s</span>
                </div>

                {{-- Jeda Maks Detik --}}
                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">
                        Jeda Acak Maks (Detik)
                    </label>
                    <input type="number" name="jeda_maks_detik" value="{{ old('jeda_maks_detik', 45) }}" min="1" max="300" class="w-full text-xs border border-slate-300 rounded-lg px-2.5 py-2 focus:ring-1 focus:ring-blue-600">
                    <span class="text-[10px] text-slate-400">Standar aman: 45s</span>
                </div>

                {{-- Ambang Circuit Breaker --}}
                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">
                        Ambang Gagal (Circuit Breaker)
                    </label>
                    <div class="relative">
                        <input type="number" step="0.1" name="ambang_gagal_persen" value="{{ old('ambang_gagal_persen', 3.0) }}" min="0.5" max="50" class="w-full text-xs border border-slate-300 rounded-lg pl-2.5 pr-6 py-2 focus:ring-1 focus:ring-blue-600">
                        <span class="absolute right-2.5 top-2 text-xs text-slate-400">%</span>
                    </div>
                    <span class="text-[10px] text-slate-400">Stop jika gagal > 3%</span>
                </div>
            </div>

            <div class="mt-4">
                <label class="block text-[11px] font-semibold text-slate-600 mb-1">
                    Jadwal Kirim Otomatis (Opsional)
                </label>
                <input type="datetime-local" name="jadwal_kirim" value="{{ old('jadwal_kirim') }}" class="w-full sm:w-72 text-xs border border-slate-300 rounded-lg px-2.5 py-2 focus:ring-1 focus:ring-blue-600">
                <span class="text-[10px] text-slate-400 block mt-0.5">Kosongkan jika ingin meninjau hasil audit sebelum meluncurkan langsung.</span>
            </div>
        </div>

        {{-- Tombol Aksi --}}
        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('manajer_pemasaran.broadcast.index') }}" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:text-slate-900">
                Batal
            </a>
            <button type="submit" class="inline-flex items-center px-5 py-2.5 text-xs font-semibold text-white bg-blue-700 hover:bg-blue-800 rounded-xl shadow-sm transition">
                Simpan & Lakukan Audit Filter (BC-03) &rarr;
            </button>
        </div>
    </form>

    {{-- Modal AI Copywriting Assistant (BC-06) --}}
    <div id="aiCopyModal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-xl rounded-2xl shadow-xl border border-slate-200 overflow-hidden flex flex-col max-h-[90vh]">
            <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                <div class="flex items-center gap-2">
                    <span class="p-2 rounded-lg bg-indigo-600 text-white">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Asisten Copywriting Siaran AI (BC-06)</h3>
                        <p class="text-xs text-slate-500">Hasilkan variasi pesan persuasif dengan kepatuhan anti-spam.</p>
                    </div>
                </div>
                <button type="button" onclick="closeAiCopyModal()" class="text-slate-400 hover:text-slate-600 p-1 text-lg leading-none">&times;</button>
            </div>

            <div class="p-5 space-y-4 overflow-y-auto">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Topik Pesan atau Produk Promosi <span class="text-rose-500">*</span></label>
                        <input type="text" id="ai_topik" placeholder="Misal: Diskon Konsultasi Legalitas & ERP Akhir Tahun" class="w-full text-xs border border-slate-300 rounded-lg p-2 focus:ring-1 focus:ring-indigo-600">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Gaya Bahasa (Tone)</label>
                        <select id="ai_nada" class="w-full text-xs border border-slate-300 rounded-lg p-2 focus:ring-1 focus:ring-indigo-600 bg-white">
                            <option value="persuasif">Persuasif & Bersahabat</option>
                            <option value="promo_terbatas">Penawaran Mendesak (Urgent Promo)</option>
                            <option value="profesional">Formal & Profesional B2B</option>
                            <option value="santai">Santai & Ringan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Panggilan Aksi (CTA)</label>
                        <input type="text" id="ai_cta" placeholder="Misal: Balas 'MINAT' untuk klaim voucher" class="w-full text-xs border border-slate-300 rounded-lg p-2 focus:ring-1 focus:ring-indigo-600">
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="button" onclick="requestAiVariations()" id="btnGenerateAi" class="px-4 py-2 text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl shadow-xs transition flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        <span>Hasilkan Ide Variasi AI</span>
                    </button>
                </div>

                <div id="aiLoadingIndicator" class="hidden py-6 text-center text-xs text-indigo-700 font-semibold">
                    <div class="inline-block animate-spin w-5 h-5 border-2 border-indigo-600 border-t-transparent rounded-full mb-2"></div>
                    <div>Sedang menyusun naskah pesan dengan AI Engine...</div>
                </div>

                <div id="aiVariationsList" class="hidden space-y-3 pt-2 border-t border-slate-100">
                    <span class="text-xs font-bold text-slate-700 block">Pilih Salah Satu Variasi di Bawah:</span>
                    <div id="variationsContainer" class="space-y-2.5"></div>
                </div>
            </div>

            <div class="p-3 bg-slate-50 border-t border-slate-100 flex justify-end">
                <button type="button" onclick="closeAiCopyModal()" class="px-3.5 py-1.5 text-xs text-slate-600 font-semibold hover:text-slate-900">Tutup</button>
            </div>
        </div>
    </div>

</div>

<script>
    function insertTag(tag) {
        const area = document.getElementById('pesan_area');
        const start = area.selectionStart;
        const end = area.selectionEnd;
        const text = area.value;
        area.value = text.substring(0, start) + tag + text.substring(end);
        area.focus();
        area.selectionStart = area.selectionEnd = start + tag.length;
    }

    function applyTemplate() {
        const select = document.getElementById('template_select');
        const selected = select.options[select.selectedIndex];
        const content = selected.getAttribute('data-content');
        if (content) {
            document.getElementById('pesan_area').value = content;
        }
    }

    function openAiCopyModal() {
        document.getElementById('aiCopyModal').classList.remove('hidden');
    }

    function closeAiCopyModal() {
        document.getElementById('aiCopyModal').classList.add('hidden');
    }

    async function requestAiVariations() {
        const merekSelect = document.querySelector('select[name="merek_id"]');
        const merekId = merekSelect ? merekSelect.value : null;
        const kanalSelect = document.querySelector('select[name="kanal"]');
        const kanal = kanalSelect ? kanalSelect.value : 'whatsapp';
        const topik = document.getElementById('ai_topik').value.trim();
        const nada = document.getElementById('ai_nada').value;
        const cta = document.getElementById('ai_cta').value.trim();

        if (!merekId) {
            alert('Silakan pilih Merek / Brand terlebih dahulu pada form utama.');
            closeAiCopyModal();
            return;
        }

        if (!topik) {
            alert('Harap isi topik pesan atau produk promosi.');
            return;
        }

        const btn = document.getElementById('btnGenerateAi');
        const loading = document.getElementById('aiLoadingIndicator');
        const listDiv = document.getElementById('aiVariationsList');
        const container = document.getElementById('variationsContainer');

        btn.disabled = true;
        loading.classList.remove('hidden');
        listDiv.classList.add('hidden');
        container.innerHTML = '';

        try {
            const resp = await fetch('{{ route('manajer_pemasaran.broadcast.generate-ai-copy') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    merek_id: merekId,
                    topik: topik,
                    kanal: kanal,
                    nada: nada,
                    cta: cta
                })
            });

            const res = await resp.json();
            if (res.success && res.data && res.data.variations) {
                res.data.variations.forEach((variant, idx) => {
                    const card = document.createElement('div');
                    card.className = 'p-3 rounded-xl border border-slate-200 bg-slate-50 hover:bg-indigo-50/50 hover:border-indigo-200 transition text-xs space-y-1.5';
                    card.innerHTML = `
                        <div class="flex items-center justify-between">
                            <strong class="font-bold text-slate-800">${variant.title}</strong>
                            <button type="button" class="btn-use-var px-2.5 py-1 text-[11px] font-bold bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                                Gunakan Naskah Ini &rarr;
                            </button>
                        </div>
                        <pre class="font-mono text-[11px] text-slate-600 whitespace-pre-wrap bg-white p-2.5 rounded-lg border border-slate-200">${variant.content}</pre>
                    `;
                    card.querySelector('.btn-use-var').addEventListener('click', () => {
                        document.getElementById('pesan_area').value = variant.content;
                        closeAiCopyModal();
                    });
                    container.appendChild(card);
                });
                listDiv.classList.remove('hidden');
            } else {
                alert('Gagal membuat variasi: ' + (res.message || 'Respons tidak valid'));
            }
        } catch (err) {
            alert('Terjadi kesalahan jaringan atau server.');
        } finally {
            btn.disabled = false;
            loading.classList.add('hidden');
        }
    }
    function toggleAbTest(checkbox) {
        const fields = document.getElementById('ab_test_fields');
        if (checkbox.checked) {
            fields.classList.remove('hidden');
        } else {
            fields.classList.add('hidden');
        }
    }

    function updateRatio(val) {
        val = parseInt(val);
        const valB = 100 - val;
        document.getElementById('val_a').innerText = val;
        document.getElementById('val_b').innerText = valB;
        document.getElementById('label_ratio_a').innerText = val + '%';
        document.getElementById('label_ratio_b').innerText = valB + '%';
    }
</script>
@endsection
