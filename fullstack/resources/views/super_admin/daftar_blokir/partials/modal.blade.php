{{-- Modal tambah entri pemblokiran global dengan backdrop blur --}}
<x-modal
    id="modal-tambah-blokir"
    :title="__('modules.blocklist.add_entry')"
    :description="__('modules.blocklist.subtitle')"
    size="lg"
    :autoOpen="$errors->any() && old('_action') === 'create_block'"
>
    <form method="POST" action="{{ route('super_admin.daftar_blokir.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="_action" value="create_block">
        @include('super_admin.daftar_blokir.partials.form')
    </form>
</x-modal>
