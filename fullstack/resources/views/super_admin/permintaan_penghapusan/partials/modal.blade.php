{{-- Modal Tambah Permintaan Baru --}}
<x-modal
    id="modal-tambah-permintaan"
    :title="__('modules.deletion_requests.modal_title')"
    :description="__('modules.deletion_requests.modal_description')"
    size="lg"
    :autoOpen="(isset($errors) && $errors->any())"
>
    <form action="{{ route('super_admin.permintaan_penghapusan.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label for="modal_merek_id" class="block text-xs font-semibold text-[#0F172A] mb-1">
                {{ __('modules.deletion_requests.form_brand') }} <span class="text-rose-500">*</span>
            </label>
            <select
                id="modal_merek_id"
                name="merek_id"
                required
                class="w-full h-10 px-3 text-xs sm:text-sm rounded-lg border border-[#CBD5E1] bg-white text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none cursor-pointer"
            >
                <option value="" class="text-[#94A3B8]">{{ __('modules.deletion_requests.form_brand_placeholder') }}</option>
                @foreach ($brands as $b)
                    <option value="{{ $b->id }}" {{ (string) old('merek_id') === (string) $b->id ? 'selected' : '' }}>
                        {{ $b->nama ?? $b->name }}
                    </option>
                @endforeach
            </select>
            @error('merek_id')
                <p class="text-rose-600 text-[11px] mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="modal_nama" class="block text-xs font-semibold text-[#0F172A] mb-1">
                {{ __('modules.deletion_requests.form_name') }} <span class="text-rose-500">*</span>
            </label>
            <input
                type="text"
                id="modal_nama"
                name="nama"
                value="{{ old('nama') }}"
                required
                placeholder="{{ __('modules.deletion_requests.form_name_placeholder') }}"
                class="w-full h-10 px-3 text-xs sm:text-sm rounded-lg border border-[#CBD5E1] bg-white text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none"
            />
            @error('nama')
                <p class="text-rose-600 text-[11px] mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label for="modal_email" class="block text-xs font-semibold text-[#0F172A] mb-1">
                    {{ __('modules.deletion_requests.form_email') }}
                </label>
                <input
                    type="email"
                    id="modal_email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="email@contoh.com"
                    class="w-full h-10 px-3 text-xs sm:text-sm rounded-lg border border-[#CBD5E1] bg-white text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none"
                />
                @error('email')
                    <p class="text-rose-600 text-[11px] mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="modal_telepon" class="block text-xs font-semibold text-[#0F172A] mb-1">
                    {{ __('modules.deletion_requests.form_phone') }}
                </label>
                <input
                    type="text"
                    id="modal_telepon"
                    name="telepon"
                    value="{{ old('telepon') }}"
                    placeholder="08123456789"
                    class="w-full h-10 px-3 text-xs sm:text-sm rounded-lg border border-[#CBD5E1] bg-white text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none"
                />
                @error('telepon')
                    <p class="text-rose-600 text-[11px] mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="modal_alasan" class="block text-xs font-semibold text-[#0F172A] mb-1">
                {{ __('modules.deletion_requests.form_reason') }}
            </label>
            <textarea
                id="modal_alasan"
                name="alasan"
                rows="3"
                placeholder="{{ __('modules.deletion_requests.form_reason_placeholder') }}"
                class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-[#CBD5E1] bg-white text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none"
            >{{ old('alasan') }}</textarea>
            @error('alasan')
                <p class="text-rose-600 text-[11px] mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="pt-3 flex items-center justify-end gap-2.5 border-t border-[#E2E8F0]">
            <button
                type="button"
                data-modal-close="modal-tambah-permintaan"
                class="px-4 py-2 rounded-lg bg-[#EAF0FF] text-xs font-semibold text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors cursor-pointer"
            >
                {{ __('modules.deletion_requests.cancel') }}
            </button>
            <button
                type="submit"
                class="px-4 py-2 bg-[#1D2F8C] text-white rounded-lg text-xs font-semibold hover:bg-[#17266F] transition-colors shadow-xs cursor-pointer"
            >
                {{ __('modules.deletion_requests.save_request') }}
            </button>
        </div>
    </form>
</x-modal>
