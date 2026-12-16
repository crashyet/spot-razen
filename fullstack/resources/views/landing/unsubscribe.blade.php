<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berhenti Berlangganan Email - {{ $brand?->nama ?: 'RazenFlow' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex items-center justify-center p-4">

    <div class="max-w-md w-full bg-white rounded-3xl border border-slate-200/80 shadow-xl overflow-hidden">
        {{-- Header Warna Brand --}}
        <div class="p-6 text-white text-center" style="background-color: {{ $brand?->warna_utama ?: '#1D2F8C' }};">
            <h1 class="text-xl font-bold tracking-tight">{{ $brand?->nama ?: 'Razen Smart Service' }}</h1>
            <p class="text-xs text-white/80 mt-1">Pusat Preferensi Komunikasi Email</p>
        </div>

        <div class="p-8 text-center space-y-6">
            @if($isUnsubscribed)
                {{-- Status Berhasil Berhenti Berlangganan --}}
                <div class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>

                <div>
                    <h2 class="text-lg font-bold text-slate-900">
                        {{ !empty($justUnsubscribed) ? 'Pencabutan Izin Berhasil' : 'Anda Sudah Berhenti Berlangganan' }}
                    </h2>
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                        Alamat email <strong class="text-slate-800 font-mono">{{ $lead->email }}</strong> telah dikeluarkan dari seluruh daftar siaran promosi dan pesan pemasaran kami.
                    </p>
                </div>

                <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 text-left space-y-1.5 text-xs text-slate-600">
                    <div class="flex items-center gap-2 text-emerald-700 font-semibold">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Izin Kepatuhan PDP Dicabut
                    </div>
                    <div class="flex items-center gap-2 text-emerald-700 font-semibold">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Email Masuk Daftar Blokir Global
                    </div>
                </div>

                <p class="text-[11px] text-slate-400">
                    Catatan: Anda mungkin masih menerima email transaksional penting (seperti faktur atau status pesanan aktif jika ada transaksi berjalan).
                </p>
            @else
                {{-- Form Konfirmasi 1-Klik --}}
                <div class="w-16 h-16 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center mx-auto">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>

                <div>
                    <h2 class="text-lg font-bold text-slate-900">Konfirmasi Berhenti Berlangganan</h2>
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                        Apakah Anda yakin ingin menghentikan semua email informasi solusi, penawaran, dan edukasi dari <strong class="text-slate-800">{{ $brand?->nama ?: 'Razen' }}</strong> untuk alamat:
                    </p>
                    <div class="mt-3 inline-block px-3 py-1.5 bg-slate-100 rounded-xl font-mono text-xs text-slate-800 font-semibold">
                        {{ $lead->email }}
                    </div>
                </div>

                <form action="{{ route('email.unsubscribe.submit', ['lead' => $lead->id, 'token' => $token]) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full py-3 px-4 bg-rose-600 hover:bg-rose-700 text-white font-semibold text-xs rounded-xl shadow-sm transition">
                        Ya, Hentikan Semua Email Pemasaran (1-Klik)
                    </button>
                </form>

                <p class="text-[11px] text-slate-400">
                    Proses ini berlaku seketika tanpa perlu masuk/login atau mengisi survei.
                </p>
            @endif
        </div>

        <div class="p-4 bg-slate-50 border-t border-slate-100 text-center text-[11px] text-slate-400">
            &copy; {{ date('Y') }} {{ $brand?->nama_perusahaan ?: ($brand?->nama ?: 'Razen Smart Service') }}. Hak cipta dilindungi.
        </div>
    </div>

</body>
</html>
