@extends('layouts.dashboard')

@section('title', __('marketing_campaigns.diagnostics_title') . ' - RazenFlow')
@section('header-title', __('marketing_campaigns.diagnostics_title'))

@section('content')
<div class="space-y-6 max-w-7xl mx-auto">

    {{-- Breadcrumb & Judul --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                <a href="{{ route('manajer_pemasaran.iklan.index') }}" class="hover:underline text-slate-600">
                    {{ __('marketing_campaigns.ads_integration_title') }}
                </a>
                <span>/</span>
                <span class="text-slate-800 font-medium">{{ __('marketing_campaigns.diagnostics_title') }}</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900">
                {{ __('marketing_campaigns.diagnostics_title') }}
            </h2>
            <p class="mt-1 text-xs sm:text-sm text-slate-500 max-w-2xl">
                {{ __('marketing_campaigns.diagnostics_desc') }}
            </p>
        </div>
        <div>
            <a href="{{ route('manajer_pemasaran.iklan.index') }}" class="h-10 px-3.5 inline-flex items-center justify-center text-xs font-semibold text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 rounded-xl shadow-2xs transition-colors whitespace-nowrap">
                {{ __('dashboard.back') }}
            </a>
        </div>
    </div>

    {{-- Alert Notifikasi --}}
    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm rounded-xl flex items-center gap-3">
            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <div>{{ session('success') }}</div>
        </div>
    @endif
    @if(session('warning'))
        <div class="p-4 bg-amber-50 border border-amber-200 text-amber-800 text-sm rounded-xl flex items-center gap-3">
            <svg class="w-5 h-5 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <div>{{ session('warning') }}</div>
        </div>
    @endif

    {{-- Panel Status Koneksi API --}}
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
        <h3 class="font-bold text-slate-900 text-base mb-3 flex items-center gap-2">
            @if(($connectionTest['badge_status'] ?? '') === 'connected')
                <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
            @elseif(($connectionTest['badge_status'] ?? '') === 'failed')
                <span class="w-3 h-3 rounded-full bg-rose-500"></span>
            @else
                <span class="w-3 h-3 rounded-full bg-amber-500"></span>
            @endif
            {{ __('marketing_campaigns.google_connection_status') }}
        </h3>

        @if(($connectionTest['badge_status'] ?? '') === 'connected')
            <div class="p-4 bg-emerald-50/60 border border-emerald-200 rounded-xl">
                <div class="flex items-center gap-2 text-emerald-800 font-semibold text-sm">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    {{ $connectionTest['message'] }}
                </div>
                <p class="text-xs text-emerald-700 mt-1">
                    {{ $connectionTest['description'] ?? __('marketing_campaigns.connected_desc') }}
                </p>
                @if(!empty($connectionTest['accessible_customers']))
                    <div class="mt-3 text-xs text-slate-700">
                        <span class="font-medium">{{ __('marketing_campaigns.detected_accounts') }}:</span>
                        <ul class="list-disc list-inside mt-1 font-mono text-slate-600">
                            @foreach($connectionTest['accessible_customers'] as $cust)
                                <li>{{ $cust }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        @elseif(($connectionTest['badge_status'] ?? '') === 'failed')
            <div class="p-4 bg-rose-50 border border-rose-200 rounded-xl">
                <div class="flex items-center gap-2 text-rose-800 font-semibold text-sm">
                    <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    {{ $connectionTest['message'] }}
                </div>
                <p class="text-xs text-rose-700 mt-1">
                    {{ $connectionTest['description'] ?? __('marketing_campaigns.failed_desc') }}
                </p>
            </div>
        @else
            <div class="p-4 bg-amber-50/60 border border-amber-200 rounded-xl">
                <div class="flex items-center gap-2 text-amber-800 font-semibold text-sm">
                    <svg class="w-5 h-5 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    {{ $connectionTest['message'] }}
                </div>
                <p class="text-xs text-amber-700 mt-1">
                    {{ $connectionTest['description'] ?? __('marketing_campaigns.unconfigured_desc') }}
                </p>
            </div>
        @endif
    </div>

    {{-- Form Uji Coba Pengiriman Event Konversi --}}
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
        <div class="mb-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h3 class="font-bold text-slate-900 text-base">{{ __('marketing_campaigns.test_conversion_title') }}</h3>
                    <p class="text-xs text-slate-500 mt-0.5">
                        {{ __('marketing_campaigns.test_conversion_desc') }}
                    </p>
                </div>
                <div>
                    <button type="submit" form="form-test-event" class="h-9 px-4 bg-[#1D2F8C] hover:bg-[#17266F] text-white rounded-xl text-xs font-semibold shadow-xs transition-colors inline-flex items-center gap-2 shrink-0 cursor-pointer whitespace-nowrap">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        <span>{{ __('marketing_campaigns.run_test') }}</span>
                    </button>
                </div>
            </div>
            <div class="mt-2.5 p-3 bg-blue-50/70 border border-blue-200 rounded-xl flex items-start gap-2.5">
                <svg class="w-4 h-4 text-blue-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-xs text-blue-800">
                    {{ __('marketing_campaigns.test_demo_notice') }}
                </p>
            </div>
        </div>

        <form id="form-test-event" action="{{ route('manajer_pemasaran.iklan.diagnostik.test_event') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ __('marketing_campaigns.prospect_name') }}</label>
                <input type="text" name="nama" value="Simulasi Pelacakan" required class="w-full h-10 px-3 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ __('marketing_campaigns.email') }}</label>
                <input type="email" name="email" value="budi.uji@example.com" required class="w-full h-10 px-3 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ __('marketing_campaigns.phone') }}</label>
                <input type="text" name="telepon" value="081234567890" required class="w-full h-10 px-3 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ __('marketing_campaigns.click_id') }}</label>
                <input type="text" name="gclid" value="EAIaIQobChMIrL3example_click_id" required class="w-full h-10 px-3 text-xs font-mono rounded-xl border border-slate-300 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ __('marketing_campaigns.event_name') }}</label>
                <select name="event_name" class="w-full h-10 px-3 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                    <option value="Lead">Lead</option>
                    <option value="Qualified">Qualified</option>
                    <option value="Purchase">Purchase</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ __('marketing_campaigns.conversion_value') }}</label>
                <input type="number" name="nilai" value="500000" class="w-full h-10 px-3 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
            </div>
        </form>
    </div>

    {{-- Tabel Riwayat Log Konversi Server-Side --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-200">
            <h3 class="font-bold text-slate-900 text-base">{{ __('marketing_campaigns.conversion_history') }}</h3>
            <p class="text-xs text-slate-500 mt-0.5">Catatan pengiriman event konversi server-side beserta status respons.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/75 border-b border-slate-200 text-slate-600 font-semibold uppercase tracking-wider">
                        <th class="py-3 px-4">{{ __('marketing_campaigns.time_col') }}</th>
                        <th class="py-3 px-4">{{ __('marketing_campaigns.prospect_col') }}</th>
                        <th class="py-3 px-4">{{ __('marketing_campaigns.platform_col') }}</th>
                        <th class="py-3 px-4">{{ __('marketing_campaigns.event_col') }}</th>
                        <th class="py-3 px-4">{{ __('marketing_campaigns.tracking_id_col') }}</th>
                        <th class="py-3 px-4 text-right">{{ __('marketing_campaigns.value_col') }}</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4">{{ __('marketing_campaigns.notes_col') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($recentLogs as $log)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="py-3 px-4 font-mono">{{ $log->waktu_konversi ? $log->waktu_konversi->format('d/m/Y H:i') : '-' }}</td>
                            <td class="py-3 px-4 font-medium text-slate-900">
                                @if($log->apakah_uji)
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200 mr-1">UJI</span>
                                    <span>{{ $log->nama_uji ?: 'Simulasi Diagnostik' }}</span>
                                @elseif($log->lead)
                                    {{ $log->lead->nama }}
                                @else
                                    ID #{{ $log->prospek_id ?? '-' }}
                                @endif
                            </td>
                            <td class="py-3 px-4 capitalize">{{ $log->platform }}</td>
                            <td class="py-3 px-4 font-semibold text-slate-800">{{ $log->nama_event }}</td>
                            <td class="py-3 px-4 font-mono text-slate-500 truncate max-w-xs" title="{{ $log->gclid }}">
                                {{ Str::limit($log->gclid, 20) }}
                            </td>
                            <td class="py-3 px-4 text-right font-semibold">
                                Rp {{ number_format($log->nilai_konversi, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($log->status_pengiriman === 'sent')
                                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                                        {{ __('marketing_campaigns.status_broadcast_completed') }}
                                    </span>
                                @elseif($log->status_pengiriman === 'pending')
                                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                                        {{ __('marketing_campaigns.status_broadcast_scheduled') }}
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-rose-100 text-rose-800">
                                        {{ __('marketing_campaigns.status_failed') }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-slate-500 max-w-xs truncate" title="{{ $log->pesan_kesalahan ?: json_encode($log->respons_api) }}">
                                {{ $log->pesan_kesalahan ?: (json_encode($log->respons_api) ?: '-') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-slate-400">
                                <svg class="w-8 h-8 mx-auto mb-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                {{ __('marketing_campaigns.empty_conversions') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($recentLogs->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $recentLogs->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
