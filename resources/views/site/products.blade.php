@extends('layouts.site')

@section('title', 'Products | MEGHA ELECTRONICS')
@section('meta_description', 'Explore products from Megha Electronics. Product information is published as provided by the company.')

@section('content')
<main>
    <x-page-hero
        variant="ocean"
        image="images/hero-showcase.jpg"
        eyebrow="Product Catalog"
        title="Electronics & Technology"
        subtitle="Explore the products published by MEGHA ELECTRONICS, complete with company-provided product details, features, and technical specifications."
        :breadcrumbs="[['label' => 'Products']]"
    >
        <a href="{{ route('services') }}" class="btn btn-brand">
            Explore Our Services &rarr;
        </a>
        <a href="{{ route('contact') }}" class="btn btn-hero-ghost">
            Request Product Quote
        </a>
    </x-page-hero>

    <section class="section-space band-soft-mesh">
        <div class="container">
            @if ($products->isNotEmpty())
                <div class="row g-3 g-lg-4 products-catalog-grid">
                    @foreach ($products as $product)
                        <div class="col-6 col-md-4 col-lg-4" data-reveal>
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
                <div class="empty-state-modern" data-reveal="zoom">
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

    <section class="section-space band-gradient-blue">
        <div class="container">
            <div class="cta-band d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-4" data-reveal="zoom">
                <div>
                    <span class="eyebrow text-info">SYSTEM CONSULTATION</span>
                    <h2 class="h2 fw-bold mt-2 mb-2 text-white">Looking for specific hardware or ELV accessories?</h2>
                    <p class="mb-0 text-white-50">Talk with the Megha Electronics team about compatible configurations for your premises.</p>
                </div>
                <a class="btn btn-light rounded-pill px-4 py-3 fw-bold text-dark flex-shrink-0" href="{{ route('contact') }}">
                    Enquire Now &rarr;
                </a>
            </div>
        </div>
    </section>
</main>
@endsection
