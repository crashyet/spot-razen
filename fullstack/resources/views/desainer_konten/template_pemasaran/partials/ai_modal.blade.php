{{-- Modal Generator Draf Landing Page Otomatis AI (LP-01) --}}
@php
    $brandOptions = $brands->pluck('nama', 'id')->all();
    $presetOptions = [];
    foreach ($presets as $key => $p) {
        $presetOptions[$key] = $p['nama'];
    }
@endphp

<x-modal
    id="modal-buat-template-ai"
    title="Buat Draf Landing Page Otomatis dengan AI (LP-01)"
    description="Pilih merek, produk, dan preset tipe produk. AI akan menyusun draf judul, manfaat, FAQ, ajakan bertindak, serta susunan blok resmi tanpa coding."
    size="2xl"
    :autoOpen="request('action') === 'ai_create' || ($errors->any() && old('_action') === 'ai_draft')"
>
    <form method="POST" action="{{ route('desainer_konten.template_pemasaran.ai_draft') }}" class="space-y-4" id="form-ai-landing-builder">
        @csrf
        <input type="hidden" name="_action" value="ai_draft">

        {{-- Proteksi Anti-Halusinasi & SLA Info --}}
        <div class="p-3.5 rounded-xl bg-blue-50/70 border border-blue-200 flex items-start gap-3">
            <svg class="w-5 h-5 text-[#1D2F8C] shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div class="text-xs text-[#0F172A] space-y-1">
                <p class="font-bold text-[#1D2F8C]">Kepatuhan & Integritas Data Resmi (Anti-Halusinasi):</p>
                <p class="text-[#475569]">
                    AI dilarang mengarang harga, diskon fiktif, atau klaim tidak sah. Seluruh harga pada blok otomatis mengikat langsung pada varian produk di sistem. Target waktu generasi: &lt; 2 menit.
                </p>
            </div>
        </div>

        {{-- 1. Pilihan Merek --}}
        <div>
            <label class="block text-xs sm:text-sm font-semibold text-[#0F172A] mb-1">
                Merek Terotorisasi <span class="text-red-500">*</span>
            </label>
            <x-custom-select
                name="merek_id"
                :options="$brandOptions"
                :value="old('merek_id')"
                placeholder="Pilih Merek..."
                :required="true"
            />
            @error('merek_id')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- 2. Pilihan Produk --}}
        <div>
            <label class="block text-xs sm:text-sm font-semibold text-[#0F172A] mb-1">
                Produk Sasaran <span class="text-red-500">*</span>
            </label>
            <select
                name="produk_id"
                id="ai-select-produk"
                required
                class="w-full text-xs sm:text-sm rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-hidden"
            >
                <option value="">-- Pilih Produk --</option>
                @foreach($products as $p)
                    <option
                        value="{{ $p->id }}"
                        data-merek="{{ $p->merek_id }}"
                        data-tipe-slug="{{ $p->productType?->slug }}"
                        {{ (string) old('produk_id') === (string) $p->id ? 'selected' : '' }}
                    >
                        {{ $p->nama }} ({{ $p->brand->nama ?? 'Brand' }})
                    </option>
                @endforeach
            </select>
            @error('produk_id')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- 3. Pilihan Preset Sesuai Tipe Produk --}}
        <div>
            <label class="block text-xs sm:text-sm font-semibold text-[#0F172A] mb-1">
                Preset Template Tipe Produk <span class="text-red-500">*</span>
            </label>
            <select
                name="preset_id"
                id="ai-select-preset"
                required
                class="w-full text-xs sm:text-sm rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-hidden"
            >
                @foreach($presets as $key => $preset)
                    <option
                        value="{{ $key }}"
                        data-match-slug="{{ $preset['tipe_produk_slug'] ?? '' }}"
                        {{ old('preset_id', 'layanan-umum') === $key ? 'selected' : '' }}
                    >
                        {{ $preset['nama'] }}
                    </option>
                @endforeach
            </select>
            <p class="mt-1 text-[11px] text-[#64748B]">
                Struktur blok (hero, manfaat, harga, faq, dll.) disesuaikan secara cerdas mengikuti karakteristik tipe produk.
            </p>
            @error('preset_id')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- 4. Kampanye Terkait (Opsional) --}}
        <div>
            <label class="block text-xs sm:text-sm font-semibold text-[#0F172A] mb-1">
                Kampanye Pemasaran (Opsional)
            </label>
            <select
                name="kampanye_id"
                class="w-full text-xs sm:text-sm rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-hidden"
            >
                <option value="">-- Tidak Terikat Kampanye Khusus --</option>
                @foreach($campaigns as $c)
                    <option value="{{ $c->id }}" {{ (string) old('kampanye_id') === (string) $c->id ? 'selected' : '' }}>
                        {{ $c->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Tombol Aksi --}}
        <div class="pt-4 border-t border-[#E2E8F0] flex items-center justify-end gap-3 sticky bottom-0 bg-white py-2">
            <button
                type="button"
                data-modal-close="modal-buat-template-ai"
                class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold text-[#64748B] hover:text-[#0F172A] transition-colors cursor-pointer"
            >
                Batal
            </button>
            <button
                type="submit"
                id="btn-submit-ai-generator"
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs sm:text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 transition-colors shadow-xs cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
                <span>Generate Draf dengan AI</span>
            </button>
        </div>
    </form>
</x-modal>

