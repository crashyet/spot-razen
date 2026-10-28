{{-- Modal Formulir Checkout Pesanan Mandiri --}}
<x-modal
    id="modal-checkout-produk"
    title="Formulir Pemesanan Layanan"
    description="Lengkapi identitas Anda untuk penerbitan tautan pembayaran resmi dan faktur pesanan."
    size="lg"
>
    <form action="{{ route('landing.produk.checkout', $product->slug) }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label for="nama" class="block text-xs font-semibold text-slate-700">Nama Lengkap *</label>
            <input
                type="text"
                id="nama"
                name="nama"
                required
                placeholder="Contoh: Budi Santoso"
                class="mt-1.5 w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-[#1D2F8C] focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
            />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="telepon" class="block text-xs font-semibold text-slate-700">Nomor WhatsApp *</label>
                <input
                    type="text"
                    id="telepon"
                    name="telepon"
                    required
                    placeholder="Contoh: 081234567890"
                    class="mt-1.5 w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-[#1D2F8C] focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
                />
            </div>
            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700">Alamat Email *</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    required
                    placeholder="Contoh: budi@gmail.com"
                    class="mt-1.5 w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-[#1D2F8C] focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
                />
            </div>
        </div>

        @if ($product->variants && $product->variants->isNotEmpty())
            <div>
                <label for="varian_produk_id" class="block text-xs font-semibold text-slate-700">Pilihan Paket Layanan</label>
                <select
                    id="varian_produk_id"
                    name="varian_produk_id"
                    class="mt-1.5 w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:border-[#1D2F8C] focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
                >
                    @foreach ($product->variants as $variant)
                        <option value="{{ $variant->id }}">
                            {{ $variant->nama }} - Rp {{ number_format((float) $variant->harga, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
            </div>
        @endif

        <div>
            <label for="metode_pembayaran" class="block text-xs font-semibold text-slate-700">Metode Pembayaran (Duitku Gateway)</label>
            <select
                id="metode_pembayaran"
                name="metode_pembayaran"
                class="mt-1.5 w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:border-[#1D2F8C] focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
            >
                <option value="" selected>Semua Metode Pembayaran (Pilih di Portal Duitku)</option>
                <option value="BC">BCA Virtual Account</option>
                <option value="M2">Mandiri Virtual Account</option>
                <option value="BR">BRI Virtual Account</option>
                <option value="I1">BNI Virtual Account</option>
                <option value="SP">QRIS / ShopeePay</option>
            </select>
        </div>

        <div>
            <label for="catatan" class="block text-xs font-semibold text-slate-700">Catatan Khusus (Opsional)</label>
            <textarea
                id="catatan"
                name="catatan"
                rows="2"
                placeholder="Rincian kebutuhan spesifik Anda..."
                class="mt-1.5 w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-[#1D2F8C] focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
            ></textarea>
        </div>

        <div class="pt-2 flex justify-end gap-2.5">
            <button
                type="button"
                data-modal-close="modal-checkout-produk"
                class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50 cursor-pointer"
            >
                Batal
            </button>
            <button
                type="submit"
                class="rounded-xl bg-[#1D2F8C] px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#17266F] cursor-pointer"
            >
                Lanjut ke Pembayaran
            </button>
        </div>
    </form>
</x-modal>
