{{-- Formulir Pencarian Tempat/Bisnis Google Places --}}
<div class="bg-white rounded-xl border border-[#E2E8F0] p-5 sm:p-6 shadow-xs">
    <div class="mb-4">
        <h3 class="text-sm sm:text-base font-bold text-[#0F172A] flex items-center gap-2">
            <svg class="h-4 w-4 sm:h-5 sm:w-5 text-[#1D2F8C]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            {{ __('leads.search_form_title') }}
        </h3>
        <p class="text-xs text-[#64748B] mt-0.5">
            {{ __('leads.search_subtitle') }}
        </p>
    </div>

    <form action="{{ route('staf_riset_data.lead.pencarian.search') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-12 gap-3.5">
        @csrf
        <div class="md:col-span-4">
            <label class="block text-xs font-semibold text-[#0F172A] mb-1">
                {{ __('leads.keyword') }} <span class="text-rose-500">*</span>
            </label>
            <input
                type="text"
                name="query"
                value="{{ old('query', 'Kontraktor') }}"
                placeholder="{{ __('leads.keyword_placeholder') }}"
                required
                class="w-full h-10 px-3 rounded-lg border border-[#CBD5E1] bg-white text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none transition-colors"
            />
        </div>

        <div class="md:col-span-3">
            <label class="block text-xs font-semibold text-[#0F172A] mb-1">
                {{ __('leads.target_location') }}
            </label>
            <input
                type="text"
                name="location"
                value="{{ old('location', 'Jakarta') }}"
                placeholder="{{ __('leads.target_location_placeholder') }}"
                class="w-full h-10 px-3 rounded-lg border border-[#CBD5E1] bg-white text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none transition-colors"
            />
        </div>

        <div class="md:col-span-2">
            <label class="block text-xs font-semibold text-[#0F172A] mb-1">
                {{ __('leads.provider') }}
            </label>
            <select
                name="provider"
                class="w-full h-10 px-3 rounded-lg border border-[#CBD5E1] bg-white text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none transition-colors cursor-pointer"
            >
                @foreach ($providers as $prov)
                    <option value="{{ $prov['identifier'] }}" {{ ($prov['identifier'] ?? '') === 'serper' ? 'selected' : '' }}>{{ $prov['display_name'] }}</option>
                @endforeach
            </select>
        </div>

        <div class="md:col-span-1">
            <label class="block text-xs font-semibold text-[#0F172A] mb-1">
                {{ __('leads.result_count') }}
            </label>
            <select
                name="limit"
                class="w-full h-10 px-2 rounded-lg border border-[#CBD5E1] bg-white text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none transition-colors cursor-pointer"
            >
                <option value="10">10</option>
                <option value="20" selected>20</option>
                <option value="50">50</option>
            </select>
        </div>

        <div class="md:col-span-2 flex items-end">
            <button
                type="submit"
                class="w-full h-10 inline-flex items-center justify-center gap-2 rounded-lg bg-[#1D2F8C] px-4 text-xs sm:text-sm font-semibold text-white shadow-xs hover:bg-[#17266F] transition cursor-pointer"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <span>{{ __('leads.btn_search') }}</span>
            </button>
        </div>
    </form>
</div>
