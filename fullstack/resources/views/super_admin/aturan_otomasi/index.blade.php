@extends('layouts.app')

@section('title', 'Mesin Alur Kerja & Otomasi')

@section('content')
<div class="space-y-6">
    <div class="sm:flex sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Mesin Alur Kerja & Otomasi (AK-09)</h1>
            <p class="mt-1 text-sm text-gray-500">
                Otomatisasi tindakan berbasis aturan kondisi (triggers & actions), seperti penugasan otomatis ke staf CS/Sales saat lead berstatus panas atau bernilai tinggi.
            </p>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-lg text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Form Tambah Aturan Otomasi -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Buat Aturan Alur Kerja Baru</h2>
        <form action="{{ route('super_admin.aturan_otomasi.store') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Aturan</label>
                    <input type="text" name="nama" required placeholder="misal: Auto Assign Lead Panas ke Tim CS"
                           class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pemicu Event (Trigger)</label>
                    <select name="pemicu" required class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        @foreach($triggerOptions as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Filter Brand / Merek</label>
                    <select name="merek_id" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        <option value="">Semua Brand (Global)</option>
                        @foreach($brands as $b)
                            <option value="{{ $b->id }}">{{ $b->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Singkat</label>
                    <input type="text" name="deskripsi" placeholder="Keterangan tujuan alur kerja ini"
                           class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                </div>
            </div>

            <!-- Kondisi (IF) -->
            <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                <h3 class="text-xs font-semibold uppercase text-gray-600 mb-2">Kondisi (IF)</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Parameter / Field</label>
                        <input type="text" name="kondisi_field" placeholder="skor, total_harga, status"
                               class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Operator</label>
                        <select name="kondisi_operator" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-xs">
                            <option value=">=">&gt;= (Lebih besar atau sama dengan)</option>
                            <option value=">">&gt; (Lebih besar)</option>
                            <option value="=">= (Sama dengan)</option>
                            <option value="<=">&lt;= (Lebih kecil atau sama dengan)</option>
                            <option value="<">&lt; (Lebih kecil)</option>
                            <option value="contains">Teks Mengandung (contains)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Nilai Acuan</label>
                        <input type="text" name="kondisi_nilai" placeholder="misal: 80 atau panas"
                               class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-xs">
                    </div>
                </div>
                <p class="text-[11px] text-gray-500 mt-1">Kosongkan jika ingin aturan selalu dieksekusi setiap pemicu aktif.</p>
            </div>

            <!-- Tindakan (THEN ACTION) -->
            <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                <h3 class="text-xs font-semibold uppercase text-gray-600 mb-2">Tindakan Eksekusi (THEN)</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Tipe Tindakan</label>
                        <select name="aksi_tipe" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-xs">
                            <option value="tugaskan_cs">Tugaskan Prospek ke Staf CS / Sales</option>
                            <option value="notifikasi_internal">Kirim Peringatan Notifikasi Internal</option>
                            <option value="ubah_status_lead">Ubah Status Siklus Hidup Lead</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Target / Parameter Aksi</label>
                        <select name="aksi_param" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-xs">
                            <option value="">Otomatis / Round-robin / Default</option>
                            @foreach($csUsers as $user)
                                <option value="{{ $user->id }}">Staf: {{ $user->name }}</option>
                            @endforeach
                            <option value="prospek">Status Lead: Prospek</option>
                            <option value="dihubungi">Status Lead: Dihubungi</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between pt-2">
                <label class="inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="apakah_aktif" value="1" checked class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                    <span class="ml-2 text-sm text-gray-700 font-medium">Aktifkan aturan langsung</span>
                </label>
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg shadow-sm transition">
                    Simpan Aturan
                </button>
            </div>
        </form>
    </div>

    <!-- Tabel Aturan Terdaftar -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
            <h2 class="text-base font-semibold text-gray-900">Daftar Aturan Alur Kerja Terdaftar</h2>
            <span class="text-xs text-gray-500">Total: {{ $rules->total() }} aturan</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama & Pemicu</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kondisi & Aksi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statistik Eksekusi</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200 text-sm">
                    @forelse($rules as $r)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="font-medium text-gray-900">{{ $r->nama }}</div>
                                <div class="text-xs text-gray-500">{{ $r->deskripsi ?? 'Tanpa deskripsi' }}</div>
                                <div class="mt-1">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-purple-100 text-purple-800">
                                        Pemicu: {{ $r->pemicu }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-xs">
                                <div class="text-gray-700">
                                    <strong>IF:</strong>
                                    @if(!empty($r->kondisi))
                                        @foreach($r->kondisi as $c)
                                            <span class="font-mono bg-gray-100 px-1 py-0.5 rounded">{{ $c['field'] }} {{ $c['operator'] }} {{ $c['nilai'] }}</span>
                                        @endforeach
                                    @else
                                        <span class="text-gray-400">Selalu Benar (Tanpa filter)</span>
                                    @endif
                                </div>
                                <div class="text-gray-700 mt-1">
                                    <strong>THEN:</strong>
                                    @if(!empty($r->aksi))
                                        @foreach($r->aksi as $a)
                                            <span class="font-mono bg-indigo-50 text-indigo-700 px-1 py-0.5 rounded">{{ $a['tipe'] }}</span>
                                        @endforeach
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @if($r->apakah_aktif)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-xs text-gray-500">
                                <div>Dieksekusi: <strong>{{ $r->jumlah_dieksekusi }}x</strong></div>
                                <div class="text-[11px] text-gray-400 mt-0.5">
                                    Terakhir: {{ $r->dieksekusi_terakhir_pada ? $r->dieksekusi_terakhir_pada->diffForHumans() : 'Belum pernah' }}
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <form action="{{ route('super_admin.aturan_otomasi.toggle', $r) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-xs text-indigo-600 hover:text-indigo-800 font-medium">
                                        {{ $r->apakah_aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                                <form action="{{ route('super_admin.aturan_otomasi.destroy', $r) }}" method="POST" class="inline" onsubmit="return confirm('Hapus aturan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-rose-600 hover:text-rose-800 font-medium">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-sm text-gray-500">
                                Belum ada aturan alur kerja yang dibuat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($rules->hasPages())
            <div class="p-4 border-t border-gray-100">
                {{ $rules->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
