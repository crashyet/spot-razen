@php
    $tipe_produk = $tipe_produk ?? $type ?? null;
    $prefix = isset($tipe_produk) ? "tipe-edit-{$tipe_produk->id}-" : "tipe-create-";
@endphp

@csrf

<div class="space-y-5">
    {{-- Notifikasi Error Validasi Formulir --}}
    @if ($errors->any())
        <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-xs sm:text-sm text-red-700">
            <span class="font-bold block mb-1">Terdapat kesalahan pada isian formulir:</span>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Identitas Utama Tipe Produk --}}
    <div class="space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="{{ $prefix }}name" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    {{ __('forms.type_name') }} <span class="text-red-500">*</span>
                </label>
                <input
                    type="text"
                    id="{{ $prefix }}name"
                    name="name"
                    value="{{ old('name', $tipe_produk->name ?? '') }}"
                    required
                    class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border {{ $errors->has('name') ? 'border-red-500' : 'border-[#CBD5E1]' }} bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
                    placeholder="Contoh: Jasa Konsultasi, Produk Digital, Langganan"
                >
                @error('name')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="{{ $prefix }}is_active" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    {{ __('dashboard.status') }}
                </label>
                <select
                    id="{{ $prefix }}is_active"
                    name="is_active"
                    class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-[#CBD5E1] bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
                >
                    <option value="1" {{ old('is_active', ($tipe_produk->is_active ?? true) ? '1' : '0') === '1' ? 'selected' : '' }}>{{ __('dashboard.active') }}</option>
                    <option value="0" {{ old('is_active', ($tipe_produk->is_active ?? true) ? '1' : '0') === '0' ? 'selected' : '' }}>{{ __('dashboard.inactive') }}</option>
                </select>
            </div>
        </div>

        <div>
            <label for="{{ $prefix }}description" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                {{ __('forms.type_description') }}
            </label>
            <textarea
                id="{{ $prefix }}description"
                name="description"
                rows="3"
                class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-[#CBD5E1] bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
                placeholder="Penjelasan ringkas peruntukan tipe produk ini..."
            >{{ old('description', $tipe_produk->description ?? '') }}</textarea>
            @error('description')
                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- Konfigurasi Field Khusus Dinamis Tipe Produk --}}
    <div class="dynamic-fields-wrapper space-y-3 pt-3 border-t border-[#E2E8F0]">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h4 class="text-sm font-bold text-[#0F172A]">
                    {{ __('forms.custom_field_definitions') }}
                </h4>
                <p class="text-xs text-[#64748B] mt-0.5">
                    {{ __('forms.custom_field_definitions_desc') }}
                </p>
            </div>
            <button
                type="button"
                class="add-field-btn inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors w-fit whitespace-nowrap shrink-0 cursor-pointer"
            >
                <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>{{ __('forms.add_field') }}</span>
            </button>
        </div>

        @php
            $existingFields = old('fields', isset($tipe_produk) && $tipe_produk->relationLoaded('fields') ? $tipe_produk->fields->toArray() : (isset($tipe_produk) ? $tipe_produk->fields()->get()->toArray() : []));
        @endphp

        <div class="dynamic-fields-container space-y-3" data-field-count="{{ count($existingFields) }}">
            @forelse($existingFields as $idx => $f)
                <div class="field-row p-3.5 sm:p-4 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] space-y-3 relative">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-[#1D2F8C] flex items-center gap-1.5">
                            <span class="w-5 h-5 rounded-full bg-[#EAF0FF] flex items-center justify-center text-[11px] font-bold">{{ $loop->iteration }}</span>
                            <span>Atribut: {{ $f['name'] ?? 'Field Baru' }}</span>
                        </span>
                        <button type="button" class="remove-field-btn inline-flex items-center gap-1 text-xs text-rose-600 hover:text-rose-700 font-semibold cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            <span>{{ __('dashboard.delete') }}</span>
                        </button>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                        <div>
                            <label class="block text-[11px] font-semibold text-[#0F172A] mb-1">Nama / Label Field *</label>
                            <input
                                type="text"
                                name="fields[{{ $idx }}][name]"
                                value="{{ $f['name'] ?? '' }}"
                                required
                                class="w-full px-2.5 py-1.5 text-xs rounded-lg border border-[#CBD5E1] bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
                                placeholder="Misal: Durasi Layanan"
                            >
                        </div>

                        <div>
                            <label class="block text-[11px] font-semibold text-[#0F172A] mb-1">Kunci Teknis (Slug Key) *</label>
                            <input
                                type="text"
                                name="fields[{{ $idx }}][field_key]"
                                value="{{ $f['field_key'] ?? '' }}"
                                required
                                class="w-full px-2.5 py-1.5 text-xs rounded-lg border border-[#CBD5E1] bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
                                placeholder="durasi_layanan"
                            >
                        </div>

                        <div>
                            <label class="block text-[11px] font-semibold text-[#0F172A] mb-1">Tipe Input *</label>
                            <select
                                name="fields[{{ $idx }}][input_type]"
                                class="w-full px-2.5 py-1.5 text-xs rounded-lg border border-[#CBD5E1] bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
                            >
                                <option value="text" {{ ($f['input_type'] ?? 'text') === 'text' ? 'selected' : '' }}>Teks Singkat</option>
                                <option value="number" {{ ($f['input_type'] ?? '') === 'number' ? 'selected' : '' }}>Angka</option>
                                <option value="date" {{ ($f['input_type'] ?? '') === 'date' ? 'selected' : '' }}>Tanggal</option>
                                <option value="select" {{ ($f['input_type'] ?? '') === 'select' ? 'selected' : '' }}>Pilihan (Select)</option>
                                <option value="textarea" {{ ($f['input_type'] ?? '') === 'textarea' ? 'selected' : '' }}>Teks Panjang</option>
                                <option value="file" {{ ($f['input_type'] ?? '') === 'file' ? 'selected' : '' }}>Unggah Berkas</option>
                            </select>
                        </div>

                        <div class="flex items-center pt-2 sm:pt-5">
                            <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                                <input
                                    type="checkbox"
                                    name="fields[{{ $idx }}][is_required]"
                                    value="1"
                                    {{ !empty($f['is_required']) ? 'checked' : '' }}
                                    class="rounded border-[#CBD5E1] text-[#1D2F8C] focus:ring-[#1D2F8C]"
                                >
                                <span class="text-xs font-semibold text-[#0F172A]">Wajib Diisi</span>
                            </label>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 border-t border-[#E2E8F0]/80">
                        <div>
                            <label class="block text-[11px] font-semibold text-[#64748B] mb-1">
                                Opsi Pilihan (Jika Tipe Pilihan, pisahkan koma)
                            </label>
                            @php
                                $optionsVal = is_array($f['options'] ?? null) ? implode(', ', $f['options']) : ($f['options'] ?? '');
                            @endphp
                            <input
                                type="text"
                                name="fields[{{ $idx }}][options]"
                                value="{{ $optionsVal }}"
                                class="w-full px-2.5 py-1.5 text-xs rounded-lg border border-[#CBD5E1] bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
                                placeholder="Opsi A, Opsi B, Opsi C"
                            >
                        </div>

                        <div>
                            <label class="block text-[11px] font-semibold text-[#64748B] mb-1">
                                Tujuan Penggunaan Data
                            </label>
                            @php
                                $usage = is_array($f['usage_purposes'] ?? null) ? $f['usage_purposes'] : [];
                            @endphp
                            <div class="flex flex-wrap items-center gap-3 pt-1">
                                <label class="inline-flex items-center gap-1.5 text-[11px] text-[#0F172A] cursor-pointer">
                                    <input type="checkbox" name="fields[{{ $idx }}][usage_purposes][]" value="profil_produk" {{ in_array('profil_produk', $usage) ? 'checked' : '' }} class="rounded text-[#1D2F8C]">
                                    Profil Produk
                                </label>
                                <label class="inline-flex items-center gap-1.5 text-[11px] text-[#0F172A] cursor-pointer">
                                    <input type="checkbox" name="fields[{{ $idx }}][usage_purposes][]" value="landing_page" {{ in_array('landing_page', $usage) ? 'checked' : '' }} class="rounded text-[#1D2F8C]">
                                    Landing Page
                                </label>
                                <label class="inline-flex items-center gap-1.5 text-[11px] text-[#0F172A] cursor-pointer">
                                    <input type="checkbox" name="fields[{{ $idx }}][usage_purposes][]" value="proposal" {{ in_array('proposal', $usage) ? 'checked' : '' }} class="rounded text-[#1D2F8C]">
                                    Proposal
                                </label>
                                <label class="inline-flex items-center gap-1.5 text-[11px] text-[#0F172A] cursor-pointer">
                                    <input type="checkbox" name="fields[{{ $idx }}][usage_purposes][]" value="kualifikasi_chatbot" {{ in_array('kualifikasi_chatbot', $usage) || in_array('kualifikasi_lead', $usage) ? 'checked' : '' }} class="rounded text-[#1D2F8C]">
                                    Kualifikasi Chatbot
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="empty-fields-alert py-5 px-4 rounded-xl border border-dashed border-[#CBD5E1] bg-[#F8FAFC] text-center">
                    <p class="text-xs text-[#64748B]">{{ __('forms.no_custom_fields_yet') }}</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Footer Tombol Aksi Simpan dan Batal --}}
    <div class="flex items-center justify-end gap-3 pt-4 border-t border-[#E2E8F0]">
        <button
            type="button"
            data-modal-close
            class="px-4 py-2 text-xs sm:text-sm font-semibold rounded-xl bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors cursor-pointer"
        >
            {{ __('dashboard.cancel') }}
        </button>
        <button
            type="submit"
            class="px-5 py-2 text-xs sm:text-sm font-semibold rounded-xl bg-[#1D2F8C] text-white hover:bg-[#17266F] shadow-xs transition-colors cursor-pointer"
        >
            {{ __('forms.save_type') }}
        </button>
    </div>
</div>
