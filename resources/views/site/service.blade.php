@extends('layouts.site')

@section('title', ($service['meta_title'] ?? $service['name']).' | MEGHA ELECTRONICS')
@section('meta_description', $service['meta_description'] ?? ($service['summary'] ?? 'Explore electronics and security solutions from Megha Electronics.'))

@section('content')
@php
    $lifecycleStages = config('megha.lifecycle_stages', []);
    $categoryHeroImage = match ($service['category'] ?? '') {
        'workforce' => 'images/biometric-solution.jpg',
        'security' => 'images/slide-cctv.jpg',
        default => 'images/hero-showcase.jpg',
    };
@endphp

<main>
    <!-- SERVICE HERO -->
    <section class="services-hero">
        @if (!empty($service['image_path']))
            <img class="page-hero-bg-img" src="{{ asset('storage/'.$service['image_path']) }}" alt="" aria-hidden="true" fetchpriority="high">
        @elseif (!empty($service['image']) && file_exists(public_path($service['image'])))
            <img class="page-hero-bg-img" src="{{ asset($service['image']) }}" alt="" aria-hidden="true" fetchpriority="high">
        @elseif (file_exists(public_path($categoryHeroImage)))
            <img class="page-hero-bg-img" src="{{ asset($categoryHeroImage) }}" alt="" aria-hidden="true" fetchpriority="high">
        @endif

        <div class="page-hero-scrim" aria-hidden="true"></div>
        <div class="hero-grid-bg" aria-hidden="true"></div>

        <div class="container position-relative" style="z-index: 2;">
            <nav aria-label="Breadcrumb" class="mb-3 hero-anim hero-anim--1">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a class="text-white-50" href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a class="text-white-50" href="{{ route('services') }}">Our Services</a></li>
                    <li class="breadcrumb-item active text-white" aria-current="page">{{ $service['name'] }}</li>
                </ol>
            </nav>

            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <div class="hero-anim hero-anim--1">
                        <span class="hero-eyebrow mb-3">
                            <span class="eyebrow-dot" aria-hidden="true"></span>
                            {{ $service['category_label'] ?? 'OUR SOLUTIONS' }}
                        </span>
                    </div>

                    <h1 class="hero-anim hero-anim--2">{{ $service['name'] }}</h1>

                    @if (!empty($service['summary']))
                        <p class="mt-3 hero-anim hero-anim--3">{{ $service['summary'] }}</p>
                    @endif

                    <div class="d-flex flex-wrap gap-3 mt-4 hero-anim hero-anim--4">
                        <a href="{{ route('contact', ['interest' => $service['name']]) }}" class="btn btn-brand">
                            Request a Quote &rarr;
                        </a>
                        <a href="{{ route('services') }}" class="btn btn-hero-ghost">
                            All Services
                        </a>
                    </div>
                </div>

                <div class="col-lg-5 hero-anim hero-anim--3">
                    @if (!empty($service['image_path']))
                        <div class="hero-showcase-card">
                            <div class="hero-showcase-media">
                                <img src="{{ asset('storage/'.$service['image_path']) }}" alt="{{ $service['name'] }}" fetchpriority="high">
                            </div>
                        </div>
                    @elseif (!empty($service['image']) && file_exists(public_path($service['image'])))
                        <div class="hero-showcase-card">
                            <div class="hero-showcase-media">
                                <img src="{{ asset($service['image']) }}" alt="{{ $service['name'] }}" fetchpriority="high">
                            </div>
                        </div>
                    @else
                        <div class="biometric-visual">
                            <div class="fingerprint-circle">
                                <x-service-icon :name="$service['id']" />
                            </div>
                            <div class="biometric-visual-label text-uppercase">
                                {{ $service['category_label'] ?? 'MEGHA ELECTRONICS SOLUTION' }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="services-hero-orb orb-one" aria-hidden="true"></div>
            <div class="services-hero-orb orb-two" aria-hidden="true"></div>
        </div>
    </section>

    <!-- SOLUTION OVERVIEW & CAPABILITIES -->
    <section class="section-space band-gradient-blue">
        <div class="container">
            <div class="row g-5 align-items-start">
                <div class="col-lg-6" data-reveal="left">
                    <span class="eyebrow-pill mb-2">
                        <span class="eyebrow-dot" aria-hidden="true"></span>
                        Solution Overview
                    </span>
                    <h2 class="display-6 fw-bold text-navy mt-2 mb-3">
                        About {{ $service['name'] }}
                    </h2>

                    @if (!empty($service['description']))
                        <div class="text-secondary lh-lg mb-4">
                            {!! nl2br(e($service['description'])) !!}
                        </div>
                    @endif

                    @if (!empty($service['applications']))
                        <div class="contact-card mt-4">
                            <span class="eyebrow d-block mb-2">SUITABLE ENVIRONMENTS &amp; APPLICATIONS</span>
                            <div class="d-flex flex-wrap gap-2 mt-2">
                                @foreach ($service['applications'] as $application)
                                    <span class="service-cat-pill">{{ $application }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <div class="col-lg-6" data-reveal="right">
                    <div class="service-features-panel">
                        <span class="eyebrow">KEY CAPABILITIES</span>
                        <h3 class="h4 fw-bold text-navy mt-2 mb-4">
                            What this solution provides
                        </h3>

                        @if (!empty($service['features']))
                            <div class="row g-3">
                                @foreach ($service['features'] as $feature)
                                    <div class="col-md-6">
                                        <div class="service-feature-item">
                                            <span class="feature-check" aria-hidden="true">✓</span>
                                            <span>{{ $feature }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-secondary mb-0">
                                Configurations and implementation options are planned around your premises layout and operational requirements.
                            </p>
                        @endif

                        <div class="service-bottom-note mt-4">
                            <strong>Planning a deployment for your premises?</strong>
                            <p class="mb-0 mt-1 small text-secondary">
                                Connect with the Megha Electronics team to discuss compatible hardware/software configurations and site integration.
                            </p>
                        </div>

                        <div class="mt-4">
                            <a href="{{ route('contact', ['interest' => $service['name']]) }}" class="btn btn-brand">
                                Enquire About {{ $service['name'] }} &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CONSULTANCY, INSTALLATION, INTEGRATION & MAINTENANCE -->
    <section class="section-space band-deep-navy">
        <div class="container position-relative" style="z-index: 2;">
            <x-section-heading
                eyebrow="Service Lifecycle"
                title="Consultancy, Installation, Integration & Maintenance"
                description="Every deployment is supported across four structured stages to match your site and operational requirements."
                align="center"
            />

            <div class="workflow-grid">
                @foreach ($lifecycleStages as $stage)
                    <article class="band-glass-card text-center" data-reveal="zoom">
                        <div class="workflow-step-badge">{{ $stage['step'] }}</div>
                        <h3 class="h5 fw-bold mb-2">{{ $stage['title'] }}</h3>
                        <p class="small mb-0">{{ $stage['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- RELATED SERVICES -->
    @if (!empty($relatedServices) && $relatedServices->isNotEmpty())
        <section class="section-space band-soft-mesh">
            <div class="container">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
                    <x-section-heading
                        class="mb-0"
                        eyebrow="Explore More"
                        title="Related Technology Solutions"
                        description="Discover complementary security, workforce, and infrastructure services."
                    />
                    <a class="btn btn-outline-brand flex-shrink-0" href="{{ route('services') }}">
                        View All Services &rarr;
                    </a>
                </div>

                <div class="row g-3 g-lg-4 related-services-row card-strip-mobile">
                    @foreach ($relatedServices as $related)
                        <div class="col-md-4" data-reveal>
                            <x-service-card :service="$related" />
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- FINAL CTA -->
    <section class="section-space bg-surface">
        <div class="container">
            <div class="cta-band text-center" data-reveal="zoom">
                <span class="eyebrow text-info">BOOK A CONSULTATION</span>
                <h2 class="display-6 fw-bold mt-3 text-white">
                    Ready to discuss {{ $service['name'] }}?
                </h2>
                <p class="text-white-50 mt-3 mx-auto" style="max-width:580px">
                    Share your organization or building requirements with Megha Electronics for tailored consultation and support.
                </p>
                <a href="{{ route('contact', ['interest' => $service['name']]) }}"
                   class="btn btn-light rounded-pill px-4 py-3 fw-bold text-dark mt-3">
                    Book a Service / Request Quote &rarr;
                </a>
            </div>
        </div>
    </section>
</main>
@endsection
