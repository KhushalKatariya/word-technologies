@extends('layouts.site')

@section('title', 'Contact Us | MEGHA ELECTRONICS')
@section('meta_description', 'Contact Megha Electronics to discuss your electronics and technology requirements.')

@section('content')
@php
    $quickInterests = [
        'Biometric Time & Attendance',
        'Video Surveillance (CCTV)',
        'Access Control System',
        'Automatic Boom Barrier',
        'Fire Alarm System',
        'Extra Low Voltage (ELV) Solutions',
        'IT & Security Integration Solutions',
        'Multi Location Attendance Solution',
    ];
@endphp

<main>
    <x-page-hero
        variant="navy"
        image="images/biometric-solution.jpg"
        eyebrow="Book a Service &amp; Enquiries"
        title="Let’s start a conversation"
        subtitle="Tell us what solution or product you are looking for and the Megha Electronics team will review your enquiry and get back to you."
        :breadcrumbs="[['label' => 'Contact Us']]"
    />

    <section class="section-space band-gradient-blue">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-7" data-reveal="left">
                    <div class="contact-card">
                        <span class="eyebrow">SERVICE REQUEST &amp; ENQUIRY</span>
                        <h2 class="h3 fw-bold text-navy mt-2 mb-1">Send an enquiry</h2>
                        <p class="text-secondary small mb-4">Required fields are marked with *.</p>

                        @if ($errors->any())
                            <div class="alert alert-danger rounded-3" role="alert">
                                Please review the highlighted fields and try again.
                            </div>
                        @endif

                        <form method="post" action="{{ route('contact.submit') }}" data-loading-submit>
                            @csrf
                            <div class="honeypot" aria-hidden="true">
                                <label for="website">Leave this field empty</label>
                                <input id="website" type="text" name="website" tabindex="-1" autocomplete="off">
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="name">Customer name <span class="text-danger" aria-hidden="true">*</span></label>
                                    <input class="form-control @error('name') is-invalid @enderror"
                                           id="name"
                                           name="name"
                                           value="{{ old('name') }}"
                                           autocomplete="name"
                                           placeholder="Your full name"
                                           required>
                                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="email">Email address <span class="text-danger" aria-hidden="true">*</span></label>
                                    <input class="form-control @error('email') is-invalid @enderror"
                                           id="email"
                                           name="email"
                                           type="email"
                                           value="{{ old('email') }}"
                                           autocomplete="email"
                                           placeholder="you@company.com"
                                           required>
                                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="phone">Phone number</label>
                                    <input class="form-control @error('phone') is-invalid @enderror"
                                           id="phone"
                                           name="phone"
                                           type="tel"
                                           value="{{ old('phone') }}"
                                           autocomplete="tel"
                                           placeholder="+91 ...">
                                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="company_name">Company / Organization</label>
                                    <input class="form-control @error('company_name') is-invalid @enderror"
                                           id="company_name"
                                           name="company_name"
                                           value="{{ old('company_name') }}"
                                           autocomplete="organization"
                                           placeholder="Organization name">
                                    @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label" for="interested_in">Product / Service interested in</label>
                                    <div class="interest-chip-group" aria-label="Quick select service">
                                        @foreach ($quickInterests as $chip)
                                            <button type="button"
                                                    class="interest-chip"
                                                    data-interest-chip="{{ $chip }}">
                                                {{ $chip }}
                                            </button>
                                        @endforeach
                                    </div>
                                    <input class="form-control @error('interested_in') is-invalid @enderror"
                                           id="interested_in"
                                           name="interested_in"
                                           value="{{ old('interested_in', request('interest')) }}"
                                           placeholder="Select above or type a product / service name">
                                    @error('interested_in')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label" for="message">Message <span class="text-danger" aria-hidden="true">*</span></label>
                                    <textarea class="form-control @error('message') is-invalid @enderror"
                                              id="message"
                                              name="message"
                                              rows="5"
                                              placeholder="Tell us about your premises, number of entry points/cameras, or product questions..."
                                              required>{{ old('message') }}</textarea>
                                    @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-12 pt-2 d-flex flex-wrap align-items-center gap-3">
                                    <button class="btn btn-brand" type="submit" data-loading-text="Sending enquiry...">
                                        Send enquiry <span aria-hidden="true">&rarr;</span>
                                    </button>
                                    <span class="text-secondary small">Your enquiry goes directly to the Megha Electronics team.</span>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <aside class="col-lg-5" data-reveal="right">
                    <span class="eyebrow">DIRECT CHANNELS</span>
                    <h2 class="h3 fw-bold text-navy mt-2 mb-2">Contact information</h2>
                    <p class="text-secondary mb-4">Company contact details are displayed below as configured by an administrator.</p>

                    <div class="d-grid gap-3">
                        @if (!empty($settings['company_email']))
                            <div class="contact-card contact-info-item">
                                <span class="contact-info-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <rect x="2" y="4" width="20" height="16" rx="2" stroke="currentColor" stroke-width="1.8"/>
                                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                    </svg>
                                </span>
                                <div>
                                    <span class="eyebrow d-block">Email</span>
                                    <p class="mb-0 mt-1 fw-semibold">
                                        <a href="mailto:{{ $settings['company_email'] }}">{{ $settings['company_email'] }}</a>
                                    </p>
                                </div>
                            </div>
                        @endif

                        @if (!empty($settings['company_phone']))
                            <div class="contact-card contact-info-item">
                                <span class="contact-info-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <div>
                                    <span class="eyebrow d-block">Phone</span>
                                    <p class="mb-0 mt-1 fw-semibold">
                                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings['company_phone']) }}">{{ $settings['company_phone'] }}</a>
                                    </p>
                                </div>
                            </div>
                        @endif

                        @if (!empty($settings['company_whatsapp']))
                            <div class="contact-card contact-info-item">
                                <span class="contact-info-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <div>
                                    <span class="eyebrow d-block">WhatsApp</span>
                                    <p class="mb-0 mt-1 fw-semibold">
                                        <a href="https://wa.me/{{ preg_replace('/\D/', '', $settings['company_whatsapp']) }}" target="_blank" rel="noopener noreferrer">
                                            Chat with our team &rarr;
                                        </a>
                                    </p>
                                </div>
                            </div>
                        @endif

                        @if (!empty($settings['company_address']))
                            <div class="contact-card contact-info-item">
                                <span class="contact-info-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M12 21s-6-5.33-6-10a6 6 0 1 1 12 0c0 4.67-6 10-6 10z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                                        <circle cx="12" cy="11" r="2" stroke="currentColor" stroke-width="1.8"/>
                                    </svg>
                                </span>
                                <div>
                                    <span class="eyebrow d-block">Address</span>
                                    <p class="mb-0 mt-1 text-secondary">{{ $settings['company_address'] }}</p>
                                </div>
                            </div>
                        @endif

                        <div class="contact-card theme-mini-card">
                            <span class="eyebrow d-block">Need Help Choosing?</span>
                            <p class="small text-secondary mt-2 mb-3">
                                Not sure which CCTV, biometric terminal, or ELV configuration suits your premises? Browse our services overview first.
                            </p>
                            <a href="{{ route('services') }}" class="service-read-more">
                                Explore all {{ count(config('megha.services', [])) }} services <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <section class="section-space band-deep-navy">
        <div class="container position-relative" style="z-index: 2;">
            <x-section-heading
                eyebrow="What Happens Next"
                title="Our Consultation &amp; Booking Workflow"
                description="Every service request is reviewed carefully so we can recommend the right electronics or security configuration."
                align="center"
            />

            <div class="workflow-grid">
                @foreach (config('megha.workflow_steps', []) as $step)
                    <article class="band-glass-card text-center" data-reveal="zoom">
                        <div class="workflow-step-badge">{{ $step['step'] }}</div>
                        <h3 class="h5 fw-bold mb-2">{{ $step['title'] }}</h3>
                        <p class="small mb-0">{{ $step['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</main>
@endsection
