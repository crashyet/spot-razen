<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Khusus Komunitas - {{ $invite->nama_komunitas }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-lg w-full bg-white rounded-2xl shadow-xl border border-slate-100 overflow-hidden">
        {{-- Header Banner Komunitas --}}
        <div class="bg-gradient-to-r from-indigo-700 to-blue-600 p-6 text-white text-center">
            <span class="inline-block px-3 py-1 bg-white/20 backdrop-blur-xs rounded-full text-xs font-semibold tracking-wide uppercase mb-2">
                Undangan Resmi Komunitas
            </span>
            <h1 class="text-xl sm:text-2xl font-bold">{{ $invite->nama_komunitas }}</h1>
            @if ($invite->product)
                <p class="text-sm text-indigo-100 mt-1">Penawaran Eksklusif: {{ $invite->product->nama }}</p>
            @endif
        </div>

        {{-- Form Pendaftaran Opt-In --}}
        <div class="p-6 sm:p-8">
            <p class="text-xs text-slate-500 mb-6 text-center leading-relaxed">
                {{ $invite->deskripsi ?: 'Daftarkan data Anda untuk mendapatkan informasi eksklusif, konsultasi gratis, dan penawaran khusus anggota komunitas.' }}
            </p>

            @if ($errors->any())
                <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-700">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('undangan.store', $invite->kode_unik) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap <span class="text-rose-500">*</span></label>
                    <input type="text" name="nama" value="{{ old('nama') }}" required placeholder="Cth: Ahmad Fadhil"
                        class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor WhatsApp Aktif <span class="text-rose-500">*</span></label>
                    <input type="text" name="telepon" value="{{ old('telepon') }}" required placeholder="Cth: 081234567890"
                        class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition">
                    <p class="text-[11px] text-slate-400 mt-1">Kami akan mengirimkan rincian dan brosur penawaran via WhatsApp.</p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Email (Opsional)</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Cth: ahmad@gmail.com"
                        class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kebutuhan / Minat Khusus</label>
                    <textarea name="catatan" rows="2" placeholder="Cth: Tertarik konsultasi paket untuk 5 orang..."
                        class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition">{{ old('catatan') }}</textarea>
                </div>

                {{-- Klausul Persetujuan UU PDP (AK-03, SG-06, LD-05) --}}
                <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl">
                    <label class="flex items-start gap-2.5 cursor-pointer">
                        <input type="checkbox" name="persetujuan_pdp" value="1" required class="mt-0.5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 h-4 w-4">
                        <span class="text-[11px] text-slate-600 leading-snug">
                            Saya secara sadar memberikan izin (<strong>Opt-in</strong>) kepada PT. Razen Smart Service dan mitra brand untuk menghubungi saya melalui WhatsApp dan email mengenai penawaran layanan terkait, sesuai kepatuhan UU No. 27 Tahun 2022 tentang Pelindungan Data Pribadi (UU PDP). Saya dapat membatalkan persetujuan kapan saja dengan membalas pesan "STOP".
                        </span>
                    </label>
                </div>

                <button type="submit" class="w-full py-3 px-4 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm shadow-md shadow-indigo-100 transition duration-150">
                    Kirim Pendaftaran & Dapatkan Penawaran
                </button>
            </form>
        </div>

        <div class="bg-slate-50 border-t border-slate-100 px-6 py-4 text-center">
            <p class="text-[11px] text-slate-400">
                Data Anda dilindungi oleh Sistem Keamanan Terpadu Razen Smart Service.
            </p>
        </div>
    </div>
</body>
</html>

