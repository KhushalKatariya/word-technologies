@props([
    'eyebrow' => null,
    'title',
    'subtitle' => null,
    'breadcrumbs' => [],
    'variant' => 'navy',
    'image' => null,
])

@php
    $isDarkHero = in_array($variant, ['navy', 'ocean'], true);
    $heroImageExists = !empty($image) && file_exists(public_path($image));
    $decodeText = static fn (?string $value): string => $value === null
        ? ''
        : html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
@endphp

<section {{ $attributes->merge(['class' => 'page-hero-enhanced page-hero-enhanced--'.$variant]) }}>
    @if ($heroImageExists)
        <img class="page-hero-bg-img"
             src="{{ asset($image) }}"
             alt=""
             aria-hidden="true"
             fetchpriority="high">
    @endif

    <div class="page-hero-scrim" aria-hidden="true"></div>
    <div class="hero-grid-bg" aria-hidden="true"></div>
    <div class="page-hero-orb page-hero-orb--one" aria-hidden="true"></div>
    <div class="page-hero-orb page-hero-orb--two" aria-hidden="true"></div>

    <div class="container position-relative" style="z-index: 2;">
        @if (!empty($breadcrumbs))
            <nav aria-label="Breadcrumb" class="breadcrumb-nav mb-3 hero-anim hero-anim--1">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a class="{{ $isDarkHero ? 'text-white-50' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    @foreach ($breadcrumbs as $item)
                        @if (!empty($item['url']) && !$loop->last)
                            <li class="breadcrumb-item">
                                <a class="{{ $isDarkHero ? 'text-white-50' : '' }}" href="{{ $item['url'] }}">{{ $decodeText($item['label']) }}</a>
                            </li>
                        @else
                            <li class="breadcrumb-item active {{ $isDarkHero ? 'text-white' : '' }}" aria-current="page">
                                {{ $decodeText($item['label']) }}
                            </li>
                        @endif
                    @endforeach
                </ol>
            </nav>
        @endif

        @if ($eyebrow)
            <div class="hero-anim hero-anim--1">
                <span class="{{ $isDarkHero ? 'hero-eyebrow' : 'eyebrow-pill' }}">
                    <span class="eyebrow-dot" aria-hidden="true"></span>
                    {{ $decodeText($eyebrow) }}
                </span>
            </div>
        @endif

        <h1 class="page-hero-title mt-3 hero-anim hero-anim--2">
            {{ $decodeText($title) }}
        </h1>

        @if ($subtitle)
            <p class="page-hero-subtitle mt-3 mb-0 hero-anim hero-anim--3">
                {{ $decodeText($subtitle) }}
            </p>
        @endif

        @if (trim($slot) !== '')
            <div class="d-flex flex-wrap gap-3 mt-4 hero-anim hero-anim--4">
                {{ $slot }}
            </div>
        @endif
    </div>
</section>
