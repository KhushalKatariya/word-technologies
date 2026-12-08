@extends('layouts.site')
@section('title', 'Services | MEGHA ELECTRONICS')
@section('meta_description', 'Explore services from Megha Electronics. Service information is published as provided by the company.')
@section('content')
    <main>
        <section class="page-hero"><div class="container"><span class="eyebrow">Services</span><h1>Technology services</h1><p>Official service details will be published here as they are provided by MEGHA ELECTRONICS.</p></div></section>
        <section class="section-space"><div class="container">
            @if ($services->isNotEmpty())
                <div class="row g-4">
                    @foreach ($services as $service)
                        <div class="col-md-6 col-lg-4">
                            <article class="content-card h-100">
                                @if ($service->image_path)
                                    <img class="product-image mb-3" src="{{ asset('storage/'.$service->image_path) }}" alt="{{ $service->name }}" loading="lazy">
                                @endif
                                <h2 class="h4">{{ $service->name }}</h2>
                                @if ($service->summary)<p>{{ $service->summary }}</p>@endif
                                @if ($service->description)<p class="text-secondary">{{ $service->description }}</p>@endif
                                <a class="text-link" href="{{ route('contact', ['interest' => $service->name]) }}">Ask about this service &rarr;</a>
                            </article>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state"><h2>Service information coming soon</h2><p>The company can add verified service information through the admin panel.</p><a class="btn btn-brand mt-2" href="{{ route('contact') }}">Contact us</a></div>
            @endif
        </div></section>
    </main>
@endsection
