@extends('layouts.site')
@section('title', ($product->meta_title ?: $product->name).' | MEGHA ELECTRONICS')
@section('meta_description', $product->meta_description ?: ($product->summary ?: 'Product information from Megha Electronics.'))
@section('content')
    <main>
        <section class="page-hero"><div class="container"><a href="{{ route('products.index') }}" class="text-link mt-0 mb-3">&larr; All products</a><span class="eyebrow d-block mt-3">{{ $product->category?->name ?: 'Product' }}</span><h1>{{ $product->name }}</h1>@if ($product->summary)<p>{{ $product->summary }}</p>@endif</div></section>
        <section class="section-space"><div class="container">
            <div class="row g-5">
                <div class="col-lg-6">
                    @if ($product->image_path)
                        <img class="product-image w-100" style="height:auto;max-height:520px" src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}" fetchpriority="high">
                    @else
                        <div class="product-art" style="height:360px" aria-hidden="true"><span class="eyebrow">Product image to be supplied</span></div>
                    @endif
                </div>
                <div class="col-lg-6">
                    @if ($product->description)<div class="text-secondary lh-lg">{!! nl2br(e($product->description)) !!}</div>@endif
                    @if ($product->specifications)<h2 class="h4 text-navy mt-4">Technical specifications</h2><ul class="text-secondary">@foreach ($product->specifications as $specification)<li>{{ $specification }}</li>@endforeach</ul>@endif
                    @if ($product->features)<h2 class="h4 text-navy mt-4">Features</h2><ul class="text-secondary">@foreach ($product->features as $feature)<li>{{ $feature }}</li>@endforeach</ul>@endif
                    @if ($product->applications)<h2 class="h4 text-navy mt-4">Applications</h2><ul class="text-secondary">@foreach ($product->applications as $application)<li>{{ $application }}</li>@endforeach</ul>@endif
                    <a class="btn btn-brand mt-3" href="{{ route('contact', ['interest' => $product->name]) }}">Enquire about this product</a>
                </div>
            </div>
        </div></section>
    </main>
@endsection
