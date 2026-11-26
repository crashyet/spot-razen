{{-- Modal tambah dan ubah varian produk dengan backdrop blur --}}

{{-- Modal Tambah Varian Produk --}}
<x-modal
    id="modal-tambah-varian"
    title="{{ __('dashboard.add_new_variant') }}"
    description="{{ __('dashboard.audit.obj_product') }}: {{ $product->name }} ({{ __('dashboard.owning_brand') }}: {{ $product->brand->name ?? '—' }})"
    size="3xl"
    :autoOpen="request('action') === 'create' || ($errors->any() && old('_action') === 'create_varian')"
>
    <form action="{{ route('manajer_pemasaran.produk.varian.store', $product) }}" method="POST">
        <input type="hidden" name="_action" value="create_varian">
        @include('manajer_pemasaran.varian_produk.partials.form', ['product' => $product, 'variant' => null])
    </form>
</x-modal>

{{-- Modal Ubah Varian Produk untuk Setiap Baris --}}
@foreach ($product->variants as $variantItem)
    <x-modal
        id="modal-ubah-varian-{{ $variantItem->id }}"
        :title="__('dashboard.edit') . ' ' . __('dashboard.audit.obj_product_variant') . ' — ' . $variantItem->name"
        :description="__('dashboard.audit.obj_product') . ': ' . $product->name . (!empty($variantItem->sku) ? ' (SKU: ' . $variantItem->sku . ')' : '')"
        size="3xl"
        :autoOpen="(request('action') === 'edit' && request('edit_id') == $variantItem->id) || ($errors->any() && old('_action') === 'edit_varian' && (string)old('_edit_variant_id') === (string)$variantItem->id)"
    >
        <form action="{{ route('manajer_pemasaran.produk.varian.update', [$product, $variantItem]) }}" method="POST">
            @method('PUT')
            <input type="hidden" name="_action" value="edit_varian">
            <input type="hidden" name="_edit_variant_id" value="{{ $variantItem->id }}">
            @include('manajer_pemasaran.varian_produk.partials.form', ['product' => $product, 'variant' => $variantItem])
        </form>
    </x-modal>
@endforeach
