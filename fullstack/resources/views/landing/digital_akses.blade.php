<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Akses Produk Digital - {{ $order->nomor_pesanan }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-lg w-full bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-5">
        <div class="space-y-1">
            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Akses Resmi Terverifikasi</span>
            <h1 class="text-xl font-bold text-slate-900">{{ $order->product?->nama ?? 'Produk Digital' }}</h1>
            <p class="text-xs text-slate-500">Pesanan #{{ $order->nomor_pesanan }} &bull; {{ $order->brand?->nama ?? 'Razen' }}</p>
        </div>
        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2 text-xs">
            <div class="flex justify-between gap-2">
                <span class="text-slate-500">Kunci Lisensi:</span>
                <code class="font-mono font-bold text-[#1D2F8C]">{{ $digital['kunci_lisensi'] ?? '-' }}</code>
            </div>
            <div class="flex justify-between gap-2">
                <span class="text-slate-500">Status Pesanan:</span>
                <span class="font-semibold text-emerald-700">{{ ucfirst($order->status) }}</span>
            </div>
        </div>
        <p class="text-xs text-slate-500 leading-relaxed">
            Simpan kunci lisensi Anda dengan aman. Untuk bantuan aktivasi atau pengunduhan berkas tambahan, silakan hubungi layanan pelanggan {{ $order->brand?->nama ?? 'kami' }}.
        </p>
        <a href="{{ route('landing') }}" class="inline-flex justify-center w-full py-2.5 px-4 rounded-xl bg-[#1D2F8C] text-white text-xs font-semibold hover:bg-[#152369] transition-colors">
            Kembali ke Beranda
        </a>
    </div>
</body>
</html>
