{{-- Filter Pencarian dan Penyaringan Interaksi Komunikasi --}}
<div class="bg-white border border-[#E2E8F0] rounded-2xl p-4 sm:p-5 mb-6 shadow-xs">
    <form method="GET" action="{{ route('staf_cs_sales.komunikasi.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 sm:gap-4">
        {{-- Pencarian Kata Kunci --}}
        <div>
            <label for="search" class="block text-xs font-semibold text-[#0F172A] mb-1.5">Cari Isi / Prospek / Kontak</label>
            <div class="relative">
                <input
                    type="text"
                    name="search"
                    id="search"
                    value="{{ request('search') }}"
                    placeholder="Contoh: Diskusi MoU atau Budi"
                    class="w-full text-xs sm:text-sm pl-9 pr-3 py-2 rounded-xl border border-[#E2E8F0] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]/20 focus:border-[#1D2F8C]"
                >
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#94A3B8]">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Filter Brand --}}
        <div>
            <label for="brand_id" class="block text-xs font-semibold text-[#0F172A] mb-1.5">Brand</label>
            <select
                name="brand_id"
                id="brand_id"
                class="w-full text-xs sm:text-sm px-3 py-2 rounded-xl border border-[#E2E8F0] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]/20 focus:border-[#1D2F8C] bg-white"
            >
                <option value="">Semua Brand</option>
                @foreach ($brands as $b)
                    <option value="{{ $b->id }}" {{ request('brand_id') == $b->id ? 'selected' : '' }}>
                        {{ $b->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Filter Jenis Interaksi --}}
        <div>
            <label for="interaction_type" class="block text-xs font-semibold text-[#0F172A] mb-1.5">Kanal Komunikasi</label>
            <select
                name="interaction_type"
                id="interaction_type"
                class="w-full text-xs sm:text-sm px-3 py-2 rounded-xl border border-[#E2E8F0] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]/20 focus:border-[#1D2F8C] bg-white"
            >
                <option value="">Semua Kanal</option>
                <option value="phone_call" {{ request('interaction_type') === 'phone_call' ? 'selected' : '' }}>Panggilan Telepon</option>
                <option value="whatsapp_manual" {{ request('interaction_type') === 'whatsapp_manual' ? 'selected' : '' }}>WhatsApp Manual</option>
                <option value="meeting_online" {{ request('interaction_type') === 'meeting_online' ? 'selected' : '' }}>Meeting Online (Zoom/GMeet)</option>
                <option value="meeting_offline" {{ request('interaction_type') === 'meeting_offline' ? 'selected' : '' }}>Meeting Tatap Muka</option>
                <option value="email_manual" {{ request('interaction_type') === 'email_manual' ? 'selected' : '' }}>Email Manual</option>
                <option value="other" {{ request('interaction_type') === 'other' ? 'selected' : '' }}>Lainnya</option>
            </select>
        </div>

        {{-- Filter Sentimen --}}
        <div>
            <label for="prospect_sentiment" class="block text-xs font-semibold text-[#0F172A] mb-1.5">Sentimen Prospek</label>
            <select
                name="prospect_sentiment"
                id="prospect_sentiment"
                class="w-full text-xs sm:text-sm px-3 py-2 rounded-xl border border-[#E2E8F0] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]/20 focus:border-[#1D2F8C] bg-white"
            >
                <option value="">Semua Sentimen</option>
                <option value="very_positive" {{ request('prospect_sentiment') === 'very_positive' ? 'selected' : '' }}>Sangat Positif</option>
                <option value="positive" {{ request('prospect_sentiment') === 'positive' ? 'selected' : '' }}>Positif / Tertarik</option>
                <option value="neutral" {{ request('prospect_sentiment') === 'neutral' ? 'selected' : '' }}>Netral</option>
                <option value="hesitant" {{ request('prospect_sentiment') === 'hesitant' ? 'selected' : '' }}>Ragu / Perlu Follow-up</option>
                <option value="negative" {{ request('prospect_sentiment') === 'negative' ? 'selected' : '' }}>Negatif / Menolak</option>
            </select>
        </div>

        {{-- Tombol Aksi Filter --}}
        <div class="flex items-end gap-2">
            <button
                type="submit"
                class="w-full py-2 px-4 rounded-xl bg-[#1D2F8C] hover:bg-[#17266F] text-white text-xs sm:text-sm font-semibold transition-colors"
            >
                Terapkan
            </button>
            <a
                href="{{ route('staf_cs_sales.komunikasi.index') }}"
                class="py-2 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-[#64748B] text-xs sm:text-sm font-semibold transition-colors text-center"
                title="Reset Filter"
            >
                Reset
            </a>
        </div>
    </form>
</div>
