<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Berhasil - {{ $invite->nama_komunitas }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl border border-slate-100 p-8 text-center">
        <div class="h-16 w-16 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
        </div>

        <h1 class="text-xl font-bold text-slate-900">Pendaftaran Berhasil!</h1>
        <p class="text-xs text-slate-500 mt-2 leading-relaxed">
            Terima kasih <strong class="text-slate-800">{{ $lead->nama }}</strong>, pendaftaran Anda melalui komunitas <strong>{{ $invite->nama_komunitas }}</strong> telah tercatat secara resmi.
        </p>

        <div class="my-6 p-4 bg-indigo-50 border border-indigo-100 rounded-xl text-left text-xs space-y-1.5 text-indigo-950">
            <p><strong>Nomor Terdaftar:</strong> {{ $lead->telepon }}</p>
            <p><strong>Status Izin Kontak:</strong> <span class="text-emerald-700 font-semibold">Opt-in Terverifikasi (UU PDP)</span></p>
            <p class="text-[11px] text-indigo-700 pt-1">Kami telah menjadwalkan konsultan kami untuk mengirimkan informasi penawaran dan menyapa Anda melalui WhatsApp.</p>
        </div>

        <a href="/" class="inline-block w-full py-2.5 px-4 bg-slate-900 hover:bg-slate-800 text-white font-semibold text-xs rounded-xl transition">
            Kembali ke Beranda
        </a>
    </div>
</body>
</html>

