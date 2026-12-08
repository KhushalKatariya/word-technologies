@php echo '<?xml version="1.0" encoding="UTF-8"?>'; @endphp
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    @foreach (['home' => route('home'), 'about' => route('about'), 'products.index' => route('products.index'), 'services' => route('services'), 'services.biometric' => route('services.biometric'), 'gallery' => route('gallery'), 'contact' => route('contact'), 'privacy' => route('privacy'), 'terms' => route('terms')] as $name => $url)
        <url><loc>{{ $url }}</loc></url>
    @endforeach
    @foreach (config('megha.services', []) as $service)
        @if (empty($service['route']))
            <url><loc>{{ route('services.show', $service['id']) }}</loc></url>
        @endif
    @endforeach
    @foreach ($services ?? [] as $dbService)
        <url><loc>{{ route('services.show', $dbService->slug) }}</loc><lastmod>{{ $dbService->updated_at->toAtomString() }}</lastmod></url>
    @endforeach
    @foreach ($products as $product)
        <url><loc>{{ route('products.show', $product->slug) }}</loc><lastmod>{{ $product->updated_at->toAtomString() }}</lastmod></url>
    @endforeach
</urlset>
