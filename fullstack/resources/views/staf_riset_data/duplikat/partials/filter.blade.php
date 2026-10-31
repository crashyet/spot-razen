{{-- Tab filter status peninjauan duplikat responsif (V07) --}}
<div class="flex flex-wrap items-center gap-1.5 sm:gap-2 border-b border-[#E2E8F0] pb-2 text-xs">
    <a
        href="{{ route('staf_riset_data.duplikat.index', ['status' => 'pending']) }}"
        class="px-3 py-1.5 rounded-lg font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] focus:ring-offset-1 {{ $status === 'pending' ? 'bg-[#1D2F8C] text-white shadow-xs' : 'text-[#64748B] hover:bg-slate-100 hover:text-[#0F172A]' }}"
    >
        Menunggu Peninjauan
    </a>
    <a
        href="{{ route('staf_riset_data.duplikat.index', ['status' => 'merged']) }}"
        class="px-3 py-1.5 rounded-lg font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] focus:ring-offset-1 {{ $status === 'merged' ? 'bg-[#1D2F8C] text-white shadow-xs' : 'text-[#64748B] hover:bg-slate-100 hover:text-[#0F172A]' }}"
    >
        Sudah Digabung
    </a>
    <a
        href="{{ route('staf_riset_data.duplikat.index', ['status' => 'ignored']) }}"
        class="px-3 py-1.5 rounded-lg font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] focus:ring-offset-1 {{ $status === 'ignored' ? 'bg-[#1D2F8C] text-white shadow-xs' : 'text-[#64748B] hover:bg-slate-100 hover:text-[#0F172A]' }}"
    >
        Diabaikan (Bukan Duplikat)
    </a>
    <a
        href="{{ route('staf_riset_data.duplikat.index', ['status' => 'all']) }}"
        class="px-3 py-1.5 rounded-lg font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] focus:ring-offset-1 {{ $status === 'all' ? 'bg-[#1D2F8C] text-white shadow-xs' : 'text-[#64748B] hover:bg-slate-100 hover:text-[#0F172A]' }}"
    >
        Semua Status
    </a>
</div>
