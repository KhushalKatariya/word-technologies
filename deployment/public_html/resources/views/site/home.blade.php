@extends('layouts.site')

@section('title', 'MEGHA ELECTRONICS | Innovating Technologies for a Better Tomorrow')
@section('meta_description', 'Discover innovative electronics and technology solutions from Megha Electronics.')

@section('content')
    <main>
        <section class="hero">
            @if (!empty($settings['home_hero_image']))
                <img class="hero-photo" src="{{ asset('storage/'.$settings['home_hero_image']) }}" alt="" fetchpriority="high">
            @endif
            <div class="container hero-inner">
                <span class="eyebrow text-info">MEGHA ELECTRONICS</span>
                <h1 class="mt-3">{{ $settings['home_hero_title'] ?? 'Innovating Technologies for a Better Tomorrow' }}</h1>
                <p class="mt-4">{{ $settings['home_hero_text'] ?? 'Discover innovative electronics and technology solutions from Megha Electronics.' }}</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="{{ route('products.index') }}" class="btn btn-brand">Explore our products <span aria-hidden="true">&rarr;</span></a>
                    <a href="{{ route('contact') }}" class="btn btn-outline-light rounded-pill px-4 py-3 fw-bold">Contact us</a>
                </div>
                <div class="hero-art" aria-hidden="true">
                    <div class="orbit"></div><div class="orbit"></div><div class="core">
                        <svg viewBox="0 0 80 80" fill="none"><rect x="24" y="24" width="32" height="32" rx="5" stroke="currentColor" stroke-width="2"/><path d="M31 16v8m9-8v8m9-8v8m7 7h8m-8 9h8m-8 9h8m-41-27h8m-8 9h8m-8 9h8m7 24v-8m9 8v-8m9 8v-8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M34 34h12v12H34z" fill="currentColor" fill-opacity=".4"/></svg>
                    </div>
                    <span class="node one"></span><span class="node two"></span><span class="node three"></span>
                </div>
            </div>
        </section>

        <section class="section-space">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-5">
                        <div class="section-heading mb-0">
                            <span class="eyebrow">About Megha Electronics</span>
                            <h2>Technology, with a forward-looking perspective.</h2>
                            <p>{{ $settings['about_intro'] ?? 'Discover innovative electronics and technology solutions from Megha Electronics. Official company information will be added here.' }}</p>
                            <a class="text-link" href="{{ route('about') }}">Learn about us <span aria-hidden="true">&rarr;</span></a>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="intro-panel">
                            <div class="intro-mark" aria-hidden="true">
                                <svg viewBox="0 0 80 80" fill="none"><path d="M13 40h12l8-18 13 36 8-18h13" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><circle cx="40" cy="40" r="32" stroke="currentColor" stroke-opacity=".35" stroke-width="1.5"/></svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-space soft-band">
            <div class="container">
                <x-section-heading eyebrow="What we offer" title="Products" description="Browse the products published by Megha Electronics. Product information is managed by the company team." />
                @if ($products->isNotEmpty())
                    <div class="row g-4">
                        @foreach ($products as $product)
                            <div class="col-md-6 col-lg-4"><x-product-card :product="$product" /></div>
                        @endforeach
                    </div>
                    <div class="text-center mt-4"><a class="btn btn-outline-brand" href="{{ route('products.index') }}">View all products</a></div>
                @else
                    <div class="empty-state"><h3>Product information coming soon</h3><p class="mb-0">Product names, descriptions and specifications will be published here when provided by Megha Electronics.</p></div>
                @endif
            </div>
        </section>

        <section class="section-space">
            <div class="container">
                <x-section-heading eyebrow="How we help" title="Services" description="Service information will be published here as soon as the official details are available." />
                @if ($services->isNotEmpty())
                    <div class="row g-4">
                        @foreach ($services as $service)
                            <div class="col-md-6 col-lg-4"><x-service-card :service="$service" /></div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state"><h3>Service information coming soon</h3><p class="mb-0">The Megha Electronics team can add verified service details from the admin panel.</p></div>
                @endif
            </div>
        </section>

        <section class="section-space soft-band">
            <div class="container">
                <x-section-heading eyebrow="Our principles" title="A thoughtful approach to technology" description="We are building this space around the official priorities and expertise of Megha Electronics. Detailed company information can be added by the team." />
                <div class="row g-4">
                    <div class="col-md-4"><article class="feature-card"><div class="icon-tile" aria-hidden="true"><span>01</span></div><h3>Innovation</h3><p>Innovating technologies for a better tomorrow.</p></article></div>
                    <div class="col-md-4"><article class="feature-card"><div class="icon-tile" aria-hidden="true"><span>02</span></div><h3>Technology</h3><p>Electronics and technology solutions, at the heart of what we do.</p></article></div>
                    <div class="col-md-4"><article class="feature-card"><div class="icon-tile" aria-hidden="true"><span>03</span></div><h3>Partnership</h3><p>Connect with our team to discuss your requirements.</p></article></div>
                </div>
            </div>
        </section>

        @if ($gallery->isNotEmpty())
            <section class="section-space">
                <div class="container">
                    <x-section-heading eyebrow="Gallery" title="A closer look" description="Images shared by Megha Electronics." />
                    <div class="row g-3">
                        @foreach ($gallery as $image)
                            <div class="col-6 col-lg-3"><img class="product-image h-100" src="{{ asset('storage/'.$image->image_path) }}" alt="{{ $image->alt_text ?: ($image->title ?: 'Megha Electronics gallery image') }}" loading="lazy"></div>
                        @endforeach
                    </div>
                    <a class="text-link" href="{{ route('gallery') }}">Visit the gallery <span aria-hidden="true">&rarr;</span></a>
                </div>
            </section>
        @endif

        <section class="section-space">
            <div class="container"><div class="cta-band d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4">
                <div><span class="eyebrow text-info">Start a conversation</span><h2 class="h2 fw-bold mt-2 mb-2">Have a technology enquiry?</h2><p class="mb-0 text-white-50">Share your requirements with the Megha Electronics team.</p></div>
                <a class="btn btn-light rounded-pill px-4 py-3 fw-bold" href="{{ route('contact') }}">Contact us <span aria-hidden="true">&rarr;</span></a>
            </div></div>
        </section>
    </main>
@endsection
