@extends('layouts.site')

@section('title', 'MEGHA ELECTRONICS | Innovating Technologies for a Better Tomorrow')
@section('meta_description', 'Explore biometric attendance, CCTV surveillance, access control, boom barriers, fire alarms and integrated ELV technology solutions from Megha Electronics.')

@section('content')
@php
    $heroSlides = config('megha.hero_slides', []);
    $homeServices = config('megha.services', []);
    $workflowSteps = config('megha.workflow_steps', []);
    $faqs = config('megha.faqs', []);

    $spotlightItems = [
        [
            'tag' => 'Workforce Management',
            'title' => 'Biometric Time & Attendance',
            'desc' => 'Simplify employee attendance tracking, leave monitoring, holiday schedules, and daily or monthly reporting.',
            'image' => 'images/biometric-solution.jpg',
            'icon' => 'biometric-time-attendance',
            'url' => route('services.biometric'),
            'cta' => 'Explore Biometric Solution',
        ],
        [
            'tag' => 'Visual Security',
            'title' => 'Video Surveillance (CCTV)',
            'desc' => 'Indoor, outdoor, dome, IR dome, and PTZ camera configurations tailored for offices, schools, shops, and homes.',
            'image' => 'images/slide-cctv.jpg',
            'icon' => 'video-surveillance',
            'url' => route('services.show', 'video-surveillance'),
            'cta' => 'Explore CCTV Solutions',
        ],
        [
            'tag' => 'Building Infrastructure',
            'title' => 'Extra Low Voltage (ELV) & Access',
            'desc' => 'Consultancy, design, installation, and commissioning across CCTV, access control, network cabling, and fire alarms.',
            'image' => 'images/hero-showcase.jpg',
            'icon' => 'elv-solutions',
            'url' => route('services.show', 'elv-solutions'),
            'cta' => 'Explore ELV Solutions',
        ],
    ];

    $whyChooseItems = [
        [
            'icon' => 'it-security-solutions',
            'title' => 'Consultancy & System Design',
            'desc' => 'Structured advisory and tailored architecture across auto identification, access control, CCTV, and ELV systems.',
        ],
        [
            'icon' => 'elv-solutions',
            'title' => 'Turnkey Integration',
            'desc' => 'End-to-end execution connecting biometric devices, ERP workflows, payroll software, and building infrastructure.',
        ],
        [
            'icon' => 'video-surveillance',
            'title' => 'Configurable Solutions',
            'desc' => 'Hardware and software offered in flexible configurations matched to your site layout and operational goals.',
        ],
        [
            'icon' => 'access-control',
            'title' => 'Centralized Control',
            'desc' => 'Real-time attendance, visitor tracking, and multi-door access administration from unified management interfaces.',
        ],
        [
            'icon' => 'guard-tour',
            'title' => 'Multi-Industry Readiness',
            'desc' => 'Practical deployments for offices, manufacturing units, schools, hospitals, hotels, and residential communities.',
        ],
        [
            'icon' => 'epabx-system',
            'title' => 'Installation & Maintenance',
            'desc' => 'Dependable commissioning, team handover, and responsive post-installation technical support.',
        ],
    ];
@endphp

<main>

    <!-- FULL-WIDTH HOMEPAGE HERO BANNER SLIDER -->
    <section class="hero-banner-section" aria-label="Featured electronics and security solutions">
        <div id="heroBannerSlider"
             class="carousel slide carousel-fade"
             data-bs-ride="carousel"
             data-bs-interval="4500"
             data-bs-pause="hover"
             data-bs-touch="true">

            <!-- Pagination Dots -->
            <div class="carousel-indicators hero-slider-indicators">
                @foreach ($heroSlides as $idx => $slide)
                    <button type="button"
                            data-bs-target="#heroBannerSlider"
                            data-bs-slide-to="{{ $idx }}"
                            class="{{ $idx === 0 ? 'active' : '' }}"
                            aria-current="{{ $idx === 0 ? 'true' : 'false' }}"
                            aria-label="Slide {{ $idx + 1 }}: {{ $slide['title'] }}"></button>
                @endforeach
            </div>

            <!-- Slides -->
            <div class="carousel-inner">
                @foreach ($heroSlides as $idx => $slide)
                    @php
                        $customSlideImg = ($idx === 0 && !empty($settings['home_hero_image']))
                            ? asset('storage/'.$settings['home_hero_image'])
                            : null;
                        $slideImagePath = (!empty($slide['image']) && file_exists(public_path($slide['image'])))
                            ? asset($slide['image'])
                            : ((!empty($slide['fallback_image']) && file_exists(public_path($slide['fallback_image'])))
                                ? asset($slide['fallback_image'])
                                : null);
                        $resolvedImage = $customSlideImg ?? $slideImagePath;

                        $ctaUrl = isset($slide['cta_param'])
                            ? route($slide['cta_route'], $slide['cta_param'])
                            : route($slide['cta_route']);
                        $secondaryUrl = isset($slide['secondary_route'])
                            ? route($slide['secondary_route'])
                            : route('contact');

                        $slideTitle = ($idx === 3 && !empty($settings['home_hero_title']))
                            ? $settings['home_hero_title']
                            : $slide['title'];
                        $slideDesc = ($idx === 3 && !empty($settings['home_hero_text']))
                            ? $settings['home_hero_text']
                            : $slide['description'];
                    @endphp

                    <div class="carousel-item hero-slide {{ $idx === 0 ? 'active' : '' }}">
                        <div class="hero-slide-media">
                            @if ($resolvedImage)
                                <img src="{{ $resolvedImage }}"
                                     alt="{{ $slideTitle }}"
                                     class="hero-slide-bg"
                                     @if ($idx === 0) fetchpriority="high" @else loading="lazy" @endif>
                            @else
                                <div class="hero-slide-fallback-bg" aria-hidden="true"></div>
                            @endif
                            <div class="hero-slide-scrim" aria-hidden="true"></div>
                            <div class="hero-grid-bg" aria-hidden="true"></div>
                        </div>

                        <div class="container hero-slide-content-wrap">
                            <div class="hero-slide-content">
                                <span class="hero-eyebrow">
                                    <span class="eyebrow-dot" aria-hidden="true"></span>
                                    {{ $slide['eyebrow'] }}
                                </span>

                                @if ($idx === 0)
                                    <h1 class="hero-slide-title mt-3">{{ $slideTitle }}</h1>
                                @else
                                    <h2 class="hero-slide-title mt-3">{{ $slideTitle }}</h2>
                                @endif

                                <p class="hero-slide-desc mt-3 mb-0">{{ $slideDesc }}</p>

                                <div class="d-flex flex-wrap gap-3 mt-4 pt-1">
                                    <a href="{{ $ctaUrl }}" class="btn btn-brand hero-slide-cta">
                                        {{ $slide['cta_label'] }}
                                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                            <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </a>

                                    @if (!empty($slide['secondary_label']))
                                        <a href="{{ $secondaryUrl }}" class="btn btn-hero-ghost hero-slide-cta">
                                            {{ $slide['secondary_label'] }}
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Previous / Next Controls -->
            <button class="carousel-control-prev hero-slider-control"
                    type="button"
                    data-bs-target="#heroBannerSlider"
                    data-bs-slide="prev"
                    aria-label="Previous slide">
                <span class="hero-control-circle" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="m15 18-6-6 6-6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
            </button>
            <button class="carousel-control-next hero-slider-control"
                    type="button"
                    data-bs-target="#heroBannerSlider"
                    data-bs-slide="next"
                    aria-label="Next slide">
                <span class="hero-control-circle" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="m9 6 6 6-6 6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
            </button>
        </div>

        <!-- Verified Business Summary Bar -->
        <div class="hero-trust-banner">
            <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div class="d-flex align-items-center gap-2 fw-bold hero-tagline-pill">
                    <span class="eyebrow-dot" aria-hidden="true"></span>
                    <span>MEGHA ELECTRONICS &mdash; Innovating Technologies for a Better Tomorrow</span>
                </div>

                <div class="d-flex flex-wrap gap-3 gap-lg-4">
                    <div class="hero-trust-item">
                        <span class="hero-trust-check" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="m5 12 4.5 4.5L19 7" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <span>{{ count($homeServices) }} Integrated Solutions</span>
                    </div>
                    <div class="hero-trust-item">
                        <span class="hero-trust-check" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="m5 12 4.5 4.5L19 7" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <span>Consultancy &amp; Turnkey Delivery</span>
                    </div>
                    <div class="hero-trust-item">
                        <span class="hero-trust-check" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="m5 12 4.5 4.5L19 7" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <span>Security, Workforce &amp; ELV</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURED SOLUTIONS / POPULAR CATEGORIES -->
    <section class="section-space band-gradient-blue">
        <div class="container">
            <x-section-heading
                eyebrow="Featured Categories"
                title="Core Security & Automation Solutions"
                description="Explore flagship technology categories delivered by Megha Electronics for offices, institutions, and residential premises."
                align="center"
            />

            <div class="row g-4 card-strip-mobile">
                @foreach ($spotlightItems as $item)
                    <div class="col-md-4" data-reveal>
                        <article class="spotlight-card h-100 d-flex flex-column">
                            <div class="spotlight-media">
                                @if (!empty($item['image']) && file_exists(public_path($item['image'])))
                                    <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}" loading="lazy">
                                @else
                                    <div class="intro-mark w-100 h-100 rounded-0 position-relative">
                                        <x-service-icon :name="$item['icon']" style="width:62px;height:62px;position:relative;z-index:1;color:#67E8F9;" />
                                    </div>
                                @endif
                                <span class="spotlight-tag">{{ $item['tag'] }}</span>
                            </div>

                            <div class="spotlight-body d-flex flex-column flex-grow-1">
                                <h3>{{ $item['title'] }}</h3>
                                <p class="flex-grow-1">{{ $item['desc'] }}</p>
                                <a href="{{ $item['url'] }}" class="service-read-more">
                                    {{ $item['cta'] }}
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- OUR SERVICES SECTION (TWO-ROW INFINITE MARQUEE SLIDER) -->
    @php
        $allServices = collect($homeServices)->values();

        if ($services->isNotEmpty()) {
            $allServices = $allServices->concat($services->values());
        }

        $indexedServices = $allServices->map(fn ($item, $idx) => [
            'item' => $item,
            'index' => $idx,
        ]);

        $splitPoint = (int) ceil($indexedServices->count() / 2);
        $topRowServices = $indexedServices->slice(0, $splitPoint)->values();
        $bottomRowServices = $indexedServices->slice($splitPoint)->values();

        if ($bottomRowServices->isEmpty()) {
            $bottomRowServices = $topRowServices;
        }
    @endphp

    <section class="section-space band-soft-mesh" id="services-directory">
        <div class="container">
            <x-section-heading
                eyebrow="Our Expertise"
                title="Complete Electronics & Security Services"
                description="Explore our full range of electronic security, workforce management, communication, and ELV solutions."
                align="center"
            />

            <div class="services-marquee-stack">
                <!-- ROW 1: RIGHT TO LEFT -->
                <div class="services-marquee services-marquee--rtl" role="region" aria-label="Featured electronics and security services row 1">
                    <div class="services-marquee-track">
                        <div class="services-marquee-group">
                            @foreach ($topRowServices as $entry)
                                <div class="service-marquee-card">
                                    <x-service-card :service="$entry['item']" :index="$entry['index']" />
                                </div>
                            @endforeach
                        </div>
                        <div class="services-marquee-group services-marquee-group--clone" aria-hidden="true">
                            @foreach ($topRowServices as $entry)
                                <div class="service-marquee-card">
                                    <x-service-card :service="$entry['item']" :index="$entry['index']" :is-duplicate="true" />
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- ROW 2: LEFT TO RIGHT -->
                <div class="services-marquee services-marquee--ltr" role="region" aria-label="Additional electronics and security services row 2">
                    <div class="services-marquee-track">
                        <div class="services-marquee-group">
                            @foreach ($bottomRowServices as $entry)
                                <div class="service-marquee-card">
                                    <x-service-card :service="$entry['item']" :index="$entry['index']" />
                                </div>
                            @endforeach
                        </div>
                        <div class="services-marquee-group services-marquee-group--clone" aria-hidden="true">
                            @foreach ($bottomRowServices as $entry)
                                <div class="service-marquee-card">
                                    <x-service-card :service="$entry['item']" :index="$entry['index']" :is-duplicate="true" />
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <a href="{{ route('services') }}" class="btn btn-brand">
                    Explore All Services in Detail
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </div>
    </section>

    <!-- PRODUCTS SHOWCASE -->
    <section class="section-space bg-surface">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
                <x-section-heading
                    class="mb-0"
                    eyebrow="What We Offer"
                    title="Our Products"
                    description="Browse the products published by Megha Electronics. Product specifications and details are managed by our team."
                />

                @if ($products->isNotEmpty())
                    <a class="btn btn-outline-brand flex-shrink-0" href="{{ route('products.index') }}">
                        View All Products &rarr;
                    </a>
                @endif
            </div>

            @if ($products->isNotEmpty())
                <div class="row g-4 card-strip-mobile">
                    @foreach ($products as $product)
                        <div class="col-md-4" data-reveal>
                            <x-product-card :product="$product" />
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state-modern" data-reveal>
                    <div class="empty-state-icon" aria-hidden="true">
                        <x-service-icon name="elv-solutions" />
                    </div>
                    <h3>Product information coming soon</h3>
                    <p class="mx-auto mb-4" style="max-width:540px">
                        Product names, descriptions, and technical specifications will be published here when provided by Megha Electronics.
                    </p>
                    <a href="{{ route('contact') }}" class="btn btn-outline-brand">
                        Enquire About Available Systems &rarr;
                    </a>
                </div>
            @endif
        </div>
    </section>

    <!-- HOW IT WORKS -->
    <section class="section-space band-deep-navy">
        <div class="container position-relative" style="z-index: 2;">
            <x-section-heading
                eyebrow="How It Works"
                title="Simple Path from Enquiry to Deployment"
                description="Follow our streamlined four-step consultation workflow to plan and deploy the right electronics solution for your premises."
                align="center"
            />

            <div class="workflow-grid">
                @foreach ($workflowSteps as $step)
                    <article class="band-glass-card text-center" data-reveal="zoom">
                        <div class="workflow-step-badge">{{ $step['step'] }}</div>
                        <h3 class="h5 fw-bold mb-2">{{ $step['title'] }}</h3>
                        <p class="small mb-0">{{ $step['description'] }}</p>
                    </article>
                @endforeach
            </div>

            <div class="text-center mt-5">
                <a href="{{ route('contact') }}" class="btn btn-brand">
                    Start Your Service Request &rarr;
                </a>
            </div>
        </div>
    </section>

    <!-- WHY CHOOSE US & PRINCIPLES -->
    <section class="section-space band-gradient-cyan">
        <div class="container">
            <x-section-heading
                eyebrow="Why Choose Us"
                title="A Thoughtful Approach to Modern Infrastructure"
                description="Built around verified technical priorities, clear planning, and responsive customer communication."
                align="center"
            />

            <div class="infrastructure-marquee" role="region" aria-label="Why choose Megha Electronics">
                <div class="infrastructure-marquee-track">
                    <div class="infrastructure-marquee-group">
                        @foreach ($whyChooseItems as $pillar)
                            <div class="infrastructure-marquee-card">
                                <article class="pillar-card infrastructure-card-inner h-100 w-100 d-flex flex-column">
                                    <div class="icon-tile infrastructure-card-icon" aria-hidden="true">
                                        <x-service-icon :name="$pillar['icon']" />
                                    </div>
                                    <h3 class="infrastructure-card-title">{{ $pillar['title'] }}</h3>
                                    <p class="infrastructure-card-description">{{ $pillar['desc'] }}</p>
                                </article>
                            </div>
                        @endforeach
                    </div>

                    <div class="infrastructure-marquee-group infrastructure-marquee-group--clone" aria-hidden="true">
                        @foreach ($whyChooseItems as $pillar)
                            <div class="infrastructure-marquee-card">
                                <article class="pillar-card infrastructure-card-inner h-100 w-100 d-flex flex-column">
                                    <div class="icon-tile infrastructure-card-icon">
                                        <x-service-icon :name="$pillar['icon']" />
                                    </div>
                                    <h3 class="infrastructure-card-title">{{ $pillar['title'] }}</h3>
                                    <p class="infrastructure-card-description">{{ $pillar['desc'] }}</p>
                                </article>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ABOUT PREVIEW BAND -->
    <section class="section-space band-soft-mesh">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6" data-reveal="left">
                    <div class="about-media-frame">
                        @if (file_exists(public_path('images/biometric-solution.jpg')))
                            <img src="{{ asset('images/biometric-solution.jpg') }}"
                                 alt="Megha Electronics biometric and smart security hardware"
                                 loading="lazy">
                        @else
                            <div class="intro-mark">
                                <svg viewBox="0 0 80 80" fill="none" aria-hidden="true">
                                    <path d="M13 40h12l8-18 13 36 8-18h13" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                                    <circle cx="40" cy="40" r="32" stroke="currentColor" stroke-opacity=".35" stroke-width="1.5"/>
                                </svg>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="col-lg-6" data-reveal="right">
                    <x-section-heading
                        class="mb-4"
                        eyebrow="About Megha Electronics"
                        title="IT, Security & ELV Solutions Built Around Your Operations."
                        :description="$settings['about_intro'] ?? 'Megha Electronics provides IT and security solutions across Biometric Time & Attendance, Access Control, CCTV Surveillance, and Extra Low Voltage (ELV) systems. From consultancy and system integration to installation and maintenance, we configure solutions to match your premises requirements.'"
                    />

                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <div class="theme-mini-card p-3 rounded-4 border h-100">
                                <span class="eyebrow d-block mb-1">Mission</span>
                                <p class="small text-secondary mb-0">
                                    {{ Str::limit($settings['mission'] ?? 'Delivering reliable electronic security and communication systems tailored to real-world premises.', 120) }}
                                </p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="theme-mini-card p-3 rounded-4 border h-100">
                                <span class="eyebrow d-block mb-1">Vision</span>
                                <p class="small text-secondary mb-0">
                                    {{ Str::limit($settings['vision'] ?? 'Innovating technologies for a better tomorrow across workplaces and communities.', 120) }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <a class="btn btn-outline-brand" href="{{ route('about') }}">
                        Learn More About Us &rarr;
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- CLIENT TESTIMONIALS PLACEHOLDER (NO FABRICATED REVIEWS) -->
    <section class="section-space bg-surface">
        <div class="container">
            <x-section-heading
                eyebrow="Client Feedback"
                title="Client Reviews & Project Stories"
                description="Verified customer feedback and project testimonials will be published here once shared and approved by our clients."
                align="center"
            />

            <div class="reviews-marquee" role="region" aria-label="Client feedback slots">
                <div class="reviews-marquee-track">
                    <div class="reviews-marquee-group">
                        @for ($i = 1; $i <= 4; $i++)
                            <div class="reviews-marquee-card">
                                <article class="testimonial-placeholder-card reviews-card-inner w-100 h-100">
                                    <div>
                                        <div class="testimonial-quote-icon reviews-card-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none">
                                                <path d="M10 11H6a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v6c0 2.5-1.5 4.5-4 5m13-7h-4a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v6c0 2.5-1.5 4.5-4 5" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <h3 class="h6 fw-bold text-navy mb-2 reviews-card-title">Verified Feedback Slot {{ sprintf('%02d', $i) }}</h3>
                                        <p class="small text-muted mb-0 reviews-card-description">
                                            Reserved for authentic customer experiences with Megha Electronics installations and support.
                                        </p>
                                    </div>
                                    <div class="pt-3 mt-3 border-top small text-muted fw-semibold reviews-card-description">
                                        Pending verified client submission
                                    </div>
                                </article>
                            </div>
                        @endfor
                    </div>

                    <div class="reviews-marquee-group reviews-marquee-group--clone" aria-hidden="true">
                        @for ($i = 1; $i <= 4; $i++)
                            <div class="reviews-marquee-card">
                                <article class="testimonial-placeholder-card reviews-card-inner w-100 h-100">
                                    <div>
                                        <div class="testimonial-quote-icon reviews-card-icon">
                                            <svg viewBox="0 0 24 24" fill="none">
                                                <path d="M10 11H6a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v6c0 2.5-1.5 4.5-4 5m13-7h-4a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v6c0 2.5-1.5 4.5-4 5" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <h3 class="h6 fw-bold text-navy mb-2 reviews-card-title">Verified Feedback Slot {{ sprintf('%02d', $i) }}</h3>
                                        <p class="small text-muted mb-0 reviews-card-description">
                                            Reserved for authentic customer experiences with Megha Electronics installations and support.
                                        </p>
                                    </div>
                                    <div class="pt-3 mt-3 border-top small text-muted fw-semibold reviews-card-description">
                                        Pending verified client submission
                                    </div>
                                </article>
                            </div>
                        @endfor
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- GALLERY SECTION (WHEN PUBLISHED IMAGES EXIST) -->
    @if ($gallery->isNotEmpty())
        <section class="section-space band-gradient-blue">
            <div class="container">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
                    <x-section-heading
                        class="mb-0"
                        eyebrow="Gallery"
                        title="A Closer Look at Our Work"
                        description="Images shared by Megha Electronics."
                    />

                    <a class="btn btn-outline-brand flex-shrink-0" href="{{ route('gallery') }}">
                        Visit the Gallery &rarr;
                    </a>
                </div>

                <div class="row g-4">
                    @foreach ($gallery as $image)
                        <div class="col-6 col-lg-3" data-reveal>
                            <figure class="gallery-card m-0 h-100">
                                <div class="gallery-card-media">
                                    <img src="{{ asset('storage/'.$image->image_path) }}"
                                         alt="{{ $image->alt_text ?: ($image->title ?: 'Megha Electronics gallery image') }}"
                                         loading="lazy">
                                </div>
                                @if ($image->title)
                                    <figcaption class="p-3 small fw-semibold text-navy">
                                        {{ $image->title }}
                                    </figcaption>
                                @endif
                            </figure>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- FAQ ACCORDION SECTION -->
    <section class="section-space {{ $gallery->isNotEmpty() ? 'bg-surface' : 'band-soft-mesh' }}">
        <div class="container">
            <x-section-heading
                eyebrow="Frequently Asked Questions"
                title="Answers to Common Enquiries"
                description="Helpful guidance on our solutions, consultation workflow, and how to connect with our team."
                align="center"
            />

            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="accordion faq-accordion" id="homeFaqAccordion">
                        @foreach ($faqs as $idx => $faq)
                            <div class="accordion-item" data-reveal>
                                <h3 class="accordion-header" id="faqHeading{{ $idx }}">
                                    <button class="accordion-button {{ $idx > 0 ? 'collapsed' : '' }}"
                                            type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#faqCollapse{{ $idx }}"
                                            aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}"
                                            aria-controls="faqCollapse{{ $idx }}">
                                        {{ $faq['question'] }}
                                    </button>
                                </h3>
                                <div id="faqCollapse{{ $idx }}"
                                     class="accordion-collapse collapse {{ $idx === 0 ? 'show' : '' }}"
                                     aria-labelledby="faqHeading{{ $idx }}"
                                     data-bs-parent="#homeFaqAccordion">
                                    <div class="accordion-body">
                                        {{ $faq['answer'] }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FINAL CTA SECTION -->
    <section class="section-space bg-surface">
        <div class="container">
            <div class="cta-band d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4" data-reveal>
                <div>
                    <span class="eyebrow text-info">START A CONVERSATION</span>
                    <h2 class="h2 fw-bold mt-2 mb-2 text-white">
                        Have a technology or security enquiry?
                    </h2>
                    <p class="mb-0 text-white-50" style="max-width:560px">
                        Share your requirements with the Megha Electronics team to explore compatible solutions for your premises.
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-3 flex-shrink-0">
                    <a class="btn btn-light rounded-pill px-4 py-3 fw-bold text-dark"
                       href="{{ route('contact') }}">
                        Book a Service &rarr;
                    </a>
                    <a class="btn btn-hero-ghost"
                       href="{{ route('services') }}">
                        View Services
                    </a>
                </div>
            </div>
        </div>
    </section>

</main>
@endsection
