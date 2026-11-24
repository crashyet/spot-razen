{{-- Modal tambah dan ubah brand binaan dengan backdrop blur --}}

{{-- Modal Tambah Brand --}}
<x-modal
    id="modal-tambah-brand"
    :title="__('forms.brand_registration_title')"
    :description="__('forms.brand_registration_desc')"
    size="3xl"
    :autoOpen="request('action') === 'create' || ($errors->any() && old('_action') === 'create_brand')"
>
    <form method="POST" action="{{ route('super_admin.brand.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <input type="hidden" name="_action" value="create_brand">
        @include('super_admin.brand.partials.form', ['brand' => null, 'users' => $users])
    </form>
</x-modal>

{{-- Modal Ubah Brand untuk Setiap Baris Tabel --}}
@foreach ($brands as $brandItem)
    <x-modal
        id="modal-ubah-brand-{{ $brandItem->slug }}"
        :title="__('forms.brand_edit_title', ['name' => $brandItem->name])"
        :description="__('forms.brand_edit_desc')"
        size="3xl"
        :autoOpen="(request('action') === 'edit' && request('edit_slug') === $brandItem->slug) || ($errors->any() && old('_action') === 'edit_brand' && old('_edit_slug') === $brandItem->slug)"
    >
        <form method="POST" action="{{ route('super_admin.brand.update', $brandItem->slug) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" name="_action" value="edit_brand">
            <input type="hidden" name="_edit_slug" value="{{ $brandItem->slug }}">
            @include('super_admin.brand.partials.form', ['brand' => $brandItem, 'users' => $users])
        </form>
    </x-modal>
@endforeach
