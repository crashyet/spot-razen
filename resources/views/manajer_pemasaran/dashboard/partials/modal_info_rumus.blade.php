<x-modal id="modal-info-rumus" title="Informasi Formula Indikator Bisnis">
    <div class="space-y-4 text-xs text-slate-700 leading-relaxed">
        <div class="p-3 bg-blue-50/60 border border-blue-100 rounded-lg">
            <h4 class="font-bold text-slate-900 text-sm mb-1">Prinsip Akurasi Data Smart Service</h4>
            <p class="text-slate-600">
                Sistem hanya menyajikan angka yang bersumber dari data valid dan dapat dipertanggungjawabkan. Indikator yang membutuhkan data transaksi pembayaran riil tidak akan menampilkan angka estimasi atau angka nol yang menyesatkan.
            </p>
        </div>

        <div class="space-y-3">
            <div class="border-b border-slate-100 pb-2.5">
                <span class="font-bold text-slate-900 block">1. CPL (Cost Per Lead / Biaya Per Prospek)</span>
                <p class="text-slate-600 mt-0.5">Rumus: <code class="bg-slate-100 px-1 py-0.5 rounded text-[11px]">Total Anggaran Kampanye / Total Prospek</code></p>
                <p class="text-[11px] text-slate-500 mt-1">Dihitung otomatis berdasarkan alokasi anggaran kampanye aktif dibagi jumlah prospek yang terdaftar.</p>
            </div>

            <div class="border-b border-slate-100 pb-2.5">
                <span class="font-bold text-slate-900 block">2. CAC (Customer Acquisition Cost / Biaya Akuisisi Pelanggan)</span>
                <p class="text-slate-600 mt-0.5">Rumus: <code class="bg-slate-100 px-1 py-0.5 rounded text-[11px]">Total Biaya Akuisisi / Jumlah Pelanggan Terealisasi</code></p>
                <p class="text-[11px] text-amber-700 mt-1 font-medium">Status: Menunggu integrasi modul transaksi pembayaran riil.</p>
            </div>

            <div>
                <span class="font-bold text-slate-900 block">3. ROAS (Return On Ad Spend / Imbal Hasil Iklan)</span>
                <p class="text-slate-600 mt-0.5">Rumus: <code class="bg-slate-100 px-1 py-0.5 rounded text-[11px]">Total Omzet Pembayaran Nyata / Total Biaya Iklan</code></p>
                <p class="text-[11px] text-amber-700 mt-1 font-medium">Status: Menunggu integrasi penerimaan pembayaran riil. Nilai estimasi penawaran proposal solusi tidak disamakan dengan omzet penerimaan kas.</p>
            </div>
        </div>

        <div class="pt-2 flex justify-end">
            <button
                type="button"
                data-modal-close="modal-info-rumus"
                class="px-4 py-2 text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg transition-colors"
            >
                Tutup Informasi
            </button>
        </div>
    </div>
</x-modal>
