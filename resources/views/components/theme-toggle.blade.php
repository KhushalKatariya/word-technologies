@props(['class' => ''])

<button type="button"
        {{ $attributes->merge(['class' => 'theme-toggle-btn '.$class]) }}
        data-theme-toggle
        aria-label="Switch to dark mode"
        aria-pressed="false"
        title="Toggle dark / light mode">
    <span class="theme-icon theme-icon--sun" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none">
            <circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="2"/>
            <path d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32 1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32 1.41-1.41" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        </svg>
    </span>
    <span class="theme-icon theme-icon--moon" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none">
            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </span>
</button>
