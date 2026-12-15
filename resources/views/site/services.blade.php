@extends('layouts.site')

@section('title', 'Our Services | MEGHA ELECTRONICS')
@section('meta_description', 'Explore biometric attendance, CCTV surveillance, access control, boom barriers, fire alarms and integrated security solutions from Megha Electronics.')

@section('content')
@php
    $serviceItems = config('megha.services', []);
    $defaultCategory = 'security';
@endphp

<main>
    <!-- SERVICES HERO -->
    <x-page-hero
        variant="ocean"
        image="images/slide-cctv.jpg"
        eyebrow="Our Expertise"
        title="Smart Solutions. Safer Tomorrow."
        subtitle="Discover intelligent electronics, security, IT integration, and automation solutions designed to support modern businesses, institutions, and residential environments."
        :breadcrumbs="[['label' => 'Our Services']]"
    >
        <a href="{{ route('contact') }}" class="btn btn-brand">
            Discuss Your Requirements &rarr;
        </a>
        <a href="{{ route('services.biometric') }}" class="btn btn-hero-ghost">
            Biometric Attendance Spotlight
        </a>
    </x-page-hero>

    <!-- OVERVIEW GRID WITH CATEGORY FILTER -->
    <section class="section-space band-soft-mesh">
        <div class="container">
            <x-section-heading
                eyebrow="What We Offer"
                title="Integrated Technology & Security Solutions"
                description="Filter by solution category to explore our portfolio of electronic security, workforce management, communication, and ELV solutions."
                align="center"
            />

            <div class="service-filter-bar" role="group" aria-label="Filter services by category">
                <button type="button" class="service-filter-btn is-active" data-service-filter="security" aria-pressed="true">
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
                @if ($services->isNotEmpty())
                    <button type="button" class="service-filter-btn" data-service-filter="other" aria-pressed="false">
                        Additional Services
                    </button>
                @endif
            </div>

            <div class="row g-3 g-lg-4 services-overview-grid">
                @foreach ($serviceItems as $index => $service)
                    @php
                        $isDefaultCategory = ($service['category'] ?? '') === $defaultCategory;
                    @endphp
                    <div class="col-6 col-md-4 col-lg-4{{ $isDefaultCategory ? '' : ' d-none' }}"
                         data-reveal
                         data-service-item
                         data-service-category="{{ $service['category'] }}">
                        <x-service-card :service="$service" :index="$index" />
                    </div>
                @endforeach

                @if ($services->isNotEmpty())
                    @foreach ($services as $dbService)
                        <div class="col-6 col-md-4 col-lg-4 d-none"
                             data-reveal
                             data-service-item
                             data-service-category="other">
                            <x-service-card :service="$dbService" />
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </section>

    <!-- DETAILED SERVICE SECTIONS -->
    @foreach ($serviceItems as $index => $service)
        @php
            $bandClass = match ($index % 3) {
                0 => 'bg-surface',
                1 => 'band-gradient-blue',
                default => 'band-gradient-cyan',
            };
            $isDefaultCategory = ($service['category'] ?? '') === $defaultCategory;
        @endphp
        <section class="service-detail-section {{ $bandClass }}{{ $isDefaultCategory ? '' : ' d-none' }}"
                 id="{{ $service['id'] }}"
                 data-service-detail
                 data-service-category="{{ $service['category'] }}">
            <div class="container section-space">
                <div class="row align-items-center g-5">
                    <div class="col-lg-5" data-reveal="left">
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

                    <div class="col-lg-7" data-reveal="right">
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
    <section class="section-space band-deep-navy">
        <div class="container position-relative" style="z-index: 2;">
            <x-section-heading
                eyebrow="Service Delivery"
                title="Consultancy, Installation, Integration & Maintenance"
                description="Comprehensive lifecycle support from initial planning and hardware configuration through commissioning and ongoing servicing."
                align="center"
            />

            <div class="workflow-grid">
                @foreach (config('megha.lifecycle_stages', []) as $stage)
                    <article class="band-glass-card text-center" data-reveal="zoom">
                        <div class="workflow-step-badge">{{ $stage['step'] }}</div>
                        <h3 class="h5 fw-bold mb-2">{{ $stage['title'] }}</h3>
                        <p class="small mb-0">{{ $stage['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- FINAL CTA -->
    <section class="section-space bg-surface">
        <div class="container">
            <div class="cta-band text-center" data-reveal="zoom">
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
