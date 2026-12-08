<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'MEGHA ELECTRONICS | Innovating Technologies for a Better Tomorrow')</title>

    <meta name="description" content="@yield('meta_description', 'Discover innovative electronics and technology solutions from Megha Electronics.')">
    <meta name="robots" content="@yield('robots', 'index,follow')">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="MEGHA ELECTRONICS">
    <meta property="og:title" content="@yield('og_title', 'MEGHA ELECTRONICS')">
    <meta property="og:description" content="@yield('meta_description', 'Discover innovative electronics and technology solutions from Megha Electronics.')">
    <meta property="og:url" content="{{ url()->current() }}">

    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}">

    <script>
        (function () {
            try {
                var saved = localStorage.getItem('megha-theme');
                var theme = (saved === 'dark' || saved === 'light')
                    ? saved
                    : (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
                document.documentElement.setAttribute('data-theme', theme);
                document.documentElement.setAttribute('data-bs-theme', theme);
            } catch (e) {}
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/site.css') }}?v={{ file_exists(public_path('css/site.css')) ? filemtime(public_path('css/site.css')) : '1' }}" rel="stylesheet">

    @stack('head')
</head>

<body>
@php
    $siteSettings = $settings ?? [];
    $navServices = config('megha.services', []);
@endphp

<!-- TOP UTILITY BAR -->
<div class="site-topbar d-none d-lg-block py-2">
    <div class="container d-flex justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-4">
            <span>Innovating Technologies for a Better Tomorrow</span>
            @if (!empty($siteSettings['company_phone']))
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteSettings['company_phone']) }}">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    {{ $siteSettings['company_phone'] }}
                </a>
            @endif
            @if (!empty($siteSettings['company_email']))
                <a href="mailto:{{ $siteSettings['company_email'] }}">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <rect x="2" y="4" width="20" height="16" rx="2" stroke="currentColor" stroke-width="2"/>
                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    {{ $siteSettings['company_email'] }}
                </a>
            @endif
        </div>
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('services.biometric') }}">Biometric Attendance</a>
            <span class="opacity-25">|</span>
            <a href="{{ route('contact') }}">Customer Support &amp; Enquiries</a>
        </div>
    </div>
</div>

<!-- STICKY GLASSMORPHIC HEADER -->
<header class="site-header">
    <nav class="navbar navbar-expand-lg container py-2" aria-label="Main navigation">
        <a class="brand-lockup" href="{{ route('home') }}" aria-label="Megha Electronics Home">
            <img src="{{ asset('images/megha-logo.jpg') }}" alt="Megha Electronics Logo">
        </a>

        <div class="d-flex align-items-center gap-2 d-lg-none">
            <x-theme-toggle />
            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#siteNavigation"
                    aria-controls="siteNavigation"
                    aria-expanded="false"
                    aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>

        <div class="collapse navbar-collapse" id="siteNavigation">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                       href="{{ route('home') }}">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}"
                       href="{{ route('about') }}">About Us</a>
                </li>

                <li class="nav-item dropdown services-dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('services*') ? 'active' : '' }}"
                       href="{{ route('services') }}"
                       id="servicesDropdown"
                       role="button"
                       data-bs-toggle="dropdown"
                       aria-expanded="false">
                        Our Services
                    </a>

                    <div class="dropdown-menu dropdown-menu-end services-menu" aria-labelledby="servicesDropdown">
                        <div class="services-menu-grid">
                            @foreach ($navServices as $navService)
                                <a class="dropdown-item"
                                   href="{{ isset($navService['route']) ? route($navService['route']) : route('services.show', $navService['id']) }}">
                                    <span class="services-menu-icon">
                                        <x-service-icon :name="$navService['id']" />
                                    </span>
                                    <span>{{ $navService['name'] }}</span>
                                </a>
                            @endforeach
                        </div>
                        <div class="services-menu-footer">
                            <a class="fw-bold small text-decoration-none" href="{{ route('services') }}">
                                View all {{ count($navServices) }} solutions &rarr;
                            </a>
                            <a class="btn btn-sm btn-brand py-1 px-3" href="{{ route('contact') }}">
                                Request Consultation
                            </a>
                        </div>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}"
                       href="{{ route('products.index') }}">Products</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('gallery') ? 'active' : '' }}"
                       href="{{ route('gallery') }}">Gallery</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}"
                       href="{{ route('contact') }}">Contact Us</a>
                </li>

                <li class="nav-item d-none d-lg-flex align-items-center ms-lg-1">
                    <x-theme-toggle />
                </li>

                <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                    <a class="btn btn-brand w-100 w-lg-auto" href="{{ route('contact') }}">
                        Book a Service
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                </li>
            </ul>
        </div>
    </nav>
</header>

<!-- SUCCESS MESSAGE -->
@if (session('success'))
    <div class="container mt-3">
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 d-flex align-items-center gap-2" role="status">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" class="flex-shrink-0 text-success" aria-hidden="true">
                <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/>
                <path d="m8.5 12.5 2.2 2.2 4.8-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
@endif

<!-- PAGE CONTENT -->
@yield('content')

<!-- GOOGLE MAP + COMPANY INFORMATION -->
<section class="map-contact-section" aria-label="Location and service directory">
    <div class="map-contact-layout">
        <!-- GOOGLE MAP -->
        <div class="company-map">
            <iframe
                src="https://www.google.com/maps?q=18.631439,73.770055&z=16&output=embed"
                width="100%"
                height="100%"
                style="border:0"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                allowfullscreen
                title="MEGHA ELECTRONICS Google Maps Location">
            </iframe>
        </div>

        <!-- COMPANY INFORMATION -->
        <div class="map-company-info">
            <div class="row g-5">
                <div class="col-md-7">
                    <h3>MEGHA ELECTRONICS</h3>
                    <span class="footer-heading-line"></span>

                    <p class="mt-3">
                        Innovating Technologies for a Better Tomorrow.
                        Smart electronics, biometric workforce management, surveillance,
                        and integrated ELV security solutions for modern premises.
                    </p>

                    <h3 class="mt-4 pt-2">OUR SERVICES</h3>
                    <span class="footer-heading-line"></span>

                    <ul class="map-footer-links">
                        @foreach ($navServices as $navService)
                            <li>
                                <a href="{{ isset($navService['route']) ? route($navService['route']) : route('services.show', $navService['id']) }}">
                                    {{ $navService['name'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="col-md-5">
                    <h3>QUICK NAVIGATION</h3>
                    <span class="footer-heading-line"></span>

                    <ul class="map-footer-links mt-3" style="grid-template-columns: 1fr;">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('about') }}">About Us</a></li>
                        <li><a href="{{ route('products.index') }}">Products Catalog</a></li>
                        <li><a href="{{ route('services') }}">All Services</a></li>
                        <li><a href="{{ route('services.biometric') }}">Biometric Attendance</a></li>
                        <li><a href="{{ route('gallery') }}">Gallery</a></li>
                        <li><a href="{{ route('contact') }}">Book a Service / Contact</a></li>
                    </ul>

                    <h3 class="mt-4 pt-2">CONTACT DETAILS</h3>
                    <span class="footer-heading-line"></span>

                    <div class="map-contact-details mt-3">
                        @if (!empty($siteSettings['company_address']))
                            <p>
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M12 21s-6-5.33-6-10a6 6 0 1 1 12 0c0 4.67-6 10-6 10z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                    <circle cx="12" cy="11" r="2" stroke="currentColor" stroke-width="2"/>
                                </svg>
                                <span>{{ $siteSettings['company_address'] }}</span>
                            </p>
                        @endif

                        @if (!empty($siteSettings['company_phone']))
                            <p>
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteSettings['company_phone']) }}">
                                    {{ $siteSettings['company_phone'] }}
                                </a>
                            </p>
                        @endif

                        @if (!empty($siteSettings['company_email']))
                            <p>
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <rect x="2" y="4" width="20" height="16" rx="2" stroke="currentColor" stroke-width="2"/>
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                </svg>
                                <a href="mailto:{{ $siteSettings['company_email'] }}">
                                    {{ $siteSettings['company_email'] }}
                                </a>
                            </p>
                        @endif

                        <a class="map-direction-link"
                           target="_blank"
                           rel="noopener noreferrer"
                           href="https://www.google.com/maps/dir/?api=1&destination=18.631439,73.770055">
                            Get Directions &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- MAIN FOOTER -->
<footer class="site-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <a class="footer-logo-frame" href="{{ route('home') }}" aria-label="Megha Electronics Home">
                    <img src="{{ asset('images/megha-logo.jpg') }}" alt="Megha Electronics Logo">
                </a>

                <p class="mt-3 mb-0">
                    Innovating Technologies for a Better Tomorrow.
                    Smart electronics, workforce management, and integrated security solutions.
                </p>
            </div>

            <div class="col-6 col-lg-2">
                <h2>Explore</h2>
                <ul class="list-unstyled d-grid gap-2 mb-0">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('about') }}">About Us</a></li>
                    <li><a href="{{ route('products.index') }}">Products</a></li>
                    <li><a href="{{ route('services') }}">Our Services</a></li>
                    <li><a href="{{ route('gallery') }}">Gallery</a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-3">
                <h2>Key Solutions</h2>
                <ul class="list-unstyled d-grid gap-2 mb-0">
                    <li><a href="{{ route('services.biometric') }}">Biometric Time &amp; Attendance</a></li>
                    <li><a href="{{ route('services.show', 'video-surveillance') }}">Video Surveillance (CCTV)</a></li>
                    <li><a href="{{ route('services.show', 'access-control') }}">Access Control System</a></li>
                    <li><a href="{{ route('services.show', 'boom-barrier') }}">Automatic Boom Barrier</a></li>
                    <li><a href="{{ route('services.show', 'elv-solutions') }}">Extra Low Voltage (ELV)</a></li>
                    <li><a href="{{ route('services.show', 'it-security-solutions') }}">IT &amp; Security Integration</a></li>
                </ul>
            </div>

            <div class="col-lg-3">
                <h2>Support &amp; Legal</h2>
                <ul class="list-unstyled d-grid gap-2 mb-3">
                    <li><a href="{{ route('contact') }}">Book a Service / Enquiry</a></li>
                    <li><a href="{{ route('privacy') }}">Privacy Policy</a></li>
                    <li><a href="{{ route('terms') }}">Terms &amp; Conditions</a></li>
                    <li><a href="{{ route('sitemap') }}">XML Sitemap</a></li>
                </ul>

                @if (!empty($siteSettings['company_whatsapp']))
                    <a class="btn btn-sm btn-outline-info rounded-pill px-3"
                       href="https://wa.me/{{ preg_replace('/\D/', '', $siteSettings['company_whatsapp']) }}"
                       target="_blank"
                       rel="noopener noreferrer">
                        WhatsApp Support
                    </a>
                @endif
            </div>
        </div>

        <div class="footer-bottom d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
            <span>
                &copy; <span data-year>{{ date('Y') }}</span>
                MEGHA ELECTRONICS. All rights reserved.
            </span>
            <span>
                Innovating Technologies for a Better Tomorrow
            </span>
        </div>
    </div>
</footer>

<x-scroll-to-top />

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/site.js') }}?v={{ file_exists(public_path('js/site.js')) ? filemtime(public_path('js/site.js')) : '1' }}" defer></script>
@stack('scripts')

</body>
</html>
