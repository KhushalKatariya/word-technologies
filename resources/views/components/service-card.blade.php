@props([
    'service',
    'index' => null,
    'href' => null,
    'isDuplicate' => false,
])

@php
    $isModel = is_object($service);
    $name = $isModel ? $service->name : ($service['name'] ?? '');
    $summary = $isModel ? $service->summary : ($service['summary'] ?? ($service['desc'] ?? ''));
    $iconKey = $isModel ? ($service->slug ?? 'default') : ($service['id'] ?? 'default');
    $categoryLabel = $isModel ? 'Published Service' : ($service['category_label'] ?? null);
    $linkUrl = $href ?? ($isModel
        ? route('services.show', $service->slug)
        : (isset($service['route']) ? route($service['route']) : route('services.show', $service['id'])));
@endphp

<article {{ $attributes->merge(['class' => 'service-card-modern h-100 w-100 d-flex flex-column']) }}>
    <div class="service-card-top">
        <span class="service-icon-modern">
            <x-service-icon :name="$iconKey" />
        </span>

        <!-- @if (!is_null($index))
            <span class="service-number-modern">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
        @elseif ($categoryLabel)
            <span class="service-cat-pill">{{ $categoryLabel }}</span>
        @endif -->
    </div>

    <h3>{{ $name }}</h3>

    @if ($summary)
        <p class="flex-grow-1">{{ $summary }}</p>
    @endif

    <div class="service-card-footer mt-auto">
        <a href="{{ $linkUrl }}"
           class="service-read-more"
           @if ($isDuplicate) tabindex="-1" @endif>
            Explore More
            <span aria-hidden="true">&rarr;</span>
        </a>
    </div>
</article>
