{{-- Modal Tambah dan Ubah Aset Merek dengan Backdrop Blur --}}

{{-- Modal Tambah Aset Merek --}}
<x-modal
    id="modal-tambah-aset-merek"
    title="Tambah Aset Merek Baru"
    description="Lengkapi identitas visual, logo resmi, palet warna, atau aturan kepatuhan klaim merek."
    size="3xl"
    :autoOpen="($errors->any() && old('_action') === 'create_asset') || request('action') === 'create'"
>
    <form method="POST" action="{{ route('desainer_konten.aset_merek.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <input type="hidden" name="_action" value="create_asset">
        @include('desainer_konten.aset_merek.partials.form', ['asset' => null, 'brands' => $brands, 'productTypes' => $productTypes, 'products' => $products])
    </form>
</x-modal>

{{-- Modal Ubah Aset Merek untuk Setiap Aset pada Halaman --}}
@foreach ($assets as $assetItem)
    <x-modal
        id="modal-ubah-aset-merek-{{ $assetItem->id }}"
        title="Ubah Aset Merek — {{ $assetItem->nama_aset }}"
        description="Perbarui informasi identitas visual, file aset, atau ketentuan klaim merek."
        size="3xl"
        :autoOpen="($errors->any() && old('_action') === 'edit_asset' && old('_edit_id') == $assetItem->id) || (request('action') === 'edit' && request('edit_id') == $assetItem->id)"
    >
        <form method="POST" action="{{ route('desainer_konten.aset_merek.update', $assetItem) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" name="_action" value="edit_asset">
            <input type="hidden" name="_edit_id" value="{{ $assetItem->id }}">
            @include('desainer_konten.aset_merek.partials.form', ['asset' => $assetItem, 'brands' => $brands, 'productTypes' => $productTypes, 'products' => $products])
        </form>
    </x-modal>
@endforeach

{{-- Modal Ubah untuk Item di Luar Halaman Pagination Aktif (U15) --}}
@if (isset($targetEditAsset) && !$assets->contains('id', $targetEditAsset->id))
    <x-modal
        id="modal-ubah-aset-merek-{{ $targetEditAsset->id }}"
        title="Ubah Aset Merek — {{ $targetEditAsset->nama_aset }}"
        description="Perbarui informasi identitas visual, file aset, atau ketentuan klaim merek."
        size="3xl"
        :autoOpen="true"
    >
        <form method="POST" action="{{ route('desainer_konten.aset_merek.update', $targetEditAsset) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" name="_action" value="edit_asset">
            <input type="hidden" name="_edit_id" value="{{ $targetEditAsset->id }}">
            @include('desainer_konten.aset_merek.partials.form', ['asset' => $targetEditAsset, 'brands' => $brands, 'productTypes' => $productTypes, 'products' => $products])
        </form>
    </x-modal>
@endif
