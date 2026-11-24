{{-- Modal tambah dan ubah profil badan usaha/perusahaan dengan backdrop blur --}}

{{-- Modal Tambah Perusahaan --}}
<x-modal
    id="modal-tambah-perusahaan"
    title="Pendaftaran Badan Usaha / Perusahaan Baru"
    description="Profil perusahaan menjadi payung organisasi untuk banyak kontak person."
    size="3xl"
    :autoOpen="request('action') === 'create' || ($errors->any() && old('_action') === 'create_business')"
>
    <form method="POST" action="{{ route('staf_riset_data.perusahaan.store') }}">
        @csrf
        <input type="hidden" name="_action" value="create_business">
        @include('staf_riset_data.perusahaan.partials.form', ['business' => null, 'brands' => $brands])
    </form>
</x-modal>

{{-- Modal Ubah Perusahaan untuk Setiap Baris Tabel --}}
@foreach ($businesses as $bizItem)
    <x-modal
        id="modal-ubah-perusahaan-{{ $bizItem->slug }}"
        title="Ubah Perusahaan — {{ $bizItem->name }}"
        description="Perbarui informasi badan usaha, skala, kontak, dan alamat perusahaan."
        size="3xl"
        :autoOpen="(request('action') === 'edit' && (request('edit_slug') === $bizItem->slug || request('edit_id') == $bizItem->id)) || ($errors->any() && old('_action') === 'edit_business' && (string)old('_edit_biz_id') === (string)$bizItem->id)"
    >
        <form method="POST" action="{{ route('staf_riset_data.perusahaan.update', $bizItem) }}">
            @csrf
            @method('PUT')
            <input type="hidden" name="_action" value="edit_business">
            <input type="hidden" name="_edit_biz_id" value="{{ $bizItem->id }}">
            @include('staf_riset_data.perusahaan.partials.form', ['business' => $bizItem, 'brands' => $brands])
        </form>
    </x-modal>
@endforeach
