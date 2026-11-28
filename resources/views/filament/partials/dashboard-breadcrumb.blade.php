@php
    $currentSection = match (true) {
        request()->routeIs('filament.admin.pages.dashboard') => 'Dashboard',
        request()->is('admin/buses*') => 'Data Bus',
        request()->is('admin/bus-seats*') => 'Data Kursi',
        request()->is('admin/cities*') => 'Data Kota',
        request()->is('admin/routes*') => 'Data Rute',
        request()->is('admin/schedules*') => 'Data Jadwal',
        default => 'Admin',
    };
@endphp

<div class="kartabus-topbar-breadcrumb" aria-label="Breadcrumb">
    <span>KARTABUS</span>
    <span class="kartabus-topbar-breadcrumb__separator" aria-hidden="true">/</span>
    <strong>{{ $currentSection }}</strong>
</div>
