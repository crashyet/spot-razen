{{-- Tabel daftar brand binaan internal --}}
<div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm text-[#0F172A]">
            <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[11px] font-bold uppercase tracking-wider text-[#64748B]">
                <tr>
                    <th class="px-4 py-3">Brand</th>
                    <th class="px-4 py-3">Perusahaan / Legalitas</th>
                    <th class="px-4 py-3">Kontak & Domain</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0]">
                @forelse ($brands as $brand)
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        {{-- Kolom Brand --}}
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div class="h-9 w-9 rounded-lg border border-[#E2E8F0] bg-white flex items-center justify-center shrink-0 overflow-hidden shadow-2xs">
                                    @if ($brand->logo_url)
                                        <img src="{{ $brand->logo_url }}" alt="{{ $brand->name }}" class="h-full w-full object-contain p-1" />
                                    @else
                                        <span class="text-xs font-bold" style="color: {{ $brand->primary_color ?? '#1D2F8C' }}">
                                            {{ strtoupper(substr($brand->name, 0, 2)) }}
                                        </span>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <div class="font-semibold text-[#0F172A] truncate flex items-center gap-1.5">
                                        <span class="h-2 w-2 rounded-full shrink-0" style="background-color: {{ $brand->primary_color ?? '#1D2F8C' }}"></span>
                                        {{ $brand->name }}
                                    </div>
                                    <div class="text-[11px] text-[#64748B] font-mono truncate">
                                        {{ $brand->slug }}
                                    </div>
                                </div>
                            </div>
                        </td>

                        {{-- Kolom Perusahaan / Legalitas --}}
                        <td class="px-4 py-3 text-xs">
                            <div class="font-medium text-[#0F172A]">{{ $brand->company_name ?? '—' }}</div>
                            <div class="text-[11px] text-[#64748B]">NIB: {{ $brand->nib ?? '—' }}</div>
                        </td>

                        {{-- Kolom Kontak & Domain --}}
                        <td class="px-4 py-3 text-xs">
                            @if ($brand->domain)
                                <div class="font-mono text-[11px] text-[#1D2F8C]">{{ $brand->domain }}</div>
                            @endif
                            <div class="text-[11px] text-[#64748B]">
                                WA: {{ $brand->whatsapp_number ?? '—' }}
                            </div>
                        </td>

                        {{-- Kolom Status --}}
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('super_admin.brand.toggle-status', $brand->slug) }}" class="inline" data-confirm="Ubah status brand {{ $brand->name }}?">
                                @csrf
                                @method('PATCH')
                                <button
                                    type="submit"
                                    class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded text-[11px] font-semibold transition cursor-pointer {{ $brand->is_active ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'bg-slate-100 text-[#64748B] hover:bg-slate-200' }}"
                                >
                                    <span class="h-1.5 w-1.5 rounded-full {{ $brand->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                    {{ $brand->is_active ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </form>
                        </td>

                        {{-- Kolom Aksi --}}
                        <td class="px-4 py-3 text-center">
                            <div class="inline-flex items-center justify-center gap-1.5">
                                <a
                                    href="{{ route('super_admin.brand.show', $brand->slug) }}"
                                    class="px-2.5 py-1 text-xs font-medium rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors"
                                >
                                    Detail
                                </a>
                                <button
                                    type="button"
                                    data-modal-open="modal-ubah-brand-{{ $brand->slug }}"
                                    class="px-2.5 py-1 text-xs font-medium rounded-lg bg-[#EAF0FF] text-[#1D2F8C] hover:bg-[#d5e2ff] transition-colors cursor-pointer"
                                >
                                    Ubah
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-10 text-center text-[#64748B]">
                            Belum ada brand yang terdaftar dalam sistem.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($brands->hasPages())
        <div class="px-4 py-3 border-t border-[#E2E8F0]">
            {{ $brands->links() }}
        </div>
    @endif
</div>
