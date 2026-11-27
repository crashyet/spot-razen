{{-- Modal Form Pencatatan Komunikasi Manual Prospek --}}
<x-modal
    id="modal-catat-komunikasi"
    title="Pencatatan Komunikasi Manual"
    description="Catat detail komunikasi, hasil interaksi, dan rencana tindak lanjut dengan prospek."
    size="2xl"
    :autoOpen="$errors->any()"
>
    <form method="POST" action="{{ route('staf_cs_sales.komunikasi.store') }}" class="space-y-4">
        @csrf

        {{-- Pilih Prospek --}}
        <div>
            <label for="lead_id" class="block text-xs font-semibold text-[#0F172A] mb-1">
                Prospek / Lead <span class="text-rose-500">*</span>
            </label>
            <select name="lead_id" id="lead_id" required class="w-full text-xs sm:text-sm px-3 py-2 rounded-xl border border-[#CBD5E1] bg-white text-[#0F172A] focus:outline-none focus:border-[#1D2F8C]">
                <option value="">-- Pilih Prospek --</option>
                @foreach ($leads as $ld)
                    <option value="{{ $ld->id }}" {{ old('lead_id') == $ld->id ? 'selected' : '' }}>
                        {{ $ld->name }} ({{ $ld->brand->name }})
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Kanal dan Tanggal Interaksi --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label for="modal_interaction_type" class="block text-xs font-semibold text-[#0F172A] mb-1">
                    Kanal Komunikasi <span class="text-rose-500">*</span>
                </label>
                <select name="interaction_type" id="modal_interaction_type" required class="w-full text-xs sm:text-sm px-3 py-2 rounded-xl border border-[#CBD5E1] bg-white text-[#0F172A] focus:outline-none focus:border-[#1D2F8C]">
                    <option value="phone_call">Panggilan Telepon</option>
                    <option value="whatsapp_manual">WhatsApp Manual</option>
                    <option value="meeting_online">Meeting Online</option>
                    <option value="meeting_offline">Tatap Muka Langsung</option>
                    <option value="email_manual">Email Manual</option>
                    <option value="other">Kanal Lainnya</option>
                </select>
            </div>

            <div>
                <label for="interaction_date" class="block text-xs font-semibold text-[#0F172A] mb-1">
                    Waktu Interaksi <span class="text-rose-500">*</span>
                </label>
                <input
                    type="datetime-local"
                    name="interaction_date"
                    id="interaction_date"
                    value="{{ old('interaction_date', now()->format('Y-m-d\TH:i')) }}"
                    required
                    class="w-full text-xs sm:text-sm px-3 py-2 rounded-xl border border-[#CBD5E1] bg-white text-[#0F172A] focus:outline-none focus:border-[#1D2F8C]"
                >
            </div>
        </div>

        {{-- Kontak Personil --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label for="contact_person_name" class="block text-xs font-semibold text-[#0F172A] mb-1">Nama Kontak Prospek</label>
                <input type="text" name="contact_person_name" id="contact_person_name" value="{{ old('contact_person_name') }}" placeholder="Nama PIC" class="w-full text-xs sm:text-sm px-3 py-2 rounded-xl border border-[#CBD5E1] bg-white text-[#0F172A] focus:outline-none focus:border-[#1D2F8C]">
            </div>
            <div>
                <label for="contact_person_role" class="block text-xs font-semibold text-[#0F172A] mb-1">Jabatan PIC</label>
                <input type="text" name="contact_person_role" id="contact_person_role" value="{{ old('contact_person_role') }}" placeholder="Misal: Purchasing / Owner" class="w-full text-xs sm:text-sm px-3 py-2 rounded-xl border border-[#CBD5E1] bg-white text-[#0F172A] focus:outline-none focus:border-[#1D2F8C]">
            </div>
        </div>

        {{-- Ringkasan dan Sentimen --}}
        <div>
            <div class="flex items-center justify-between mb-1">
                <label for="summary" class="block text-xs font-semibold text-[#0F172A]">
                    Ringkasan Pembicaraan / Catatan Komunikasi <span class="text-rose-500">*</span>
                </label>
                @if(isset($balasanCepat) && $balasanCepat->isNotEmpty())
                    <div class="flex items-center gap-1.5">
                        <label for="pilih-balasan-cepat" class="text-[11px] text-[#64748B]">Balasan Cepat:</label>
                        <select id="pilih-balasan-cepat" class="text-[11px] px-2 py-1 rounded-lg border border-[#CBD5E1] bg-white text-[#1D2F8C] font-medium">
                            <option value="">-- Pilih Balasan Cepat --</option>
                            @foreach($balasanCepat as $bc)
                                <option value="{{ $bc->id }}" data-isi="{{ $bc->isi_pesan }}">{{ $bc->judul }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
            </div>
            <textarea name="summary" id="summary" rows="3" required placeholder="Catat poin penting pembicaraan dengan prospek..." class="w-full text-xs sm:text-sm px-3 py-2 rounded-xl border border-[#CBD5E1] bg-white text-[#0F172A] focus:outline-none focus:border-[#1D2F8C]">{{ old('summary') }}</textarea>
        </div>

        <div>
            <label for="modal_prospect_sentiment" class="block text-xs font-semibold text-[#0F172A] mb-1">
                Sentimen Respon Prospek <span class="text-rose-500">*</span>
            </label>
            <select name="prospect_sentiment" id="modal_prospect_sentiment" required class="w-full text-xs sm:text-sm px-3 py-2 rounded-xl border border-[#CBD5E1] bg-white text-[#0F172A] focus:outline-none focus:border-[#1D2F8C]">
                <option value="positive" {{ old('prospect_sentiment') === 'positive' ? 'selected' : '' }}>Positif / Tertarik</option>
                <option value="very_positive" {{ old('prospect_sentiment') === 'very_positive' ? 'selected' : '' }}>Sangat Positif / Antusias</option>
                <option value="neutral" {{ old('prospect_sentiment', 'neutral') === 'neutral' ? 'selected' : '' }}>Netral</option>
                <option value="hesitant" {{ old('prospect_sentiment') === 'hesitant' ? 'selected' : '' }}>Ragu / Memerlukan Penjelasan Lebih Lanjut</option>
                <option value="negative" {{ old('prospect_sentiment') === 'negative' ? 'selected' : '' }}>Negatif / Belum Tertarik</option>
            </select>
        </div>

        {{-- Rencana Tindak Lanjut --}}
        <div class="p-3.5 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] space-y-3">
            <span class="text-xs font-bold text-[#0F172A] block">Rencana Tindak Lanjut (Follow-up)</span>
            <div>
                <input type="text" name="next_action" value="{{ old('next_action') }}" placeholder="Aksi berikutnya (misal: Kirim revisi rincian harga)" class="w-full text-xs px-3 py-2 rounded-xl border border-[#CBD5E1] bg-white mb-2 text-[#0F172A] focus:outline-none focus:border-[#1D2F8C]">
                <div class="flex items-center gap-2">
                    <label for="modal_next_follow_up_date" class="text-[11px] text-[#64748B] whitespace-nowrap">Jadwal Tanggal:</label>
                    <input type="date" name="next_follow_up_date" id="modal_next_follow_up_date" value="{{ old('next_follow_up_date') }}" class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-[#CBD5E1] bg-white text-[#0F172A] focus:outline-none focus:border-[#1D2F8C]">
                </div>
            </div>
        </div>

        {{-- Footer Aksi Modal --}}
        <div class="flex items-center justify-end gap-2.5 pt-4 border-t border-[#E2E8F0]">
            <button
                type="button"
                data-action="close-modal"
                data-target="modal-catat-komunikasi"
                data-modal-close="modal-catat-komunikasi"
                class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-[#64748B] text-xs font-semibold transition-colors cursor-pointer"
            >
                Batal
            </button>
            <button
                type="submit"
                class="px-4.5 py-2 rounded-xl bg-[#1D2F8C] hover:bg-[#152369] text-white text-xs font-semibold transition-colors shadow-xs cursor-pointer"
            >
                Simpan Catatan
            </button>
        </div>
    </form>
</x-modal>
