{{-- Modal Tambah dan Ubah Template Pemasaran Berukuran Besar dengan Backdrop Blur --}}

{{-- Modal Tambah Template Pemasaran --}}
<x-modal
    id="modal-tambah-template-pemasaran"
    title="Tambah Template Pemasaran Baru"
    description="Konfigurasikan informasi template, naskah promosi, dan susunan bagian konten."
    size="5xl"
    :autoOpen="request('action') === 'create' || ($errors->any() && old('_action') === 'create_template')"
>
    <form method="POST" action="{{ route('desainer_konten.template_pemasaran.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="_action" value="create_template">
        
        @include('desainer_konten.template_pemasaran.partials.form', [
            'template' => null,
            'brands' => $brands,
            'products' => $products,
            'campaigns' => $campaigns
        ])

        <div class="pt-4 border-t border-[#E2E8F0] flex items-center justify-end gap-3 sticky bottom-0 bg-white py-2">
            <button
                type="button"
                data-modal-close="modal-tambah-template-pemasaran"
                class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold text-[#1D2F8C] bg-[#EAF0FF] hover:bg-[#D5E2FF] transition-colors cursor-pointer"
            >
                Batal
            </button>
            <button
                type="submit"
                class="px-5 py-2 rounded-xl text-xs sm:text-sm font-semibold text-white bg-[#1D2F8C] hover:bg-[#17266F] transition-colors shadow-xs cursor-pointer"
            >
                Simpan Template
            </button>
        </div>
    </form>
</x-modal>

{{-- Modal Ubah Template Pemasaran untuk Setiap Template --}}
@foreach($templates as $itemTemplate)
    <x-modal
        id="modal-ubah-template-pemasaran-{{ $itemTemplate->id }}"
        title="Ubah Template Pemasaran — {{ $itemTemplate->judul }}"
        description="Perbarui informasi template, narasi penawaran, atau susunan bagian konten."
        size="5xl"
        :autoOpen="(request('action') === 'edit' && request('edit_id') == $itemTemplate->id) || ($errors->any() && old('_action') === 'edit_template' && old('_edit_id') == $itemTemplate->id)"
    >
        <form method="POST" action="{{ route('desainer_konten.template_pemasaran.update', $itemTemplate) }}" class="space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" name="_action" value="edit_template">
            <input type="hidden" name="_edit_id" value="{{ $itemTemplate->id }}">

            @include('desainer_konten.template_pemasaran.partials.form', [
                'template' => $itemTemplate,
                'brands' => $brands,
                'products' => $products,
                'campaigns' => $campaigns
            ])

            <div class="pt-4 border-t border-[#E2E8F0] flex items-center justify-end gap-3 sticky bottom-0 bg-white py-2">
                <button
                    type="button"
                    data-modal-close="modal-ubah-template-pemasaran-{{ $itemTemplate->id }}"
                    class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold text-[#1D2F8C] bg-[#EAF0FF] hover:bg-[#D5E2FF] transition-colors cursor-pointer"
                >
                    Batal
                </button>
                <button
                    type="submit"
                    class="px-5 py-2 rounded-xl text-xs sm:text-sm font-semibold text-white bg-[#1D2F8C] hover:bg-[#17266F] transition-colors shadow-xs cursor-pointer"
                >
                    Simpan Revisi Versi {{ $itemTemplate->versi + 1 }}
                </button>
            </div>
        </form>
    </x-modal>
@endforeach

{{-- Modal Ubah untuk Template di Luar Halaman Pagination Aktif (U15) --}}
@if (isset($targetEditTemplate) && !$templates->contains('id', $targetEditTemplate->id))
    <x-modal
        id="modal-ubah-template-pemasaran-{{ $targetEditTemplate->id }}"
        title="Ubah Template Pemasaran — {{ $targetEditTemplate->judul }}"
        description="Perbarui informasi template, narasi penawaran, atau susunan bagian konten."
        size="5xl"
        :autoOpen="true"
    >
        <form method="POST" action="{{ route('desainer_konten.template_pemasaran.update', $targetEditTemplate) }}" class="space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" name="_action" value="edit_template">
            <input type="hidden" name="_edit_id" value="{{ $targetEditTemplate->id }}">

            @include('desainer_konten.template_pemasaran.partials.form', [
                'template' => $targetEditTemplate,
                'brands' => $brands,
                'products' => $products,
                'campaigns' => $campaigns
            ])

            <div class="pt-4 border-t border-[#E2E8F0] flex items-center justify-end gap-3 sticky bottom-0 bg-white py-2">
                <button
                    type="button"
                    data-modal-close="modal-ubah-template-pemasaran-{{ $targetEditTemplate->id }}"
                    class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold text-[#1D2F8C] bg-[#EAF0FF] hover:bg-[#D5E2FF] transition-colors cursor-pointer"
                >
                    Batal
                </button>
                <button
                    type="submit"
                    class="px-5 py-2 rounded-xl text-xs sm:text-sm font-semibold text-white bg-[#1D2F8C] hover:bg-[#17266F] transition-colors shadow-xs cursor-pointer"
                >
                    Simpan Revisi Versi {{ $targetEditTemplate->versi + 1 }}
                </button>
            </div>
        </form>
    </x-modal>
@endif
