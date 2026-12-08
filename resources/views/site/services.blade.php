@extends('layouts.site')

@section('title', 'Our Services | MEGHA ELECTRONICS')
@section('meta_description', 'Explore biometric attendance, CCTV surveillance, access control, boom barriers, fire alarms and integrated security solutions from Megha Electronics.')

@section('content')
@php
    $serviceItems = config('megha.services', []);
@endphp

<main>
    <!-- SERVICES HERO -->
    <section class="services-hero">
        <div class="container position-relative">
            <nav aria-label="Breadcrumb" class="mb-3">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a class="text-white-50" href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active text-white" aria-current="page">Our Services</li>
                </ol>
            </nav>

            <span class="hero-eyebrow mb-3">
                <span class="eyebrow-dot" aria-hidden="true"></span>
                OUR EXPERTISE
            </span>

            <h1>Smart Solutions.<br><span>Safer Tomorrow.</span></h1>

            <p class="mt-3">
                Discover intelligent electronics, security, and automation
                solutions designed to support modern businesses,
                institutions, and residential environments.
            </p>

            <div class="d-flex flex-wrap gap-3 mt-4">
                <a href="{{ route('contact') }}" class="btn btn-brand">
                    Discuss Your Requirements &rarr;
                </a>
                <a href="{{ route('services.biometric') }}" class="btn btn-hero-ghost">
                    Biometric Attendance Spotlight
                </a>
            </div>

            <div class="services-hero-orb orb-one" aria-hidden="true"></div>
            <div class="services-hero-orb orb-two" aria-hidden="true"></div>
        </div>
    </section>

    <!-- QUICK JUMP BAR -->
    <div class="service-quick-jump">
        <div class="container">
            <div class="service-quick-jump-list" aria-label="Jump to service">
                @foreach ($serviceItems as $service)
                    <a href="#{{ $service['id'] }}">{{ $service['name'] }}</a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- OVERVIEW GRID -->
    <section class="section-space soft-band">
        <div class="container">
            <x-section-heading
                eyebrow="What We Offer"
                title="Integrated Technology &amp; Security Solutions"
                description="Explore our full portfolio of electronic security, workforce management, communication, and ELV infrastructure solutions."
                align="center"
            />

            <div class="row g-4">
                @foreach ($serviceItems as $index => $service)
                    <div class="col-md-6 col-lg-4" data-reveal>
                        <x-service-card :service="$service" :index="$index" :href="'#'.$service['id']" />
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
        </div>
    </section>

    <!-- DETAILED SERVICE SECTIONS -->
    @foreach ($serviceItems as $index => $service)
        <section class="service-detail-section {{ $index % 2 === 1 ? 'soft-band' : 'bg-surface' }}"
                 id="{{ $service['id'] }}">
            <div class="container section-space">
                <div class="row align-items-center g-5">
                    <div class="col-lg-5" data-reveal>
                        <span class="eyebrow">
                            {{ $service['category_label'] ?? 'OUR SOLUTIONS' }} / {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                        </span>

                        <div class="service-detail-icon" aria-hidden="true">
                            <x-service-icon :name="$service['id']" />
                        </div>

                        <h2 class="display-6 fw-bold text-navy mt-3">
                            {{ $service['name'] }}
                        </h2>

                        <p class="text-secondary mt-3 lh-lg">
                            {{ $service['description'] }}
                        </p>

                        <div class="d-flex flex-wrap gap-3 mt-4">
                            <a href="{{ route('contact', ['interest' => $service['name']]) }}"
                               class="btn btn-brand">
                                Enquire Now &rarr;
                            </a>

                            <a href="{{ isset($service['route']) ? route($service['route']) : route('services.show', $service['id']) }}"
                               class="btn btn-outline-brand">
                                View Full Details
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-7" data-reveal>
                        <div class="service-features-panel">
                            <span class="eyebrow">KEY CAPABILITIES</span>

                            <h3 class="h4 fw-bold text-navy mt-2 mb-4">
                                What this solution offers
                            </h3>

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

                            <div class="service-bottom-note mt-4">
                                <strong>Need a solution for your premises?</strong>
                                <p class="mb-0 mt-1 small text-secondary">
                                    Contact our team to discuss your requirements and available system options.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endforeach

    <!-- LIFECYCLE DELIVERY -->
    <section class="section-space soft-band">
        <div class="container">
            <x-section-heading
                eyebrow="Service Delivery"
                title="Consultancy, Installation, Integration &amp; Maintenance"
                description="Comprehensive lifecycle support from initial planning and hardware configuration through commissioning and ongoing servicing."
                align="center"
            />

            <div class="workflow-grid">
                @foreach (config('megha.lifecycle_stages', []) as $stage)
                    <article class="workflow-step-card" data-reveal>
                        <div class="workflow-step-badge">{{ $stage['step'] }}</div>
                        <h3>{{ $stage['title'] }}</h3>
                        <p>{{ $stage['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- FINAL CTA -->
    <section class="section-space bg-surface">
        <div class="container">
            <div class="cta-band text-center" data-reveal>
                <span class="eyebrow text-info">LET'S CONNECT</span>

                <h2 class="display-6 fw-bold mt-3 text-white">
                    Looking for the right technology solution?
                </h2>

                <p class="text-white-50 mt-3 mx-auto" style="max-width:580px">
                    Tell us about your premises and requirements to connect with the MEGHA ELECTRONICS team.
                </p>

                <a href="{{ route('contact') }}"
                   class="btn btn-light rounded-pill px-4 py-3 fw-bold text-dark mt-3">
                    Request a Quote &rarr;
                </a>
            </div>
        </div>
    </section>
</main>
@endsection
