@props([
    'eyebrow' => null,
    'title',
    'description' => null,
    'align' => 'start',
])

<div {{ $attributes->merge(['class' => 'section-heading '.($align === 'center' ? 'section-heading--center text-center mx-auto' : '')]) }}>
    @if ($eyebrow)
        <span class="eyebrow-pill">
            <span class="eyebrow-dot" aria-hidden="true"></span>
            {{ $eyebrow }}
        </span>
    @endif
    <h2>{{ $title }}</h2>
    @if ($description)
        <p>{{ $description }}</p>
    @endif
    {{ $slot }}
</div>
