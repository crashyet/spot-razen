{{-- Tab filter status peninjauan duplikat --}}
<div class="flex items-center gap-2 border-b border-[#E2E8F0] pb-2 text-xs">
    <a
        href="{{ route('staf_riset_data.duplikat.index', ['status' => 'pending']) }}"
        class="px-3 py-1.5 rounded-lg font-semibold transition-colors {{ $status === 'pending' ? 'bg-[#1D2F8C] text-white' : 'text-[#64748B] hover:bg-slate-100' }}"
    >
        Menunggu Peninjauan
    </a>
    <a
        href="{{ route('staf_riset_data.duplikat.index', ['status' => 'merged']) }}"
        class="px-3 py-1.5 rounded-lg font-semibold transition-colors {{ $status === 'merged' ? 'bg-[#1D2F8C] text-white' : 'text-[#64748B] hover:bg-slate-100' }}"
    >
        Sudah Digabung
    </a>
    <a
        href="{{ route('staf_riset_data.duplikat.index', ['status' => 'ignored']) }}"
        class="px-3 py-1.5 rounded-lg font-semibold transition-colors {{ $status === 'ignored' ? 'bg-[#1D2F8C] text-white' : 'text-[#64748B] hover:bg-slate-100' }}"
    >
        Diabaikan (Bukan Duplikat)
    </a>
    <a
        href="{{ route('staf_riset_data.duplikat.index', ['status' => 'all']) }}"
        class="px-3 py-1.5 rounded-lg font-semibold transition-colors {{ $status === 'all' ? 'bg-[#1D2F8C] text-white' : 'text-[#64748B] hover:bg-slate-100' }}"
    >
        Semua Status
    </a>
</div>
