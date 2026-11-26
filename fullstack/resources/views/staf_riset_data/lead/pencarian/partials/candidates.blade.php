{{-- Antrean Tinjau Hasil Pencarian Calon Prospek --}}
<div class="bg-white rounded-xl border border-[#E2E8F0] overflow-hidden shadow-xs">
    <form action="{{ route('staf_riset_data.lead.pencarian.import') }}" method="POST" id="importCandidatesForm">
        @csrf
        <div class="p-4 border-b border-[#E2E8F0] bg-[#F8FAFC] flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <input
                    type="checkbox"
                    id="selectAllCandidates"
                    class="rounded border-[#CBD5E1] text-[#1D2F8C] focus:ring-[#1D2F8C] h-4 w-4 cursor-pointer"
                />
                <label for="selectAllCandidates" class="text-xs font-semibold text-[#0F172A] cursor-pointer">
                    {{ __('leads.select_all') }}
                </label>
            </div>
            <div class="flex items-center gap-2">
                <button
                    type="submit"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700 transition shadow-xs cursor-pointer"
                >
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>{{ __('leads.btn_import_selected') }}</span>
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-[#0F172A]">
                <thead class="bg-[#F8FAFC] text-[10px] font-bold text-[#64748B] uppercase tracking-wider border-b border-[#E2E8F0]">
                    <tr>
                        <th class="p-3 w-10 text-center">#</th>
                        <th class="p-3">Nama Bisnis & Kategori</th>
                        <th class="p-3">Lokasi / Alamat</th>
                        <th class="p-3">Kontak & Telepon</th>
                        <th class="p-3">Rating & Ulasan</th>
                        <th class="p-3">Penyedia</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse ($candidates as $cand)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="p-3 text-center">
                                <input
                                    type="checkbox"
                                    name="candidate_ids[]"
                                    value="{{ $cand->id }}"
                                    class="candidate-checkbox rounded border-[#CBD5E1] text-[#1D2F8C] focus:ring-[#1D2F8C] h-4 w-4 cursor-pointer"
                                />
                            </td>
                            <td class="p-3">
                                <p class="font-bold text-[#0F172A] text-sm">{{ $cand->nama_bisnis }}</p>
                                <span class="inline-block mt-0.5 text-[11px] px-2 py-0.5 rounded-md bg-slate-100 text-[#64748B] border border-slate-200">
                                    {{ $cand->kategori ?: 'Bisnis Komersial' }}
                                </span>
                            </td>
                            <td class="p-3 max-w-xs whitespace-normal break-words">
                                <p class="text-[#0F172A] font-semibold">{{ $cand->kota ?: '—' }}</p>
                                <p class="text-[#64748B] text-[11px] mt-0.5">{{ $cand->alamat ?: '—' }}</p>
                            </td>
                            <td class="p-3">
                                <p class="font-semibold font-mono text-[#0F172A]">{{ $cand->telepon ?: '—' }}</p>
                                @if ($cand->situs_web)
                                    <a href="{{ $cand->situs_web }}" target="_blank" rel="noopener noreferrer" class="text-[11px] text-[#1D2F8C] hover:underline flex items-center gap-1 mt-0.5">
                                        <span>Situs Web</span>
                                        <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                        </svg>
                                    </a>
                                @endif
                            </td>
                            <td class="p-3">
                                @if ($cand->rating)
                                    <div class="flex items-center gap-1">
                                        <span class="text-amber-500 font-bold flex items-center gap-0.5">
                                            <svg class="w-3.5 h-3.5 fill-current text-amber-400" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                            </svg>
                                            {{ number_format($cand->rating, 1) }}
                                        </span>
                                        <span class="text-[#64748B] text-[11px]">({{ $cand->total_ulasan }} {{ __('leads.reviews') }})</span>
                                    </div>
                                @else
                                    <span class="text-[#94A3B8] text-[11px]">—</span>
                                @endif
                            </td>
                            <td class="p-3">
                                <span class="text-[11px] font-mono uppercase px-2 py-0.5 rounded bg-[#EAF0FF] text-[#1D2F8C] border border-[#CBD5E1]/40">
                                    {{ $cand->penyedia }}
                                </span>
                            </td>
                            <td class="p-3 text-center">
                                <div class="inline-flex items-center justify-center">
                                    <button type="submit" form="ignoreCandidateForm-{{ $cand->id }}" class="text-[#94A3B8] hover:text-rose-600 transition p-1 rounded hover:bg-rose-50 cursor-pointer" title="Abaikan Calon Prospek">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-[#64748B]">
                                <div class="max-w-sm mx-auto space-y-2">
                                    <svg class="h-10 w-10 text-[#CBD5E1] mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                    </svg>
                                    <p class="font-medium text-[#0F172A] text-sm">{{ __('leads.no_candidates') }}</p>
                                    <p class="text-xs text-[#64748B]">Gunakan formulir pencarian di atas untuk menemukan data bisnis publik melalui Google Places API.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($candidates->hasPages())
            <div class="p-4 border-t border-[#E2E8F0]">
                {{ $candidates->links() }}
            </div>
        @endif
    </form>

    {{-- Hidden Form untuk Tombol Abaikan Per Item --}}
    @foreach ($candidates as $cand)
        <form id="ignoreCandidateForm-{{ $cand->id }}" action="{{ route('staf_riset_data.lead.pencarian.ignore', $cand) }}" method="POST" class="hidden">
            @csrf
        </form>
    @endforeach
</div>
