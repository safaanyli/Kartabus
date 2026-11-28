@if (request()->routeIs('filament.admin.auth.login'))
    <div class="kartabus-login-brand">KARTABUS</div>
@else
    <div class="kartabus-brand">
        <span class="kartabus-brand__mark" aria-hidden="true">
            <svg viewBox="0 0 32 32" fill="none">
                <path d="M7 22V10a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4v12" stroke="currentColor" stroke-width="2"/>
                <path d="M7 13h18M10 9h4v3h-4zm8 0h4v3h-4zM5 22h22v2a2 2 0 0 1-2 2h-2m-14 0H7a2 2 0 0 1-2-2v-2Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                <circle cx="11" cy="21" r="1.5" fill="currentColor"/><circle cx="21" cy="21" r="1.5" fill="currentColor"/>
            </svg>
        </span>
        <span class="kartabus-brand__copy">
            <strong>KARTABUS</strong>
            <small>Admin Panel</small>
        </span>
    </div>
@endif
