@extends('layouts.site')

@section('title', 'Gallery | MEGHA ELECTRONICS')
@section('meta_description', 'Images and updates shared by Megha Electronics.')

@section('content')
<main>
    <section class="page-hero-modern">
        <div class="container">
            <x-breadcrumb :items="[['label' => 'Gallery']]" />
            <span class="eyebrow-pill">
                <span class="eyebrow-dot" aria-hidden="true"></span>
                Gallery
            </span>
            <h1>Inside Megha Electronics</h1>
            <p>Company-provided images, system deployments, and visual updates.</p>
        </div>
    </section>

    <section class="section-space bg-surface">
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
                <div class="empty-state-modern" data-reveal>
                    <div class="empty-state-icon" aria-hidden="true">
                        <x-service-icon name="video-surveillance" />
                    </div>
                    <h2>Gallery images coming soon</h2>
                    <p class="mx-auto mb-4" style="max-width:520px">
                        Company images will appear here once added by the Megha Electronics team.
                    </p>
                    <a href="{{ route('contact') }}" class="btn btn-outline-brand">
                        Contact Our Team &rarr;
                    </a>
                </div>
            @endif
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
