{{-- Modal Tambah Materi Pengetahuan Produk --}}
<x-modal
    id="modal-tambah-materi-pengetahuan"
    :title="__('marketing_products.add_material_title')"
    :description="__('marketing_products.add_material_desc')"
    size="3xl"
    :autoOpen="$errors->any() && old('_action') === 'tambah_pengetahuan'"
>
    <form action="{{ route('manajer_pemasaran.produk.pengetahuan.store', $produk) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <input type="hidden" name="_action" value="tambah_pengetahuan">

        {{-- Error Summary jika ada --}}
        @if($errors->any() && old('_action') === 'tambah_pengetahuan')
            <div class="p-3 rounded-xl bg-red-50 border border-red-200 text-xs text-red-800 space-y-1">
                <span class="font-semibold block">Terdapat kesalahan pengisian:</span>
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="sm:col-span-2">
                <label for="modal_judul" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    {{ __('marketing_products.doc_title') }} <span class="text-red-500">*</span>
                </label>
                <input
                    type="text"
                    name="judul"
                    id="modal_judul"
                    value="{{ old('judul') }}"
                    required
                    placeholder="{{ __('marketing_products.doc_title_placeholder') }}"
                    class="w-full h-10 px-3 text-xs sm:text-sm bg-white rounded-xl border border-[#CBD5E1] text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none transition"
                >
            </div>

            <div>
                <label for="modal_tipe_dokumen" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    {{ __('marketing_products.doc_type') }} <span class="text-red-500">*</span>
                </label>
                <select
                    name="tipe_dokumen"
                    id="modal_tipe_dokumen"
                    required
                    class="w-full h-10 px-3 text-xs sm:text-sm bg-white rounded-xl border border-[#CBD5E1] text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none transition"
                >
                    <option value="BROCHURE" {{ old('tipe_dokumen') === 'BROCHURE' ? 'selected' : '' }}>{{ __('marketing_products.type_brochure') }}</option>
                    <option value="FAQ" {{ old('tipe_dokumen') === 'FAQ' ? 'selected' : '' }}>{{ __('marketing_products.type_faq') }}</option>
                    <option value="PRICE_LIST" {{ old('tipe_dokumen') === 'PRICE_LIST' ? 'selected' : '' }}>{{ __('marketing_products.type_price_list') }}</option>
                    <option value="TERMS" {{ old('tipe_dokumen') === 'TERMS' ? 'selected' : '' }}>{{ __('marketing_products.type_terms') }}</option>
                    <option value="MANUAL" {{ old('tipe_dokumen') === 'MANUAL' ? 'selected' : '' }}>{{ __('marketing_products.type_manual') }}</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="modal_berkas" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    {{ __('marketing_products.upload_file') }}
                </label>
                <input
                    type="file"
                    name="berkas"
                    id="modal_berkas"
                    accept=".pdf,.docx,.txt,.md"
                    class="w-full px-3 py-1.5 text-xs rounded-xl border border-[#CBD5E1] file:mr-3 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#EAF0FF] file:text-[#1D2F8C] hover:file:bg-[#dbe6fd] cursor-pointer"
                >
                <p class="text-[11px] text-[#64748B] mt-1">{{ __('marketing_products.upload_file_note') }}</p>
            </div>

            <div>
                <label for="modal_berlaku_hingga" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    {{ __('marketing_products.valid_until') }}
                </label>
                <input
                    type="date"
                    name="berlaku_hingga"
                    id="modal_berlaku_hingga"
                    value="{{ old('berlaku_hingga') }}"
                    class="w-full h-10 px-3 text-xs sm:text-sm bg-white rounded-xl border border-[#CBD5E1] text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none transition"
                >
                <p class="text-[11px] text-[#64748B] mt-1">{{ __('marketing_products.valid_until_note') }}</p>
            </div>
        </div>

        <div>
            <label for="modal_teks_langsung" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                {{ __('marketing_products.direct_text') }}
            </label>
            <textarea
                name="teks_langsung"
                id="modal_teks_langsung"
                rows="4"
                placeholder="{{ __('marketing_products.direct_text_placeholder') }}"
                class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-[#CBD5E1] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none transition"
            >{{ old('teks_langsung') }}</textarea>
        </div>

        <div class="flex items-center justify-end gap-2 pt-3 border-t border-[#E2E8F0]">
            <button
                type="button"
                data-modal-close="modal-tambah-materi-pengetahuan"
                class="px-4 py-2 text-xs font-semibold rounded-xl border border-[#CBD5E1] text-[#64748B] hover:text-[#0F172A] hover:bg-slate-50 transition-colors cursor-pointer"
            >
                {{ __('marketing_products.cancel') }}
            </button>
            <button
                type="submit"
                class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold rounded-xl bg-[#1D2F8C] text-white hover:bg-[#17266F] shadow-xs transition-colors cursor-pointer"
            >
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                </svg>
                <span>{{ __('marketing_products.save_material') }}</span>
            </button>
        </div>
    </form>
</x-modal>
