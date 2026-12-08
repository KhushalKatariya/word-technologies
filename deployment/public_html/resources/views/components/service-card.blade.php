<article class="feature-card">
    <div class="icon-tile" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none"><path d="M12 3 4 7v5c0 4.5 3.4 7.7 8 9 4.6-1.3 8-4.5 8-9V7l-8-4Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m8.5 12 2.2 2.2 4.8-5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </div>
    <h3>{{ $service->name }}</h3>
    @if ($service->summary)<p>{{ $service->summary }}</p>@endif
</article>
