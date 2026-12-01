@php($admin = auth()->user())

@if ($admin)
    <div class="kartabus-topbar-user">
        <span class="kartabus-topbar-user__copy">
            <strong>{{ $admin->nama }}</strong>
            <small>{{ ucwords(str_replace(['_', '-'], ' ', $admin->role?->nama_role ?? 'Admin')) }}</small>
        </span>
    </div>
@endif
