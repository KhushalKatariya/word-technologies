@extends('layouts.site')

@section('title', 'Gallery | MEGHA ELECTRONICS')
@section('meta_description', 'Images and updates shared by Megha Electronics.')

@section('content')
<main>
    <x-page-hero
        variant="aurora"
        image="images/slide-cctv.jpg"
        eyebrow="Gallery"
        title="Inside Megha Electronics"
        subtitle="Company-provided images, system deployments, and visual highlights."
        :breadcrumbs="[['label' => 'Gallery']]"
    />

    <section class="section-space band-soft-mesh">
        <div class="container">
            @if ($gallery->isNotEmpty())
                <div class="row g-4">
                    @foreach ($gallery as $image)
                        @php
                            $imageUrl = asset('storage/'.$image->image_path);
                            $imageAlt = $image->alt_text ?: ($image->title ?: 'Megha Electronics gallery image');
                        @endphp
                        <div class="col-sm-6 col-lg-4" data-reveal>
                            <figure class="gallery-card m-0 h-100 d-flex flex-column">
                                <div class="gallery-card-media">
                                    <img src="{{ $imageUrl }}"
                                         alt="{{ $imageAlt }}"
                                         loading="lazy">
                                    <button type="button"
                                            class="gallery-zoom-trigger"
                                            data-lightbox-trigger
                                            data-image-src="{{ $imageUrl }}"
                                            data-image-alt="{{ $imageAlt }}"
                                            data-image-title="{{ $image->title ?: 'Megha Electronics Gallery' }}"
                                            aria-label="Preview {{ $image->title ?: 'gallery image' }}">
                                        <span class="gallery-zoom-pill">View Full Image</span>
                                    </button>
                                </div>
                                @if ($image->title)
                                    <figcaption class="p-3 fw-semibold text-navy small">
                                        {{ $image->title }}
                                    </figcaption>
                                @endif
                            </figure>
                        </div>
                    @endforeach
                </div>

                @if ($gallery->hasPages())
                    <div class="mt-5 d-flex justify-content-center">
                        {{ $gallery->links() }}
                    </div>
                @endif
            @else
                <div class="empty-state-modern" data-reveal="zoom">
                    <div class="empty-state-icon" aria-hidden="true">
                        <x-service-icon name="video-surveillance" />
                    </div>
                    <h2>Gallery images coming soon</h2>
                    <p class="mx-auto mb-4" style="max-width:520px">
                        Company images will appear here once added by the Megha Electronics team.
                    </p>
                    <a href="{{ route('contact') }}" class="btn btn-brand">
                        Contact Our Team &rarr;
                    </a>
                </div>
            @endif
        </div>
    </section>

    <section class="section-space band-gradient-cyan">
        <div class="container">
            <div class="cta-band d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-4" data-reveal="zoom">
                <div>
                    <span class="eyebrow text-info">DISCUSS A PROJECT</span>
                    <h2 class="h2 fw-bold mt-2 mb-2 text-white">Interested in a similar security or ELV setup?</h2>
                    <p class="mb-0 text-white-50">Connect with our team to explore solutions suited for your site.</p>
                </div>
                <a class="btn btn-light rounded-pill px-4 py-3 fw-bold text-dark flex-shrink-0" href="{{ route('contact') }}">
                    Book a Service &rarr;
                </a>
            </div>
        </div>
    </section>
</main>

<!-- GALLERY LIGHTBOX MODAL -->
<div class="modal fade" id="galleryLightboxModal" tabindex="-1" aria-labelledby="galleryLightboxTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg bg-dark text-white">
            <div class="modal-header border-0 pb-2">
                <h2 class="modal-title fs-6 fw-bold" id="galleryLightboxTitle" data-lightbox-caption>Gallery Preview</h2>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-2 pt-0 text-center">
                <img src="" alt="" data-lightbox-img class="img-fluid rounded-3" style="max-height:75vh;object-fit:contain;">
            </div>
        </div>
    </div>
</div>
@endsection
