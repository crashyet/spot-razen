{{-- Modal Tambah dan Ubah Riset Prospek dengan Backdrop Blur --}}

{{-- Modal Tambah Riset Prospek --}}
<x-modal
    id="modal-tambah-riset"
    title="{{ __('modules.research.start_new_research') }}"
    description="Pilih prospek lead dan template kuesioner yang sesuai untuk memulai analisis mendalam."
    size="3xl"
    :autoOpen="request('action') === 'create' || ($errors->any() && old('_action') === 'create_research')"
>
    <form method="POST" action="{{ route('staf_riset_data.riset.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="_action" value="create_research">

        {{-- Pemilihan Lead Prospek --}}
        <div>
            <label for="lead_id" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                Pilih Prospek Lead <span class="text-rose-500">*</span>
            </label>
            @if (isset($selectedLead) && $selectedLead)
                <div class="p-3 bg-[#F8FAFC] border border-[#CBD5E1] rounded-xl flex items-center justify-between">
                    <div>
                        <div class="font-bold text-xs sm:text-sm text-[#0F172A]">{{ $selectedLead->name }}</div>
                        <div class="text-xs text-[#64748B] mt-0.5">Brand: {{ $selectedLead->brand->name ?? '—' }} | {{ $selectedLead->business ? $selectedLead->business->name : 'Individu' }}</div>
                    </div>
                    <input type="hidden" name="lead_id" value="{{ $selectedLead->id }}">
                </div>
            @else
                <select
                    id="lead_id"
                    name="lead_id"
                    required
                    class="w-full h-10 px-3.5 text-xs sm:text-sm bg-white border border-[#CBD5E1] rounded-xl text-[#0F172A] focus:outline-none focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] transition-colors cursor-pointer"
                >
                    <option value="">-- Pilih Prospek Lead --</option>
                    @foreach ($leads ?? [] as $l)
                        <option value="{{ $l->id }}" {{ old('lead_id') == $l->id ? 'selected' : '' }}>
                            {{ $l->name }} ({{ $l->brand->name ?? '—' }}) - {{ $l->city ?? 'Tanpa Kota' }}
                        </option>
                    @endforeach
                </select>
            @endif
        </div>

        {{-- Pemilihan Template Riset --}}
        <div>
            <label for="template_id" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                Template Kuesioner Riset <span class="text-rose-500">*</span>
            </label>
            <select
                id="template_id"
                name="template_id"
                required
                class="w-full h-10 px-3.5 text-xs sm:text-sm bg-white border border-[#CBD5E1] rounded-xl text-[#0F172A] focus:outline-none focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] transition-colors cursor-pointer"
            >
                <option value="">-- Pilih Template Riset --</option>
                @foreach ($templates ?? [] as $tpl)
                    <option value="{{ $tpl->id }}" {{ old('template_id') == $tpl->id ? 'selected' : '' }}>
                        {{ $tpl->title }} ({{ $tpl->code }}) - Cakupan {{ ucfirst($tpl->scope_type) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="title" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    Judul Dokumen Riset <span class="text-rose-500">*</span>
                </label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title') }}"
                    required
                    placeholder="Contoh: Analisis Kebutuhan Solusi PT Alpha"
                    class="w-full h-10 px-3.5 text-xs sm:text-sm bg-white border border-[#CBD5E1] rounded-xl text-[#0F172A] placeholder:text-[#94A3B8] focus:outline-none focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] transition-colors"
                >
            </div>
            <div>
                <label for="research_date" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    Tanggal Riset <span class="text-rose-500">*</span>
                </label>
                <input
                    type="date"
                    id="research_date"
                    name="research_date"
                    value="{{ old('research_date', date('Y-m-d')) }}"
                    required
                    class="w-full h-10 px-3.5 text-xs sm:text-sm bg-white border border-[#CBD5E1] rounded-xl text-[#0F172A] focus:outline-none focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] transition-colors"
                >
            </div>
        </div>

        <div>
            <label for="executive_summary" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                Ringkasan Eksekutif Awal (Opsional)
            </label>
            <textarea
                id="executive_summary"
                name="executive_summary"
                rows="2"
                placeholder="Gambaran umum profil dan latar belakang riset..."
                class="w-full p-3 text-xs sm:text-sm bg-white border border-[#CBD5E1] rounded-xl text-[#0F172A] placeholder:text-[#94A3B8] focus:outline-none focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] transition-colors"
            >{{ old('executive_summary') }}</textarea>
        </div>

        <div>
            <label for="notes" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                Catatan Internal (Opsional)
            </label>
            <textarea
                id="notes"
                name="notes"
                rows="2"
                placeholder="Catatan tambahan untuk tim analisis..."
                class="w-full p-3 text-xs sm:text-sm bg-white border border-[#CBD5E1] rounded-xl text-[#0F172A] placeholder:text-[#94A3B8] focus:outline-none focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] transition-colors"
            >{{ old('notes') }}</textarea>
        </div>

        <div class="flex items-center justify-end gap-2.5 pt-4 border-t border-[#E2E8F0] mt-4">
            <button
                type="button"
                data-modal-close="modal-tambah-riset"
                class="h-9 px-4 rounded-xl text-xs sm:text-sm font-semibold text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 transition-colors shadow-xs cursor-pointer"
            >
                {{ __('dashboard.cancel') }}
            </button>
            <button
                type="submit"
                class="h-9 px-5 bg-[#1D2F8C] hover:bg-[#17266F] text-white text-xs sm:text-sm font-semibold rounded-xl shadow-xs transition-colors cursor-pointer inline-flex items-center gap-1.5"
            >
                <span>{{ __('dashboard.save') }}</span>
            </button>
        </div>
    </form>
</x-modal>

{{-- Modal Ubah Riset untuk Setiap Baris Tabel --}}
@if (isset($researches))
    @foreach ($researches as $resItem)
        <x-modal
            id="modal-ubah-riset-{{ $resItem->id }}"
            title="{{ __('dashboard.edit') }} — {{ $resItem->research_number }}"
            description="Perbarui informasi pokok, kuesioner analisis, dan temuan kebutuhan prospek."
            size="5xl"
            :autoOpen="(request('action') === 'edit' && (string)request('edit_id') === (string)$resItem->id) || ($errors->any() && old('_action') === 'edit_research' && (string)old('_edit_id') === (string)$resItem->id)"
        >
            <form method="POST" action="{{ route('staf_riset_data.riset.update', $resItem) }}" class="space-y-5">
                @csrf
                @method('PUT')
                <input type="hidden" name="_action" value="edit_research">
                <input type="hidden" name="_edit_id" value="{{ $resItem->id }}">

                {{-- Informasi Utama --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-[#0F172A] mb-1">Judul Dokumen Riset <span class="text-rose-500">*</span></label>
                        <input
                            type="text"
                            name="title"
                            value="{{ old('title', $resItem->title) }}"
                            required
                            class="w-full px-3 py-2 text-xs sm:text-sm bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl text-[#0F172A]"
                        >
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#0F172A] mb-1">Tanggal Riset <span class="text-rose-500">*</span></label>
                        <input
                            type="date"
                            name="research_date"
                            value="{{ old('research_date', $resItem->research_date?->toDateString()) }}"
                            required
                            class="w-full px-3 py-2 text-xs sm:text-sm bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl text-[#0F172A]"
                        >
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#0F172A] mb-1">Ringkasan Eksekutif Analisis</label>
                    <textarea
                        name="executive_summary"
                        rows="2"
                        class="w-full px-3 py-2 text-xs sm:text-sm bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl text-[#0F172A]"
                    >{{ old('executive_summary', $resItem->executive_summary) }}</textarea>
                </div>

                @if ($resItem->relationLoaded('answers') && $resItem->answers->isNotEmpty())
                    @include('staf_riset_data.riset.partials.form-analisis', ['research' => $resItem])
                @endif

                @if ($resItem->relationLoaded('needs'))
                    @include('staf_riset_data.riset.partials.form-temuan', ['research' => $resItem, 'products' => ($availableProducts ?? collect())->where('merek_id', $resItem->brand_id)])
                @endif

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#E2E8F0] sticky bottom-0 bg-white py-2">
                    <button
                        type="button"
                        data-modal-close="modal-ubah-riset-{{ $resItem->id }}"
                        class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold text-[#1D2F8C] bg-[#EAF0FF] hover:bg-[#D6E4FF] transition-colors cursor-pointer"
                    >
                        {{ __('dashboard.cancel') }}
                    </button>
                    <button
                        type="submit"
                        class="px-5 py-2 bg-[#1D2F8C] hover:bg-[#17266F] text-white text-xs sm:text-sm font-semibold rounded-xl shadow-xs transition-colors cursor-pointer"
                    >
                        {{ __('dashboard.save') }}
                    </button>
                </div>
            </form>
        </x-modal>
    @endforeach
@endif

{{-- Modal Ubah untuk Item di Luar Halaman Pagination Aktif --}}
@if (isset($targetEditResearch) && isset($researches) && !$researches->contains('id', $targetEditResearch->id))
    <x-modal
        id="modal-ubah-riset-{{ $targetEditResearch->id }}"
        title="{{ __('dashboard.edit') }} — {{ $targetEditResearch->research_number }}"
        description="Perbarui informasi pokok, kuesioner analisis, dan temuan kebutuhan prospek."
        size="5xl"
        :autoOpen="true"
    >
        <form method="POST" action="{{ route('staf_riset_data.riset.update', $targetEditResearch) }}" class="space-y-5">
            @csrf
            @method('PUT')
            <input type="hidden" name="_action" value="edit_research">
            <input type="hidden" name="_edit_id" value="{{ $targetEditResearch->id }}">

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-[#0F172A] mb-1">Judul Dokumen Riset <span class="text-rose-500">*</span></label>
                    <input
                        type="text"
                        name="title"
                        value="{{ old('title', $targetEditResearch->title) }}"
                        required
                        class="w-full px-3 py-2 text-xs sm:text-sm bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl text-[#0F172A]"
                    >
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#0F172A] mb-1">Tanggal Riset <span class="text-rose-500">*</span></label>
                    <input
                        type="date"
                        name="research_date"
                        value="{{ old('research_date', $targetEditResearch->research_date?->toDateString()) }}"
                        required
                        class="w-full px-3 py-2 text-xs sm:text-sm bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl text-[#0F172A]"
                    >
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#0F172A] mb-1">Ringkasan Eksekutif Analisis</label>
                <textarea
                    name="executive_summary"
                    rows="2"
                    class="w-full px-3 py-2 text-xs sm:text-sm bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl text-[#0F172A]"
                >{{ old('executive_summary', $targetEditResearch->executive_summary) }}</textarea>
            </div>

            @include('staf_riset_data.riset.partials.form-analisis', ['research' => $targetEditResearch])
            @include('staf_riset_data.riset.partials.form-temuan', ['research' => $targetEditResearch, 'products' => ($availableProducts ?? collect())->where('merek_id', $targetEditResearch->brand_id)])

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#E2E8F0] sticky bottom-0 bg-white py-2">
                <button
                    type="button"
                    data-modal-close="modal-ubah-riset-{{ $targetEditResearch->id }}"
                    class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold text-[#1D2F8C] bg-[#EAF0FF] hover:bg-[#D6E4FF] transition-colors cursor-pointer"
                >
                    {{ __('dashboard.cancel') }}
                </button>
                <button
                    type="submit"
                    class="px-5 py-2 bg-[#1D2F8C] hover:bg-[#17266F] text-white text-xs sm:text-sm font-semibold rounded-xl shadow-xs transition-colors cursor-pointer"
                >
                    {{ __('dashboard.save') }}
                </button>
            </div>
        </form>
    </x-modal>
@endif
