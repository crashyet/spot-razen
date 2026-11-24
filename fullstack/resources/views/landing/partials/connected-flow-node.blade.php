{{-- RazenFlow Connected Flow Node — Ikon Asli 3 Baling-Baling Terhubung --}}
<div id="flow-node-element" class="absolute top-0 left-0 pointer-events-none opacity-0 transition-opacity duration-300 z-[5] will-change-transform" aria-hidden="true">
    <div class="-translate-x-1/2 -translate-y-1/2">
        <svg class="w-9 h-9 sm:w-10 sm:h-10 drop-shadow-[0_2px_12px_rgba(0,109,255,0.45)]" viewBox="0 0 36 36" fill="none" role="presentation">
            {{-- Lingkaran Luar & Halo Stabil (Tidak Berputar) --}}
            <circle cx="18" cy="18" r="16" stroke="#006dff" stroke-width="1.5" stroke-opacity="0.3" fill="#f0f4fe" fill-opacity="0.95" />
            <circle cx="18" cy="18" r="11" stroke="#006dff" stroke-width="2" fill="#ffffff" />
            {{-- 3 Baling-Baling Terhubung ke Titik Pusat (Poros Rotasi 360 Derajat) --}}
            <g id="flow-node-propeller">
                {{-- Titik Pusat Jaringan Poros Rotasi --}}
                <circle cx="18" cy="18" r="4" fill="#006dff" />
                {{-- 3 Titik Satelit Terhubung --}}
                <circle cx="18" cy="7" r="2.2" fill="#006dff" />
                <circle cx="8" cy="24" r="2.2" fill="#006dff" />
                <circle cx="28" cy="24" r="2.2" fill="#006dff" />
                {{-- Garis Hubung Aliran --}}
                <path d="M18 14V9 M14 20L10 23 M22 20L26 23" stroke="#006dff" stroke-width="1.4" stroke-linecap="round" />
            </g>
        </svg>
    </div>
</div>
