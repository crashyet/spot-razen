{{-- Modal terpadu tambah, ubah, dan pencatatan izin prospek lead --}}

{{-- Modal tambah prospek baru --}}
@if (! isset($lead))
    <x-modal
        id="modal-tambah-lead"
        title="Pendaftaran Prospek Baru"
        description="Pencatatan profil kontak, atribusi kampanye, dan verifikasi dasar hukum perolehan data."
        size="4xl"
        :autoOpen="(isset($errors) && $errors->any()) && old('_action') === 'create_lead'"
    >
        <form method="POST" action="{{ route('staf_riset_data.lead.store') }}">
            @csrf
            <input type="hidden" name="_action" value="create_lead">
            @include('staf_riset_data.lead.partials.form', [
                'lead' => null,
                'brands' => $brands ?? collect(),
                'businesses' => $businesses ?? collect(),
                'products' => $products ?? collect(),
                'campaigns' => $campaigns ?? collect(),
            ])
        </form>
    </x-modal>
@endif

{{-- Modal ubah data prospek per baris pada tabel --}}
@if (isset($leads))
    @foreach ($leads as $leadItem)
        <x-modal
            id="modal-ubah-lead-{{ $leadItem->id }}"
            title="Ubah Prospek — {{ $leadItem->name }}"
            description="Perbarui informasi profil kontak dan afiliasi produk atau kampanye."
            size="4xl"
            :autoOpen="(isset($errors) && $errors->any()) && old('_action') === 'edit_lead' && (string)old('_edit_lead_id') === (string)$leadItem->id"
        >
            <form method="POST" action="{{ route('staf_riset_data.lead.update', $leadItem) }}">
                @csrf
                @method('PUT')
                <input type="hidden" name="_action" value="edit_lead">
                <input type="hidden" name="_edit_lead_id" value="{{ $leadItem->id }}">
                @include('staf_riset_data.lead.partials.form', [
                    'lead' => $leadItem,
                    'brands' => $brands ?? collect(),
                    'businesses' => isset($businesses) ? $businesses->where('brand_id', $leadItem->brand_id) : collect(),
                    'products' => isset($products) ? $products->where('brand_id', $leadItem->brand_id) : collect(),
                    'campaigns' => isset($campaigns) ? $campaigns->where('brand_id', $leadItem->brand_id) : collect(),
                ])
            </form>
        </x-modal>
    @endforeach
@endif

{{-- Modal pencatatan perubahan izin kontak pada halaman detail --}}
@if (isset($lead) && $lead)
    <x-modal
        id="modal-ubah-lead-detail"
        title="{{ __('leads.edit_lead') }} — {{ $lead->name }}"
        description="{{ __('leads.edit_lead_desc') }}"
        size="4xl"
        :autoOpen="(isset($errors) && $errors->any()) && old('_action') === 'edit_lead_detail'"
    >
        <form method="POST" action="{{ route('staf_riset_data.lead.update', $lead) }}">
            @csrf
            @method('PUT')
            <input type="hidden" name="_action" value="edit_lead_detail">
            <input type="hidden" name="_redirect" value="detail">
            @include('staf_riset_data.lead.partials.form', [
                'lead' => $lead,
                'brands' => $brands ?? collect(),
                'businesses' => isset($businesses) ? $businesses->where('brand_id', $lead->brand_id) : collect(),
                'products' => isset($products) ? $products->where('brand_id', $lead->brand_id) : collect(),
                'campaigns' => isset($campaigns) ? $campaigns->where('brand_id', $lead->brand_id) : collect(),
            ])
        </form>
    </x-modal>

    <x-modal
        id="modal-catat-izin"
        title="{{ __('leads.record_consent_status') }}"
        description="{{ __('leads.consent_ledger_sub') }}"
        size="lg"
        :autoOpen="$errors->any() && old('_action') === 'record_consent'"
    >
        <form method="POST" action="{{ route('staf_riset_data.lead.consent.store', $lead) }}" class="space-y-4">
            @csrf
            <input type="hidden" name="_action" value="record_consent">

            @if ($errors->any() && old('_action') === 'record_consent')
                <div class="rounded-lg border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-xs text-rose-700 space-y-1">
                    <p class="font-bold">Perubahan izin belum tersimpan:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div>
                <label for="consent_channel" class="block text-xs font-semibold text-[#0F172A] mb-1">
                    Saluran Komunikasi <span class="text-rose-500">*</span>
                </label>
                <select
                    id="consent_channel"
                    name="channel"
                    required
                    class="w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none"
                >
                    <option value="whatsapp" {{ old('channel', 'whatsapp') === 'whatsapp' ? 'selected' : '' }}>WhatsApp</option>
                    <option value="email" {{ old('channel') === 'email' ? 'selected' : '' }}>Email</option>
                </select>
                @error('channel')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="consent_status" class="block text-xs font-semibold text-[#0F172A] mb-1">
                    Status Persetujuan <span class="text-rose-500">*</span>
                </label>
                <select
                    id="consent_status"
                    name="status"
                    required
                    class="w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none"
                >
                    <option value="granted" {{ old('status', 'granted') === 'granted' ? 'selected' : '' }}>Diizinkan (Opt-In Sah)</option>
                    <option value="revoked" {{ old('status') === 'revoked' ? 'selected' : '' }}>Dicabut / Menolak (Opt-Out)</option>
                    <option value="unverified" {{ old('status') === 'unverified' ? 'selected' : '' }}>Belum Terverifikasi</option>
                </select>
                @error('status')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="consent_source" class="block text-xs font-semibold text-[#0F172A] mb-1">
                    Sumber / Media Permintaan <span class="text-rose-500">*</span>
                </label>
                <input
                    type="text"
                    id="consent_source"
                    name="source"
                    list="consent-source-presets"
                    value="{{ old('source') }}"
                    required
                    placeholder="Contoh: Chat WhatsApp Masuk, Telepon Langsung, Formulir Web"
                    class="w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none"
                />
                <datalist id="consent-source-presets">
                    <option value="Chat WhatsApp Masuk"></option>
                    <option value="Telepon / Panggilan CS"></option>
                    <option value="Formulir Web / Landing Page"></option>
                    <option value="Kontrak / Surat Tertulis"></option>
                    <option value="Verifikasi Manual Staf"></option>
                    <option value="Tautan Unsubscribe / Stop"></option>
                </datalist>
                @error('source')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="consent_evidence" class="block text-xs font-semibold text-[#0F172A] mb-1">
                    Bukti Audit / Referensi <span class="text-rose-500">*</span>
                    <span class="font-normal text-[#64748B]">(Wajib saat status Diizinkan, min. 5 karakter)</span>
                </label>
                <input
                    type="text"
                    id="consent_evidence"
                    name="evidence"
                    value="{{ old('evidence') }}"
                    placeholder="Contoh: Prospek menyetujui dihubungi via chat WA tanggal 20/12/2026"
                    class="w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none"
                />
                @error('evidence')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-[#E2E8F0]">
                <button
                    type="button"
                    data-modal-close="modal-catat-izin"
                    class="px-4 py-2 rounded-lg bg-[#EAF0FF] text-xs sm:text-sm font-semibold text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors cursor-pointer"
                >
                    Batal
                </button>
                <button
                    type="submit"
                    class="px-4 py-2 rounded-lg bg-[#1D2F8C] text-white text-xs sm:text-sm font-semibold hover:bg-[#17266F] transition-colors shadow-xs cursor-pointer"
                >
                    Simpan Status Izin
                </button>
            </div>
        </form>
    </x-modal>
@endif

{{-- Modal Impor Berkas Prospek --}}
@if (isset($brands))
    <x-modal
        id="modal-impor-berkas"
        title="{{ __('leads.import_title') }}"
        description="{{ __('leads.import_subtitle') }}"
        size="2xl"
    >
        @include('staf_riset_data.lead.partials.import-modal-content')
    </x-modal>
@endif
