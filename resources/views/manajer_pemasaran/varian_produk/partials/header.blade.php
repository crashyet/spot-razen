{{-- Header halaman varian produk dan tombol tambah varian baru --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-1">
    <div>
        <div class="flex items-center gap-2">
            <a href="{{ route('manajer_pemasaran.produk.show', $product) }}" class="text-xs text-[#1D2F8C] hover:underline font-semibold">
                Kembali ke Detail Produk
            </a>
        </div>
        <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[#0F172A] mt-1">
            Varian & Paket: {{ $product->name }}
        </h2>
        <p class="text-xs sm:text-sm text-[#64748B]">
            Brand: <span class="font-semibold text-[#0F172A]">{{ $product->brand->name ?? '—' }}</span> | Kelola paket penawaran, struktur harga, dan kuota.
        </p>
    </div>
    <button
        type="button"
        data-modal-open="modal-tambah-varian"
        class="inline-flex items-center justify-center px-4 py-2 text-xs sm:text-sm font-semibold rounded-xl bg-[#1D2F8C] text-white hover:bg-[#17266F] shadow-xs transition-colors cursor-pointer"
    >
        Tambah Varian Baru
    </button>
</div>
