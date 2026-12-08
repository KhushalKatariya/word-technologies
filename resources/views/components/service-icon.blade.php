@props(['name' => 'default'])

@switch($name)
    @case('biometric-time-attendance')
        <svg {{ $attributes->merge(['viewBox' => '0 0 24 24', 'fill' => 'none', 'aria-hidden' => 'true']) }}>
            <path d="M12 10a2 2 0 0 0-2 2c0 1.02-.1 2.51-.26 4" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>
            <path d="M14 13.12c0 2.38 0 6.38-1 8.88" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>
            <path d="M17.29 21.02c.12-.6.43-2.3.5-3.02" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>
            <path d="M2 12a10 10 0 0 1 18-6" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>
            <path d="M2 16h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            <path d="M21.8 16c.2-2 .13-5.54-.3-7" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>
            <path d="M5 19.5C5.5 18 6 15 6 12a6 6 0 0 1 .34-2" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>
            <path d="M8.65 22c.21-.66.45-1.32.57-2" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>
            <path d="M9 6.8a6 6 0 0 1 9 5.2v2" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>
        </svg>
        @break

    @case('video-surveillance')
        <svg {{ $attributes->merge(['viewBox' => '0 0 24 24', 'fill' => 'none', 'aria-hidden' => 'true']) }}>
            <path d="M16.75 12h3.632a1 1 0 0 1 .894 1.447l-2.034 4.069a1 1 0 0 1-1.708.134l-2.124-2.97" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M17.106 9.053a1 1 0 0 1 .447 1.341l-3.106 6.211a1 1 0 0 1-1.342.447L3.61 12.3a2.92 2.92 0 0 1-1.3-3.91L3.69 5.6a2.92 2.92 0 0 1 3.92-1.3z" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round"/>
            <path d="M2 19h3.76a2 2 0 0 0 1.8-1.1L9 15" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M2 21v-4" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>
            <path d="M7 9h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        </svg>
        @break

    @case('boom-barrier')
        <svg {{ $attributes->merge(['viewBox' => '0 0 24 24', 'fill' => 'none', 'aria-hidden' => 'true']) }}>
            <rect x="3" y="10" width="5" height="10" rx="1.5" stroke="currentColor" stroke-width="1.75"/>
            <path d="M8 12h13v3H8z" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round"/>
            <path d="M12 12v3M16.5 12v3M2 20h20" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>
            <path d="M14 5l3 2.5L14 10" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        @break

    @case('epabx-system')
        <svg {{ $attributes->merge(['viewBox' => '0 0 24 24', 'fill' => 'none', 'aria-hidden' => 'true']) }}>
            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M14 2a8 8 0 0 1 8 8M14 6a4 4 0 0 1 4 4" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>
        </svg>
        @break

    @case('public-announcement')
        <svg {{ $attributes->merge(['viewBox' => '0 0 24 24', 'fill' => 'none', 'aria-hidden' => 'true']) }}>
            <path d="m3 11 18-5v12L3 14v-3z" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round"/>
            <path d="M11.6 16.8a3 3 0 1 1-5.8-1.6" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        @break

    @case('fire-alarm')
        <svg {{ $attributes->merge(['viewBox' => '0 0 24 24', 'fill' => 'none', 'aria-hidden' => 'true']) }}>
            <path d="M12 2c.5 2.5 3 4.5 3 7.5a3 3 0 1 1-6 0c0-1.4.5-2.7 1.3-3.8C8.3 7.2 7 9.7 7 12.5A5 5 0 0 0 12 17.5a5 5 0 0 0 5-5C17 8.5 14 5 12 2z" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round"/>
            <path d="M4 21h16" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>
        </svg>
        @break

    @case('video-door-phone')
        <svg {{ $attributes->merge(['viewBox' => '0 0 24 24', 'fill' => 'none', 'aria-hidden' => 'true']) }}>
            <rect x="5" y="2" width="14" height="20" rx="2.5" stroke="currentColor" stroke-width="1.75"/>
            <rect x="8" y="5" width="8" height="6" rx="1" stroke="currentColor" stroke-width="1.75"/>
            <circle cx="12" cy="15.5" r="2" stroke="currentColor" stroke-width="1.75"/>
            <path d="M10 19h4" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>
        </svg>
        @break

    @case('payroll-management')
        <svg {{ $attributes->merge(['viewBox' => '0 0 24 24', 'fill' => 'none', 'aria-hidden' => 'true']) }}>
            <rect x="3" y="4" width="18" height="16" rx="2" stroke="currentColor" stroke-width="1.75"/>
            <path d="M3 9h18M9 9v11" stroke="currentColor" stroke-width="1.75"/>
            <path d="M13 13h4M13 16.5h4" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>
        </svg>
        @break

    @case('gps-tracking')
        <svg {{ $attributes->merge(['viewBox' => '0 0 24 24', 'fill' => 'none', 'aria-hidden' => 'true']) }}>
            <path d="M12 21s-6-5.33-6-10a6 6 0 1 1 12 0c0 4.67-6 10-6 10z" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round"/>
            <circle cx="12" cy="11" r="2.2" stroke="currentColor" stroke-width="1.75"/>
        </svg>
        @break

    @case('visitor-management')
        <svg {{ $attributes->merge(['viewBox' => '0 0 24 24', 'fill' => 'none', 'aria-hidden' => 'true']) }}>
            <rect x="3" y="4" width="18" height="16" rx="2" stroke="currentColor" stroke-width="1.75"/>
            <circle cx="9" cy="11" r="2.2" stroke="currentColor" stroke-width="1.75"/>
            <path d="M6 16.5c.6-1.5 1.8-2.2 3-2.2s2.4.7 3 2.2M15 9.5h3.5M15 13h3.5" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>
        </svg>
        @break

    @case('guard-tour')
        <svg {{ $attributes->merge(['viewBox' => '0 0 24 24', 'fill' => 'none', 'aria-hidden' => 'true']) }}>
            <path d="M12 3 4 7v5c0 4.8 3.4 8.2 8 9.5 4.6-1.3 8-4.7 8-9.5V7l-8-4Z" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round"/>
            <path d="M12 8.5v4l2.5 1.5" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        @break

    @case('access-control')
        <svg {{ $attributes->merge(['viewBox' => '0 0 24 24', 'fill' => 'none', 'aria-hidden' => 'true']) }}>
            <rect x="4" y="10" width="16" height="11" rx="2" stroke="currentColor" stroke-width="1.75"/>
            <path d="M8 10V7a4 4 0 1 1 8 0v3" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>
            <circle cx="12" cy="15.5" r="1.5" fill="currentColor"/>
        </svg>
        @break

    @case('multi-location-attendance')
        <svg {{ $attributes->merge(['viewBox' => '0 0 24 24', 'fill' => 'none', 'aria-hidden' => 'true']) }}>
            <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.75"/>
            <path d="M3.6 9h16.8M3.6 15h16.8M12 3a14.5 14.5 0 0 1 0 18M12 3a14.5 14.5 0 0 0 0 18" stroke="currentColor" stroke-width="1.75"/>
        </svg>
        @break

    @case('elv-solutions')
        <svg {{ $attributes->merge(['viewBox' => '0 0 24 24', 'fill' => 'none', 'aria-hidden' => 'true']) }}>
            <rect x="7" y="7" width="10" height="10" rx="2" stroke="currentColor" stroke-width="1.75"/>
            <path d="M10 3v4M14 3v4M10 17v4M14 17v4M3 10h4M3 14h4M17 10h4M17 14h4" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>
            <rect x="10" y="10" width="4" height="4" rx=".5" fill="currentColor" fill-opacity=".35"/>
        </svg>
        @break

    @case('it-security-solutions')
        <svg {{ $attributes->merge(['viewBox' => '0 0 24 24', 'fill' => 'none', 'aria-hidden' => 'true']) }}>
            <rect x="3" y="4" width="18" height="12" rx="2" stroke="currentColor" stroke-width="1.75"/>
            <path d="M8 20h8M12 16v4" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>
            <path d="M12 7.5 9 9v2c0 1.8 1.3 3.1 3 3.6 1.7-.5 3-1.8 3-3.6V9l-3-1.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
        </svg>
        @break

    @default
        <svg {{ $attributes->merge(['viewBox' => '0 0 24 24', 'fill' => 'none', 'aria-hidden' => 'true']) }}>
            <path d="M12 3 4 7v5c0 4.5 3.4 7.7 8 9 4.6-1.3 8-4.5 8-9V7l-8-4Z" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round"/>
            <path d="m8.5 12 2.2 2.2 4.8-5" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
@endswitch
