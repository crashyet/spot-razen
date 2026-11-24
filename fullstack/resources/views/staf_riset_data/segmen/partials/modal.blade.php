{{-- Modal tambah dan ubah segmen prospek dengan backdrop blur --}}

{{-- Modal Tambah Segmen --}}
<x-modal
    id="modal-tambah-segmen"
    title="Definisikan Segmen Prospek Baru"
    description="Segmen dinamis memperbarui daftar prospek otomatis berdasarkan kriteria filter."
    size="3xl"
    :autoOpen="request('action') === 'create' || ($errors->any() && old('_action') === 'create_segment')"
>
    <form method="POST" action="{{ route('staf_riset_data.segmen.store') }}">
        @csrf
        <input type="hidden" name="_action" value="create_segment">
        @include('staf_riset_data.segmen.partials.form', [
            'segmen' => null,
            'brands' => $brands,
            'campaigns' => $campaigns,
            'products' => $products,
        ])
    </form>
</x-modal>

{{-- Modal Ubah Segmen untuk Setiap Baris Tabel --}}
@foreach ($segments as $segmenItem)
    <x-modal
        id="modal-ubah-segmen-{{ $segmenItem->id }}"
        title="Ubah Segmen — {{ $segmenItem->name }}"
        description="Perbarui nama, deskripsi, dan kriteria filter dinamis segmen."
        size="3xl"
        :autoOpen="(request('action') === 'edit' && request('edit_id') == $segmenItem->id) || ($errors->any() && old('_action') === 'edit_segment' && (string)old('_edit_segmen_id') === (string)$segmenItem->id)"
    >
        <form method="POST" action="{{ route('staf_riset_data.segmen.update', $segmenItem) }}">
            @csrf
            @method('PUT')
            <input type="hidden" name="_action" value="edit_segment">
            <input type="hidden" name="_edit_segmen_id" value="{{ $segmenItem->id }}">
            @include('staf_riset_data.segmen.partials.form', [
                'segmen' => $segmenItem,
                'brands' => $brands,
                'campaigns' => $campaigns->where('brand_id', $segmenItem->brand_id),
                'products' => $products->where('brand_id', $segmenItem->brand_id),
            ])
        </form>
    </x-modal>
@endforeach
