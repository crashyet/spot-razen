{{-- Modal tambah dan ubah pengguna internal dengan backdrop blur --}}

{{-- Modal Tambah Pengguna --}}
<x-modal
    id="modal-tambah-pengguna"
    title="Pendaftaran Pengguna Internal"
    description="Lengkapi nama, email, role operasional, dan alokasi akses brand binaan staf."
    size="2xl"
    :autoOpen="$errors->any() && old('_action') === 'create_user'"
>
    <form method="POST" action="{{ route('super_admin.pengguna.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="_action" value="create_user">
        @include('super_admin.pengguna.partials.form', ['user' => null, 'roles' => $roles, 'brands' => $brands])
    </form>
</x-modal>

{{-- Modal Ubah Pengguna untuk Setiap Baris Tabel --}}
@foreach ($users as $u)
    <x-modal
        id="modal-ubah-pengguna-{{ $u->id }}"
        title="Ubah Pengguna — {{ $u->name }}"
        description="Perbarui informasi profil, role operasional, alokasi brand, atau reset password pengguna."
        size="2xl"
        :autoOpen="$errors->any() && old('_action') === 'edit_user' && (string)old('_edit_user_id') === (string)$u->id"
    >
        <form method="POST" action="{{ route('super_admin.pengguna.update', $u) }}" class="space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" name="_action" value="edit_user">
            <input type="hidden" name="_edit_user_id" value="{{ $u->id }}">
            @include('super_admin.pengguna.partials.form', ['user' => $u, 'roles' => $roles, 'brands' => $brands])
        </form>
    </x-modal>
@endforeach
