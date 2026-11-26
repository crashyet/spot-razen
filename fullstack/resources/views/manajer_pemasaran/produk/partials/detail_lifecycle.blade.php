{{-- Kontrol Siklus Hidup Produk dengan Konfirmasi Tindakan --}}
<div class="bg-white rounded-xl border border-[#E2E8F0] p-4 shadow-xs">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h3 class="text-xs font-bold uppercase tracking-wider text-[#64748B]">{{ __('dashboard.lifecycle_status_control') }}</h3>
            <p class="text-xs text-[#0F172A] mt-0.5">
                {{ __('dashboard.current_status') }}:
                <strong>
                    @if($produk->status === 'active')
                        <span class="text-emerald-700">{{ __('dashboard.status_active') }}</span>
                    @elseif($produk->status === 'draft')
                        <span class="text-slate-600">{{ __('dashboard.status_draft') }}</span>
                    @elseif($produk->status === 'paused')
                        <span class="text-amber-700">{{ __('dashboard.status_paused') }}</span>
                    @else
                        <span class="text-red-700">{{ __('dashboard.status_archived') }}</span>
                    @endif
                </strong>
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @if($produk->status !== 'active')
                <form action="{{ route('manajer_pemasaran.produk.toggle-status', $produk) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="target_status" value="active">
                    <button
                        type="submit"
                        @if(!empty($missingFields)) disabled title="{{ __('dashboard.missing_required_attributes') }}" @endif
                        class="px-3.5 py-2 text-xs font-semibold rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors cursor-pointer"
                    >
                        {{ __('dashboard.activate_product') }}
                    </button>
                </form>
            @endif

            @if($produk->status === 'active')
                <form action="{{ route('manajer_pemasaran.produk.toggle-status', $produk) }}" method="POST" data-confirm="{{ __('dashboard.confirm_pause_product') }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="target_status" value="paused">
                    <button
                        type="submit"
                        class="px-3.5 py-2 text-xs font-semibold rounded-xl bg-amber-600 text-white hover:bg-amber-700 transition-colors cursor-pointer"
                    >
                        {{ __('dashboard.pause_offering') }}
                    </button>
                </form>
            @endif

            @if($produk->status !== 'draft' && $produk->status !== 'archived')
                <form action="{{ route('manajer_pemasaran.produk.toggle-status', $produk) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="target_status" value="draft">
                    <button
                        type="submit"
                        class="px-3.5 py-2 text-xs font-semibold rounded-xl border border-[#CBD5E1] text-[#64748B] hover:text-[#0F172A] transition-colors cursor-pointer"
                    >
                        {{ __('dashboard.revert_to_draft') }}
                    </button>
                </form>
            @endif

            @if($produk->status !== 'archived')
                <form action="{{ route('manajer_pemasaran.produk.toggle-status', $produk) }}" method="POST" data-confirm="{{ __('dashboard.confirm_archive_product') }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="target_status" value="archived">
                    <button
                        type="submit"
                        class="px-3.5 py-2 text-xs font-semibold rounded-xl bg-rose-50 border border-rose-200 text-rose-700 hover:bg-rose-100 transition-colors cursor-pointer"
                    >
                        {{ __('dashboard.archive_product') }}
                    </button>
                </form>
            @endif
        </div>
    </div>

    @if(!empty($missingFields))
        <div class="mt-3 p-3 rounded-lg bg-amber-50 border border-amber-200 text-xs text-amber-800">
            <span class="font-semibold block mb-0.5">{{ __('dashboard.missing_required_attributes') }}:</span>
            <span class="text-amber-900">{{ implode(', ', $missingFields) }}</span>
        </div>
    @endif
</div>
