{{-- Modal terpadu tambah dan ubah kampanye dengan backdrop blur --}}

{{-- Modal tambah kampanye pemasaran baru --}}
<x-modal
    id="modal-tambah-kampanye"
    :title="__('marketing_campaigns.create_campaign_title')"
    :description="__('marketing_campaigns.create_campaign_desc')"
    size="3xl"
    :autoOpen="request('action') === 'create' || ($errors->any() && old('_action') === 'create_campaign')"
>
    <form method="POST" action="{{ route('manajer_pemasaran.kampanye.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="_action" value="create_campaign">
        @include('manajer_pemasaran.kampanye.partials.form', ['campaign' => null, 'brands' => $brands ?? collect(), 'products' => $products ?? collect(), 'pics' => $pics ?? collect()])
    </form>
</x-modal>

{{-- Modal ubah kampanye untuk setiap baris tabel --}}
@if (isset($campaigns))
    @foreach($campaigns as $campItem)
        <x-modal
            id="modal-ubah-kampanye-{{ $campItem->slug }}"
            :title="__('marketing_campaigns.edit_campaign') . ' — ' . $campItem->name"
            :description="($campItem->brand->name ?? '') . ' • ' . ($campItem->product->name ?? __('marketing_campaigns.all_products'))"
            size="3xl"
            :autoOpen="(request('action') === 'edit' && request('edit_slug') === $campItem->slug) || ($errors->any() && old('_action') === 'edit_campaign' && old('_edit_slug') === $campItem->slug)"
        >
            <form method="POST" action="{{ route('manajer_pemasaran.kampanye.update', $campItem->slug) }}" class="space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="_action" value="edit_campaign">
                <input type="hidden" name="_edit_slug" value="{{ $campItem->slug }}">
                @include('manajer_pemasaran.kampanye.partials.form', ['campaign' => $campItem, 'brands' => $brands ?? collect(), 'products' => $products ?? collect(), 'pics' => $pics ?? collect()])
            </form>
        </x-modal>
    @endforeach
@endif
