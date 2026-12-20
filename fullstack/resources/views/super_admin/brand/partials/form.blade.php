@php
    $isEdit = isset($brand) && $brand !== null;
    $prefix = $isEdit ? "brand-edit-{$brand->slug}-" : "brand-create-";
    $selectedUserIds = session()->hasOldInput()
        ? old('user_ids', [])
        : ($isEdit ? $brand->users->pluck('id')->all() : []);
    $isActive = session()->hasOldInput()
        ? (old('is_active') ? true : false)
        : ($isEdit ? (bool)$brand->is_active : true);
@endphp

{{-- Grid Nama Brand & Perusahaan --}}
<div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
    <div>
        <label for="{{ $prefix }}name" class="block text-xs font-semibold text-[#0F172A] mb-1">
            {{ __('forms.brand_name') }} <span class="text-rose-600">*</span>
        </label>
        <input
            type="text"
            id="{{ $prefix }}name"
            name="name"
            value="{{ old('name', $brand->name ?? '') }}"
            placeholder="{{ __('forms.brand_name_placeholder') }}"
            required
            class="block w-full h-10 rounded-lg border @error('name') border-rose-400 bg-rose-50/20 @else border-[#E2E8F0] bg-white @enderror px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none transition"
        />
        @error('name')
            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label for="{{ $prefix }}company_name" class="block text-xs font-semibold text-[#0F172A] mb-1">
            {{ __('forms.company_legal_name') }}
        </label>
        <input
            type="text"
            id="{{ $prefix }}company_name"
            name="company_name"
            value="{{ old('company_name', $brand->company_name ?? '') }}"
            placeholder="{{ __('forms.company_name_placeholder') }}"
            class="block w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none transition"
        />
        @error('company_name')
            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
        @enderror
    </div>
</div>

{{-- Grid Warna Identitas & Unggah Logo --}}
<div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
    <div>
        <label for="{{ $prefix }}primary_color" class="block text-xs font-semibold text-[#0F172A] mb-1">
            {{ __('forms.brand_color') }}
        </label>
        <div class="flex items-center gap-2">
            <input
                type="color"
                id="{{ $prefix }}primary_color"
                name="primary_color"
                value="{{ old('primary_color', $brand->primary_color ?? '#1D2F8C') }}"
                class="h-10 w-14 rounded-lg border border-[#E2E8F0] bg-white p-1 cursor-pointer"
            />
            <span class="text-xs text-[#64748B]">{{ __('forms.brand_color_help') }}</span>
        </div>
    </div>
    <div>
        <label for="{{ $prefix }}logo" class="block text-xs font-semibold text-[#0F172A] mb-1">
            {{ __('forms.brand_logo') }} {{ $isEdit ? '(Opsional)' : '' }}
        </label>
        @if ($isEdit && $brand->logo_path)
            <div class="mb-1.5 flex items-center gap-2 text-xs text-[#64748B]">
                <span class="font-medium text-[#0F172A]">{{ __('forms.saved_logo') }}</span>
                <span class="text-[#1D2F8C] truncate">{{ basename($brand->logo_path) }}</span>
            </div>
        @endif
        <input
            type="file"
            id="{{ $prefix }}logo"
            name="logo"
            accept="image/*"
            class="block w-full text-xs text-[#64748B] file:mr-2.5 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#EAF0FF] file:text-[#1D2F8C] hover:file:bg-[#dbe6ff] cursor-pointer"
        />
        @error('logo')
            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
        @enderror
    </div>
</div>

{{-- Grid Kontak & Domain --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
    <div>
        <label for="{{ $prefix }}whatsapp_number" class="block text-xs font-semibold text-[#0F172A] mb-1">
            {{ __('forms.whatsapp_number') }}
        </label>
        <input
            type="text"
            id="{{ $prefix }}whatsapp_number"
            name="whatsapp_number"
            value="{{ old('whatsapp_number', $brand->whatsapp_number ?? '') }}"
            placeholder="{{ __('forms.whatsapp_placeholder') }}"
            class="block w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none transition"
        />
    </div>
    <div>
        <label for="{{ $prefix }}sender_email" class="block text-xs font-semibold text-[#0F172A] mb-1">
            {{ __('forms.sender_email') }}
        </label>
        <input
            type="email"
            id="{{ $prefix }}sender_email"
            name="sender_email"
            value="{{ old('sender_email', $brand->sender_email ?? '') }}"
            placeholder="{{ __('forms.sender_email_placeholder') }}"
            class="block w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none transition"
        />
        @error('sender_email')
            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label for="{{ $prefix }}domain" class="block text-xs font-semibold text-[#0F172A] mb-1">
            {{ __('forms.brand_domain') }}
        </label>
        <input
            type="text"
            id="{{ $prefix }}domain"
            name="domain"
            value="{{ old('domain', $brand->domain ?? '') }}"
            placeholder="{{ __('forms.brand_domain_placeholder') }}"
            class="block w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none transition"
        />
    </div>
</div>

{{-- Otorisasi Penugasan Staf ke Brand Ini --}}
<div>
    <label class="block text-xs font-semibold text-[#0F172A] mb-0.5">
        {{ __('forms.assigned_staff') }}
    </label>
    <p class="text-xs text-[#64748B] mb-2">
        {{ $isEdit ? __('forms.assigned_staff_help_edit') : __('forms.assigned_staff_help_create') }}
    </p>

    @if (isset($users) && $users->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2 max-h-48 overflow-y-auto p-2.5 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC]">
            @foreach ($users as $user)
                <label class="flex items-center gap-2 p-1.5 rounded hover:bg-white transition-colors cursor-pointer select-none">
                    <input
                        type="checkbox"
                        name="user_ids[]"
                        value="{{ $user->id }}"
                        {{ in_array($user->id, $selectedUserIds) ? 'checked' : '' }}
                        class="h-4 w-4 rounded border-[#CBD5E1] text-[#1D2F8C] focus:ring-[#1D2F8C]"
                    />
                    <div>
                        <span class="text-xs font-semibold text-[#0F172A] block leading-tight">{{ $user->name }}</span>
                        <span class="text-[10px] text-[#64748B] block">{{ $user->roleEnum()?->label() ?? $user->role }}</span>
                    </div>
                </label>
            @endforeach
        </div>
    @else
        <div class="p-3 rounded-lg border border-dashed border-[#E2E8F0] bg-[#F8FAFC] text-center text-xs text-[#64748B]">
            {{ __('forms.no_staff_registered') }}
        </div>
    @endif
    @error('user_ids')
        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
    @enderror
</div>

{{-- Status Aktif --}}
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
        <span class="text-xs font-semibold text-[#0F172A]">{{ __('forms.brand_active') }}</span>
    </label>
</div>

{{-- Tombol Aksi --}}
<div class="pt-3 border-t border-[#E2E8F0] flex items-center justify-end gap-2.5">
    <a
        href="{{ route('super_admin.brand.index') }}"
        data-modal-close
        class="px-3.5 py-2 rounded-lg bg-[#EAF0FF] text-xs font-semibold text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors"
    >
        {{ __('dashboard.cancel') }}
    </a>
    <button
        type="submit"
        class="px-4 py-2 rounded-lg bg-[#1D2F8C] text-white text-xs sm:text-sm font-semibold hover:bg-[#17266F] transition-colors shadow-xs focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] cursor-pointer"
    >
        {{ $isEdit ? __('forms.update_brand') : __('forms.save_brand') }}
    </button>
</div>
