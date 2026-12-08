@extends('layouts.site')
@section('title', 'Products | MEGHA ELECTRONICS')
@section('meta_description', 'Explore products from Megha Electronics. Product information is published as provided by the company.')
@section('content')
    <main>
        <section class="page-hero"><div class="container"><span class="eyebrow">Products</span><h1>Electronics &amp; technology</h1><p>Explore the products published by MEGHA ELECTRONICS, with company-provided product details and specifications.</p></div></section>
        <section class="section-space"><div class="container">
            @if ($products->isNotEmpty())
                <div class="row g-4">@foreach ($products as $product)<div class="col-md-6 col-lg-4"><x-product-card :product="$product" /></div>@endforeach</div>
                <div class="mt-4">{{ $products->links() }}</div>
            @else
                <div class="empty-state"><h2>Product information coming soon</h2><p>Verified product names and descriptions will be added by the Megha Electronics team.</p><a class="btn btn-brand mt-2" href="{{ route('contact') }}">Ask us a question</a></div>
            @endif
        </div></section>
    </main>
@endsection
