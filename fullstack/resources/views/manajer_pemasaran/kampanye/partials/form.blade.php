@php
    $kampanye = $kampanye ?? $campaign ?? null;
    $prefix = isset($kampanye) ? "camp-edit-{$kampanye->id}-" : "camp-create-";
    $brands = $brands ?? collect();
    $products = $products ?? collect();
    $pics = $pics ?? collect();
@endphp

@csrf

<div class="space-y-6">
    {{-- Notifikasi error validasi --}}
    @if ($errors->any())
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-xs sm:text-sm text-red-700">
            <span class="font-bold block mb-1">Terdapat kesalahan pada isian formulir:</span>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Keterikatan brand, produk, dan penanggung jawab kampanye --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 sm:p-5 shadow-xs space-y-4">
        <h3 class="text-sm font-bold text-[#0F172A] border-b border-[#E2E8F0] pb-3">
            Keterikatan Brand & Sasaran Produk
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label for="{{ $prefix }}brand_id" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    Brand Sasaran <span class="text-red-500">*</span>
                </label>
                <select
                    id="{{ $prefix }}brand_id"
                    name="brand_id"
                    required
                    class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border {{ $errors->has('brand_id') ? 'border-red-500' : 'border-[#CBD5E1]' }} bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
                >
                    <option value="">Pilih Brand...</option>
                    @foreach($brands as $b)
                        <option value="{{ $b->id }}" {{ (string) old('brand_id', $kampanye->brand_id ?? '') === (string) $b->id ? 'selected' : '' }}>
                            {{ $b->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="{{ $prefix }}product_id" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    Produk yang Dipromosikan <span class="text-red-500">*</span>
                </label>
                <select
                    id="{{ $prefix }}product_id"
                    name="product_id"
                    required
                    class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border {{ $errors->has('product_id') ? 'border-red-500' : 'border-[#CBD5E1]' }} bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
                >
                    <option value="">Pilih Produk...</option>
                    @foreach($products as $prod)
                        <option data-brand-id="{{ $prod->brand_id }}" value="{{ $prod->id }}" {{ (string) old('product_id', $kampanye->product_id ?? '') === (string) $prod->id ? 'selected' : '' }}>
                            {{ $prod->name }}
                        </option>
                    @endforeach
                </select>
                <p class="text-[11px] text-[#64748B] mt-1">Hanya menampilkan produk di bawah naungan brand yang dipilih.</p>
            </div>

            <div>
                <label for="{{ $prefix }}pic_id" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    Penanggung Jawab (PIC)
                </label>
                <select
                    id="{{ $prefix }}pic_id"
                    name="pic_id"
                    class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-[#CBD5E1] bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
                >
                    <option value="">Belum Ditugaskan</option>
                    @foreach($pics as $pic)
                        <option value="{{ $pic->id }}" {{ (string) old('pic_id', $kampanye->pic_id ?? '') === (string) $pic->id ? 'selected' : '' }}>
                            {{ $pic->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    {{-- Strategi, jadwal, dan alokasi anggaran kampanye --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] p-4 sm:p-5 shadow-xs space-y-4">
        <h3 class="text-sm font-bold text-[#0F172A] border-b border-[#E2E8F0] pb-3">
            Rencana & Anggaran Kampanye
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="md:col-span-2">
                <label for="{{ $prefix }}name" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    Nama Kampanye <span class="text-red-500">*</span>
                </label>
                <input
                    type="text"
                    id="{{ $prefix }}name"
                    name="name"
                    value="{{ old('name', $kampanye->name ?? '') }}"
                    required
                    class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border {{ $errors->has('name') ? 'border-red-500' : 'border-[#CBD5E1]' }} bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
                    placeholder="Contoh: Kampanye Akuisisi B2B Q4 2026"
                >
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    Jalur Pemasaran <span class="text-red-500">*</span>
                </label>
                <div class="flex items-center gap-6 pt-1.5">
                    <label class="inline-flex items-center gap-2 cursor-pointer text-xs text-[#0F172A]">
                        <input
                            type="radio"
                            name="channel"
                            value="outbound"
                            {{ old('channel', $kampanye->channel ?? 'outbound') === 'outbound' ? 'checked' : '' }}
                            class="text-[#1D2F8C] focus:ring-[#1D2F8C]"
                        >
                        <span class="font-medium">Jemput Bola (Outbound)</span>
                    </label>
                    <label class="inline-flex items-center gap-2 cursor-pointer text-xs text-[#0F172A]">
                        <input
                            type="radio"
                            name="channel"
                            value="ads"
                            {{ old('channel', $kampanye->channel ?? '') === 'ads' ? 'checked' : '' }}
                            class="text-[#1D2F8C] focus:ring-[#1D2F8C]"
                        >
                        <span class="font-medium">Iklan (Ads)</span>
                    </label>
                </div>
            </div>

            <div>
                <label for="{{ $prefix }}status" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    Status Kampanye <span class="text-red-500">*</span>
                </label>
                <select
                    id="{{ $prefix }}status"
                    name="status"
                    required
                    class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-[#CBD5E1] bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
                >
                    <option value="draft" {{ old('status', $kampanye->status ?? 'draft') === 'draft' ? 'selected' : '' }}>Draf (Perencanaan)</option>
                    <option value="running" {{ old('status', $kampanye->status ?? 'draft') === 'running' ? 'selected' : '' }}>Berjalan (Aktif)</option>
                    <option value="paused" {{ old('status', $kampanye->status ?? 'draft') === 'paused' ? 'selected' : '' }}>Jeda (Ditunda)</option>
                    <option value="completed" {{ old('status', $kampanye->status ?? 'draft') === 'completed' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>

            <div>
                <label for="{{ $prefix }}budget" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    Anggaran Biaya (Rp) <span class="text-red-500">*</span>
                </label>
                <input
                    type="number"
                    step="0.01"
                    min="0"
                    id="{{ $prefix }}budget"
                    name="budget"
                    value="{{ old('budget', $kampanye->budget ?? 0) }}"
                    required
                    class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border {{ $errors->has('budget') ? 'border-red-500' : 'border-[#CBD5E1]' }} bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
                >
            </div>

            <div>
                <label for="{{ $prefix }}target_metric" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    Target Capaian (Angka Prospek / Capaian) <span class="text-red-500">*</span>
                </label>
                <input
                    type="number"
                    step="any"
                    min="0"
                    id="{{ $prefix }}target_metric"
                    name="target_metric"
                    value="{{ old('target_metric', $kampanye->target_metric ?? 0) }}"
                    required
                    class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border {{ $errors->has('target_metric') ? 'border-red-500' : 'border-[#CBD5E1]' }} bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
                    placeholder="Contoh: 100 prospek terverifikasi"
                >
            </div>

            <div>
                <label for="{{ $prefix }}start_date" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    Tanggal Mulai <span class="text-red-500">*</span>
                </label>
                <input
                    type="date"
                    id="{{ $prefix }}start_date"
                    name="start_date"
                    value="{{ old('start_date', isset($kampanye) && $kampanye->start_date ? $kampanye->start_date->format('Y-m-d') : '') }}"
                    required
                    class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border {{ $errors->has('start_date') ? 'border-red-500' : 'border-[#CBD5E1]' }} bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
                >
            </div>

            <div>
                <label for="{{ $prefix }}end_date" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    Tanggal Selesai <span class="text-red-500">*</span>
                </label>
                <input
                    type="date"
                    id="{{ $prefix }}end_date"
                    name="end_date"
                    value="{{ old('end_date', isset($kampanye) && $kampanye->end_date ? $kampanye->end_date->format('Y-m-d') : '') }}"
                    required
                    class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border {{ $errors->has('end_date') ? 'border-red-500' : 'border-[#CBD5E1]' }} bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
                >
            </div>

            <div class="md:col-span-2">
                <label for="{{ $prefix }}objective" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    Tujuan & Sasaran Strategis Kampanye
                </label>
                <textarea
                    id="{{ $prefix }}objective"
                    name="objective"
                    rows="2"
                    class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-[#CBD5E1] bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
                    placeholder="Deskripsi target capaian, audiens sasaran, dan KPI kampanye..."
                >{{ old('objective', $kampanye->objective ?? '') }}</textarea>
            </div>

            <div class="md:col-span-2">
                <label for="{{ $prefix }}notes" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    Catatan Internal Tim
                </label>
                <textarea
                    id="{{ $prefix }}notes"
                    name="notes"
                    rows="2"
                    class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-[#CBD5E1] bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
                    placeholder="Catatan koordinasi, jadwal evaluasi berkala, atau instruksi kerja..."
                >{{ old('notes', $kampanye->notes ?? '') }}</textarea>
            </div>
        </div>
    </div>

    {{-- Tombol aksi simpan dan batal formulir kampanye --}}
    <div class="flex items-center justify-end gap-3 pt-2">
        <a
            href="{{ route('manajer_pemasaran.kampanye.index') }}"
            data-modal-close
            class="px-4 py-2 text-xs sm:text-sm font-semibold rounded-xl bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors"
        >
            Batal
        </a>
        <button
            type="submit"
            class="px-5 py-2 text-xs sm:text-sm font-semibold rounded-xl bg-[#1D2F8C] text-white hover:bg-[#17266F] shadow-xs transition-colors cursor-pointer"
        >
            Simpan Kampanye
        </button>
    </div>
</div>
