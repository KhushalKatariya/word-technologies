@props([
    'eyebrow' => null,
    'title',
    'description' => null,
    'align' => 'start',
])

@php
    $decodeText = static fn (?string $value): string => $value === null
        ? ''
        : html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
@endphp

<div {{ $attributes->merge(['class' => 'section-heading '.($align === 'center' ? 'section-heading--center text-center mx-auto' : '')]) }}>
    @if ($eyebrow)
        <span class="eyebrow-pill">
            <span class="eyebrow-dot" aria-hidden="true"></span>
            {{ $decodeText($eyebrow) }}
        </span>
    @endif
    <h2>{{ $decodeText($title) }}</h2>
    @if ($description)
        <p>{{ $decodeText($description) }}</p>
    @endif
    {{ $slot }}
</div>
