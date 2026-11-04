@extends('layouts.dashboard')

@section('title', 'Buat Kampanye Broadcast - SPOT')
@section('header-title', 'Buat Kampanye Broadcast Baru (BC-03)')

@section('content')
<div class="space-y-6 max-w-4xl mx-auto">

    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('manajer_pemasaran.broadcast.index') }}" class="text-xs text-blue-600 hover:underline flex items-center gap-1 font-semibold mb-1">
                &larr; Kembali ke Daftar Broadcast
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
            <div class="flex items-center justify-between mb-1.5">
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider">
                    Isi Pesan Siaran <span class="text-rose-500">*</span>
                </label>
                <div class="flex gap-1">
                    <button type="button" onclick="insertTag('{nama}')" class="px-2 py-0.5 text-[11px] bg-slate-100 hover:bg-slate-200 text-slate-700 rounded font-mono">+ {nama}</button>
                    <button type="button" onclick="insertTag('{merek}')" class="px-2 py-0.5 text-[11px] bg-slate-100 hover:bg-slate-200 text-slate-700 rounded font-mono">+ {merek}</button>
                    <button type="button" onclick="insertTag('{perusahaan}')" class="px-2 py-0.5 text-[11px] bg-slate-100 hover:bg-slate-200 text-slate-700 rounded font-mono">+ {perusahaan}</button>
                    <button type="button" onclick="insertTag('{kota}')" class="px-2 py-0.5 text-[11px] bg-slate-100 hover:bg-slate-200 text-slate-700 rounded font-mono">+ {kota}</button>
                </div>
            </div>
            <textarea name="pesan" id="pesan_area" rows="6" required placeholder="Halo Kak {nama}, kami dari {merek} ingin menginformasikan promo spesial khusus bagi pebisnis di {kota}..." class="w-full text-xs sm:text-sm border border-slate-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 font-mono">{{ old('pesan') }}</textarea>
            <p class="text-[11px] text-slate-400 mt-1">Placeholder di atas akan otomatis digantikan dengan data asli prospek saat pengiriman.</p>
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
</script>
@endsection
