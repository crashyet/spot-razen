<x-modal id="modal-tambah-aturan" :title="__('forms.rule_registration_title')" :description="__('forms.rule_registration_desc')" size="3xl">
    <form action="{{ route('super_admin.aturan_otomasi.store') }}" method="POST" class="space-y-6">
        @csrf

        {{-- Group 1: Informasi Dasar --}}
        <div>
            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">{{ __('forms.rule_info') }}</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="nama" class="block text-sm font-semibold text-slate-700 mb-1.5">{{ __('forms.rule_name') }} <span class="text-rose-500">*</span></label>
                    <input type="text" name="nama" id="nama" required value="{{ old('nama') }}"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]/20 focus:border-[#1D2F8C]"
                        placeholder="{{ __('forms.rule_name_placeholder') }}">
                    @error('nama')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="pemicu" class="block text-sm font-semibold text-slate-700 mb-1.5">{{ __('forms.event_trigger') }} <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <select name="pemicu" id="pemicu" required
                            class="w-full appearance-none pl-3.5 pr-10 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]/20 focus:border-[#1D2F8C] bg-white cursor-pointer">
                            <option value="">{{ __('forms.select_trigger') }}</option>
                            @foreach ($triggerOptions as $val => $label)
                                <option value="{{ $val }}" {{ old('pemicu') === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    </div>
                    @error('pemicu')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="md:col-span-2">
                    <label for="deskripsi" class="block text-sm font-semibold text-slate-700 mb-1.5">{{ __('forms.workflow_description') }}</label>
                    <textarea name="deskripsi" id="deskripsi" rows="2"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]/20 focus:border-[#1D2F8C]"
                        placeholder="{{ __('forms.workflow_desc_placeholder') }}">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Group 2: Kriteria Kondisi --}}
        <div class="pt-4 border-t border-slate-100">
            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">{{ __('forms.condition_evaluation') }}</h4>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <div>
                    <label for="kondisi_field" class="block text-xs font-medium text-slate-600 mb-1">{{ __('forms.target_field') }}</label>
                    <div class="relative">
                        <select name="kondisi_field" id="kondisi_field"
                            class="w-full appearance-none pl-3.5 pr-10 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]/20 focus:border-[#1D2F8C] bg-white cursor-pointer">
                            <option value="">{{ __('forms.no_custom_condition') }}</option>
                            <option value="status" {{ old('kondisi_field') === 'status' ? 'selected' : '' }}>Status</option>
                            <option value="nominal" {{ old('kondisi_field') === 'nominal' ? 'selected' : '' }}>Nominal</option>
                            <option value="metode" {{ old('kondisi_field') === 'metode' ? 'selected' : '' }}>Metode</option>
                            <option value="tipe_prospek" {{ old('kondisi_field') === 'tipe_prospek' ? 'selected' : '' }}>Tipe Prospek</option>
                            <option value="prioritas" {{ old('kondisi_field') === 'prioritas' ? 'selected' : '' }}>Prioritas</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    </div>
                </div>
                <div>
                    <label for="kondisi_operator" class="block text-xs font-medium text-slate-600 mb-1">{{ __('forms.operator') }}</label>
                    <div class="relative">
                        <select name="kondisi_operator" id="kondisi_operator"
                            class="w-full appearance-none pl-3.5 pr-10 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]/20 focus:border-[#1D2F8C] bg-white cursor-pointer">
                            <option value="sama_dengan" {{ old('kondisi_operator') === 'sama_dengan' ? 'selected' : '' }}>Sama Dengan (=)</option>
                            <option value="tidak_sama_dengan" {{ old('kondisi_operator') === 'tidak_sama_dengan' ? 'selected' : '' }}>Tidak Sama Dengan (!=)</option>
                            <option value="lebih_dari" {{ old('kondisi_operator') === 'lebih_dari' ? 'selected' : '' }}>Lebih Besar Dari (&gt;)</option>
                            <option value="kurang_dari" {{ old('kondisi_operator') === 'kurang_dari' ? 'selected' : '' }}>Lebih Kecil Dari (&lt;)</option>
                            <option value="mengandung" {{ old('kondisi_operator') === 'mengandung' ? 'selected' : '' }}>Mengandung Kata</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    </div>
                </div>
                <div>
                    <label for="kondisi_nilai" class="block text-xs font-medium text-slate-600 mb-1">{{ __('forms.criteria_value') }}</label>
                    <input type="text" name="kondisi_nilai" id="kondisi_nilai" value="{{ old('kondisi_nilai') }}"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]/20 focus:border-[#1D2F8C]"
                        placeholder="Contoh: selesai / 1000000">
                </div>
            </div>
        </div>

        {{-- Group 3: Tindakan --}}
        <div class="pt-4 border-t border-slate-100">
            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">{{ __('forms.execution_action') }}</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="aksi_tipe" class="block text-sm font-semibold text-slate-700 mb-1.5">{{ __('forms.action_type') }} <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <select name="aksi_tipe" id="aksi_tipe" required
                            class="w-full appearance-none pl-3.5 pr-10 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]/20 focus:border-[#1D2F8C] bg-white cursor-pointer">
                            <option value="">{{ __('forms.select_action') }}</option>
                            @foreach ($actionOptions ?? [] as $val => $label)
                                <option value="{{ $val }}" {{ old('aksi_tipe') === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    </div>
                    @error('aksi_tipe')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="aksi_param" class="block text-sm font-semibold text-slate-700 mb-1.5">{{ __('forms.param_target_value') }}</label>
                    <input type="text" name="aksi_param" id="aksi_param" value="{{ old('aksi_param') }}"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]/20 focus:border-[#1D2F8C]"
                        placeholder="{{ __('forms.param_placeholder') }}">
                    @error('aksi_param')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Group 4: Pengaturan & Brand --}}
        <div class="pt-4 border-t border-slate-100">
            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">{{ __('forms.application_settings') }}</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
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
                <div class="flex items-center">
                    <input type="hidden" name="apakah_aktif" value="0">
                    <label class="flex items-center gap-3 cursor-pointer mt-6 select-none">
                        <input type="checkbox" name="apakah_aktif" value="1" {{ old('apakah_aktif', '1') ? 'checked' : '' }}
                            class="w-4 h-4 rounded text-[#1D2F8C] focus:ring-[#1D2F8C] border-slate-300">
                        <span class="text-sm font-medium text-slate-700">{{ __('forms.activate_rule_directly') }}</span>
                    </label>
                </div>
            </div>
        </div>

        {{-- Modal Actions --}}
        <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
            <button
                type="button"
                data-modal-close="modal-tambah-aturan"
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
                <span>{{ __('forms.save_rule') }}</span>
            </button>
        </div>
    </form>
</x-modal>
