@extends('layouts.site')

@section('title', ($product->meta_title ?: $product->name).' | MEGHA ELECTRONICS')
@section('meta_description', $product->meta_description ?: ($product->summary ?: 'Product information from Megha Electronics.'))

@section('content')
<main>
    <x-page-hero
        variant="navy"
        :eyebrow="$product->category?->name ?: 'Product'"
        :title="$product->name"
        :subtitle="$product->summary"
        :breadcrumbs="[
            ['label' => 'Products', 'url' => route('products.index')],
            ['label' => $product->name],
        ]"
    >
        <a class="btn btn-brand" href="{{ route('contact', ['interest' => $product->name]) }}">
            Enquire About This Product &rarr;
        </a>
        <a class="btn btn-hero-ghost" href="{{ route('products.index') }}">
            &larr; All Products
        </a>
    </x-page-hero>

    <section class="section-space band-gradient-blue">
        <div class="container">
            <div class="row g-5 align-items-start">
                <div class="col-lg-6" data-reveal="left">
                    <div class="contact-card p-3">
                        @if ($product->image_path)
                            <img class="w-100 rounded-3"
                                 style="height:auto;max-height:520px;object-fit:cover;"
                                 src="{{ asset('storage/'.$product->image_path) }}"
                                 alt="{{ $product->name }}"
                                 fetchpriority="high">
                        @else
                            <div class="product-art" style="height:360px" aria-hidden="true">
                                <div class="text-center">
                                    <x-service-icon name="elv-solutions" style="width:64px;height:64px;" />
                                    <span class="eyebrow d-block mt-3">Product image to be supplied</span>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="col-lg-6" data-reveal="right">
                    @if ($product->description)
                        <div class="contact-card mb-4 text-secondary lh-lg">
                            {!! nl2br(e($product->description)) !!}
                        </div>
                    @endif

                    @if ($product->specifications)
                        <div class="contact-card mb-4">
                            <h2 class="h5 fw-bold text-navy mb-3">Technical Specifications</h2>
                            <ul class="list-unstyled d-grid gap-2 mb-0 text-secondary">
                                @foreach ($product->specifications as $specification)
                                    <li class="d-flex align-items-start gap-2">
                                        <span class="feature-check mt-1" aria-hidden="true">✓</span>
                                        <span>{{ $specification }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if ($product->features)
                        <div class="contact-card mb-4">
                            <h2 class="h5 fw-bold text-navy mb-3">Key Features</h2>
                            <ul class="list-unstyled d-grid gap-2 mb-0 text-secondary">
                                @foreach ($product->features as $feature)
                                    <li class="d-flex align-items-start gap-2">
                                        <span class="feature-check mt-1" aria-hidden="true">✓</span>
                                        <span>{{ $feature }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if ($product->applications)
                        <div class="contact-card mb-4">
                            <h2 class="h5 fw-bold text-navy mb-3">Applications</h2>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach ($product->applications as $application)
                                    <span class="service-cat-pill">{{ $application }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <a class="btn btn-brand" href="{{ route('contact', ['interest' => $product->name]) }}">
                            Enquire about this product &rarr;
                        </a>
                        <a class="btn btn-outline-brand" href="{{ route('products.index') }}">
                            &larr; Back to Products
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
