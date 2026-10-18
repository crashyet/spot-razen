{{-- Filter dan Pencarian Template Pemasaran --}}
<form method="GET" action="{{ route('desainer_konten.template_pemasaran.index') }}" class="bg-white rounded-xl border border-[#E2E8F0] p-4 shadow-xs">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
        <div>
            <label for="filter-merek" class="block text-xs font-semibold text-[#0F172A] mb-1">Merek</label>
            <select
                id="filter-merek"
                name="merek_id"
                class="w-full text-xs sm:text-sm rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-hidden"
            >
                <option value="">Semua Merek</option>
                @foreach($brands as $b)
                    <option value="{{ $b->id }}" {{ request('merek_id') == $b->id ? 'selected' : '' }}>
                        {{ $b->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="filter-kategori" class="block text-xs font-semibold text-[#0F172A] mb-1">Kategori</label>
            <select
                id="filter-kategori"
                name="kategori"
                class="w-full text-xs sm:text-sm rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-hidden"
            >
                <option value="">Semua Kategori</option>
                <option value="landing_page" {{ request('kategori') == 'landing_page' ? 'selected' : '' }}>Landing Page</option>
                <option value="seksi_proposal" {{ request('kategori') == 'seksi_proposal' ? 'selected' : '' }}>Seksi Proposal</option>
                <option value="naskah_pesan" {{ request('kategori') == 'naskah_pesan' ? 'selected' : '' }}>Naskah WhatsApp / Email</option>
                <option value="faq" {{ request('kategori') == 'faq' ? 'selected' : '' }}>Kompilasi FAQ</option>
            </select>
        </div>

        <div>
            <label for="filter-status" class="block text-xs font-semibold text-[#0F172A] mb-1">Status Publikasi</label>
            <select
                id="filter-status"
                name="status"
                class="w-full text-xs sm:text-sm rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-hidden"
            >
                <option value="">Semua Status</option>
                <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draf</option>
                <option value="submitted" {{ request('status') == 'submitted' ? 'selected' : '' }}>Diajukan</option>
                <option value="revision_requested" {{ request('status') == 'revision_requested' ? 'selected' : '' }}>Perlu Revisi</option>
                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Disetujui</option>
            </select>
        </div>

        <div>
            <label for="filter-pencarian" class="block text-xs font-semibold text-[#0F172A] mb-1">Pencarian</label>
            <div class="flex gap-2">
                <input
                    type="text"
                    id="filter-pencarian"
                    name="pencarian"
                    value="{{ request('pencarian') }}"
                    placeholder="Judul template..."
                    class="w-full text-xs sm:text-sm rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-hidden"
                >
                <button
                    type="submit"
                    class="px-4 py-2 rounded-lg text-xs font-semibold text-white bg-[#1D2F8C] hover:bg-[#17266F] transition-colors shrink-0"
                >
                    Cari
                </button>
                @if(request()->anyFilled(['merek_id', 'kategori', 'status', 'pencarian']))
                    <a
                        href="{{ route('desainer_konten.template_pemasaran.index') }}"
                        class="px-3 py-2 rounded-lg text-xs font-semibold text-[#1D2F8C] bg-[#EAF0FF] hover:bg-[#D5E2FF] transition-colors flex items-center justify-center shrink-0"
                    >
                        Reset
                    </a>
                @endif
            </div>
        </div>
    </div>
</form>
