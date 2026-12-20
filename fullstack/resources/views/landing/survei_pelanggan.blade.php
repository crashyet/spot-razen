<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Survei Kepuasan Pelanggan - {{ $order->nomor_pesanan }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-lg w-full bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-5">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Survei Kepuasan Pelanggan</h1>
            <p class="text-xs text-slate-500 mt-1">Pesanan #{{ $order->nomor_pesanan }} &bull; {{ $order->product?->nama ?? 'Layanan Razen' }}</p>
        </div>

        @if(session('status'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('pesanan.survei.store', $order) }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Penilaian Layanan (1 - 5) <span class="text-rose-500">*</span></label>
                <select name="rating" required class="w-full h-10 px-3 text-xs rounded-xl border border-slate-300 bg-white">
                    <option value="5">5 - Sangat Puas</option>
                    <option value="4">4 - Puas</option>
                    <option value="3">3 - Cukup</option>
                    <option value="2">2 - Kurang Puas</option>
                    <option value="1">1 - Tidak Puas</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Komentar / Masukan (Opsional)</label>
                <textarea name="komentar" rows="3" class="w-full p-3 text-xs rounded-xl border border-slate-300" placeholder="Ceritakan pengalaman Anda menggunakan layanan kami..."></textarea>
            </div>
            <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-[#1D2F8C] text-white text-xs font-semibold hover:bg-[#152369] transition-colors cursor-pointer">
                Kirim Penilaian
            </button>
        </form>
    </div>
</body>
</html>
