@php
    $isEdit = isset($lead) && $lead !== null;
    $prefix = $prefix ?? ($isEdit ? "edit-lead-{$lead->id}-" : 'create-lead-');
@endphp

{{-- Formulir terpadu penambahan dan pembaruan data prospek lead --}}
<div class="space-y-4 text-xs sm:text-sm">
    {{-- Kelompok input informasi dasar: brand, perusahaan, nama, jabatan --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
        @if (! $isEdit)
            <div>
                <label for="{{ $prefix }}brand_id" class="block text-xs font-semibold text-[#0F172A] mb-1">
                    Brand Binaan <span class="text-rose-500">*</span>
                </label>
                <select id="{{ $prefix }}brand_id" name="brand_id" required class="w-full h-10 rounded-lg border @error('brand_id') border-rose-300 @else border-[#E2E8F0] @enderror bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none">
                    <option value="">Pilih Brand</option>
                    @foreach ($brands as $b)
                        <option value="{{ $b->id }}" {{ (string) old('brand_id', $lead->brand_id ?? '') === (string) $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                    @endforeach
                </select>
                @error('brand_id') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
        @endif

        <div class="{{ $isEdit ? 'sm:col-span-2' : '' }}">
            <label for="{{ $prefix }}business_id" class="block text-xs font-semibold text-[#0F172A] mb-1">Perusahaan / Badan Usaha (Opsional)</label>
            <select id="{{ $prefix }}business_id" name="business_id" class="w-full h-10 rounded-lg border @error('business_id') border-rose-300 @else border-[#E2E8F0] @enderror bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none">
                <option value="">Individu / Tanpa Perusahaan</option>
                @foreach ($businesses as $biz)
                    <option value="{{ $biz->id }}" {{ (string) old('business_id', $lead->business_id ?? '') === (string) $biz->id ? 'selected' : '' }}>{{ $biz->name }} ({{ $biz->city ?: 'Kota -' }})</option>
                @endforeach
            </select>
            @error('business_id') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
        <div>
            <label for="{{ $prefix }}name" class="block text-xs font-semibold text-[#0F172A] mb-1">Nama Lengkap Kontak <span class="text-rose-500">*</span></label>
            <input type="text" id="{{ $prefix }}name" name="name" value="{{ old('name', $lead->name ?? '') }}" required placeholder="Nama kontak person..." class="w-full h-10 rounded-lg border @error('name') border-rose-300 @else border-[#E2E8F0] @enderror bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none" />
            @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="{{ $prefix }}job_title" class="block text-xs font-semibold text-[#0F172A] mb-1">Jabatan / Peran</label>
            <input type="text" id="{{ $prefix }}job_title" name="job_title" value="{{ old('job_title', $lead->job_title ?? '') }}" placeholder="Owner, Direktur, Purchasing, Manager..." class="w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none" />
        </div>
    </div>

    {{-- Kelompok input kontak: telepon, email, domisili --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
        <div>
            <label for="{{ $prefix }}phone" class="block text-xs font-semibold text-[#0F172A] mb-1">Nomor WhatsApp / Ponsel</label>
            <input type="text" id="{{ $prefix }}phone" name="phone" value="{{ old('phone', $lead->phone ?? '') }}" placeholder="08123456789 atau +62812..." class="w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none font-mono" />
        </div>
        <div>
            <label for="{{ $prefix }}email" class="block text-xs font-semibold text-[#0F172A] mb-1">Alamat Email</label>
            <input type="email" id="{{ $prefix }}email" name="email" value="{{ old('email', $lead->email ?? '') }}" placeholder="prospek@domain.com" class="w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none font-mono" />
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
        <div>
            <label for="{{ $prefix }}city" class="block text-xs font-semibold text-[#0F172A] mb-1">Kota Domisili</label>
            <input type="text" id="{{ $prefix }}city" name="city" value="{{ old('city', $lead->city ?? '') }}" placeholder="Contoh: Surabaya" class="w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none" />
        </div>
        <div class="sm:col-span-2">
            <label for="{{ $prefix }}address" class="block text-xs font-semibold text-[#0F172A] mb-1">Alamat Lengkap</label>
            <input type="text" id="{{ $prefix }}address" name="address" value="{{ old('address', $lead->address ?? '') }}" placeholder="Jalan, nomor, kompleks..." class="w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none" />
        </div>
    </div>

    {{-- Kelompok input relasi: produk minat dan kampanye --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
        <div>
            <label for="{{ $prefix }}product_id" class="block text-xs font-semibold text-[#0F172A] mb-1">Produk Minat (Opsional)</label>
            <select id="{{ $prefix }}product_id" name="product_id" class="w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none">
                <option value="">Belum Ditentukan</option>
                @foreach ($products as $prod)
                    <option value="{{ $prod->id }}" {{ (string) old('product_id', $lead->product_id ?? '') === (string) $prod->id ? 'selected' : '' }}>{{ $prod->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="{{ $prefix }}campaign_id" class="block text-xs font-semibold text-[#0F172A] mb-1">Kampanye Asal (Opsional)</label>
            <select id="{{ $prefix }}campaign_id" name="campaign_id" class="w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none">
                <option value="">Input Manual / Tanpa Kampanye</option>
                @foreach ($campaigns as $camp)
                    <option value="{{ $camp->id }}" {{ (string) old('campaign_id', $lead->campaign_id ?? '') === (string) $camp->id ? 'selected' : '' }}>{{ $camp->name }} ({{ $camp->channel }})</option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- Blok asal sumber & izin kontak awal saat pendaftaran --}}
    @if (! $isEdit)
        <div class="p-3.5 bg-slate-50 rounded-xl border border-[#E2E8F0] space-y-3">
            <span class="text-xs font-bold text-[#0F172A] block uppercase tracking-wider">Catatan Asal Sumber & Dasar Penggunaan Data</span>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="{{ $prefix }}source_type" class="block text-xs font-semibold text-[#0F172A] mb-1">Jenis Sumber Data <span class="text-rose-500">*</span></label>
                    <select id="{{ $prefix }}source_type" name="source_type" required class="w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none">
                        <option value="manual_input" {{ old('source_type') === 'manual_input' ? 'selected' : '' }}>Input Manual Staf Riset</option>
                        <option value="campaign_inbound" {{ old('source_type') === 'campaign_inbound' ? 'selected' : '' }}>Inbound Form Kampanye</option>
                        <option value="public_directory" {{ old('source_type') === 'public_directory' ? 'selected' : '' }}>Direktori Bisnis Publik</option>
                        <option value="referral" {{ old('source_type') === 'referral' ? 'selected' : '' }}>Referral / Pertemuan Bisnis</option>
                    </select>
                </div>
                <div>
                    <label for="{{ $prefix }}legal_basis" class="block text-xs font-semibold text-[#0F172A] mb-1">Dasar Penggunaan Data <span class="text-rose-500">*</span></label>
                    <select id="{{ $prefix }}legal_basis" name="legal_basis" required class="w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none">
                        <option value="legitimate_interest" {{ old('legal_basis') === 'legitimate_interest' ? 'selected' : '' }}>Kepentingan Bisnis Sah (B2B Legitimate Interest)</option>
                        <option value="consent" {{ old('legal_basis') === 'consent' ? 'selected' : '' }}>Persetujuan Eksplisit Kontak (Consent)</option>
                        <option value="public_data" {{ old('legal_basis') === 'public_data' ? 'selected' : '' }}>Data Kontak Publik Perusahaan</option>
                        <option value="contract" {{ old('legal_basis') === 'contract' ? 'selected' : '' }}>Pra-Kontrak / Penawaran Kerjasama</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="{{ $prefix }}reference_name" class="block text-xs font-semibold text-[#0F172A] mb-1">Nama Referensi / Rujukan Asal</label>
                <input type="text" id="{{ $prefix }}reference_name" name="reference_name" value="{{ old('reference_name') }}" placeholder="Contoh: Kartu Nama Expo 2026, URL Profil Direktori..." class="w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 pt-1">
                <div>
                    <label for="{{ $prefix }}whatsapp_consent_status" class="block text-xs font-semibold text-[#0F172A] mb-1">Izin Kontak WhatsApp <span class="text-rose-500">*</span></label>
                    <select id="{{ $prefix }}whatsapp_consent_status" name="whatsapp_consent_status" required class="w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none">
                        <option value="unverified" {{ old('whatsapp_consent_status') === 'unverified' ? 'selected' : '' }}>Belum Diverifikasi (Perlu Izin)</option>
                        <option value="granted" {{ old('whatsapp_consent_status') === 'granted' ? 'selected' : '' }}>Sah / Diizinkan (Opt-In)</option>
                        <option value="revoked" {{ old('whatsapp_consent_status') === 'revoked' ? 'selected' : '' }}>Ditolak / Dicabut (Opt-Out)</option>
                    </select>
                </div>
                <div>
                    <label for="{{ $prefix }}email_consent_status" class="block text-xs font-semibold text-[#0F172A] mb-1">Izin Kontak Email <span class="text-rose-500">*</span></label>
                    <select id="{{ $prefix }}email_consent_status" name="email_consent_status" required class="w-full h-10 rounded-lg border border-[#E2E8F0] bg-white px-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none">
                        <option value="unverified" {{ old('email_consent_status') === 'unverified' ? 'selected' : '' }}>Belum Diverifikasi</option>
                        <option value="granted" {{ old('email_consent_status') === 'granted' ? 'selected' : '' }}>Sah / Diizinkan</option>
                        <option value="revoked" {{ old('email_consent_status') === 'revoked' ? 'selected' : '' }}>Ditolak / Dicabut</option>
                    </select>
                </div>
            </div>
        </div>
    @endif

    {{-- Catatan prospek --}}
    <div>
        <label for="{{ $prefix }}notes" class="block text-xs font-semibold text-[#0F172A] mb-1">Catatan Prospek</label>
        <textarea id="{{ $prefix }}notes" name="notes" rows="2" placeholder="Catatan kebutuhan prospek, preferensi komunikasi..." class="w-full rounded-lg border border-[#E2E8F0] bg-white p-3 text-xs sm:text-sm text-[#0F172A] focus:border-[#1D2F8C] focus:ring-1 focus:ring-[#1D2F8C] focus:outline-none">{{ old('notes', $lead->notes ?? '') }}</textarea>
    </div>

    {{-- Tombol aksi formulir --}}
    <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-[#E2E8F0]">
        @if ($isEdit)
            <button type="button" data-modal-close="modal-ubah-lead-{{ $lead->id }}" class="px-4 py-2 rounded-lg bg-[#EAF0FF] text-xs sm:text-sm font-semibold text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors cursor-pointer">
                Batal
            </button>
        @else
            <button type="button" data-modal-close="modal-tambah-lead" class="px-4 py-2 rounded-lg bg-[#EAF0FF] text-xs sm:text-sm font-semibold text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors cursor-pointer">
                Batal
            </button>
        @endif
        <button type="submit" class="px-4 py-2 rounded-lg bg-[#1D2F8C] text-white text-xs sm:text-sm font-semibold hover:bg-[#17266F] transition-colors shadow-xs cursor-pointer">
            {{ $isEdit ? 'Simpan Perubahan' : 'Daftarkan Prospek' }}
        </button>
    </div>
</div>
