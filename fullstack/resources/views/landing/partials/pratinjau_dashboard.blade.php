{{-- Seksi Pratinjau Dashboard Interaktif Multi-Perangkat --}}
<section id="pratinjau-dashboard" class="py-16 sm:py-20 bg-slate-200 scroll-mt-24 border-t border-slate-300">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Header Seksi Rata Kiri --}}
        <div class="text-left">
            <span class="block text-xs font-semibold uppercase tracking-wider text-[#1D2F8C] mb-2">PRATINJAU SISTEM</span>
            <h2 class="text-3xl font-bold tracking-tight text-slate-900 mb-2">
                Dashboard Operasional Bisnis
            </h2>
            <p class="text-slate-700 text-base max-w-full lg:whitespace-nowrap mb-6">
                Akses performa pemasaran, prospek, dan layanan dalam satu tampilan terpadu.
            </p>
        </div>

        {{-- Tombol Alih Mode Perangkat Rata Kiri --}}
        <div class="flex items-center gap-2 mb-8" role="group" aria-label="Pilihan mode tampilan perangkat">
            <button type="button" data-mode="desktop" aria-pressed="true" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all duration-200 bg-[#1D2F8C] text-white shadow-sm cursor-pointer">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                <span>Desktop</span>
            </button>
            <button type="button" data-mode="tablet" aria-pressed="false" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs sm:text-sm font-medium transition-colors duration-200 bg-white/80 hover:bg-white text-slate-700 border border-slate-300 cursor-pointer">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                <span>Tablet</span>
            </button>
            <button type="button" data-mode="mobile" aria-pressed="false" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs sm:text-sm font-medium transition-colors duration-200 bg-white/80 hover:bg-white text-slate-700 border border-slate-300 cursor-pointer">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                <span>Mobile</span>
            </button>
        </div>

        {{-- Bingkai Mockup Dashboard Dinamis --}}
        <div id="mockup-container" class="mockup-container mode-desktop w-full mx-auto transition-all duration-500 ease-in-out border border-slate-300/80 rounded-2xl shadow-xl overflow-hidden bg-white">
            {{-- Notch Khusus Mode Mobile --}}
            <div class="mockup-notch items-center justify-center py-2 bg-slate-900 border-b border-slate-800">
                <span class="w-20 h-4 bg-slate-800 rounded-full inline-block"></span>
            </div>

            {{-- Bilah Header Peramban Tiruan --}}
            <div class="flex items-center justify-between px-3 py-2 bg-slate-100 border-b border-slate-200">
                <div class="flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-rose-400 inline-block"></span>
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-400 inline-block"></span>
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 inline-block"></span>
                </div>
                <div class="flex items-center gap-2 bg-white px-3 py-0.5 rounded-lg text-[11px] font-mono text-slate-600 max-w-xs sm:max-w-sm w-full mx-3 justify-center border border-slate-200/80 shadow-2xs">
                    <svg class="w-3 h-3 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 1a4.5 4.5 0 00-4.5 4.5V9H5a2 2 0 00-2 2v6a2 2 0 002 2h10a2 2 0 002-2v-6a2 2 0 00-2-2h-.5V5.5A4.5 4.5 0 0010 1zm3 8V5.5a3 3 0 10-6 0V9h6z" clip-rule="evenodd"/></svg>
                    <span class="truncate">https://smartservice.id/dashboard</span>
                </div>
                <div class="text-[11px] font-medium text-slate-400 shrink-0 hidden sm:block">Smart Service</div>
            </div>

            {{-- Antarmuka Aplikasi: Sidebar dan Area Konten --}}
            <div class="flex min-h-[420px] bg-slate-50/50">
                {{-- Sidebar Kiri Ramping --}}
                <aside class="mockup-sidebar w-44 shrink-0 bg-slate-50 border-r border-slate-200 p-3 sm:p-3.5 flex flex-col justify-between">
                    <div class="space-y-3">
                        <div class="flex items-center gap-2 px-1.5 py-1">
                            <div class="w-6 h-6 rounded-md bg-[#1D2F8C] flex items-center justify-center text-white font-bold text-[10px] shrink-0">SS</div>
                            <span class="mockup-sidebar-text text-[11px] font-bold text-slate-900 tracking-tight truncate">Smart Service</span>
                        </div>
                        <nav class="space-y-0.5">
                            <div class="flex items-center gap-2 px-2 py-1.5 rounded-lg text-[11px] font-semibold bg-[#1D2F8C]/10 text-[#1D2F8C]">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                <span class="mockup-sidebar-text truncate">Ringkasan</span>
                            </div>
                            <div class="flex items-center gap-2 px-2 py-1.5 rounded-lg text-[11px] font-medium text-slate-600">
                                <svg class="w-3.5 h-3.5 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                <span class="mockup-sidebar-text truncate">Produk</span>
                            </div>
                            <div class="flex items-center gap-2 px-2 py-1.5 rounded-lg text-[11px] font-medium text-slate-600">
                                <svg class="w-3.5 h-3.5 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                                <span class="mockup-sidebar-text truncate">Pemasaran</span>
                            </div>
                            <div class="flex items-center gap-2 px-2 py-1.5 rounded-lg text-[11px] font-medium text-slate-600">
                                <svg class="w-3.5 h-3.5 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                <span class="mockup-sidebar-text truncate">Prospek</span>
                            </div>
                            <div class="flex items-center gap-2 px-2 py-1.5 rounded-lg text-[11px] font-medium text-slate-600">
                                <svg class="w-3.5 h-3.5 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                                <span class="mockup-sidebar-text truncate">Laporan</span>
                            </div>
                        </nav>
                    </div>
                    <div class="pt-2.5 border-t border-slate-200/80 flex items-center gap-2 px-1">
                        <div class="w-5 h-5 rounded-full bg-slate-300 flex items-center justify-center text-slate-700 text-[9px] font-bold shrink-0">AD</div>
                        <div class="mockup-sidebar-text min-w-0">
                            <p class="text-[10px] font-semibold text-slate-800 truncate leading-none">Admin</p>
                            <p class="text-[8px] text-slate-500 truncate mt-0.5">Operasional</p>
                        </div>
                    </div>
                </aside>

                {{-- Area Konten Dashboard --}}
                <main class="flex-1 p-3 sm:p-4 space-y-3 min-w-0">
                    {{-- Baris 1: Empat Kartu Metrik Ringkas --}}
                    <div class="mockup-metric-grid grid grid-cols-2 lg:grid-cols-4 gap-2.5">
                        <div class="bg-white p-2.5 sm:p-3 rounded-xl border border-slate-200 shadow-2xs">
                            <p class="text-[11px] sm:text-xs font-medium text-slate-500">Total Prospek</p>
                            <div class="mt-1 flex items-baseline justify-between gap-1">
                                <span class="text-lg sm:text-xl font-bold text-slate-900">382</span>
                                <span class="text-[10px] font-semibold text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded">+18%</span>
                            </div>
                        </div>
                        <div class="bg-white p-2.5 sm:p-3 rounded-xl border border-slate-200 shadow-2xs">
                            <p class="text-[11px] sm:text-xs font-medium text-slate-500">Kampanye Aktif</p>
                            <div class="mt-1 flex items-baseline justify-between gap-1">
                                <span class="text-lg sm:text-xl font-bold text-slate-900">14</span>
                                <span class="text-[10px] font-semibold text-[#1D2F8C] bg-blue-50 px-1.5 py-0.5 rounded">Tayang</span>
                            </div>
                        </div>
                        <div class="bg-white p-2.5 sm:p-3 rounded-xl border border-slate-200 shadow-2xs">
                            <p class="text-[11px] sm:text-xs font-medium text-slate-500">Layanan Berjalan</p>
                            <div class="mt-1 flex items-baseline justify-between gap-1">
                                <span class="text-lg sm:text-xl font-bold text-slate-900">28</span>
                                <span class="text-[10px] font-semibold text-[#1D2F8C] bg-blue-50 px-1.5 py-0.5 rounded">Semua Unit</span>
                            </div>
                        </div>
                        <div class="bg-white p-2.5 sm:p-3 rounded-xl border border-slate-200 shadow-2xs">
                            <p class="text-[11px] sm:text-xs font-medium text-slate-500">Ketercapaian SLA</p>
                            <div class="mt-1 flex items-baseline justify-between gap-1">
                                <span class="text-lg sm:text-xl font-bold text-slate-900">98.4%</span>
                                <span class="text-[10px] font-semibold text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded">Optimal</span>
                            </div>
                        </div>
                    </div>

                    {{-- Baris 2: Grafik Batang & Tabel Aktivitas --}}
                    <div class="mockup-grid-cols grid grid-cols-1 lg:grid-cols-2 gap-3">
                        {{-- Grafik Batang Visual HTML Murni --}}
                        <div class="bg-white p-3 sm:p-3.5 rounded-xl border border-slate-200 shadow-2xs">
                            <div class="flex items-center justify-between mb-2.5">
                                <div>
                                    <h4 class="text-[11px] sm:text-xs font-bold text-slate-800">Tren Pertumbuhan Prospek</h4>
                                    <p class="text-[10px] text-slate-500">Kinerja operasional 6 bulan</p>
                                </div>
                                <span class="text-[10px] font-semibold text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded">Meningkat</span>
                            </div>
                            <div class="h-20 flex items-end justify-between gap-1.5 pt-2 px-1 border-b border-slate-100">
                                <div class="flex-1 flex flex-col items-center gap-1"><div class="w-full bg-blue-200 rounded-t-sm h-8"></div><span class="text-[9px] text-slate-400">Jan</span></div>
                                <div class="flex-1 flex flex-col items-center gap-1"><div class="w-full bg-blue-300 rounded-t-sm h-13"></div><span class="text-[9px] text-slate-400">Feb</span></div>
                                <div class="flex-1 flex flex-col items-center gap-1"><div class="w-full bg-blue-300 rounded-t-sm h-10"></div><span class="text-[9px] text-slate-400">Mar</span></div>
                                <div class="flex-1 flex flex-col items-center gap-1"><div class="w-full bg-blue-400 rounded-t-sm h-15"></div><span class="text-[9px] text-slate-400">Apr</span></div>
                                <div class="flex-1 flex flex-col items-center gap-1"><div class="w-full bg-blue-400 rounded-t-sm h-13"></div><span class="text-[9px] text-slate-400">Mei</span></div>
                                <div class="flex-1 flex flex-col items-center gap-1"><div class="w-full bg-[#1D2F8C] rounded-t-sm h-18 shadow-xs"></div><span class="text-[9px] font-bold text-[#1D2F8C]">Jun</span></div>
                            </div>
                        </div>

                        {{-- Tabel Ringkas Aktivitas Terkini --}}
                        <div class="bg-white p-3 sm:p-3.5 rounded-xl border border-slate-200 shadow-2xs">
                            <div class="flex items-center justify-between mb-2">
                                <h4 class="text-[11px] sm:text-xs font-bold text-slate-800">Aktivitas Terkini</h4>
                                <span class="text-[10px] text-slate-400">Pembaruan Langsung</span>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full text-left text-[11px]">
                                    <thead class="text-[10px] text-slate-400 border-b border-slate-100">
                                        <tr>
                                            <th class="pb-1.5 font-medium">Layanan</th>
                                            <th class="pb-1.5 font-medium">Divisi</th>
                                            <th class="pb-1.5 font-medium text-right">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        <tr>
                                            <td class="py-1.5 font-medium text-slate-800 truncate max-w-[100px]">Umroh & Haji</td>
                                            <td class="py-1.5 text-slate-500">Pemasaran</td>
                                            <td class="py-1.5 text-right"><span class="inline-flex px-1.5 py-0.5 rounded-full text-[9px] font-semibold bg-emerald-100 text-emerald-800">Berjalan</span></td>
                                        </tr>
                                        <tr>
                                            <td class="py-1.5 font-medium text-slate-800 truncate max-w-[100px]">Alat Berat</td>
                                            <td class="py-1.5 text-slate-500">Operasional</td>
                                            <td class="py-1.5 text-right"><span class="inline-flex px-1.5 py-0.5 rounded-full text-[9px] font-semibold bg-blue-100 text-blue-800">Selesai</span></td>
                                        </tr>
                                        <tr>
                                            <td class="py-1.5 font-medium text-slate-800 truncate max-w-[100px]">Transportasi</td>
                                            <td class="py-1.5 text-slate-500">Layanan</td>
                                            <td class="py-1.5 text-right"><span class="inline-flex px-1.5 py-0.5 rounded-full text-[9px] font-semibold bg-emerald-100 text-emerald-800">Optimal</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- Baris 3: Tabel Data Transaksi & Prospek Masuk --}}
                    <div class="bg-white p-3 sm:p-3.5 rounded-xl border border-slate-200/80 shadow-2xs">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-2.5">
                            <div>
                                <h4 class="text-[11px] sm:text-xs font-bold text-slate-800">Daftar Transaksi & Prospek Masuk</h4>
                                <p class="text-[10px] text-slate-500">Data terbaru yang masuk ke antrean operasional</p>
                            </div>
                            <span class="text-[9px] font-medium text-slate-500 bg-slate-100 px-2 py-0.5 rounded-lg">3 data terbaru</span>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-[11px] whitespace-nowrap">
                                <thead class="text-[10px] text-slate-400 border-b border-slate-100 bg-slate-50/60">
                                    <tr>
                                        <th class="py-1.5 px-2 font-semibold text-slate-600">ID / Kode</th>
                                        <th class="py-1.5 px-2 font-semibold text-slate-600">Nama Prospek</th>
                                        <th class="py-1.5 px-2 font-semibold text-slate-600">Unit Layanan</th>
                                        <th class="py-1.5 px-2 font-semibold text-slate-600">Nilai Estimasi</th>
                                        <th class="py-1.5 px-2 font-semibold text-slate-600 text-center">Status</th>
                                        <th class="py-1.5 px-2 font-semibold text-slate-600 text-right">Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <tr class="hover:bg-slate-50/50">
                                        <td class="py-1.5 px-2 font-mono font-semibold text-[#1D2F8C]">#SS-8821</td>
                                        <td class="py-1.5 px-2 font-medium text-slate-900">PT Razen Digital</td>
                                        <td class="py-1.5 px-2 text-slate-600">Pengelolaan Produk</td>
                                        <td class="py-1.5 px-2 text-slate-800 font-medium">Rp 15.000.000</td>
                                        <td class="py-1.5 px-2 text-center"><span class="inline-flex px-2 py-0.5 rounded-full text-[9px] font-semibold bg-amber-100 text-amber-800">Diproses</span></td>
                                        <td class="py-1.5 px-2 text-right text-slate-500">Hari ini</td>
                                    </tr>
                                    <tr class="hover:bg-slate-50/50">
                                        <td class="py-1.5 px-2 font-mono font-semibold text-[#1D2F8C]">#SS-8820</td>
                                        <td class="py-1.5 px-2 font-medium text-slate-900">CV Berkah Mandiri</td>
                                        <td class="py-1.5 px-2 text-slate-600">Kampanye Pemasaran</td>
                                        <td class="py-1.5 px-2 text-slate-800 font-medium">Rp 8.500.000</td>
                                        <td class="py-1.5 px-2 text-center"><span class="inline-flex px-2 py-0.5 rounded-full text-[9px] font-semibold bg-emerald-100 text-emerald-800">Selesai</span></td>
                                        <td class="py-1.5 px-2 text-right text-slate-500">Kemarin</td>
                                    </tr>
                                    <tr class="hover:bg-slate-50/50">
                                        <td class="py-1.5 px-2 font-mono font-semibold text-[#1D2F8C]">#SS-8819</td>
                                        <td class="py-1.5 px-2 font-medium text-slate-900">Nusantara Transport</td>
                                        <td class="py-1.5 px-2 text-slate-600">Dukungan Operasional</td>
                                        <td class="py-1.5 px-2 text-slate-800 font-medium">Rp 24.000.000</td>
                                        <td class="py-1.5 px-2 text-center"><span class="inline-flex px-2 py-0.5 rounded-full text-[9px] font-semibold bg-blue-100 text-blue-800">Optimal</span></td>
                                        <td class="py-1.5 px-2 text-right text-slate-500">21 Okt</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </main>
            </div>
        </div>
    </div>
</section>
