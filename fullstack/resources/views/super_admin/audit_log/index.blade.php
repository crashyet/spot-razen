@extends('layouts.dashboard')

@section('title', 'Log Aktivitas Audit - Smart Service')
@section('header-title', 'Log Audit Aktivitas')

@section('content')
<div class="space-y-4 max-w-7xl mx-auto">

    {{-- Header --}}
    @include('super_admin.audit_log.partials.header')

    {{-- Form Filter Satu Baris Compact --}}
    @include('super_admin.audit_log.partials.filter')

    {{-- Tabel Catatan Audit Log --}}
    @include('super_admin.audit_log.partials.table')

    {{-- Modal Detail Riwayat Perubahan --}}
    @include('super_admin.audit_log.partials.modal')

</div>
@endsection
