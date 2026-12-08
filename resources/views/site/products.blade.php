@extends('layouts.site')

@section('title', 'Products | MEGHA ELECTRONICS')
@section('meta_description', 'Explore products from Megha Electronics. Product information is published as provided by the company.')

@section('content')
<main>
    <section class="page-hero-modern">
        <div class="container">
            <x-breadcrumb :items="[['label' => 'Products']]" />
            <span class="eyebrow-pill">
                <span class="eyebrow-dot" aria-hidden="true"></span>
                Product Catalog
            </span>
            <h1>Electronics &amp; Technology</h1>
            <p>Explore the products published by MEGHA ELECTRONICS, with company-provided product details, features, and technical specifications.</p>
        </div>
    </section>

    <section class="section-space bg-surface">
        <div class="container">
            @if ($products->isNotEmpty())
                <div class="row g-4">
                    @foreach ($products as $product)
                        <div class="col-md-6 col-lg-4" data-reveal>
                            <x-product-card :product="$product" />
                        </div>
                    @endforeach
                </div>

                @if ($products->hasPages())
                    <div class="mt-5 d-flex justify-content-center">
                        {{ $products->links() }}
                    </div>
                @endif
            @else
                <div class="empty-state-modern" data-reveal>
                    <div class="empty-state-icon" aria-hidden="true">
                        <x-service-icon name="elv-solutions" />
                    </div>
                    <h2>Product information coming soon</h2>
                    <p class="mx-auto mb-4" style="max-width:540px">
                        Verified product names, descriptions, and specifications will be added by the Megha Electronics team.
                    </p>
                    <a class="btn btn-brand" href="{{ route('contact') }}">
                        Ask Us a Question &rarr;
                    </a>
                </div>
            @endif
        </div>
    </section>
</main>
@endsection
