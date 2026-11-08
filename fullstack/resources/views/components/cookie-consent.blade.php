{{-- Komponen Banner Persetujuan Cookie & Pelacakan Iklan (AD-07) --}}
<div id="spot-cookie-banner" class="fixed bottom-4 left-4 right-4 md:left-8 md:right-auto md:max-w-xl z-50 bg-white/95 backdrop-blur-md p-5 rounded-2xl shadow-2xl border border-slate-200 text-slate-800 transition-all duration-300 transform translate-y-32 opacity-0 pointer-events-none">
    <div class="flex items-start gap-4">
        <div class="p-2.5 bg-blue-50 text-blue-700 rounded-xl flex-shrink-0">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
            </svg>
        </div>
        <div class="flex-1">
            <h4 class="font-semibold text-sm text-slate-900 mb-1">Persetujuan Privasi & Cookie</h4>
            <p class="text-xs text-slate-600 leading-relaxed mb-4">
                Kami menggunakan cookie untuk memastikan situs berjalan optimal, menganalisis interaksi pengunjung, dan mengukur performa iklan pemasaran secara bertanggung jawab (sesuai UU PDP).
            </p>
            <div id="spot-cookie-options" class="hidden mb-4 p-3 bg-slate-50 rounded-xl border border-slate-200/80 space-y-2 text-xs">
                <label class="flex items-center gap-2 cursor-not-allowed opacity-80">
                    <input type="checkbox" checked disabled class="rounded text-blue-600 focus:ring-0">
                    <span class="font-medium text-slate-800">Fungsional Esensial (Wajib)</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" id="consent-analytics" checked class="rounded text-blue-600 focus:ring-blue-500">
                    <span class="text-slate-700">Analitik Kunjungan</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" id="consent-marketing" checked class="rounded text-blue-600 focus:ring-blue-500">
                    <span class="text-slate-700">Iklan & Pelacakan Konversi</span>
                </label>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" id="btn-accept-all" class="px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white rounded-lg text-xs font-semibold shadow-sm transition">
                    Terima Semua
                </button>
                <button type="button" id="btn-customize" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-medium transition">
                    Atur Pilihan
                </button>
                <button type="button" id="btn-essential-only" class="px-3 py-2 text-slate-500 hover:text-slate-700 text-xs transition">
                    Hanya Esensial
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        const STORAGE_KEY = 'spot_cookie_consent_v1';
        const banner = document.getElementById('spot-cookie-banner');
        if (!banner) return;

        function getStoredConsent() {
            try {
                const val = localStorage.getItem(STORAGE_KEY);
                return val ? JSON.parse(val) : null;
            } catch (e) {
                return null;
            }
        }

        function saveConsent(consentObj) {
            consentObj.timestamp = new Date().toISOString();
            try {
                localStorage.setItem(STORAGE_KEY, JSON.stringify(consentObj));
            } catch (e) {}

            banner.classList.add('translate-y-32', 'opacity-0', 'pointer-events-none');
            banner.classList.remove('translate-y-0', 'opacity-100');

            // Dispatch event agar tracker atau tag manager merespons
            window.dispatchEvent(new CustomEvent('spot:consent-updated', { detail: consentObj }));
        }

        const existing = getStoredConsent();
        if (!existing) {
            setTimeout(function () {
                banner.classList.remove('translate-y-32', 'opacity-0', 'pointer-events-none');
                banner.classList.add('translate-y-0', 'opacity-100');
            }, 800);
        }

        document.getElementById('btn-accept-all')?.addEventListener('click', function () {
            saveConsent({ essential: true, analytics: true, marketing: true });
        });

        document.getElementById('btn-essential-only')?.addEventListener('click', function () {
            saveConsent({ essential: true, analytics: false, marketing: false });
        });

        const btnCustomize = document.getElementById('btn-customize');
        const optDiv = document.getElementById('spot-cookie-options');
        btnCustomize?.addEventListener('click', function () {
            if (optDiv.classList.contains('hidden')) {
                optDiv.classList.remove('hidden');
                btnCustomize.textContent = 'Simpan Pilihan';
            } else {
                saveConsent({
                    essential: true,
                    analytics: document.getElementById('consent-analytics')?.checked ?? false,
                    marketing: document.getElementById('consent-marketing')?.checked ?? false
                });
            }
        });
    })();
</script>
