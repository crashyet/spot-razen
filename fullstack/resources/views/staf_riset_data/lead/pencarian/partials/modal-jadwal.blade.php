{{-- Modal Tambah Jadwal Pencarian Otomatis --}}
<x-modal
    id="modal-tambah-jadwal"
    title="{{ __('leads.add_schedule_modal_title') }}"
    description="{{ __('leads.add_schedule_modal_desc') }}"
    size="lg"
>
    <form action="{{ route('staf_riset_data.lead.pencarian.jadwal.store') }}" method="POST" class="space-y-4">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-[#0F172A] mb-1">
                    {{ __('leads.keyword') }} <span class="text-rose-500">*</span>
                </label>
                <input
                    type="text"
                    name="kata_kunci"
                    placeholder="{{ __('leads.keyword_placeholder') }}"
                    required
                    class="w-full h-10 px-3 rounded-lg border border-[#CBD5E1] bg-white text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none"
                />
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#0F172A] mb-1">
                    {{ __('leads.target_location') }} <span class="text-rose-500">*</span>
                </label>
                <input
                    type="text"
                    name="lokasi"
                    placeholder="{{ __('leads.target_location_placeholder') }}"
                    required
                    class="w-full h-10 px-3 rounded-lg border border-[#CBD5E1] bg-white text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none"
                />
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#0F172A] mb-1">
                    {{ __('leads.provider') }}
                </label>
                <select
                    name="penyedia"
                    class="w-full h-10 px-3 rounded-lg border border-[#CBD5E1] bg-white text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none cursor-pointer"
                >
                    @foreach ($providers as $prov)
                        <option value="{{ $prov['identifier'] ?? ($prov['id'] ?? '') }}" {{ ($prov['identifier'] ?? '') === 'serper' ? 'selected' : '' }}>{{ $prov['display_name'] }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#0F172A] mb-1">
                    {{ __('leads.schedule_frequency') }}
                </label>
                <select
                    name="frekuensi"
                    class="w-full h-10 px-3 rounded-lg border border-[#CBD5E1] bg-white text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none cursor-pointer"
                >
                    <option value="daily">{{ __('leads.frequency_daily') }}</option>
                    <option value="weekly">{{ __('leads.frequency_weekly') }}</option>
                    <option value="monthly">{{ __('leads.frequency_monthly') }}</option>
                </select>
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-[#0F172A] mb-1">
                    {{ __('leads.monthly_quota') }}
                </label>
                <input
                    type="number"
                    name="kuota_maksimal"
                    value="20"
                    min="5"
                    max="100"
                    class="w-full h-10 px-3 rounded-lg border border-[#CBD5E1] bg-white text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none"
                />
            </div>
        </div>

        <div class="flex items-center justify-end gap-2.5 pt-4 border-t border-[#E2E8F0]">
            <button
                type="button"
                data-modal-close="modal-tambah-jadwal"
                class="px-4 py-2 rounded-lg bg-[#EAF0FF] text-xs font-semibold text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors cursor-pointer"
            >
                {{ __('leads.back') }}
            </button>
            <button
                type="submit"
                class="px-4 py-2 rounded-lg bg-[#1D2F8C] text-white text-xs font-semibold hover:bg-[#17266F] transition-colors shadow-xs cursor-pointer"
            >
                {{ __('leads.btn_save_schedule') }}
            </button>
        </div>
    </form>
</x-modal>
