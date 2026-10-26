{{-- Modal dialog peninjauan dan pemilihan prospek utama penggabungan --}}
@foreach ($duplicates as $dup)
    @if ($dup->status === 'pending')
        <x-modal
            id="modal-review-dup-{{ $dup->id }}"
            title="Tinjau & Gabungkan Prospek Duplikat"
            description="Pilih salah satu prospek sebagai data utama. Riwayat sumber dan bukti persetujuan dari kedua prospek akan disatukan."
            size="3xl"
        >
            <form method="POST" action="{{ route('staf_riset_data.duplikat.merge', $dup) }}" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- Opsi Jadikan Lead A Utama --}}
                    <label class="relative flex flex-col p-4 rounded-xl border-2 border-[#E2E8F0] hover:border-[#1D2F8C] cursor-pointer transition has-checked:border-[#1D2F8C] has-checked:bg-[#EAF0FF]/30">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-[#1D2F8C] uppercase tracking-wider">Pilihan Utama: Prospek A</span>
                            <input type="radio" name="primary_lead_id" value="{{ $dup->lead->id }}" required class="text-[#1D2F8C] focus:ring-[#1D2F8C]">
                        </div>
                        <div class="mt-2 text-xs space-y-1">
                            <div class="font-bold text-sm text-[#0F172A]">{{ $dup->lead->name }}</div>
                            <div class="text-[#64748B]">Perusahaan: {{ $dup->lead->business ? $dup->lead->business->name : 'Individu' }}</div>
                            <div class="text-[#64748B]">Ponsel: {{ $dup->lead->phone ?: '—' }}</div>
                            <div class="text-[#64748B]">Email: {{ $dup->lead->email ?: '—' }}</div>
                            <div class="text-[#64748B]">Kota: {{ $dup->lead->city ?: '—' }}</div>
                        </div>
                    </label>

                    {{-- Opsi Jadikan Lead B Utama --}}
                    <label class="relative flex flex-col p-4 rounded-xl border-2 border-[#E2E8F0] hover:border-[#1D2F8C] cursor-pointer transition has-checked:border-[#1D2F8C] has-checked:bg-[#EAF0FF]/30">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-[#1D2F8C] uppercase tracking-wider">Pilihan Utama: Prospek B</span>
                            <input type="radio" name="primary_lead_id" value="{{ $dup->duplicateLead->id }}" required class="text-[#1D2F8C] focus:ring-[#1D2F8C]">
                        </div>
                        <div class="mt-2 text-xs space-y-1">
                            <div class="font-bold text-sm text-[#0F172A]">{{ $dup->duplicateLead->name }}</div>
                            <div class="text-[#64748B]">Perusahaan: {{ $dup->duplicateLead->business ? $dup->duplicateLead->business->name : 'Individu' }}</div>
                            <div class="text-[#64748B]">Ponsel: {{ $dup->duplicateLead->phone ?: '—' }}</div>
                            <div class="text-[#64748B]">Email: {{ $dup->duplicateLead->email ?: '—' }}</div>
                            <div class="text-[#64748B]">Kota: {{ $dup->duplicateLead->city ?: '—' }}</div>
                        </div>
                    </label>
                </div>

                <div class="p-3 bg-amber-50 rounded-lg border border-amber-200 text-xs text-amber-900 leading-relaxed">
                    <strong>Catatan Audit:</strong> Prospek sekunder akan ditandai sebagai entitas gabungan (*merged*) dan disembunyikan dari daftar aktif, namun riwayat sumber dan bukti persetujuan tetap utuh. Penggabungan dapat dibatalkan sewaktu-waktu dalam 30 hari.
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-[#E2E8F0]">
                    <button
                        type="button"
                        data-modal-close="modal-review-dup-{{ $dup->id }}"
                        class="px-4 py-2 rounded-lg bg-[#EAF0FF] text-xs sm:text-sm font-semibold text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors cursor-pointer"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        class="px-4 py-2 rounded-lg bg-[#1D2F8C] text-white text-xs sm:text-sm font-semibold hover:bg-[#17266F] transition-colors shadow-xs cursor-pointer"
                    >
                        Gabungkan Prospek
                    </button>
                </div>
            </form>
        </x-modal>
    @endif
@endforeach
