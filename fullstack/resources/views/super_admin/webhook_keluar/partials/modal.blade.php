<x-modal id="modal-tambah-webhook" :title="__('forms.webhook_registration_title')" :description="__('forms.webhook_registration_desc')" size="2xl">
    <form action="{{ route('super_admin.webhook_keluar.store') }}" method="POST" class="space-y-5">
        @csrf

        <div>
            <label for="nama" class="block text-sm font-semibold text-slate-700 mb-1.5">{{ __('forms.integration_name') }} <span class="text-rose-500">*</span></label>
            <input type="text" name="nama" id="nama" required value="{{ old('nama') }}"
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]/20 focus:border-[#1D2F8C]"
                placeholder="{{ __('forms.integration_name_placeholder') }}">
            @error('nama')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="url_tujuan" class="block text-sm font-semibold text-slate-700 mb-1.5">{{ __('forms.destination_url') }} <span class="text-rose-500">*</span></label>
            <input type="url" name="url_tujuan" id="url_tujuan" required value="{{ old('url_tujuan') }}"
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm font-mono text-xs focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]/20 focus:border-[#1D2F8C]"
                placeholder="{{ __('forms.destination_url_placeholder') }}">
            @error('url_tujuan')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="pemicu_event" class="block text-sm font-semibold text-slate-700 mb-1.5">{{ __('forms.event_trigger') }} <span class="text-rose-500">*</span></label>
                <div class="relative">
                    <select name="pemicu_event" id="pemicu_event" required
                        class="w-full appearance-none pl-3.5 pr-10 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]/20 focus:border-[#1D2F8C] bg-white cursor-pointer">
                        <option value="">{{ __('forms.select_trigger') }}</option>
                        @foreach ($eventOptions as $val => $label)
                            <option value="{{ $val }}" {{ old('pemicu_event') === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>
                @error('pemicu_event')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="merek_id" class="block text-sm font-semibold text-slate-700 mb-1.5">{{ __('forms.apply_to_brand') }}</label>
                <div class="relative">
                    <select name="merek_id" id="merek_id"
                        class="w-full appearance-none pl-3.5 pr-10 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]/20 focus:border-[#1D2F8C] bg-white cursor-pointer">
                        <option value="">{{ __('forms.all_brands_global') }}</option>
                        @foreach ($brands as $b)
                            <option value="{{ $b->id }}" {{ old('merek_id') == $b->id ? 'selected' : '' }}>{{ $b->nama }}</option>
                        @endforeach
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <div>
            <label for="kunci_rahasia" class="block text-sm font-semibold text-slate-700 mb-1.5">{{ __('forms.secret_key') }}</label>
            <input type="text" name="kunci_rahasia" id="kunci_rahasia" value="{{ old('kunci_rahasia') }}"
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm font-mono text-xs focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]/20 focus:border-[#1D2F8C]"
                placeholder="Kosongkan untuk pembuatan otomatis oleh sistem">
            <p class="text-xs text-slate-400 mt-1">{{ __('forms.secret_key_help') }}</p>
            @error('kunci_rahasia')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="pt-2">
            <input type="hidden" name="apakah_aktif" value="0">
            <label class="flex items-center gap-3 cursor-pointer select-none">
                <input type="checkbox" name="apakah_aktif" value="1" {{ old('apakah_aktif', '1') ? 'checked' : '' }}
                    class="w-4 h-4 rounded text-[#1D2F8C] focus:ring-[#1D2F8C] border-slate-300">
                <span class="text-sm font-medium text-slate-700">{{ __('forms.activate_webhook_directly') }}</span>
            </label>
        </div>

        {{-- Modal Actions --}}
        <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
            <button
                type="button"
                data-modal-close="modal-tambah-webhook"
                class="w-fit inline-flex items-center h-10 px-4 rounded-xl text-sm font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors cursor-pointer"
            >
                {{ __('dashboard.cancel') }}
            </button>
            <button
                type="submit"
                class="w-fit inline-flex items-center gap-2 h-10 px-4 rounded-xl text-sm font-semibold text-white bg-[#1D2F8C] hover:bg-[#15236b] transition-colors shadow-xs cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>{{ __('forms.save_webhook') }}</span>
            </button>
        </div>
    </form>
</x-modal>
