<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Penawaran Solusi: {{ $proposal->nomor_proposal }} - {{ $proposal->brand?->nama ?? 'Razen' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col justify-between">
    <!-- Header Navigasi -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30 shadow-xs">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-emerald-600 to-teal-500 flex items-center justify-center text-white font-bold text-lg shadow-sm">
                    {{ substr($proposal->brand?->nama ?? 'R', 0, 1) }}
                </div>
                <div>
                    <h1 class="text-base font-bold text-slate-900 leading-tight">{{ $proposal->brand?->nama ?? 'Razen Solution' }}</h1>
                    <p class="text-xs text-slate-500">Dokumen Penawaran Resmi & Solusi Terpadu</p>
                </div>
            </div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('public.proposal.print', $proposal->id_publik) }}" target="_blank" class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg transition-colors">
                    <svg class="w-4 h-4 mr-1.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    Cetak / PDF
                </a>
                <span class="inline-flex items-center px-2.5 py-1 text-xs font-semibold rounded-full {{ in_array($proposal->status, ['accepted', 'won']) ? 'bg-emerald-100 text-emerald-800' : 'bg-blue-100 text-blue-800' }}">
                    {{ strtoupper($proposal->status) }}
                </span>
            </div>
        </div>
    </header>

    <!-- Konten Utama Proposal -->
    <main class="max-w-5xl mx-auto px-4 sm:px-6 py-8 flex-1 w-full space-y-6">
        <!-- Banner Hero Dokumen -->
        <div class="bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 text-white rounded-2xl p-6 sm:p-8 shadow-xl relative overflow-hidden">
            <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-teal-500/10 rounded-full blur-2xl pointer-events-none"></div>
            <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="space-y-2">
                    <div class="inline-flex items-center space-x-2 text-xs font-semibold tracking-wider text-teal-400 uppercase">
                        <span>Nomor Dokumen: {{ $proposal->nomor_proposal }}</span>
                        <span>•</span>
                        <span>Versi {{ $proposal->versi ?? 1 }}</span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">{{ $proposal->judul }}</h2>
                    <p class="text-sm text-slate-300 max-w-2xl">
                        Disusun khusus untuk <strong class="text-white">{{ $proposal->lead?->nama }}</strong>
                        @if($proposal->lead?->business)
                            ({{ $proposal->lead->business->nama_perusahaan }})
                        @endif
                    </p>
                </div>
                <div class="bg-white/10 backdrop-blur-md rounded-xl p-4 border border-white/10 text-right min-w-[200px]">
                    <p class="text-xs text-slate-300 font-medium">Total Nilai Investasi</p>
                    <p class="text-2xl sm:text-3xl font-black text-teal-300">Rp {{ number_format($proposal->total_harga, 0, ',', '.') }}</p>
                    @if($proposal->berlaku_hingga)
                        <p class="text-[11px] text-amber-300 mt-1">Berlaku s/d {{ $proposal->berlaku_hingga->translatedFormat('d F Y') }}</p>
                    @endif
                </div>
            </div>
        </div>

        @if(session('error'))
            <div class="p-4 bg-rose-50 border border-rose-200 text-rose-700 text-sm rounded-xl">
                {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Kolom Detail Kiri (2 Kolom) -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Rangkuman Eksekutif -->
                @if($proposal->ringkasan_eksekutif)
                    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs">
                        <h3 class="text-base font-bold text-slate-900 mb-3 flex items-center">
                            <span class="w-2 h-2 rounded-full bg-teal-500 mr-2"></span>
                            Rangkuman Eksekutif & Sasaran Solusi
                        </h3>
                        <div class="text-sm text-slate-600 leading-relaxed whitespace-pre-line prose prose-slate max-w-none">
                            {{ $proposal->ringkasan_eksekutif }}
                        </div>
                    </div>
                @endif

                <!-- Rincian Item Penawaran Produk -->
                <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs">
                    <h3 class="text-base font-bold text-slate-900 mb-4 flex items-center justify-between">
                        <span class="flex items-center">
                            <span class="w-2 h-2 rounded-full bg-indigo-500 mr-2"></span>
                            Rincian Paket & Layanan Solusi
                        </span>
                        <span class="text-xs text-slate-400 font-normal">{{ $proposal->items->count() }} Komponen</span>
                    </h3>

                    <div class="divide-y divide-slate-100 overflow-hidden rounded-xl border border-slate-100">
                        @forelse($proposal->items as $index => $item)
                            <div class="p-4 hover:bg-slate-50/50 transition-colors">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="space-y-1">
                                        <div class="flex items-center space-x-2">
                                            <span class="text-xs font-bold text-slate-400">#{{ $index + 1 }}</span>
                                            <h4 class="text-sm font-bold text-slate-900">{{ $item->product?->nama ?? 'Layanan Khusus' }}</h4>
                                            @if($item->variant)
                                                <span class="px-2 py-0.5 text-[10px] font-semibold bg-indigo-50 text-indigo-700 rounded-md">
                                                    {{ $item->variant->nama }}
                                                </span>
                                            @endif
                                        </div>
                                        <p class="text-xs text-slate-500 leading-relaxed">{{ $item->solution_description }}</p>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <p class="text-sm font-bold text-slate-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                                        <p class="text-[11px] text-slate-400">{{ $item->quantity }} x Rp {{ number_format($item->unit_price, 0, ',', '.') }}</p>
                                        @if($item->discount_percentage > 0)
                                            <span class="text-[10px] text-emerald-600 font-medium">Diskon {{ $item->discount_percentage }}%</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="p-4 text-xs text-slate-400 text-center">Belum ada rincian item solusi.</p>
                        @endforelse
                    </div>

                    <!-- Kalkulasi Total Biaya -->
                    <div class="mt-4 pt-4 border-t border-slate-100 space-y-2 text-sm">
                        <div class="flex justify-between text-slate-600">
                            <span>Subtotal Estimasi</span>
                            <span>Rp {{ number_format($proposal->subtotal, 0, ',', '.') }}</span>
                        </div>
                        @if($proposal->jumlah_diskon > 0)
                            <div class="flex justify-between text-emerald-600 font-medium">
                                <span>Potongan Diskon Khusus</span>
                                <span>- Rp {{ number_format($proposal->jumlah_diskon, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between text-base font-extrabold text-slate-900 pt-2 border-t border-slate-200">
                            <span>Total Nilai Kesepakatan</span>
                            <span class="text-teal-700">Rp {{ number_format($proposal->total_harga, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Syarat & Ketentuan -->
                @if($proposal->syarat_dan_ketentuan)
                    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs">
                        <h3 class="text-sm font-bold text-slate-900 mb-2 flex items-center">
                            <span class="w-2 h-2 rounded-full bg-slate-400 mr-2"></span>
                            Syarat, Ketentuan & SLA Pengerjaan
                        </h3>
                        <div class="text-xs text-slate-500 leading-relaxed whitespace-pre-line prose prose-slate max-w-none">
                            {{ $proposal->syarat_dan_ketentuan }}
                        </div>
                    </div>
                @endif
            </div>

            <!-- Kolom Kanan: Kotak Keputusan & Pembayaran Online Duitku -->
            <div class="space-y-6">
                <!-- Box Interaktif Checkout -->
                <div class="bg-white rounded-2xl p-6 border-2 border-teal-500/30 shadow-lg shadow-teal-500/5 relative">
                    <div class="flex items-center space-x-2 text-teal-700 font-bold text-sm mb-3">
                        <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Persetujuan & Pembayaran</span>
                    </div>

                    @if(in_array($proposal->status, ['accepted', 'won']))
                        <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-center space-y-2">
                            <span class="inline-flex p-2 bg-emerald-100 text-emerald-700 rounded-full">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </span>
                            <h4 class="text-sm font-bold text-emerald-900">Penawaran Telah Disetujui</h4>
                            <p class="text-xs text-emerald-700">Terima kasih atas persetujuan Anda. Invoice tagihan telah diproses ke sistem.</p>
                            @if($proposal->orders()->exists())
                                @php $latestOrder = $proposal->orders()->latest()->first(); @endphp
                                <a href="{{ url('/pesanan/' . $latestOrder->nomor_pesanan . '/bayar') }}" class="mt-2 inline-block px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs rounded-lg transition-colors">
                                    Buka Portal Pembayaran Duitku
                                </a>
                            @endif
                        </div>
                    @else
                        <form action="{{ route('public.proposal.accept', $proposal->id_publik) }}" method="POST" class="space-y-4">
                            @csrf
                            <p class="text-xs text-slate-500">
                                Pilih metode komitmen untuk menyetujui dokumen ini dan memulai pengerjaan secara resmi:
                            </p>

                            <!-- Opsi Pilihan Pembayaran DP vs Lunas -->
                            <div class="space-y-2">
                                <label class="flex items-start p-3 bg-slate-50 hover:bg-teal-50/50 border border-slate-200 hover:border-teal-400 rounded-xl cursor-pointer transition-all">
                                    <input type="radio" name="tipe_tagihan" value="dp" checked class="mt-0.5 text-teal-600 focus:ring-teal-500">
                                    <div class="ml-3 text-left">
                                        <p class="text-xs font-bold text-slate-900">Uang Muka (DP {{ (int) ($proposal->persentase_dp ?: 30) }}%)</p>
                                        <p class="text-sm font-extrabold text-teal-700">Rp {{ number_format($proposal->hitungNominalDp(), 0, ',', '.') }}</p>
                                        <p class="text-[10px] text-slate-400">Pelunasan sisa dibayar setelah pengerjaan selesai.</p>
                                    </div>
                                </label>

                                <label class="flex items-start p-3 bg-slate-50 hover:bg-teal-50/50 border border-slate-200 hover:border-teal-400 rounded-xl cursor-pointer transition-all">
                                    <input type="radio" name="tipe_tagihan" value="lunas" class="mt-0.5 text-teal-600 focus:ring-teal-500">
                                    <div class="ml-3 text-left">
                                        <p class="text-xs font-bold text-slate-900">Pembayaran Penuh (100% Lunas)</p>
                                        <p class="text-sm font-extrabold text-slate-900">Rp {{ number_format($proposal->total_harga, 0, ',', '.') }}</p>
                                        <p class="text-[10px] text-slate-400">Bebas administrasi & prioritas pengerjaan utama.</p>
                                    </div>
                                </label>
                            </div>

                            <!-- Catatan Prospek Opsional -->
                            <div>
                                <label for="catatan" class="block text-xs font-semibold text-slate-700 mb-1">Catatan Tambahan / No. PO (Opsional)</label>
                                <textarea name="catatan" id="catatan" rows="2" class="w-full text-xs rounded-xl border-slate-200 focus:border-teal-500 focus:ring-teal-500 placeholder-slate-400" placeholder="Contoh: Lampirkan tanda tangan atas nama PT Maju Bersama"></textarea>
                            </div>

                            <button type="submit" id="btn-setujui-proposal" class="w-full py-3 px-4 bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-700 hover:to-emerald-700 text-white font-bold text-sm rounded-xl shadow-md shadow-teal-600/20 transition-all flex items-center justify-center space-x-2">
                                <span>Setujui & Bayar via Duitku</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </button>

                            <div class="flex items-center justify-center space-x-2 text-[11px] text-slate-400 pt-2">
                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>
                                <span>Transaksi Aman Duitku Gateway (QRIS, VA, E-Wallet)</span>
                            </div>
                        </form>
                    @endif
                </div>

                <!-- Kontak Personal Penanggung Jawab CS -->
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs space-y-3">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Konsultan Penanggung Jawab</p>
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center font-bold text-slate-700">
                            {{ substr($proposal->assignedUser?->name ?? 'CS', 0, 1) }}
                        </div>
                        <div>
                            <h5 class="text-xs font-bold text-slate-900">{{ $proposal->assignedUser?->name ?? 'Tim Sales & CS' }}</h5>
                            <p class="text-[11px] text-slate-500">{{ $proposal->assignedUser?->email ?? config('smartservice.company.email') }}</p>
                        </div>
                    </div>
                    @if($proposal->brand)
                        <div class="pt-2 border-t border-slate-100 text-[11px] text-slate-500 space-y-1">
                            <p><strong>Perusahaan:</strong> {{ $proposal->brand->nama }}</p>
                            <p><strong>Hotline WA:</strong> {{ config('smartservice.company.whatsapp_bot_number', '085183700720') }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 py-6 text-center text-xs text-slate-400">
        <p>&copy; {{ date('Y') }} {{ $proposal->brand?->nama ?? 'Razen Smart Service' }}. Seluruh hak cipta dilindungi undang-undang.</p>
        <p class="text-[10px] text-slate-300 mt-1">Dokumen elektronik ini sah dan terikat regulasi transaksi digital Indonesia (UU ITE & PDP).</p>
    </footer>
</body>
</html>
