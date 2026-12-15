@extends('layouts.site')

@section('title', 'About Us | MEGHA ELECTRONICS')
@section('meta_description', 'Learn about Megha Electronics and its focus on innovative electronics, security, workforce management, and ELV technology solutions.')

@section('content')
<main>
    <x-page-hero
        variant="navy"
        image="images/hero-showcase.jpg"
        eyebrow="About Megha Electronics"
        title="Meet MEGHA ELECTRONICS"
        subtitle="Innovating Technologies for a Better Tomorrow — delivering electronic security, biometric attendance, IT integration, and ELV infrastructure solutions."
        :breadcrumbs="[['label' => 'About Us']]"
    >
        <a href="{{ route('services') }}" class="btn btn-brand">
            Explore Our Services &rarr;
        </a>
        <a href="{{ route('contact') }}" class="btn btn-hero-ghost">
            Book a Consultation
        </a>
    </x-page-hero>

    <!-- WHO WE ARE (BLUE GRADIENT BAND) -->
    <section class="section-space band-gradient-blue">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6" data-reveal="left">
                    <span class="eyebrow-pill mb-3">
                        <span class="eyebrow-dot" aria-hidden="true"></span>
                        Who We Are
                    </span>
                    <h2 class="display-6 fw-bold text-navy mt-1 mb-3">
                        IT, Security &amp; Integrated Technology Solutions
                    </h2>
                    <p class="text-secondary lh-lg">
                        {{ $settings['about_intro'] ?? 'Megha Electronics delivers practical IT, security, and electronic infrastructure solutions across Biometric Time & Attendance Systems, Access Control, CCTV Surveillance, and Extra Low Voltage (ELV) networks—configured around each customer\'s operational requirements.' }}
                    </p>
                    <p class="text-secondary lh-lg">
                        Our work covers consultancy, turnkey project execution, and system integration across Auto Identification, Access Control, Data Capturing, ERP Integration, Time &amp; Attendance, and customized software applications, backed by installation, commissioning, and ongoing servicing.
                    </p>
                    <p class="text-secondary lh-lg mb-4">
                        From offices, factories, and warehouses to schools, hospitals, hotels, and residential communities, we focus on dependable, cost-effective technology tailored to real premises needs.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('services') }}" class="btn btn-brand">
                            View All {{ count(config('megha.services', [])) }} Solutions &rarr;
                        </a>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-brand">
                            Browse Products
                        </a>
                    </div>
                </div>

                <div class="col-lg-6" data-reveal="right">
                    <div class="about-media-frame">
                        @if (file_exists(public_path('images/biometric-solution.jpg')))
                            <img src="{{ asset('images/biometric-solution.jpg') }}"
                                 alt="Megha Electronics smart security and biometric technology"
                                 loading="lazy">
                        @else
                            <div class="intro-mark rounded-4">
                                <svg viewBox="0 0 80 80" fill="none" aria-hidden="true">
                                    <path d="M13 40h12l8-18 13 36 8-18h13" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                                    <circle cx="40" cy="40" r="32" stroke="currentColor" stroke-opacity=".35" stroke-width="1.5"/>
                                </svg>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- MISSION & VISION (DEEP NAVY SHOWCASE BAND) -->
    <section class="section-space band-deep-navy">
        <div class="container position-relative" style="z-index: 2;">
            <x-section-heading
                eyebrow="Purpose & Direction"
                title="Our Mission & Vision"
                description="Guiding principles behind every security, attendance, and low-voltage system we design and support."
                align="center"
            />

            <div class="row g-4">
                <div class="col-md-6" data-reveal="up">
                    <article class="band-glass-card h-100">
                        <div class="icon-tile mb-3" aria-hidden="true">
                            <x-service-icon name="elv-solutions" />
                        </div>
                        <span class="eyebrow d-block mb-2">Our Mission</span>
                        <h3 class="h4 fw-bold mb-3">Purposeful Technology Delivery</h3>
                        <p class="mb-0">
                            {{ $settings['mission'] ?? 'Mission statement to be provided by Megha Electronics. Focused on practical electronic security, workforce management, and reliable infrastructure support.' }}
                        </p>
                    </article>
                </div>

                <div class="col-md-6" data-reveal="up">
                    <article class="band-glass-card h-100">
                        <div class="icon-tile mb-3" aria-hidden="true">
                            <x-service-icon name="multi-location-attendance" />
                        </div>
                        <span class="eyebrow d-block mb-2">Our Vision</span>
                        <h3 class="h4 fw-bold mb-3">Forward-Looking Infrastructure</h3>
                        <p class="mb-0">
                            {{ $settings['vision'] ?? 'Vision statement to be provided by Megha Electronics. Innovating technologies for a better tomorrow across workplaces and communities.' }}
                        </p>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <!-- CORE SOLUTION DOMAINS (SOFT TECH MESH BAND) -->
    <section class="section-space band-soft-mesh">
        <div class="container">
            <x-section-heading
                eyebrow="Areas of Expertise"
                title="Core Solution Domains"
                description="Explore how our {{ count(config('megha.services', [])) }} core offerings come together across security, workforce operations, IT integration, and building communication."
                align="center"
            />

            <div class="row g-3 g-lg-4">
                <div class="col-6 col-lg-3" data-reveal>
                    <article class="feature-card domain-card-compact">
                        <div class="icon-tile" aria-hidden="true"><x-service-icon name="biometric-time-attendance" /></div>
                        <h3>Workforce &amp; Attendance</h3>
                        <p>Biometric Time &amp; Attendance, Multi-Location Attendance, Payroll Management, and Visitor Management.</p>
                    </article>
                </div>
                <div class="col-6 col-lg-3" data-reveal>
                    <article class="feature-card domain-card-compact">
                        <div class="icon-tile" aria-hidden="true"><x-service-icon name="video-surveillance" /></div>
                        <h3>Surveillance &amp; Safety</h3>
                        <p>Video Surveillance (CCTV), Fire Alarm Systems, Video Door Phones, and Guard Tour monitoring.</p>
                    </article>
                </div>
                <div class="col-6 col-lg-3" data-reveal>
                    <article class="feature-card domain-card-compact">
                        <div class="icon-tile" aria-hidden="true"><x-service-icon name="access-control" /></div>
                        <h3>Access &amp; Perimeter</h3>
                        <p>Access Control Systems and Automatic Boom Barriers for controlled building and vehicle entry.</p>
                    </article>
                </div>
                <div class="col-6 col-lg-3" data-reveal>
                    <article class="feature-card domain-card-compact">
                        <div class="icon-tile" aria-hidden="true"><x-service-icon name="it-security-solutions" /></div>
                        <h3>IT Integration &amp; ELV</h3>
                        <p>EPABX, Public Announcement, GPS Fleet Tracking, ERP Integration, and Extra Low Voltage (ELV).</p>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <!-- SERVICE DELIVERY LIFECYCLE (CYAN GRADIENT BAND) -->
    <section class="section-space band-gradient-cyan">
        <div class="container">
            <x-section-heading
                eyebrow="How We Deliver"
                title="Consultancy, Installation, Integration & Maintenance"
                description="End-to-end delivery structured around your site specifications and long-term operational reliability."
                align="center"
            />

            <div class="workflow-grid">
                @foreach (config('megha.lifecycle_stages', []) as $stage)
                    <article class="workflow-step-card" data-reveal="zoom">
                        <div class="workflow-step-badge">{{ $stage['step'] }}</div>
                        <h3>{{ $stage['title'] }}</h3>
                        <p>{{ $stage['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA BAND -->
    <section class="section-space bg-surface">
        <div class="container">
            <div class="cta-band d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-4" data-reveal="zoom">
                <div>
                    <span class="eyebrow text-info">CONNECT WITH US</span>
                    <h2 class="h2 fw-bold mb-2 mt-2 text-white">Let’s discuss your requirements</h2>
                    <p class="mb-0 text-white-50">Get in touch with the Megha Electronics team to explore the right solutions.</p>
                </div>
                <a class="btn btn-light rounded-pill px-4 py-3 fw-bold text-dark flex-shrink-0" href="{{ route('contact') }}">
                    Contact Us &rarr;
                </a>
            </div>
        </div>
    </section>
</main>
@endsection
