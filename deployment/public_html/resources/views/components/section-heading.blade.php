<div class="section-heading {{ $class ?? '' }}">
    @isset($eyebrow)<span class="eyebrow">{{ $eyebrow }}</span>@endisset
    <h2>{{ $title }}</h2>
    @isset($description)<p>{{ $description }}</p>@endisset
</div>
