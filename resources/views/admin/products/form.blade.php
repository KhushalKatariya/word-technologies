@extends('layouts.admin')

@section('title', ($product->exists ? 'Edit' : 'Add').' Product | MEGHA ELECTRONICS')

@section('content')
@php($editing = $product->exists)
<div class="mb-4">
    <a class="small fw-semibold" href="{{ route('admin.products.index') }}">&larr; Back to products</a>
    <h1 class="h2 fw-bold text-navy mt-2 mb-0">{{ $editing ? 'Edit product' : 'Add product' }}</h1>
</div>

<form class="admin-panel" method="post" enctype="multipart/form-data" action="{{ $editing ? route('admin.products.update', $product) : route('admin.products.store') }}">
    @csrf
    @if ($editing) @method('PUT') @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="name">Product name *</label>
            <input class="form-control" id="name" name="name" value="{{ old('name', $product->name) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="slug">URL slug *</label>
            <input class="form-control" id="slug" name="slug" value="{{ old('slug', $product->slug) }}" pattern="[A-Za-z0-9_-]+" required>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="category_id">Category</label>
            <select class="form-select" id="category_id" name="category_id">
                <option value="">Uncategorized</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="image">Product image (JPG, PNG or WebP; up to 5 MB)</label>
            <input class="form-control" id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
            @if ($product->image_path)
                <small class="text-secondary d-block mt-1">Current: {{ basename($product->image_path) }}</small>
            @endif
        </div>
        <div class="col-12">
            <label class="form-label" for="summary">Short description</label>
            <textarea class="form-control" id="summary" name="summary" rows="2">{{ old('summary', $product->summary) }}</textarea>
        </div>
        <div class="col-12">
            <label class="form-label" for="description">Full description</label>
            <textarea class="form-control" id="description" name="description" rows="5">{{ old('description', $product->description) }}</textarea>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="specifications_text">Technical specifications <small class="text-secondary">(one per line)</small></label>
            <textarea class="form-control" id="specifications_text" name="specifications_text" rows="6">{{ old('specifications_text', implode("\n", $product->specifications ?? [])) }}</textarea>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="features_text">Features <small class="text-secondary">(one per line)</small></label>
            <textarea class="form-control" id="features_text" name="features_text" rows="6">{{ old('features_text', implode("\n", $product->features ?? [])) }}</textarea>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="applications_text">Applications <small class="text-secondary">(one per line)</small></label>
            <textarea class="form-control" id="applications_text" name="applications_text" rows="6">{{ old('applications_text', implode("\n", $product->applications ?? [])) }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="meta_title">SEO title</label>
            <input class="form-control" id="meta_title" name="meta_title" value="{{ old('meta_title', $product->meta_title) }}">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="meta_description">SEO description</label>
            <input class="form-control" id="meta_description" name="meta_description" value="{{ old('meta_description', $product->meta_description) }}">
        </div>
        <div class="col-12">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="is_published" name="is_published" value="1" @checked(old('is_published', $product->is_published))>
                <label class="form-check-label" for="is_published">Published on public website</label>
            </div>
        </div>
        <div class="col-12 pt-2">
            <button class="btn btn-brand" type="submit">{{ $editing ? 'Save changes' : 'Create product' }}</button>
        </div>
    </div>
</form>
@endsection
