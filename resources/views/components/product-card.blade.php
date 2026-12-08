@props(['product'])

<article {{ $attributes->merge(['class' => 'product-card-modern h-100 d-flex flex-column']) }}>
    <a href="{{ route('products.show', $product->slug) }}" class="product-card-media">
        @if ($product->image_path)
            <img src="{{ asset('storage/'.$product->image_path) }}"
                 alt="{{ $product->name }}"
                 loading="lazy">
        @else
            <div class="product-art-modern" aria-hidden="true">
                <svg viewBox="0 0 64 64" fill="none">
                    <rect x="14" y="12" width="36" height="40" rx="6" stroke="currentColor" stroke-width="2"/>
                    <path d="M22 22h20M22 30h20M22 38h11M22 46h20" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    <circle cx="42" cy="39" r="3" fill="currentColor"/>
                </svg>
            </div>
        @endif

        @if ($product->category)
            <span class="product-category-badge">{{ $product->category->name }}</span>
        @endif
    </a>

    <div class="product-card-body d-flex flex-column flex-grow-1">
        <h3>
            <a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
        </h3>

        @if ($product->summary)
            <p class="flex-grow-1">{{ $product->summary }}</p>
        @else
            <p class="flex-grow-1">View verified specifications, features, and application areas for this product.</p>
        @endif

        <div class="product-card-footer">
            <a class="service-read-more" href="{{ route('products.show', $product->slug) }}">
                View details
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </div>
</article>
