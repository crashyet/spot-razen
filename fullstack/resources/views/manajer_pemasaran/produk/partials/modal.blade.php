{{-- Modal terpadu tambah dan ubah master produk dengan backdrop blur --}}

{{-- Modal tambah master produk baru --}}
<x-modal
    id="modal-tambah-master-produk"
    title="Tambah Master Produk Baru"
    description="Definisikan nama produk, alokasi brand, dan kategori layanannya."
    size="3xl"
    :autoOpen="request('action') === 'create' || ($errors->any() && old('_action') === 'create_product')"
>
    <form method="POST" action="{{ route('manajer_pemasaran.produk.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="_action" value="create_product">
        @include('manajer_pemasaran.produk.partials.form', ['product' => null, 'brands' => $brands ?? collect(), 'types' => $types ?? collect()])
    </form>
</x-modal>

{{-- Modal ubah master produk untuk setiap baris tabel --}}
@if (isset($products))
    @foreach($products as $prodItem)
        <x-modal
            id="modal-ubah-master-produk-{{ $prodItem->slug }}"
            title="Ubah Produk — {{ $prodItem->name }}"
            description="Perbarui informasi identitas produk, kategori tipe, dan target pasarnya."
            size="3xl"
            :autoOpen="(request('action') === 'edit' && request('edit_slug') === $prodItem->slug) || ($errors->any() && old('_action') === 'edit_product' && old('_edit_slug') === $prodItem->slug)"
        >
            <form method="POST" action="{{ route('manajer_pemasaran.produk.update', $prodItem->slug) }}" class="space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="_action" value="edit_product">
                <input type="hidden" name="_edit_slug" value="{{ $prodItem->slug }}">
                @include('manajer_pemasaran.produk.partials.form', ['product' => $prodItem, 'brands' => $brands ?? collect(), 'types' => $types ?? collect()])
            </form>
        </x-modal>
    @endforeach
@endif
