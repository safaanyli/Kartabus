<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('bus')
            <path d="M4 16.5V7.8A3.8 3.8 0 0 1 7.8 4h8.4A3.8 3.8 0 0 1 20 7.8v8.7"/><path d="M4 10.5h16M7 7h3.5v2H7zm6.5 0H17v2h-3.5zM3.5 16.5h17v1A2.5 2.5 0 0 1 18 20h-1M6 20h-.5A2.5 2.5 0 0 1 3 17.5v-1"/><circle cx="7.5" cy="16" r="1"/><circle cx="16.5" cy="16" r="1"/>
            @break
        @case('seat')
            <path d="M7 4v7a3 3 0 0 0 3 3h7v6"/><path d="M7 11h10a3 3 0 0 1 3 3v6M4 20h16"/>
            @break
        @case('city')
            <path d="M4 20V9l8-5 8 5v11M2 20h20"/><path d="M8 11h2m4 0h2m-8 4h2m4 0h2m-4 5v-3"/>
            @break
        @case('route')
            <circle cx="6" cy="18" r="2"/><circle cx="18" cy="6" r="2"/><path d="M8 18h3a4 4 0 0 0 4-4v-4a4 4 0 0 1 4-4"/>
            @break
        @case('calendar')
            <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18m-13 4h.01M12 14h.01M16 14h.01M8 17h.01M12 17h.01"/>
            @break
        @case('activity')
            <path d="M3 12h4l3-8 4 16 3-8h4"/>
            @break
        @case('check')
            <path d="m5 12 4 4L19 6"/><circle cx="12" cy="12" r="9"/>
            @break
        @case('close')
            <path d="m7 7 10 10M17 7 7 17"/><circle cx="12" cy="12" r="9"/>
            @break
        @case('money')
            <rect x="3" y="5" width="18" height="14" rx="2"/><path d="M12 8v8m3-6.5c-.7-.8-1.6-1.2-3-1.2-1.5 0-2.5.7-2.5 1.7 0 2.7 5.5 1 5.5 3.7 0 1.1-1 1.8-2.7 1.8-1.3 0-2.4-.4-3.3-1.3"/>
            @break
    @endswitch
</svg>
