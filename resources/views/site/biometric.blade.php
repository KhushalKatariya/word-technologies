@extends('layouts.site')

@section('title', 'Biometric Time & Attendance | MEGHA ELECTRONICS')
@section('meta_description', 'Biometric Time and Attendance Management Solutions from Megha Electronics.')

@section('content')
<main class="biometric-page">

    <!-- HERO SECTION -->
    <section class="biometric-hero">
        @if (file_exists(public_path('images/biometric-solution.jpg')))
            <img class="page-hero-bg-img" src="{{ asset('images/biometric-solution.jpg') }}" alt="" aria-hidden="true" fetchpriority="high">
        @endif
        <div class="page-hero-scrim" aria-hidden="true"></div>
        <div class="hero-grid-bg" aria-hidden="true"></div>
        <div class="container position-relative" style="z-index: 2;">
            <nav aria-label="Breadcrumb" class="mb-3 hero-anim hero-anim--1">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a class="text-white-50" href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a class="text-white-50" href="{{ route('services') }}">Our Services</a></li>
                    <li class="breadcrumb-item active text-white" aria-current="page">Biometric Time &amp; Attendance</li>
                </ol>
            </nav>

            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <div class="hero-anim hero-anim--1">
                        <span class="hero-eyebrow">
                            <span class="eyebrow-dot" aria-hidden="true"></span>
                            SMART WORKFORCE SOLUTIONS
                        </span>
                    </div>

                    <h1 class="hero-anim hero-anim--2">
                        Biometric Time
                        <span>&amp; Attendance</span>
                    </h1>

                    <p class="hero-anim hero-anim--3">
                        Simplify employee attendance management with biometric time tracking, leave monitoring, and automated reporting solutions for your organization.
                    </p>

                    <div class="d-flex flex-wrap gap-3 mt-4 hero-anim hero-anim--4">
                        <a href="{{ route('contact', ['interest' => 'Biometric Time & Attendance']) }}"
                           class="btn btn-brand">
                            Request a Quote &rarr;
                        </a>

                        <a href="#biometric-details"
                           class="btn btn-hero-ghost">
                            Explore Solution
                        </a>
                    </div>
                </div>

                <div class="col-lg-5">
                    @if (file_exists(public_path('images/biometric-solution.jpg')))
                        <div class="hero-showcase-card">
                            <div class="hero-showcase-media">
                                <img src="{{ asset('images/biometric-solution.jpg') }}"
                                     alt="Biometric Time and Attendance Terminal"
                                     fetchpriority="high">
                            </div>
                        </div>
                    @else
                        <div class="biometric-visual">
                            <div class="fingerprint-circle">
                                <x-service-icon name="biometric-time-attendance" />
                            </div>
                            <div class="biometric-visual-label">
                                BIOMETRIC ATTENDANCE
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- ABOUT -->
    <section class="section-space band-gradient-blue" id="biometric-details">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6" data-reveal="left">
                    <span class="eyebrow">ABOUT THE SOLUTION</span>

                    <h2 class="display-6 fw-bold text-navy mt-2">
                        Smarter Employee Time &amp; Attendance Management
                    </h2>

                    <p class="text-secondary mt-3 lh-lg">
                        Biometric Time &amp; Attendance solutions give organizations a flexible way to manage complex shift rules and employee attendance tracking—eliminating manual register errors and simplifying daily HR workflows.
                    </p>

                    <p class="text-secondary lh-lg">
                        Built to generate daily logs, holiday and absence schedules, and daily, monthly, and yearly leave reports with graphical summaries, the platform can also connect seamlessly with <a href="{{ route('services.show', 'payroll-management') }}">Payroll Management Software</a> and <a href="{{ route('services.show', 'multi-location-attendance') }}">Multi-Location Attendance</a>.
                    </p>

                    <a href="{{ route('contact', ['interest' => 'Biometric Time & Attendance']) }}"
                       class="btn btn-brand mt-3">
                        Enquire Now &rarr;
                    </a>
                </div>

                <div class="col-lg-6" data-reveal="right">
                    <div class="biometric-info-panel">
                        <div class="biometric-info-icon" aria-hidden="true">
                            <x-service-icon name="biometric-time-attendance" />
                        </div>
                        <h3>Centralized Attendance Management</h3>
                        <p class="lh-lg">
                            A structured approach to tracking daily check-ins, shift schedules, leave records, and workforce attendance summaries across single or multiple locations.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURES -->
    <section class="section-space band-soft-mesh">
        <div class="container">
            <x-section-heading
                eyebrow="Solution Capabilities"
                title="Key Features"
                description="Simplifying everyday attendance monitoring and workforce reporting."
                align="center"
            />

            <div class="row g-3 g-lg-4">
                <div class="col-6 col-md-4 col-lg-4" data-reveal>
                    <article class="biometric-feature-card">
                        <span class="biometric-feature-icon" aria-hidden="true">
                            <x-service-icon name="biometric-time-attendance" />
                        </span>
                        <h3>Biometric Attendance</h3>
                        <p>Manage employee time and attendance through reliable biometric terminals.</p>
                    </article>
                </div>

                <div class="col-6 col-md-4 col-lg-4" data-reveal>
                    <article class="biometric-feature-card">
                        <span class="biometric-feature-icon" aria-hidden="true">
                            <x-service-icon name="payroll-management" />
                        </span>
                        <h3>Daily Reports</h3>
                        <p>Generate daily attendance logs and status reports for employee monitoring.</p>
                    </article>
                </div>

                <div class="col-6 col-md-4 col-lg-4" data-reveal>
                    <article class="biometric-feature-card">
                        <span class="biometric-feature-icon" aria-hidden="true">
                            <x-service-icon name="visitor-management" />
                        </span>
                        <h3>Holiday Monitoring</h3>
                        <p>Support organizational holiday calendars and shift planning.</p>
                    </article>
                </div>

                <div class="col-6 col-md-4 col-lg-4" data-reveal>
                    <article class="biometric-feature-card">
                        <span class="biometric-feature-icon" aria-hidden="true">
                            <x-service-icon name="guard-tour" />
                        </span>
                        <h3>Absence Monitoring</h3>
                        <p>Review and monitor employee absence patterns cleanly.</p>
                    </article>
                </div>

                <div class="col-6 col-md-4 col-lg-4" data-reveal>
                    <article class="biometric-feature-card">
                        <span class="biometric-feature-icon" aria-hidden="true">
                            <x-service-icon name="multi-location-attendance" />
                        </span>
                        <h3>Leave Reports</h3>
                        <p>Generate daily, monthly, and yearly leave summaries.</p>
                    </article>
                </div>

                <div class="col-6 col-md-4 col-lg-4" data-reveal>
                    <article class="biometric-feature-card">
                        <span class="biometric-feature-icon" aria-hidden="true">
                            <x-service-icon name="elv-solutions" />
                        </span>
                        <h3>Graphical Reports</h3>
                        <p>Review attendance trends through clear graphical reporting views.</p>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <!-- REPORTING -->
    <section class="section-space bg-surface">
        <div class="container">
            <div class="biometric-report-panel" data-reveal>
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <span class="eyebrow text-info">REPORTING &amp; MONITORING</span>

                        <h2 class="display-6 fw-bold text-white mt-3">
                            Clear Reports. Better Workforce Visibility.
                        </h2>

                        <p class="text-white-50 mt-3 mb-0">
                            Review attendance, holidays, absence, and leave records through organized reporting formats built for HR and operations teams.
                        </p>
                    </div>

                    <div class="col-lg-5">
                        <div class="report-types">
                            <div>Daily Attendance Reports <span aria-hidden="true">✓</span></div>
                            <div>Monthly Leave Reports <span aria-hidden="true">✓</span></div>
                            <div>Yearly Leave Reports <span aria-hidden="true">✓</span></div>
                            <div>Holiday &amp; Absence Monitoring <span aria-hidden="true">✓</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CONTACT -->
    <section class="section-space band-gradient-cyan">
        <div class="container text-center">
            <span class="eyebrow">GET IN TOUCH</span>

            <h2 class="display-6 fw-bold text-navy mt-2">
                Looking for a Biometric Attendance Solution?
            </h2>

            <p class="text-secondary mt-3 mx-auto" style="max-width:560px">
                Contact MEGHA ELECTRONICS to discuss your organization's attendance management requirements.
            </p>

            <a href="{{ route('contact', ['interest' => 'Biometric Time & Attendance']) }}"
               class="btn btn-brand mt-3">
                Request a Quote &rarr;
            </a>
        </div>
    </section>

</main>
@endsection
