@extends('layouts.admin')

@section('title', 'Gallery | MEGHA ELECTRONICS')

@section('content')
<div class="mb-4">
    <span class="eyebrow">Media</span>
    <h1 class="h2 fw-bold text-navy mt-1 mb-0">Gallery images</h1>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <form class="admin-panel" method="post" enctype="multipart/form-data" action="{{ route('admin.gallery.store') }}">
            @csrf
            <h2 class="h5 fw-bold text-navy mb-3">Add an image</h2>
            <div class="mb-3">
                <label class="form-label" for="image">Image file *</label>
                <input class="form-control" id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required>
            </div>
            <div class="mb-3">
                <label class="form-label" for="title">Title</label>
                <input class="form-control" id="title" name="title">
            </div>
            <div class="mb-3">
                <label class="form-label" for="alt_text">Image description (alt text)</label>
                <input class="form-control" id="alt_text" name="alt_text">
            </div>
            <div class="mb-3">
                <label class="form-label" for="sort_order">Display order</label>
                <input class="form-control" id="sort_order" name="sort_order" type="number" min="0" value="0" required>
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" id="is_published" name="is_published" value="1" type="checkbox">
                <label class="form-check-label" for="is_published">Published</label>
            </div>
            <button class="btn btn-brand w-100" type="submit">Upload image</button>
            <p class="small text-secondary mt-3 mb-0">JPEG, PNG or WebP only; maximum 5 MB.</p>
        </form>
    </div>

    <div class="col-lg-8">
        <div class="admin-panel">
            @if ($images->isNotEmpty())
                <div class="row g-3">
                    @foreach ($images as $image)
                        <div class="col-md-6">
                            <article class="border rounded-4 p-3 h-100">
                                <img class="product-image mb-3" src="{{ asset('storage/'.$image->image_path) }}" alt="{{ $image->alt_text ?: ($image->title ?: '') }}" loading="lazy">
                                <form method="post" enctype="multipart/form-data" action="{{ route('admin.gallery.update', $image) }}">
                                    @csrf
                                    @method('PUT')
                                    <div class="mb-2">
                                        <label class="form-label small" for="title-{{ $image->id }}">Title</label>
                                        <input class="form-control form-control-sm" id="title-{{ $image->id }}" name="title" value="{{ $image->title }}">
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label small" for="alt-{{ $image->id }}">Alt text</label>
                                        <input class="form-control form-control-sm" id="alt-{{ $image->id }}" name="alt_text" value="{{ $image->alt_text }}">
                                    </div>
                                    <div class="row g-2 align-items-center">
                                        <div class="col">
                                            <label class="form-label small" for="order-{{ $image->id }}">Order</label>
                                            <input class="form-control form-control-sm" id="order-{{ $image->id }}" name="sort_order" type="number" min="0" value="{{ $image->sort_order }}" required>
                                        </div>
                                        <div class="col-auto">
                                            <div class="form-check mt-4">
                                                <input class="form-check-input" id="pub-{{ $image->id }}" name="is_published" type="checkbox" value="1" @checked($image->is_published)>
                                                <label class="form-check-label small" for="pub-{{ $image->id }}">Published</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-2">
                                        <label class="form-label small" for="file-{{ $image->id }}">Replace image</label>
                                        <input class="form-control form-control-sm" id="file-{{ $image->id }}" name="image" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                                    </div>
                                    <button class="btn btn-sm btn-outline-primary rounded-pill px-3 mt-3" type="submit">Save details</button>
                                </form>
                                <form class="mt-2" method="post" action="{{ route('admin.gallery.destroy', $image) }}" onsubmit="return confirm('Remove this gallery image?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger rounded-pill px-3" type="submit">Delete image</button>
                                </form>
                            </article>
                        </div>
                    @endforeach
                </div>
                <div class="mt-3">{{ $images->links() }}</div>
            @else
                <p class="text-secondary mb-0">No gallery images have been added.</p>
            @endif
        </div>
    </div>
</div>
@endsection
