{{-- Modal Tambah dan Ubah Proposal Solusi dengan Backdrop Blur --}}

{{-- Modal Tambah Proposal Solusi --}}
<x-modal
    id="modal-tambah-proposal"
    title="{{ __('modules.sales.create_new_proposal') }}"
    description="Rujuk hasil riset kebutuhan yang telah disetujui untuk menyusun penawaran solusi produk."
    size="5xl"
    :autoOpen="request('action') === 'create' || ($errors->any() && old('_action') === 'create_proposal')"
>
    @include('staf_cs_sales.proposal.partials.form', [
        'proposal' => null,
        'actionUrl' => route('staf_cs_sales.proposal.store'),
        'selectedLead' => $selectedLead ?? null,
        'selectedResearch' => $selectedResearch ?? null,
        'approvedResearches' => $approvedResearches ?? collect(),
        'availableProducts' => $availableProducts ?? collect(),
        'availableSales' => $availableSales ?? collect(),
        'proposalTemplates' => $proposalTemplates ?? collect(),
    ])
</x-modal>

{{-- Modal Ubah Proposal untuk Setiap Baris Tabel --}}
@if (isset($proposals))
    @foreach ($proposals as $propItem)
        <x-modal
            id="modal-ubah-proposal-{{ $propItem->id }}"
            title="{{ __('dashboard.edit') }} — {{ $propItem->proposal_number }}"
            description="Perbarui rincian item, penawaran harga, atau ringkasan solusi untuk dokumen {{ $propItem->proposal_number }}."
            size="5xl"
            :autoOpen="(request('action') === 'edit' && (string)request('edit_id') === (string)$propItem->id) || ($errors->any() && old('_action') === 'edit_proposal' && (string)old('_edit_id') === (string)$propItem->id)"
        >
            @include('staf_cs_sales.proposal.partials.form', [
                'proposal' => $propItem,
                'actionUrl' => route('staf_cs_sales.proposal.update', $propItem),
                'selectedLead' => $propItem->lead,
                'selectedResearch' => $propItem->research,
                'approvedResearches' => collect(),
                'availableProducts' => isset($availableProducts) ? $availableProducts->where('merek_id', $propItem->brand_id) : collect(),
                'availableSales' => $availableSales ?? collect(),
                'proposalTemplates' => isset($proposalTemplates) ? $proposalTemplates->where('merek_id', $propItem->brand_id) : collect(),
            ])
        </x-modal>
    @endforeach
@endif

{{-- Modal Ubah untuk Item di Luar Halaman Pagination Aktif --}}
@if (isset($targetEditProposal) && isset($proposals) && !$proposals->contains('id', $targetEditProposal->id))
    <x-modal
        id="modal-ubah-proposal-{{ $targetEditProposal->id }}"
        title="{{ __('dashboard.edit') }} — {{ $targetEditProposal->proposal_number }}"
        description="Perbarui rincian item, penawaran harga, atau ringkasan solusi untuk dokumen {{ $targetEditProposal->proposal_number }}."
        size="5xl"
        :autoOpen="true"
    >
        @include('staf_cs_sales.proposal.partials.form', [
            'proposal' => $targetEditProposal,
            'actionUrl' => route('staf_cs_sales.proposal.update', $targetEditProposal),
            'selectedLead' => $targetEditProposal->lead,
            'selectedResearch' => $targetEditProposal->research,
            'approvedResearches' => collect(),
            'availableProducts' => isset($availableProducts) ? $availableProducts->where('merek_id', $targetEditProposal->brand_id) : collect(),
            'availableSales' => $availableSales ?? collect(),
            'proposalTemplates' => isset($proposalTemplates) ? $proposalTemplates->where('merek_id', $targetEditProposal->brand_id) : collect(),
        ])
    </x-modal>
@endif
