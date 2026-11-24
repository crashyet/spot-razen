{{-- Modal Tambah Template Riset Prospek dengan Backdrop Blur --}}
<x-modal
    id="modal-tambah-template-riset"
    title="{{ __('modules.research_config.add_template') }}"
    description="Definisikan kerangka pertanyaan riset prospek global atau khusus brand."
    size="4xl"
    :autoOpen="request('action') === 'create' || ($errors->any() && old('_action') === 'create_template_riset')"
>
    <form method="POST" action="{{ route('super_admin.template-riset.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="_action" value="create_template_riset">

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
                <label for="modal_scope_type" class="block text-xs font-semibold text-[#0F172A] mb-1">Cakupan Template <span class="text-rose-500">*</span></label>
                <select
                    id="modal_scope_type"
                    name="scope_type"
                    required
                    class="w-full px-3 py-2 text-xs sm:text-sm bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl text-[#0F172A]"
                >
                    <option value="global" {{ old('scope_type') === 'global' ? 'selected' : '' }}>Global (Semua Brand)</option>
                    <option value="brand" {{ old('scope_type') === 'brand' ? 'selected' : '' }}>Khusus Brand Tertentu</option>
                </select>
            </div>

            <div>
                <label for="modal_brand_id" class="block text-xs font-semibold text-[#0F172A] mb-1">Brand Pemilik</label>
                <select
                    id="modal_brand_id"
                    name="brand_id"
                    class="w-full px-3 py-2 text-xs sm:text-sm bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl text-[#0F172A]"
                >
                    <option value="">-- Hanya jika cakupan Brand --</option>
                    @foreach ($brands as $b)
                        <option value="{{ $b->id }}" {{ old('brand_id') == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="modal_code" class="block text-xs font-semibold text-[#0F172A] mb-1">Kode Template <span class="text-rose-500">*</span></label>
                <input
                    type="text"
                    id="modal_code"
                    name="code"
                    value="{{ old('code') }}"
                    required
                    placeholder="Contoh: TPL-RETAIL-01"
                    class="w-full px-3 py-2 text-xs sm:text-sm bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl text-[#0F172A] uppercase font-mono"
                >
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label for="modal_title" class="block text-xs font-semibold text-[#0F172A] mb-1">Judul Template <span class="text-rose-500">*</span></label>
                <input
                    type="text"
                    id="modal_title"
                    name="title"
                    value="{{ old('title') }}"
                    required
                    placeholder="Contoh: Template Riset Sektor Ritel & Distribusi"
                    class="w-full px-3 py-2 text-xs sm:text-sm bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl text-[#0F172A]"
                >
            </div>

            <div>
                <label for="modal_target_industry" class="block text-xs font-semibold text-[#0F172A] mb-1">Target Industri / Sektor</label>
                <input
                    type="text"
                    id="modal_target_industry"
                    name="target_industry"
                    value="{{ old('target_industry') }}"
                    placeholder="Contoh: Manufaktur, Distribusi, Ritel"
                    class="w-full px-3 py-2 text-xs sm:text-sm bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl text-[#0F172A]"
                >
            </div>
        </div>

        <div>
            <label for="modal_description" class="block text-xs font-semibold text-[#0F172A] mb-1">Deskripsi Template</label>
            <textarea
                id="modal_description"
                name="description"
                rows="2"
                placeholder="Tujuan dan panduan penggunaan template..."
                class="w-full px-3 py-2 text-xs sm:text-sm bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl text-[#0F172A]"
            >{{ old('description') }}</textarea>
        </div>

        {{-- Seksi Pertanyaan Awal --}}
        <div class="border-t border-[#E2E8F0] pt-3">
            <h4 class="text-xs font-bold text-[#0F172A] mb-2 uppercase tracking-wider text-[#1D2F8C]">Daftar Pertanyaan Kuesioner</h4>

            <div class="space-y-3">
                @for ($i = 0; $i < 3; $i++)
                    <div class="p-3 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] space-y-2">
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                            <div>
                                <label class="block text-[11px] font-semibold text-[#0F172A] mb-0.5">Seksi Pertanyaan</label>
                                <input
                                    type="text"
                                    name="questions[{{ $i }}][section_name]"
                                    value="{{ old("questions.{$i}.section_name", $i === 0 ? 'Profil Usaha' : ($i === 1 ? 'Kendala Operasional' : 'Kesiapan Anggaran')) }}"
                                    class="w-full px-2.5 py-1.5 text-xs bg-white border border-[#E2E8F0] rounded-lg"
                                >
                            </div>

                            <div>
                                <label class="block text-[11px] font-semibold text-[#0F172A] mb-0.5">Tipe Input</label>
                                <select
                                    name="questions[{{ $i }}][field_type]"
                                    class="w-full px-2.5 py-1.5 text-xs bg-white border border-[#E2E8F0] rounded-lg"
                                >
                                    <option value="text">Teks Singkat</option>
                                    <option value="textarea" {{ $i === 1 ? 'selected' : '' }}>Teks Panjang (Textarea)</option>
                                    <option value="select">Pilihan Tunggal (Select)</option>
                                    <option value="number">Angka (Number)</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-[11px] font-semibold text-[#0F172A] mb-0.5">Faktor Bobot Penilaian</label>
                                <select
                                    name="questions[{{ $i }}][scoring_factor_key]"
                                    class="w-full px-2.5 py-1.5 text-xs bg-white border border-[#E2E8F0] rounded-lg"
                                >
                                    <option value="">-- Tanpa Faktor Khusus --</option>
                                    <option value="business_scale" {{ $i === 0 ? 'selected' : '' }}>Skala Bisnis (business_scale)</option>
                                    <option value="need_alignment" {{ $i === 1 ? 'selected' : '' }}>Kesesuaian Solusi (need_alignment)</option>
                                    <option value="budget_fit" {{ $i === 2 ? 'selected' : '' }}>Daya Beli / Anggaran (budget_fit)</option>
                                    <option value="urgency">Urgensi (urgency)</option>
                                    <option value="decision_authority">Otoritas Keputusan (decision_authority)</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-semibold text-[#0F172A] mb-0.5">Teks Pertanyaan {{ $i + 1 }}</label>
                            <textarea
                                name="questions[{{ $i }}][question_text]"
                                rows="1"
                                placeholder="Tuliskan teks pertanyaan kuesioner..."
                                class="w-full px-2.5 py-1.5 text-xs bg-white border border-[#E2E8F0] rounded-lg"
                            >{{ old("questions.{$i}.question_text") }}</textarea>
                        </div>
                    </div>
                @endfor
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#E2E8F0]">
            <button
                type="button"
                data-modal-close="modal-tambah-template-riset"
                class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold text-[#1D2F8C] bg-[#EAF0FF] hover:bg-[#D6E4FF] transition-colors cursor-pointer"
            >
                {{ __('dashboard.cancel') }}
            </button>
            <button
                type="submit"
                class="px-5 py-2 bg-[#1D2F8C] hover:bg-[#17266F] text-white text-xs sm:text-sm font-semibold rounded-xl shadow-xs transition-colors cursor-pointer"
            >
                {{ __('dashboard.save') }}
            </button>
        </div>
    </form>
</x-modal>
