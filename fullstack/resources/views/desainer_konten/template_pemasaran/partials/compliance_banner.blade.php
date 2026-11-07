@if($template->status_kepatuhan === 'flagged')
    <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-800 space-y-1.5 shadow-xs">
        <div class="flex items-center gap-2 font-bold text-rose-900">
            <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <span>Peringatan Kebijakan Iklan (LP-08)</span>
        </div>
        <p class="leading-relaxed">
            Materi ini mengandung klaim berlebihan atau melanggar kebijakan periklanan. Publikasi halaman <strong>DIBLOKIR</strong> sampai klaim diperbaiki atau dispensasi resmi dicatat oleh pemilik produk.
        </p>
        <div class="pt-0.5">
            <a href="{{ route('desainer_konten.kepatuhan_konten.show', $template) }}" class="font-bold underline text-rose-900 hover:text-rose-700">
                Buka Laporan Audit Kepatuhan & Formulir Dispensasi ↗
            </a>
        </div>
    </div>
@endif

