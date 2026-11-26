{{-- Modal Ubah Master Produk Pop-up di Tengah Layar --}}
<x-modal
    id="modal-ubah-master-produk-{{ $produk->slug }}"
    :title="__('dashboard.edit_master_product') . ' — ' . $produk->name"
    :description="__('dashboard.owning_brand') . ': ' . ($produk->brand->name ?? '—')"
    size="4xl"
    :autoOpen="request('action') === 'edit' || ($errors->any() && old('_action') === 'edit_master_produk')"
>
    <form action="{{ route('manajer_pemasaran.produk.update', $produk) }}" method="POST">
        @method('PUT')
        <input type="hidden" name="_action" value="edit_master_produk">
        @include('manajer_pemasaran.produk.partials.form', [
            'produk' => $produk,
            'brands' => $brands,
            'productTypes' => $productTypes,
            'owners' => $owners
        ])
    </form>
</x-modal>
