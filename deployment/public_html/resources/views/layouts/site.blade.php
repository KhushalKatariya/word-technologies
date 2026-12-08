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
    <meta property="og:title" content="@yield('og_title', trim($__env->yieldContent('title', 'MEGHA ELECTRONICS')))">
    <meta property="og:description" content="@yield('meta_description', 'Discover innovative electronics and technology solutions from Megha Electronics.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="{{ asset('css/site.css') }}" rel="stylesheet">
    @stack('head')
</head>
<body>
    <header class="site-header">
        <nav class="navbar navbar-expand-lg container py-2" aria-label="Main navigation">
            <a class="brand-lockup" href="{{ route('home') }}" aria-label="MEGHA ELECTRONICS home">
                <img src="{{ asset('images/megha-logo.jpg') }}" alt="Megha Electronics - Innovating Technologies for a Better Tomorrow">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#siteNavigation" aria-controls="siteNavigation" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="siteNavigation">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">Products</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('services') ? 'active' : '' }}" href="{{ route('services') }}">Services</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('gallery') ? 'active' : '' }}" href="{{ route('gallery') }}">Gallery</a></li>
                    <li class="nav-item ms-lg-2"><a class="btn btn-brand" href="{{ route('contact') }}">Contact us</a></li>
                </ul>
            </div>
        </nav>
    </header>

    @if (session('success'))
        <div class="container mt-3"><div class="alert alert-success alert-dismissible fade show" role="status">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div></div>
    @endif
    @yield('content')

    <footer class="site-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-5">
                    <a class="brand-lockup text-white" href="{{ route('home') }}">
                        @if (is_file(public_path('images/megha-logo.webp')))
                            <img src="{{ asset('images/megha-logo.webp') }}" alt="MEGHA ELECTRONICS logo">
                        @else
                            <span class="brand-wordmark text-white">MEGHA<br>ELECTRONICS<small class="text-white-50">TECHNOLOGY SOLUTIONS</small></span>
                        @endif
                    </a>
                    <p class="mt-3 mb-0">Innovating Technologies for a Better Tomorrow</p>
                </div>
                <div class="col-6 col-lg-2">
                    <h2>Explore</h2>
                    <ul class="list-unstyled d-grid gap-2">
                        <li><a href="{{ route('about') }}">About Us</a></li>
                        <li><a href="{{ route('products.index') }}">Products</a></li>
                        <li><a href="{{ route('services') }}">Services</a></li>
                        <li><a href="{{ route('gallery') }}">Gallery</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-2">
                    <h2>Information</h2>
                    <ul class="list-unstyled d-grid gap-2">
                        <li><a href="{{ route('privacy') }}">Privacy Policy</a></li>
                        <li><a href="{{ route('terms') }}">Terms &amp; Conditions</a></li>
                        <li><a href="{{ route('sitemap') }}">Sitemap</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h2>Contact</h2>
                    @if (!empty($settings['company_email']))
                        <p class="mb-2"><a href="mailto:{{ $settings['company_email'] }}">{{ $settings['company_email'] }}</a></p>
                    @endif
                    @if (!empty($settings['company_phone']))
                        <p class="mb-2"><a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings['company_phone']) }}">{{ $settings['company_phone'] }}</a></p>
                    @endif
                    @if (!empty($settings['company_address']))
                        <p class="mb-0">{{ $settings['company_address'] }}</p>
                    @endif
                </div>
            </div>
            <div class="footer-bottom d-flex flex-column flex-sm-row justify-content-between gap-2">
                <span>&copy; <span data-year>{{ date('Y') }}</span> MEGHA ELECTRONICS. All rights reserved.</span>
                <span>Innovating Technologies for a Better Tomorrow</span>
            </div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="{{ asset('js/site.js') }}" defer></script>
</body>
</html>
