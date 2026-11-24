{{-- Modal Formulir Checkout Pesanan Mandiri (LP-03, LP-04) --}}
<x-modal
    id="modal-checkout-produk"
    :title="__('products.order_modal_title')"
    :description="__('products.order_modal_desc')"
    size="lg"
    :auto-open="$errors->any()"
>
    <form action="{{ route('landing.produk.checkout', $product->slug) }}" method="POST" class="space-y-4" id="form-checkout-produk">
        @csrf
        <input type="hidden" name="idempotency_key" value="{{ old('idempotency_key', (string) Str::uuid()) }}">

        @if($errors->has('produk') || $errors->has('harga'))
            <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-xs text-red-800 space-y-1">
                @error('produk') <p class="font-medium">{{ $message }}</p> @enderror
                @error('harga') <p class="font-medium">{{ $message }}</p> @enderror
            </div>
        @endif

        <div>
            <label for="nama" class="block text-xs font-semibold text-slate-700">{{ __('products.full_name') }}</label>
            <input
                type="text"
                id="nama"
                name="nama"
                required
                value="{{ old('nama') }}"
                placeholder="Contoh: Budi Santoso"
                class="mt-1.5 w-full rounded-xl border {{ $errors->has('nama') ? 'border-red-400 bg-red-50/30' : 'border-slate-200' }} px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-[#1D2F8C] focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
            />
            @error('nama')
                <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="telepon" class="block text-xs font-semibold text-slate-700">{{ __('products.phone_wa') }}</label>
                <input
                    type="tel"
                    id="telepon"
                    name="telepon"
                    required
                    value="{{ old('telepon') }}"
                    placeholder="Contoh: 081234567890"
                    class="mt-1.5 w-full rounded-xl border {{ $errors->has('telepon') ? 'border-red-400 bg-red-50/30' : 'border-slate-200' }} px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-[#1D2F8C] focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
                />
                @error('telepon')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700">{{ __('products.email') }}</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    required
                    value="{{ old('email') }}"
                    placeholder="Contoh: budi@gmail.com"
                    class="mt-1.5 w-full rounded-xl border {{ $errors->has('email') ? 'border-red-400 bg-red-50/30' : 'border-slate-200' }} px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-[#1D2F8C] focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
                />
                @error('email')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>
        </div>

        @if ($product->variants && $product->variants->isNotEmpty())
            <div>
                <label for="varian_produk_id" class="block text-xs font-semibold text-slate-700">{{ __('products.choose_variant') }}</label>
                <div class="relative mt-1.5">
                    <select
                        id="varian_produk_id"
                        name="varian_produk_id"
                        class="w-full rounded-xl border {{ $errors->has('varian_produk_id') ? 'border-red-400 bg-red-50/30' : 'border-slate-200' }} bg-white pl-3.5 pr-12 py-2.5 text-sm text-slate-800 appearance-none focus:border-[#1D2F8C] focus:outline-none focus:ring-1 focus:ring-[#1D2F8C] cursor-pointer"
                    >
                        @foreach ($product->variants as $variant)
                            @php $isAvail = $variant->isAvailable(); @endphp
                            <option value="{{ $variant->id }}" {{ old('varian_produk_id') == $variant->id ? 'selected' : '' }} {{ !$isAvail ? 'disabled' : '' }}>
                                {{ $variant->nama }} - Rp {{ number_format((float) $variant->harga, 0, ',', '.') }} {{ !$isAvail ? '(Habis)' : '' }}
                            </option>
                        @endforeach
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-5 flex items-center text-slate-500">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>
                @error('varian_produk_id')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>
        @endif

        <div>
            <label for="metode_pembayaran" class="block text-xs font-semibold text-slate-700">Metode Pembayaran Resmi (Duitku Payment Gateway)</label>
            <div class="relative mt-1.5">
                <select
                    id="metode_pembayaran"
                    name="metode_pembayaran"
                    class="w-full rounded-xl border border-slate-200 bg-white pl-3.5 pr-12 py-2.5 text-sm text-slate-800 appearance-none focus:border-[#1D2F8C] focus:outline-none focus:ring-1 focus:ring-[#1D2F8C] cursor-pointer"
                >
                    <option value="" {{ old('metode_pembayaran') == '' ? 'selected' : '' }}>Semua Metode Pembayaran (Pilih di Portal Duitku)</option>
                    <option value="SP" {{ old('metode_pembayaran') == 'SP' ? 'selected' : '' }}>QRIS / E-Wallet</option>
                    <option value="BC" {{ old('metode_pembayaran') == 'BC' ? 'selected' : '' }}>BCA Virtual Account</option>
                    <option value="M2" {{ old('metode_pembayaran') == 'M2' ? 'selected' : '' }}>Mandiri Virtual Account</option>
                    <option value="BR" {{ old('metode_pembayaran') == 'BR' ? 'selected' : '' }}>BRI Virtual Account</option>
                    <option value="I1" {{ old('metode_pembayaran') == 'I1' ? 'selected' : '' }}>BNI Virtual Account</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-5 flex items-center text-slate-500">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
            </div>
        </div>

        <div>
            <label for="catatan" class="block text-xs font-semibold text-slate-700">{{ __('products.notes') }}</label>
            <textarea
                id="catatan"
                name="catatan"
                rows="2"
                placeholder="Rincian kebutuhan atau catatan spesifik pesanan Anda..."
                class="mt-1.5 w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-[#1D2F8C] focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"
            >{{ old('catatan') }}</textarea>
        </div>

        {{-- Persetujuan Pemrosesan Data Pribadi (UU PDP No. 27/2022) --}}
        <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl">
            <label class="flex items-start gap-2.5 cursor-pointer">
                <input type="checkbox" name="persetujuan_pdp" value="1" required class="mt-0.5 rounded text-[#1D2F8C] focus:ring-[#1D2F8C]">
                <span class="text-[11px] text-slate-600 leading-tight">
                    Saya menyetujui pemrosesan data kontak untuk penerbitan faktur dan konfirmasi pesanan resmi sesuai Undang-Undang Perlindungan Data Pribadi (UU PDP No. 27/2022).
                </span>
            </label>
        </div>

        <div class="pt-2 flex justify-end gap-2.5">
            <button
                type="button"
                data-modal-close="modal-checkout-produk"
                class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50 cursor-pointer"
            >
                {{ __('products.btn_cancel') }}
            </button>
            <button
                type="submit"
                id="btn-submit-checkout"
                class="rounded-xl bg-[#1D2F8C] px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#17266F] cursor-pointer"
            >
                {{ __('products.btn_submit_order') }}
            </button>
        </div>
    </form>
</x-modal>
