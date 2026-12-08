@extends('layouts.site')
@section('title', 'Gallery | MEGHA ELECTRONICS')
@section('meta_description', 'Images and updates shared by Megha Electronics.')
@section('content')
    <main>
        <section class="page-hero"><div class="container"><span class="eyebrow">Gallery</span><h1>Inside Megha Electronics</h1><p>Company-provided images and updates.</p></div></section>
        <section class="section-space"><div class="container">
            @if ($gallery->isNotEmpty())
                <div class="row g-4">@foreach ($gallery as $image)<div class="col-6 col-lg-4"><figure class="m-0"><img class="product-image w-100" style="height:300px" src="{{ asset('storage/'.$image->image_path) }}" alt="{{ $image->alt_text ?: ($image->title ?: 'Megha Electronics gallery image') }}" loading="lazy">@if ($image->title)<figcaption class="mt-2 text-secondary">{{ $image->title }}</figcaption>@endif</figure></div>@endforeach</div>
                <div class="mt-4">{{ $gallery->links() }}</div>
            @else
                <div class="empty-state"><h2>Gallery images coming soon</h2><p>Company images will appear here once added by the Megha Electronics team.</p></div>
            @endif
        </div></section>
    </main>
@endsection
