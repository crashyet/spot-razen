{{-- Tahap 2: Pengaturan dasar hukum, pemetaan kolom, dan pratinjau 20 baris pertama --}}
<form action="{{ route('staf_riset_data.lead.import.store') }}" method="POST" class="space-y-4">
    @csrf
    <input type="hidden" name="import_token" value="{{ $importToken }}">

    {{-- Pengaturan Dasar Hukum dan Kategori Sumber --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 sm:p-5 shadow-xs space-y-4">
        <div class="border-b border-[#E2E8F0] pb-2.5">
            <h3 class="text-xs sm:text-sm font-bold text-[#0F172A]">
                1. Pengaturan Asal Data dan Dasar Hukum Penggunaan
            </h3>
            <p class="text-xs text-[#64748B] mt-0.5">
                Menjamin akuntabilitas legalitas data pribadi prospek untuk Brand: <strong class="text-[#0F172A]">{{ $selectedBrand->name ?? 'Entitas Terpilih' }}</strong>.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="legal_basis" class="block text-xs font-semibold text-[#0F172A] mb-1">
                    Dasar Hukum Penggunaan Data <span class="text-rose-500">*</span>
                </label>
                <select
                    id="legal_basis"
                    name="legal_basis"
                    required
                    class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-[#CBD5E1] bg-white focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]"
                >
                    <option value="legitimate_interest">Kepentingan yang Sah</option>
                    <option value="consent">Persetujuan Eksplisit Kontak</option>
                    <option value="contract">Kebutuhan Perjanjian Kerja Sama</option>
                    <option value="public_data">Data Terbuka Direktori Bisnis Resmi</option>
                </select>
            </div>

            <div>
                <label for="source_type" class="block text-xs font-semibold text-[#0F172A] mb-1">
                    Kategori Sumber Perolehan <span class="text-rose-500">*</span>
                </label>
                <select
                    id="source_type"
                    name="source_type"
                    required
                    class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-[#CBD5E1] bg-white focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]"
                >
                    <option value="csv_import">Impor Berkas Batch</option>
                    <option value="public_directory">Direktori Bisnis Publik</option>
                    <option value="referral">Rujukan Jejaring Bisnis</option>
                    <option value="manual_input">Riset Manual Lapangan</option>
                </select>
            </div>
        </div>
    </div>

    {{-- Pemetaan Kolom Berkas ke Bidang Profil Prospek --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 sm:p-5 shadow-xs space-y-4">
        <div class="border-b border-[#E2E8F0] pb-2.5">
            <h3 class="text-xs sm:text-sm font-bold text-[#0F172A]">
                2. Pemetaan Kolom Berkas ke Bidang Data Sistem
            </h3>
            <p class="text-xs text-[#64748B] mt-0.5">
                Sesuaikan nama kolom dari berkas <strong class="text-[#0F172A]">{{ $originalName }}</strong> dengan atribut profil prospek.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            @foreach ($mappableFields as $key => $info)
                @php
                    $detected = '';
                    foreach ($previewData['headers'] as $h) {
                        $hLower = strtolower(trim($h));
                        foreach ($info['keywords'] as $kw) {
                            if (str_contains($hLower, $kw)) {
                                $detected = $h;
                                break 2;
                            }
                        }
                    }
                @endphp
                <div>
                    <label for="map_{{ $key }}" class="block text-xs font-semibold text-[#0F172A] mb-1">
                        {{ $info['label'] }} @if($info['required']) <span class="text-rose-500">*</span> @endif
                    </label>
                    <select
                        id="map_{{ $key }}"
                        name="mapping[{{ $key }}]"
                        @if($info['required']) required @endif
                        class="w-full px-2.5 py-1.5 text-xs rounded-lg border border-[#CBD5E1] bg-white focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]"
                    >
                        <option value="">-- Abaikan --</option>
                        @foreach ($previewData['headers'] as $h)
                            <option value="{{ $h }}" {{ $detected === $h ? 'selected' : '' }}>
                                Kolom: {{ $h }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Pratinjau 20 Baris Pertama --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
        <div class="px-4 py-3 bg-[#F8FAFC] border-b border-[#E2E8F0] flex items-center justify-between">
            <div>
                <h4 class="text-xs font-bold text-[#0F172A]">Pratinjau Sampel Berkas</h4>
                <span class="text-[11px] text-[#64748B]">Pastikan data terbaca dengan baik sebelum proses penyimpanan dieksekusi.</span>
            </div>
            <span class="text-xs font-semibold text-[#1D2F8C] bg-[#EAF0FF] px-2.5 py-0.5 rounded-full">
                {{ $previewData['total_preview_rows'] }} Baris Sampel
            </span>
        </div>
        <div class="overflow-x-auto max-h-72">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[11px] font-semibold text-[#64748B]">
                    <tr>
                        <th class="px-3 py-2 w-10 text-center">#</th>
                        @foreach ($previewData['headers'] as $h)
                            <th class="px-3 py-2 whitespace-nowrap">{{ $h }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @foreach ($previewData['sample_rows'] as $idx => $row)
                        <tr class="hover:bg-slate-50">
                            <td class="px-3 py-2 text-center text-[#64748B] font-mono text-[11px]">{{ $idx + 1 }}</td>
                            @foreach ($previewData['headers'] as $cIdx => $h)
                                <td class="px-3 py-2 whitespace-nowrap text-[#0F172A] truncate max-w-xs">
                                    {{ $row[$cIdx] ?? '—' }}
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tombol Aksi --}}
    <div class="flex items-center justify-end gap-3 pt-1">
        <a
            href="{{ route('staf_riset_data.lead.import.create') }}"
            class="px-4 py-2 text-xs sm:text-sm font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors"
        >
            Pilih Berkas Lain
        </a>
        <button
            type="submit"
            class="px-5 py-2 text-xs sm:text-sm font-semibold rounded-lg bg-[#1D2F8C] text-white hover:bg-[#17266F] transition-colors shadow-xs cursor-pointer"
        >
            Eksekusi Impor Batch Sekarang
        </button>
    </div>
</form>
