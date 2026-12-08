@extends('layouts.site')

@section('title', 'About Us | MEGHA ELECTRONICS')
@section('meta_description', 'Learn about Megha Electronics and its focus on innovative electronics, security, workforce management, and ELV technology solutions.')

@section('content')
<main>
    <section class="page-hero-modern">
        <div class="container">
            <x-breadcrumb :items="[['label' => 'About Us']]" />
            <span class="eyebrow-pill">
                <span class="eyebrow-dot" aria-hidden="true"></span>
                About Us
            </span>
            <h1>Meet MEGHA ELECTRONICS</h1>
            <p>Innovating Technologies for a Better Tomorrow — delivering electronic security, workforce management, and ELV infrastructure solutions.</p>
        </div>
    </section>

    <section class="section-space bg-surface">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6" data-reveal>
                    <span class="eyebrow">Who We Are</span>
                    <h2 class="display-6 fw-bold text-navy mt-2 mb-3">
                        Electronics &amp; Integrated Technology Solutions
                    </h2>
                    <p class="text-secondary lh-lg">
                        {{ $settings['about_intro'] ?? 'Official company introduction to be provided by Megha Electronics.' }}
                    </p>
                    <p class="text-secondary lh-lg mb-4">
                        Our solution portfolio spans biometric attendance, CCTV video surveillance, access control, automatic boom barriers, fire alarms, communication systems, and Extra Low Voltage (ELV) infrastructure tailored to modern premises.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('services') }}" class="btn btn-brand">
                            Explore Our Services &rarr;
                        </a>
                        <a href="{{ route('contact') }}" class="btn btn-outline-brand">
                            Book a Consultation
                        </a>
                    </div>
                </div>

                <div class="col-lg-6" data-reveal>
                    <div class="about-media-frame">
                        @if (file_exists(public_path('images/hero-showcase.jpg')))
                            <img src="{{ asset('images/hero-showcase.jpg') }}"
                                 alt="Megha Electronics smart security and building infrastructure"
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

            <div class="row g-4 mt-5">
                <div class="col-md-6" data-reveal>
                    <article class="pillar-card">
                        <div class="icon-tile" aria-hidden="true">
                            <x-service-icon name="elv-solutions" />
                        </div>
                        <span class="eyebrow">Our Mission</span>
                        <h3 class="mt-2">Purposeful Technology Delivery</h3>
                        <p class="mt-2">
                            {{ $settings['mission'] ?? 'Mission statement to be provided by Megha Electronics.' }}
                        </p>
                    </article>
                </div>

                <div class="col-md-6" data-reveal>
                    <article class="pillar-card">
                        <div class="icon-tile" aria-hidden="true">
                            <x-service-icon name="multi-location-attendance" />
                        </div>
                        <span class="eyebrow">Our Vision</span>
                        <h3 class="mt-2">Forward-Looking Infrastructure</h3>
                        <p class="mt-2">
                            {{ $settings['vision'] ?? 'Vision statement to be provided by Megha Electronics.' }}
                        </p>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section class="section-space soft-band">
        <div class="container">
            <x-section-heading
                eyebrow="Areas of Expertise"
                title="Core Solution Domains"
                description="Explore how our 14 core offerings come together across security, workforce operations, and building communication."
                align="center"
            />

            <div class="row g-4">
                <div class="col-md-6 col-lg-3" data-reveal>
                    <article class="feature-card">
                        <div class="icon-tile" aria-hidden="true"><x-service-icon name="biometric-time-attendance" /></div>
                        <h3>Workforce &amp; Attendance</h3>
                        <p>Biometric Time &amp; Attendance, Multi-Location Attendance, Payroll Management, and Visitor Management.</p>
                    </article>
                </div>
                <div class="col-md-6 col-lg-3" data-reveal>
                    <article class="feature-card">
                        <div class="icon-tile" aria-hidden="true"><x-service-icon name="video-surveillance" /></div>
                        <h3>Surveillance &amp; Safety</h3>
                        <p>Video Surveillance (CCTV), Fire Alarm Systems, Video Door Phones, and Guard Tour monitoring.</p>
                    </article>
                </div>
                <div class="col-md-6 col-lg-3" data-reveal>
                    <article class="feature-card">
                        <div class="icon-tile" aria-hidden="true"><x-service-icon name="access-control" /></div>
                        <h3>Access &amp; Perimeter</h3>
                        <p>Access Control Systems and Automatic Boom Barriers for controlled building and vehicle entry.</p>
                    </article>
                </div>
                <div class="col-md-6 col-lg-3" data-reveal>
                    <article class="feature-card">
                        <div class="icon-tile" aria-hidden="true"><x-service-icon name="epabx-system" /></div>
                        <h3>Communication &amp; ELV</h3>
                        <p>EPABX, Public Announcement Systems, GPS Vehicle Tracking, and integrated ELV Infrastructure.</p>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section class="section-space bg-surface">
        <div class="container">
            <div class="cta-band d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-4" data-reveal>
                <div>
                    <span class="eyebrow text-info">CONNECT WITH US</span>
                    <h2 class="h2 fw-bold mb-2 mt-2 text-white">Let’s discuss your requirements</h2>
                    <p class="mb-0 text-white-50">Get in touch with the Megha Electronics team to explore the right solutions.</p>
                </div>
                <a class="btn btn-light rounded-pill px-4 py-3 fw-bold text-navy flex-shrink-0" href="{{ route('contact') }}">
                    Contact Us &rarr;
                </a>
            </div>
        </div>
    </section>
</main>
@endsection
