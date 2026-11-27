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
    >
        <form method="POST" action="{{ route('staf_riset_data.lead.consent.store', $lead) }}" class="space-y-4">
            @csrf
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
                    <option value="whatsapp">WhatsApp</option>
                    <option value="email">Email</option>
                </select>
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
                    <option value="granted">Diizinkan (Opt-In Sah)</option>
                    <option value="revoked">Dicabut / Menolak (Opt-Out)</option>
                    <option value="unverified">Belum Terverifikasi</option>
                </select>
            </div>

            <div>
                <label for="consent_source" class="block text-xs font-semibold text-[#0F172A] mb-1">
                    Sumber / Media Permintaan <span class="text-rose-500">*</span>
                </label>
                <input
                    type="text"
                    id="consent_source"
                    name="source"
                    required
                    placeholder="Contoh: Chat WhatsApp Masuk, Telepon Langsung, Formulir Web"
                    class="w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none"
                />
            </div>

            <div>
                <label for="consent_evidence" class="block text-xs font-semibold text-[#0F172A] mb-1">
                    Bukti Audit / Referensi
                </label>
                <input
                    type="text"
                    id="consent_evidence"
                    name="evidence"
                    placeholder="Nomor tiket, referensi pesan, atau ringkasan bukti persetujuan..."
                    class="w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none"
                />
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
