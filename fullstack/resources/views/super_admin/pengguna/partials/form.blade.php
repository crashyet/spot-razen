@php
    $isEdit = isset($pengguna) && $pengguna !== null;
    $prefix = $isEdit ? "user-edit-{$pengguna->id}-" : "user-create-";
    $selectedBrandIds = session()->hasOldInput()
        ? old('brand_ids', [])
        : ($isEdit ? $pengguna->brands->pluck('id')->all() : []);
    $isActive = session()->hasOldInput()
        ? (old('is_active') ? true : false)
        : ($isEdit ? (bool)$pengguna->is_active : true);
@endphp

{{-- Input Nama --}}
<div>
    <label for="{{ $prefix }}name" class="block text-xs font-semibold text-[#0F172A] mb-1">
        {{ __('forms.full_name') }} <span class="text-rose-600">*</span>
    </label>
    <input
        type="text"
        id="{{ $prefix }}name"
        name="name"
        value="{{ old('name', $pengguna->name ?? '') }}"
        placeholder="{{ __('forms.full_name_placeholder') }}"
        required
        class="block w-full h-10 rounded-lg border @error('name') border-rose-400 bg-rose-50/20 @else border-[#E2E8F0] bg-white @enderror px-3 text-xs sm:text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none transition"
    />
    @error('name')
        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
    @enderror
</div>

{{-- Input Email --}}
<div>
    <label for="{{ $prefix }}email" class="block text-xs font-semibold text-[#0F172A] mb-1">
        {{ __('forms.email_address') }} <span class="text-rose-600">*</span>
    </label>
    <input
        type="email"
        id="{{ $prefix }}email"
        name="email"
        value="{{ old('email', $pengguna->email ?? '') }}"
        placeholder="{{ __('forms.email_placeholder') }}"
        required
        class="block w-full h-10 rounded-lg border @error('email') border-rose-400 bg-rose-50/20 @else border-[#E2E8F0] bg-white @enderror px-3 text-xs sm:text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none transition"
    />
    @error('email')
        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
    @enderror
</div>

{{-- Kata Sandi (Wajib saat Tambah, Opsional saat Ubah) --}}
@if ($isEdit)
    <div class="p-3 sm:p-3.5 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] space-y-3">
        <div>
            <h3 class="text-xs font-semibold text-[#0F172A]">{{ __('forms.password_reset_optional') }}</h3>
            <p class="text-[11px] text-[#64748B]">{{ __('forms.password_reset_help') }}</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label for="{{ $prefix }}password" class="block text-xs font-semibold text-[#0F172A] mb-1">{{ __('forms.password_new') }}</label>
                <input
                    type="password"
                    id="{{ $prefix }}password"
                    name="password"
                    placeholder="{{ __('forms.password_min_help') }}"
                    class="block w-full h-10 rounded-lg border @error('password') border-rose-400 bg-white @else border-[#E2E8F0] bg-white @enderror px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none transition"
                />
                @error('password')
                    <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="{{ $prefix }}password_confirmation" class="block text-xs font-semibold text-[#0F172A] mb-1">{{ __('forms.password_repeat') }}</label>
                <input
                    type="password"
                    id="{{ $prefix }}password_confirmation"
                    name="password_confirmation"
                    placeholder="{{ __('forms.password_repeat_placeholder') }}"
                    class="block w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none transition"
                />
            </div>
        </div>
    </div>
@else
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
            <label for="{{ $prefix }}password" class="block text-xs font-semibold text-[#0F172A] mb-1">
                {{ __('forms.password') }} <span class="text-rose-600">*</span>
            </label>
            <input
                type="password"
                id="{{ $prefix }}password"
                name="password"
                placeholder="{{ __('forms.password_min_help') }}"
                required
                class="block w-full h-10 rounded-lg border @error('password') border-rose-400 bg-rose-50/20 @else border-[#E2E8F0] bg-white @enderror px-3 text-xs sm:text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none transition"
            />
            @error('password')
                <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="{{ $prefix }}password_confirmation" class="block text-xs font-semibold text-[#0F172A] mb-1">
                {{ __('forms.password_confirmation') }} <span class="text-rose-600">*</span>
            </label>
            <input
                type="password"
                id="{{ $prefix }}password_confirmation"
                name="password_confirmation"
                placeholder="{{ __('forms.password_repeat') }}"
                required
                class="block w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none transition"
            />
        </div>
    </div>
@endif

{{-- Pilihan Role --}}
<div>
    <label for="{{ $prefix }}role" class="block text-xs font-semibold text-[#0F172A] mb-1">
        {{ __('forms.role_authority') }} <span class="text-rose-600">*</span>
    </label>
    <select
        id="{{ $prefix }}role"
        name="role"
        required
        class="block w-full h-10 rounded-lg border @error('role') border-rose-400 bg-rose-50/20 @else border-[#E2E8F0] bg-white @enderror px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none transition"
    >
        @if (!$isEdit)
            <option value="">{{ __('forms.select_role') }}</option>
        @endif
        @foreach ($roles as $roleCase)
            <option value="{{ $roleCase->value }}" {{ old('role', $pengguna->role ?? '') === $roleCase->value ? 'selected' : '' }}>
                {{ $roleCase->label() }}
            </option>
        @endforeach
    </select>
    @error('role')
        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
    @enderror
</div>

{{-- Hak Akses Multi-Brand --}}
<div>
    <label class="block text-xs font-semibold text-[#0F172A] mb-0.5">
        {{ __('forms.brand_access_alloc') }}
    </label>
    <p class="text-xs text-[#64748B] mb-2">
        {{ $isEdit ? __('forms.brand_access_help_edit') : __('forms.brand_access_help_create') }}
    </p>

    @if ($brands->isNotEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 p-3 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC]">
            @foreach ($brands as $brand)
                <label class="flex items-center gap-2 p-1.5 rounded hover:bg-white transition-colors cursor-pointer select-none">
                    <input
                        type="checkbox"
                        name="brand_ids[]"
                        value="{{ $brand->id }}"
                        {{ in_array($brand->id, $selectedBrandIds) ? 'checked' : '' }}
                        class="h-4 w-4 rounded border-[#CBD5E1] text-[#1D2F8C] focus:ring-[#1D2F8C]"
                    />
                    <span class="text-xs font-medium text-[#0F172A]">{{ $brand->name }}</span>
                </label>
            @endforeach
        </div>
    @else
        <div class="p-3 rounded-lg border border-dashed border-[#E2E8F0] bg-[#F8FAFC] text-center text-xs text-[#64748B]">
            {{ __('forms.no_brands_registered') }}
        </div>
    @endif
    @error('brand_ids')
        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
    @enderror
</div>

{{-- Status Akun --}}
<div class="pt-1">
    <input type="hidden" name="is_active" value="0">
    <label class="flex items-center gap-2 cursor-pointer select-none">
        <input
            type="checkbox"
            name="is_active"
            value="1"
            {{ $isActive ? 'checked' : '' }}
            class="h-4 w-4 rounded border-[#CBD5E1] text-[#1D2F8C] focus:ring-[#1D2F8C]"
        />
        <span class="text-xs font-semibold text-[#0F172A]">{{ $isEdit ? __('forms.account_active') : __('forms.account_active_direct') }}</span>
    </label>
    @error('is_active')
        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
    @enderror
</div>

{{-- Tombol Aksi --}}
<div class="pt-3 border-t border-[#E2E8F0] flex items-center justify-end gap-2.5">
    <a
        href="{{ route('super_admin.pengguna.index') }}"
        data-modal-close
        class="px-3.5 py-2 rounded-lg bg-[#EAF0FF] text-xs font-semibold text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors"
    >
        {{ __('dashboard.cancel') }}
    </a>
    <button
        type="submit"
        class="px-4 py-2 rounded-lg bg-[#1D2F8C] text-white text-xs sm:text-sm font-semibold hover:bg-[#17266F] transition-colors shadow-xs focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] cursor-pointer"
    >
        {{ $isEdit ? __('forms.update_user') : __('forms.save_user') }}
    </button>
</div>
