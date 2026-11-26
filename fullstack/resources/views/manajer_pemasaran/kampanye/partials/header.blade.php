@php
    $isRunningView = request('status') === 'active' || request('status') === 'running';
@endphp

{{-- Header judul halaman dan tombol tambah kampanye pemasaran --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-1">
    <div>
        <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[#0F172A]">
            {{ $isRunningView ? __('marketing_campaigns.running_campaigns_title') : __('marketing_campaigns.campaign_list_title') }}
        </h2>
        <p class="mt-1 text-xs sm:text-sm text-[#64748B]">
            {{ $isRunningView ? __('marketing_campaigns.running_campaigns_desc') : __('marketing_campaigns.campaign_list_desc') }}
        </p>
    </div>
    <button
        type="button"
        data-modal-open="modal-tambah-kampanye"
        class="inline-flex items-center justify-center gap-2 px-4 py-2 text-xs sm:text-sm font-semibold rounded-xl bg-[#1D2F8C] text-white hover:bg-[#17266F] shadow-xs transition-colors cursor-pointer shrink-0"
    >
        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
        </svg>
        <span>{{ __('marketing_campaigns.add_campaign') }}</span>
    </button>
</div>
