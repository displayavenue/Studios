@php($name = $icon ?? 'shield')
@switch($name)
    @case('truck')
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 7.5h11.5V16H3z"/>
            <path d="M14.5 10.5H19l2 3V16h-6.5"/>
            <circle cx="7" cy="17.5" r="1.5"/>
            <circle cx="17" cy="17.5" r="1.5"/>
        </svg>
        @break
    @case('doctor')
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="7" r="3"/>
            <path d="M6.5 19.5c.8-3.2 2.9-5 5.5-5s4.7 1.8 5.5 5"/>
            <path d="M12 11.5v3.5M10.25 13.25h3.5"/>
        </svg>
        @break
    @case('lock')
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <rect x="5.5" y="10.5" width="13" height="9" rx="2"/>
            <path d="M8.5 10.5V8a3.5 3.5 0 0 1 7 0v2.5"/>
        </svg>
        @break
    @case('return')
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M8 7H4.5V3.5"/>
            <path d="M4.5 7a8 8 0 1 1-1.2 5.2"/>
        </svg>
        @break
    @default
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 3.5 19 6.5v5.2c0 4.3-2.9 7.4-7 8.8-4.1-1.4-7-4.5-7-8.8V6.5z"/>
            <path d="m9.2 12.1 1.9 1.9 3.7-3.8"/>
        </svg>
@endswitch
