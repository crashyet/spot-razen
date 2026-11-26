{{-- Formulir unggah berkas batch CSV atau XLSX --}}
<div class="bg-white rounded-xl border border-[#E2E8F0] p-5 shadow-xs space-y-5">
    <form id="lead_import_form" action="{{ route('staf_riset_data.lead.import.parse') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf

        {{-- Dropdown Brand Entitas Tujuan --}}
        <div class="max-w-md">
            <label for="import_brand_id" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                {{ __('leads.target_brand') }} <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <select
                    id="import_brand_id"
                    name="brand_id"
                    data-filter-select
                    required
                    class="w-full h-10 px-3 pr-8 text-xs sm:text-sm rounded-lg border border-[#CBD5E1] bg-white text-[#94A3B8] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none transition-colors appearance-none cursor-pointer"
                >
                    <option value="" class="text-[#94A3B8]">{{ __('leads.select_brand_placeholder') }}</option>
                    @foreach ($brands as $b)
                        <option value="{{ $b->id }}" {{ (string) old('brand_id', old('merek_id')) === (string) $b->id ? 'selected' : '' }} class="text-[#0F172A]">
                            {{ $b->name }}
                        </option>
                    @endforeach
                </select>
                <input type="hidden" name="merek_id" id="hidden_merek_id" value="{{ old('brand_id', old('merek_id')) }}">
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2.5 text-[#64748B]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Komponen Area Unggah Berkas Kustom (Dropzone) --}}
        <div>
            <label class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                {{ __('leads.upload_file') }} <span class="text-rose-500">*</span>
            </label>
            <input
                type="file"
                id="lead_import_input"
                name="file"
                accept=".csv,.xlsx,.txt"
                required
                class="sr-only"
            />

            <div
                id="lead_import_dropzone"
                class="group relative rounded-xl border-2 border-dashed border-[#CBD5E1] hover:border-[#1D2F8C] bg-[#F8FAFC]/60 hover:bg-[#F8FAFC] transition-all p-6 sm:p-8 text-center cursor-pointer"
            >
                {{-- Tampilan Awal (Belum Ada Berkas) --}}
                <div id="dropzone_empty_state" class="space-y-3">
                    <div class="mx-auto w-12 h-12 rounded-full bg-[#EAF0FF] flex items-center justify-center text-[#1D2F8C] group-hover:scale-105 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs sm:text-sm font-semibold text-[#0F172A]">
                            {{ __('leads.drag_drop_hint') }}
                        </p>
                        <p class="text-[11px] text-[#64748B] mt-1">
                            {{ __('leads.file_formats_hint') }}
                        </p>
                    </div>
                    <div class="pt-1">
                        <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-white border border-[#CBD5E1] text-[#0F172A] text-xs font-semibold shadow-xs group-hover:bg-slate-50 transition-colors pointer-events-none">
                            <svg class="w-4 h-4 text-[#64748B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                            {{ __('leads.choose_file') }}
                        </span>
                    </div>
                </div>

                {{-- Tampilan Berkas Terpilih --}}
                <div id="dropzone_file_state" class="hidden items-center justify-between gap-4 p-4 rounded-lg bg-white border border-[#E2E8F0] shadow-xs text-left max-w-xl mx-auto">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <div class="w-10 h-10 rounded-lg bg-emerald-50 border border-emerald-200 flex items-center justify-center text-emerald-600 shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p id="selected_file_name" class="text-xs sm:text-sm font-bold text-[#0F172A] truncate">
                                nama-berkas.csv
                            </p>
                            <div class="flex items-center gap-2 mt-0.5">
                                <span id="selected_file_size" class="text-[11px] text-[#64748B]">128 KB</span>
                                <span class="text-[#CBD5E1]">&bull;</span>
                                <span id="selected_file_badge" class="px-1.5 py-0.2 rounded text-[10px] font-bold uppercase bg-[#EAF0FF] text-[#1D2F8C]">CSV</span>
                            </div>
                        </div>
                    </div>
                    <button
                        type="button"
                        id="btn_cancel_file"
                        class="px-2.5 py-1.5 text-xs font-semibold text-rose-600 hover:text-rose-800 hover:bg-rose-50 rounded-lg transition-colors shrink-0"
                    >
                        {{ __('leads.change_file') }}
                    </button>
                </div>
            </div>
        </div>

        {{-- Panduan & Ketentuan Format Data Berkas --}}
        <div class="rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] p-4 space-y-2.5">
            <div class="flex items-center gap-2 text-xs font-bold text-[#0F172A]">
                <svg class="w-4 h-4 text-[#1D2F8C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ __('leads.import_guidelines') }}</span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs text-[#64748B]">
                <div class="flex items-start gap-2">
                    <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>{{ __('leads.guideline_1') }}</span>
                </div>
                <div class="flex items-start gap-2">
                    <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>{{ __('leads.guideline_2') }}</span>
                </div>
                <div class="flex items-start gap-2">
                    <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>{{ __('leads.guideline_3') }}</span>
                </div>
                <div class="flex items-start gap-2">
                    <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>{{ __('leads.guideline_4') }}</span>
                </div>
            </div>
        </div>

        {{-- Aksi Formulir --}}
        <div class="flex items-center justify-end pt-2">
            <button
                type="submit"
                id="btn_submit_import"
                class="px-5 py-2.5 text-xs sm:text-sm font-semibold rounded-lg bg-[#1D2F8C] text-white hover:bg-[#17266F] transition-colors shadow-xs cursor-pointer flex items-center gap-2"
            >
                <span id="submit_text">{{ __('leads.continue_to_mapping') }}</span>
                <svg id="submit_icon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
                <svg id="submit_spinner" class="hidden w-4 h-4 animate-spin text-white" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </button>
        </div>
    </form>
</div>
