@extends('layouts.site')

@section('title', 'MEGHA ELECTRONICS | Innovating Technologies for a Better Tomorrow')
@section('meta_description', 'Explore biometric attendance, CCTV surveillance, access control, boom barriers, fire alarms and integrated ELV technology solutions from Megha Electronics.')

@section('content')
@php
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
            'image' => null,
            'icon' => 'video-surveillance',
            'url' => route('services.show', 'video-surveillance'),
            'cta' => 'Explore CCTV Solutions',
        ],
        [
            'tag' => 'Building Infrastructure',
            'title' => 'Extra Low Voltage (ELV) & Access',
            'desc' => 'Consultancy, design, installation, and commissioning across CCTV, access control, network cabling, and fire alarms.',
            'image' => null,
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

    <!-- HERO SECTION -->
    <section class="hero-modern">
        @if (!empty($settings['home_hero_image']))
            <img class="hero-photo"
                 src="{{ asset('storage/'.$settings['home_hero_image']) }}"
                 alt=""
                 fetchpriority="high">
        @endif

        <div class="hero-grid-bg" aria-hidden="true"></div>
        <div class="hero-orb hero-orb--one" aria-hidden="true"></div>
        <div class="hero-orb hero-orb--two" aria-hidden="true"></div>

        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <span class="hero-eyebrow">
                        <span class="eyebrow-dot" aria-hidden="true"></span>
                        MEGHA ELECTRONICS
                    </span>

                    <h1 class="hero-title mt-4">
                        {{ $settings['home_hero_title'] ?? 'Innovating Technologies for a Better Tomorrow' }}
                    </h1>

                    <p class="hero-lead mt-4 mb-0">
                        {{ $settings['home_hero_text'] ?? 'Discover innovative electronics and technology solutions from Megha Electronics. Smart security, biometric attendance, CCTV surveillance, and integrated ELV infrastructure.' }}
                    </p>

                    <div class="d-flex flex-wrap gap-3 mt-4 pt-1">
                        <a href="{{ route('contact') }}" class="btn btn-brand">
                            Book a Service
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>

                        <a href="{{ route('services') }}" class="btn btn-hero-ghost">
                            Explore Our Services
                        </a>

                        <a href="{{ route('products.index') }}" class="btn btn-hero-ghost">
                            Browse Products
                        </a>
                    </div>

                    <div class="hero-trust-strip">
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

                <div class="col-lg-5">
                    <div class="hero-showcase-wrap">
                        <div class="hero-floating-badge hero-floating-badge--top d-none d-sm-flex">
                            <span class="hero-floating-icon">
                                <x-service-icon name="biometric-time-attendance" />
                            </span>
                            <div>
                                <strong>Biometric &amp; Access</strong>
                                <span>Workforce &amp; entry management</span>
                            </div>
                        </div>

                        <div class="hero-showcase-card">
                            <div class="hero-showcase-media">
                                @if (!empty($settings['home_hero_image']))
                                    <img src="{{ asset('storage/'.$settings['home_hero_image']) }}"
                                         alt="Megha Electronics integrated technology solutions"
                                         fetchpriority="high">
                                @elseif (file_exists(public_path('images/hero-showcase.jpg')))
                                    <img src="{{ asset('images/hero-showcase.jpg') }}"
                                         alt="Modern electronic security and smart building infrastructure"
                                         fetchpriority="high">
                                @else
                                    <div class="intro-mark w-100 h-100 rounded-3">
                                        <svg viewBox="0 0 80 80" fill="none" aria-hidden="true">
                                            <rect x="24" y="24" width="32" height="32" rx="5" stroke="currentColor" stroke-width="2"/>
                                            <path d="M31 16v8m9-8v8m9-8v8m7 7h8m-8 9h8m-8 9h8m-41-27h8m-8 9h8m-8 9h8m7 24v-8m9 8v-8m9 8v-8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                            <path d="M34 34h12v12H34z" fill="currentColor" fill-opacity=".4"/>
                                        </svg>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="hero-floating-badge hero-floating-badge--bottom d-none d-sm-flex">
                            <span class="hero-floating-icon">
                                <x-service-icon name="video-surveillance" />
                            </span>
                            <div>
                                <strong>CCTV &amp; ELV Systems</strong>
                                <span>Integrated premises security</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURED SOLUTIONS / POPULAR CATEGORIES -->
    <section class="section-space bg-surface">
        <div class="container">
            <x-section-heading
                eyebrow="Featured Categories"
                title="Core Security &amp; Automation Solutions"
                description="Explore flagship technology categories delivered by Megha Electronics for offices, institutions, and residential premises."
                align="center"
            />

            <div class="row g-4">
                @foreach ($spotlightItems as $item)
                    <div class="col-md-6 col-lg-4" data-reveal>
                        <article class="spotlight-card h-100 d-flex flex-column">
                            <div class="spotlight-media">
                                @if (!empty($item['image']) && file_exists(public_path($item['image'])))
                                    <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}" loading="lazy">
                                @else
                                    <div class="intro-mark w-100 h-100 rounded-0 position-relative">
                                        <svg class="position-absolute inset-0 w-100 h-100 opacity-25" viewBox="0 0 320 200" fill="none" aria-hidden="true">
                                            <path d="M0 40h320M0 100h320M0 160h320M80 0v200M160 0v200M240 0v200" stroke="#67E8F9" stroke-width="0.75"/>
                                            <circle cx="160" cy="100" r="56" stroke="#67E8F9" stroke-width="1" stroke-dasharray="4 4"/>
                                            <circle cx="160" cy="100" r="82" stroke="#2563EB" stroke-width="1"/>
                                        </svg>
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

    <!-- OUR SERVICES SECTION -->
    <section class="section-space soft-band" id="services-directory">
        <div class="container">
            <x-section-heading
                eyebrow="Our Expertise"
                title="Complete Electronics &amp; Security Services"
                description="Filter by solution category or explore our full range of electronic security, workforce management, communication, and ELV services."
                align="center"
            />

            <div class="service-filter-bar" role="group" aria-label="Filter services by category">
                <button type="button" class="service-filter-btn is-active" data-service-filter="all" aria-pressed="true">
                    All Solutions ({{ count($homeServices) }})
                </button>
                <button type="button" class="service-filter-btn" data-service-filter="security" aria-pressed="false">
                    Security &amp; Surveillance
                </button>
                <button type="button" class="service-filter-btn" data-service-filter="workforce" aria-pressed="false">
                    Workforce &amp; Attendance
                </button>
                <button type="button" class="service-filter-btn" data-service-filter="communication" aria-pressed="false">
                    Communication &amp; ELV
                </button>
                <button type="button" class="service-filter-btn" data-service-filter="it_integration" aria-pressed="false">
                    IT &amp; Integration
                </button>
            </div>

            <div class="row g-4">
                @foreach ($homeServices as $index => $service)
                    <div class="col-md-6 col-lg-4"
                         data-reveal
                         data-service-item
                         data-service-category="{{ $service['category'] }}">
                        <x-service-card :service="$service" :index="$index" />
                    </div>
                @endforeach

                @if ($services->isNotEmpty())
                    @foreach ($services as $dbService)
                        <div class="col-md-6 col-lg-4" data-reveal>
                            <x-service-card :service="$dbService" />
                        </div>
                    @endforeach
                @endif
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
                <div class="row g-4">
                    @foreach ($products as $product)
                        <div class="col-md-6 col-lg-4" data-reveal>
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
    <section class="section-space soft-band">
        <div class="container">
            <x-section-heading
                eyebrow="How It Works"
                title="Simple Path from Enquiry to Deployment"
                description="Follow our streamlined four-step consultation workflow to plan and deploy the right electronics solution for your premises."
                align="center"
            />

            <div class="workflow-grid">
                @foreach ($workflowSteps as $step)
                    <article class="workflow-step-card" data-reveal>
                        <div class="workflow-step-badge">{{ $step['step'] }}</div>
                        <h3>{{ $step['title'] }}</h3>
                        <p>{{ $step['description'] }}</p>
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
    <section class="section-space bg-surface">
        <div class="container">
            <x-section-heading
                eyebrow="Why Choose Us"
                title="A Thoughtful Approach to Modern Infrastructure"
                description="Built around verified technical priorities, clear planning, and responsive customer communication."
                align="center"
            />

            <div class="row g-4">
                @foreach ($whyChooseItems as $pillar)
                    <div class="col-md-6 col-lg-4" data-reveal>
                        <article class="pillar-card">
                            <div class="icon-tile" aria-hidden="true">
                                <x-service-icon :name="$pillar['icon']" />
                            </div>
                            <h3>{{ $pillar['title'] }}</h3>
                            <p>{{ $pillar['desc'] }}</p>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ABOUT PREVIEW BAND -->
    <section class="section-space soft-band">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6" data-reveal>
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

                <div class="col-lg-6" data-reveal>
                    <x-section-heading
                        class="mb-4"
                        eyebrow="About Megha Electronics"
                        title="IT, Security &amp; ELV Solutions Built Around Your Operations."
                        :description="$settings['about_intro'] ?? 'Megha Electronics provides IT and security solutions across Biometric Time & Attendance, Access Control, CCTV Surveillance, and Extra Low Voltage (ELV) systems. From consultancy and system integration to installation and maintenance, we configure solutions to match your premises requirements.'"
                    />

                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <div class="p-3 rounded-4 bg-white border">
                                <span class="eyebrow d-block mb-1">Mission</span>
                                <p class="small text-secondary mb-0">
                                    {{ Str::limit($settings['mission'] ?? 'Delivering reliable electronic security and communication systems tailored to real-world premises.', 120) }}
                                </p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 rounded-4 bg-white border">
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
                title="Client Reviews &amp; Project Stories"
                description="Verified customer feedback and project testimonials will be published here once shared and approved by our clients."
                align="center"
            />

            <div class="row g-4">
                @for ($i = 1; $i <= 3; $i++)
                    <div class="col-md-4" data-reveal>
                        <article class="testimonial-placeholder-card">
                            <div>
                                <div class="testimonial-quote-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M10 11H6a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v6c0 2.5-1.5 4.5-4 5m13-7h-4a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v6c0 2.5-1.5 4.5-4 5" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                                <h3 class="h6 fw-bold text-navy mb-2">Verified Feedback Slot {{ sprintf('%02d', $i) }}</h3>
                                <p class="small text-muted mb-0">
                                    Reserved for authentic customer experiences with Megha Electronics installations and support.
                                </p>
                            </div>
                            <div class="pt-3 mt-3 border-top small text-muted fw-semibold">
                                Pending verified client submission
                            </div>
                        </article>
                    </div>
                @endfor
            </div>
        </div>
    </section>

    <!-- GALLERY SECTION (WHEN PUBLISHED IMAGES EXIST) -->
    @if ($gallery->isNotEmpty())
        <section class="section-space soft-band">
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
    <section class="section-space {{ $gallery->isNotEmpty() ? 'bg-surface' : 'soft-band' }}">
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
                    <a class="btn btn-light rounded-pill px-4 py-3 fw-bold text-navy"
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
