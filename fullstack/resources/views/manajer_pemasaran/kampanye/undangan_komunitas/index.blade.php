@extends('layouts.dashboard')

@section('title', 'Jalur Undangan Komunitas & QR Code (LD-05) - Smart Service')
@section('header-title', 'Undangan Komunitas & QR Code')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto">

    @if (session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800 flex items-center gap-3 shadow-xs">
            <svg class="h-5 w-5 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    {{-- Penjelasan Regulasi SRS (LD-05) --}}
    <div class="rounded-xl border border-blue-200 bg-blue-50 p-5 text-xs text-blue-900 leading-relaxed shadow-xs flex items-start gap-3">
        <svg class="h-5 w-5 text-blue-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <div>
            <strong class="font-semibold text-blue-950">Jalur Masuk Resmi Pengganti Scraping (SRS LD-05, UU PDP):</strong>
            <p class="mt-0.5 text-blue-800">
                Alih-alih melakukan *scraping* ilegal pada grup WhatsApp, Telegram, atau media sosial yang melanggar ketentuan layanan dan UU PDP, gunakan tautan undangan dan kode QR di bawah untuk disebarkan ke grup dan komunitas. Setiap orang yang mendaftar secara sadar memberikan izin (<strong>Opt-in</strong>) dan otomatis tercatat sumbernya.
            </p>
        </div>
    </div>

    {{-- Form Buat Undangan Komunitas --}}
    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs">
        <h3 class="text-sm font-bold text-slate-900 mb-4 flex items-center gap-2">
            <svg class="h-4 w-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Buat Tautan Undangan Komunitas Baru
        </h3>

        <form action="{{ route('manajer_pemasaran.undangan_komunitas.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-12 gap-4">
            @csrf
            <div class="md:col-span-5">
                <label class="block text-xs font-medium text-slate-700 mb-1">Nama Grup / Komunitas <span class="text-rose-500">*</span></label>
                <input type="text" name="nama_komunitas" required placeholder="Cth: Komunitas Pengusaha Muslim Surabaya"
                    class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500 shadow-xs">
            </div>

            <div class="md:col-span-4">
                <label class="block text-xs font-medium text-slate-700 mb-1">Produk Promosi Terkait</label>
                <select name="produk_id" class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500 shadow-xs">
                    <option value="">-- Umum / Tanpa Produk Spesifik --</option>
                    @foreach ($products as $prod)
                        <option value="{{ $prod->id }}">{{ $prod->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-3 flex items-end">
                <button type="submit" class="w-fit inline-flex items-center justify-center py-2.5 px-4 rounded-xl bg-[#1D2F8C] hover:bg-[#17266F] text-white font-semibold text-xs transition shadow-xs whitespace-nowrap cursor-pointer">
                    Buat Tautan & QR
                </button>
            </div>

            <div class="md:col-span-6">
                <label class="block text-xs font-medium text-slate-700 mb-1">Deskripsi Singkat Undangan</label>
                <input type="text" name="deskripsi" placeholder="Cth: Dapatkan konsultasi gratis & diskon khusus anggota komunitas."
                    class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500 shadow-xs">
            </div>

            <div class="md:col-span-6">
                <label class="block text-xs font-medium text-slate-700 mb-1">Pesan Sambutan Otomatis (WhatsApp)</label>
                <input type="text" name="pesan_sambutan" placeholder="Pesan ucapan terima kasih yang otomatis dikirim bot setelah opt-in..."
                    class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500 shadow-xs">
            </div>
        </form>
    </div>

    {{-- Tabel Daftar Undangan Komunitas --}}
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="p-4 border-b border-slate-200 bg-slate-50 flex items-center justify-between">
            <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider">Daftar Tautan Aktif</h4>
            <span class="text-xs text-slate-500">{{ $invites->total() }} Tautan Terdaftar</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-100 text-[11px] font-semibold text-slate-700 uppercase tracking-wider">
                    <tr>
                        <th class="p-3">Komunitas & Target</th>
                        <th class="p-3">Kode Unik</th>
                        <th class="p-3">Tautan Pendaftaran & QR</th>
                        <th class="p-3 text-center">Pendaftar</th>
                        <th class="p-3 text-center">Status</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($invites as $inv)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="p-3">
                                <p class="font-bold text-slate-900 text-sm">{{ $inv->nama_komunitas }}</p>
                                <p class="text-slate-400 text-[11px] mt-0.5">{{ $inv->product?->nama ?: 'Promosi Umum' }}</p>
                            </td>
                            <td class="p-3">
                                <span class="font-mono text-xs px-2 py-0.5 rounded bg-slate-100 text-slate-800 border border-slate-200">
                                    {{ $inv->kode_unik }}
                                </span>
                            </td>
                            <td class="p-3">
                                <div class="flex items-center gap-2">
                                    <input type="text" readonly value="{{ $inv->public_url }}" class="text-[11px] bg-slate-50 border border-slate-200 rounded px-2 py-1 w-48 text-slate-600 select-all">
                                    <a href="{{ $inv->qr_code_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-[11px] font-semibold text-indigo-600 hover:text-indigo-800 bg-indigo-50 border border-indigo-100 px-2.5 py-1 rounded">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                                        </svg>
                                        QR Code
                                    </a>
                                </div>
                            </td>
                            <td class="p-3 text-center">
                                <span class="inline-block px-2.5 py-0.5 rounded-full font-bold text-xs bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    {{ number_format($inv->total_pendaftar) }} Lead
                                </span>
                            </td>
                            <td class="p-3 text-center">
                                <form action="{{ route('manajer_pemasaran.undangan_komunitas.toggle', $inv) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-xs font-semibold px-2 py-0.5 rounded {{ $inv->apakah_aktif ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">
                                        {{ $inv->apakah_aktif ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </form>
                            </td>
                            <td class="p-3 text-center">
                                <form action="{{ route('manajer_pemasaran.undangan_komunitas.destroy', $inv) }}" method="POST" onsubmit="return confirm('Hapus tautan undangan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center justify-center text-slate-400 hover:text-rose-600 transition" title="Hapus">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-slate-400">
                                Belum ada tautan undangan komunitas yang dibuat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($invites->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $invites->links() }}
            </div>
        @endif
    </div>

</div>
@endsection

