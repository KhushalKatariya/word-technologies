<article class="content-card">
    <a href="{{ route('products.show', $product->slug) }}" class="d-block mb-3">
        @if ($product->image_path)
            <img class="product-image" src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}" loading="lazy">
        @else
            <div class="product-art" aria-hidden="true">
                <svg viewBox="0 0 64 64" fill="none"><rect x="14" y="12" width="36" height="40" rx="5" stroke="currentColor" stroke-width="2"/><path d="M22 22h20M22 30h20M22 38h11M22 46h20" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><circle cx="42" cy="39" r="3" fill="currentColor"/></svg>
            </div>
        @endif
    </a>
    @if ($product->category)<span class="eyebrow">{{ $product->category->name }}</span>@endif
    <h3 class="mt-2"><a class="text-decoration-none text-reset" href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a></h3>
    @if ($product->summary)<p>{{ $product->summary }}</p>@endif
    <a class="text-link" href="{{ route('products.show', $product->slug) }}">View details <span aria-hidden="true">&rarr;</span></a>
</article>
