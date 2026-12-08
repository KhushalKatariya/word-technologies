@extends('layouts.site')
@section('title', 'About Us | MEGHA ELECTRONICS')
@section('meta_description', 'Learn about Megha Electronics and its focus on innovative electronics and technology solutions.')
@section('content')
    <main>
        <section class="page-hero"><div class="container"><span class="eyebrow">About Us</span><h1>Meet MEGHA ELECTRONICS</h1><p>Innovating Technologies for a Better Tomorrow</p></div></section>
        <section class="section-space"><div class="container">
            <div class="row g-5">
                <div class="col-lg-7"><span class="eyebrow">Who we are</span><h2 class="h2 fw-bold text-navy mt-2">Electronics and technology solutions</h2><p class="text-secondary lh-lg">{{ $settings['about_intro'] ?? 'Official company introduction to be provided by Megha Electronics.' }}</p><p class="text-secondary lh-lg">This page is ready for the company profile, areas of expertise and verified business information. No company history or achievements have been assumed.</p></div>
                <div class="col-lg-5"><div class="intro-mark rounded-4"><svg viewBox="0 0 80 80" fill="none" aria-hidden="true"><path d="M13 40h12l8-18 13 36 8-18h13" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><circle cx="40" cy="40" r="32" stroke="currentColor" stroke-opacity=".35" stroke-width="1.5"/></svg></div></div>
            </div>
            <div class="row g-4 mt-4">
                <div class="col-md-6"><article class="feature-card"><span class="eyebrow">Our mission</span><p class="mt-3">{{ $settings['mission'] ?? 'Mission statement to be provided by Megha Electronics.' }}</p></article></div>
                <div class="col-md-6"><article class="feature-card"><span class="eyebrow">Our vision</span><p class="mt-3">{{ $settings['vision'] ?? 'Vision statement to be provided by Megha Electronics.' }}</p></article></div>
                <div class="col-12"><article class="feature-card"><span class="eyebrow">Our values &amp; expertise</span><p class="mt-3 mb-0">Official values and expertise information will be added when confirmed by the company.</p></article></div>
            </div>
        </div></section>
        <section class="section-space soft-band"><div class="container"><div class="cta-band d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3"><div><h2 class="h2 fw-bold mb-2">Let’s discuss your requirements</h2><p class="mb-0 text-white-50">Get in touch with the Megha Electronics team.</p></div><a class="btn btn-light rounded-pill px-4 py-3 fw-bold" href="{{ route('contact') }}">Contact us</a></div></div></section>
    </main>
@endsection
