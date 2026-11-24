{{-- Modal terpadu tambah dan ubah tipe produk dengan backdrop blur --}}

{{-- Modal tambah tipe produk baru --}}
<x-modal
    id="modal-tambah-tipe-produk"
    :title="__('forms.product_type_registration_title')"
    :description="__('forms.product_type_registration_desc')"
    size="lg"
    :autoOpen="request('action') === 'create' || ($errors->any() && old('_action') === 'create_product_type')"
>
    <form method="POST" action="{{ route('super_admin.tipe_produk.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="_action" value="create_product_type">
        @include('super_admin.tipe_produk.partials.form', ['type' => null, 'tipe_produk' => null])
    </form>
</x-modal>

{{-- Modal ubah tipe produk untuk setiap baris tabel --}}
@if (isset($productTypes))
    @foreach ($productTypes as $typeItem)
        <x-modal
            id="modal-ubah-tipe-produk-{{ $typeItem->slug }}"
            :title="__('forms.product_type_edit_title', ['name' => $typeItem->name])"
            :description="__('forms.product_type_edit_desc')"
            size="lg"
            :autoOpen="(request('action') === 'edit' && request('edit_slug') === $typeItem->slug) || ($errors->any() && old('_action') === 'edit_product_type' && old('_edit_slug') === $typeItem->slug)"
        >
            <form method="POST" action="{{ route('super_admin.tipe_produk.update', $typeItem->slug) }}" class="space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="_action" value="edit_product_type">
                <input type="hidden" name="_edit_slug" value="{{ $typeItem->slug }}">
                @include('super_admin.tipe_produk.partials.form', ['type' => $typeItem, 'tipe_produk' => $typeItem])
            </form>
        </x-modal>
    @endforeach
@endif
