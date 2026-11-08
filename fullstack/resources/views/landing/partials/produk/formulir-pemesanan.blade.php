{{-- Modal Formulir Checkout Pesanan Mandiri (R06, R09) --}}
<x-modal
    id="modal-checkout-produk"
    title="Formulir Pemesanan Layanan"
    description="Lengkapi identitas Anda untuk penerbitan tautan pembayaran resmi dan faktur pesanan."
    size="lg"
    :auto-open="$errors->any()"
>
    <form action="{{ route('landing.produk.checkout', $product->slug) }}" method="POST" class="space-y-4">
        @csrf
        <input type="hidden" name="idempotency_key" value="{{ old('idempotency_key', (string) Str::uuid()) }}">

        @if($errors->has('produk') || $errors->has('harga'))
            <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-xs text-red-800 space-y-1">
                @error('produk') <p class="font-medium">{{ $message }}</p> @enderror
                @error('harga') <p class="font-medium">{{ $message }}</p> @enderror
            </div>
        @endif

        <div>
            <label for="nama" class="block text-xs font-semibold text-slate-700 dark:text-slate-300">Nama Lengkap *</label>
            <input
                type="text"
                id="nama"
                name="nama"
                required
                value="{{ old('nama') }}"
                placeholder="Contoh: Budi Santoso"
                class="mt-1.5 w-full rounded-xl bg-slate-50/70 dark:bg-slate-900 border {{ $errors->has('nama') ? 'border-red-400 dark:border-rose-500/80 bg-red-50/30 dark:bg-rose-950/20' : 'border-slate-200 dark:border-slate-700' }} px-3.5 py-2.5 text-sm text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:bg-white dark:focus:bg-slate-900 focus:border-[#1D2F8C] dark:focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-[#1D2F8C] dark:focus:ring-blue-500"
            />
            @error('nama')
                <p class="text-xs text-red-600 dark:text-rose-400 mt-1 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="telepon" class="block text-xs font-semibold text-slate-700 dark:text-slate-300">Nomor WhatsApp *</label>
                <input
                    type="text"
                    id="telepon"
                    name="telepon"
                    required
                    value="{{ old('telepon') }}"
                    placeholder="Contoh: 081234567890"
                    class="mt-1.5 w-full rounded-xl bg-slate-50/70 dark:bg-slate-900 border {{ $errors->has('telepon') ? 'border-red-400 dark:border-rose-500/80 bg-red-50/30 dark:bg-rose-950/20' : 'border-slate-200 dark:border-slate-700' }} px-3.5 py-2.5 text-sm text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:bg-white dark:focus:bg-slate-900 focus:border-[#1D2F8C] dark:focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-[#1D2F8C] dark:focus:ring-blue-500"
                />
                @error('telepon')
                    <p class="text-xs text-red-600 dark:text-rose-400 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 dark:text-slate-300">Alamat Email *</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    required
                    value="{{ old('email') }}"
                    placeholder="Contoh: budi@gmail.com"
                    class="mt-1.5 w-full rounded-xl bg-slate-50/70 dark:bg-slate-900 border {{ $errors->has('email') ? 'border-red-400 dark:border-rose-500/80 bg-red-50/30 dark:bg-rose-950/20' : 'border-slate-200 dark:border-slate-700' }} px-3.5 py-2.5 text-sm text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:bg-white dark:focus:bg-slate-900 focus:border-[#1D2F8C] dark:focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-[#1D2F8C] dark:focus:ring-blue-500"
                />
                @error('email')
                    <p class="text-xs text-red-600 dark:text-rose-400 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>
        </div>

        @if ($product->variants && $product->variants->isNotEmpty())
            <div>
                <label for="varian_produk_id" class="block text-xs font-semibold text-slate-700 dark:text-slate-300">Pilihan Paket Layanan</label>
                <select
                    id="varian_produk_id"
                    name="varian_produk_id"
                    class="mt-1.5 w-full rounded-xl bg-slate-50/70 dark:bg-slate-900 border {{ $errors->has('varian_produk_id') ? 'border-red-400 dark:border-rose-500/80 bg-red-50/30 dark:bg-rose-950/20' : 'border-slate-200 dark:border-slate-700' }} px-3.5 py-2.5 text-sm text-slate-800 dark:text-slate-100 focus:bg-white dark:focus:bg-slate-900 focus:border-[#1D2F8C] dark:focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-[#1D2F8C] dark:focus:ring-blue-500"
                >
                    @foreach ($product->variants as $variant)
                        <option value="{{ $variant->id }}" {{ old('varian_produk_id') == $variant->id ? 'selected' : '' }}>
                            {{ $variant->nama }} - Rp {{ number_format((float) $variant->harga, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
                @error('varian_produk_id')
                    <p class="text-xs text-red-600 dark:text-rose-400 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>
        @endif

        <div>
            <label for="metode_pembayaran" class="block text-xs font-semibold text-slate-700 dark:text-slate-300">Metode Pembayaran (Duitku Gateway)</label>
            <select
                id="metode_pembayaran"
                name="metode_pembayaran"
                class="mt-1.5 w-full rounded-xl bg-slate-50/70 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 px-3.5 py-2.5 text-sm text-slate-800 dark:text-slate-100 focus:bg-white dark:focus:bg-slate-900 focus:border-[#1D2F8C] dark:focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-[#1D2F8C] dark:focus:ring-blue-500"
            >
                <option value="" {{ old('metode_pembayaran') == '' ? 'selected' : '' }}>Semua Metode Pembayaran (Pilih di Portal Duitku)</option>
                <option value="BC" {{ old('metode_pembayaran') == 'BC' ? 'selected' : '' }}>BCA Virtual Account</option>
                <option value="M2" {{ old('metode_pembayaran') == 'M2' ? 'selected' : '' }}>Mandiri Virtual Account</option>
                <option value="BR" {{ old('metode_pembayaran') == 'BR' ? 'selected' : '' }}>BRI Virtual Account</option>
                <option value="I1" {{ old('metode_pembayaran') == 'I1' ? 'selected' : '' }}>BNI Virtual Account</option>
                <option value="SP" {{ old('metode_pembayaran') == 'SP' ? 'selected' : '' }}>QRIS / ShopeePay</option>
            </select>
        </div>

        <div>
            <label for="catatan" class="block text-xs font-semibold text-slate-700 dark:text-slate-300">Catatan Khusus (Opsional)</label>
            <textarea
                id="catatan"
                name="catatan"
                rows="2"
                placeholder="Rincian kebutuhan spesifik Anda..."
                class="mt-1.5 w-full rounded-xl bg-slate-50/70 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 px-3.5 py-2.5 text-sm text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:bg-white dark:focus:bg-slate-900 focus:border-[#1D2F8C] dark:focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-[#1D2F8C] dark:focus:ring-blue-500"
            >{{ old('catatan') }}</textarea>
        </div>

        <div class="pt-2 flex justify-end gap-2.5">
            <button
                type="button"
                data-modal-close="modal-checkout-produk"
                class="rounded-xl border border-slate-200 dark:border-slate-700 px-4 py-2.5 text-sm font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 cursor-pointer"
            >
                Batal
            </button>
            <button
                type="submit"
                class="rounded-xl bg-[#1D2F8C] dark:bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#17266F] dark:hover:bg-blue-700 cursor-pointer"
            >
                Lanjut ke Pembayaran
            </button>
        </div>
    </form>
</x-modal>
