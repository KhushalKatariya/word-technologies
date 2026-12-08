@extends('layouts.admin')

@section('title', ($service->exists ? 'Edit' : 'Add').' Service | MEGHA ELECTRONICS')

@section('content')
@php($editing = $service->exists)
<div class="mb-4">
    <a class="small fw-semibold" href="{{ route('admin.services.index') }}">&larr; Back to services</a>
    <h1 class="h2 fw-bold text-navy mt-2 mb-0">{{ $editing ? 'Edit service' : 'Add service' }}</h1>
</div>

<form class="admin-panel" method="post" enctype="multipart/form-data" action="{{ $editing ? route('admin.services.update', $service) : route('admin.services.store') }}">
    @csrf
    @if ($editing) @method('PUT') @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="name">Service name *</label>
            <input class="form-control" id="name" name="name" value="{{ old('name', $service->name) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="slug">URL slug *</label>
            <input class="form-control" id="slug" name="slug" value="{{ old('slug', $service->slug) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="sort_order">Display order</label>
            <input class="form-control" id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $service->sort_order ?? 0) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="image">Image (JPG, PNG or WebP; up to 5 MB)</label>
            <input class="form-control" id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
        </div>
        <div class="col-12">
            <label class="form-label" for="summary">Short description</label>
            <textarea class="form-control" id="summary" name="summary" rows="2">{{ old('summary', $service->summary) }}</textarea>
        </div>
        <div class="col-12">
            <label class="form-label" for="description">Full description</label>
            <textarea class="form-control" id="description" name="description" rows="6">{{ old('description', $service->description) }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="meta_title">SEO title</label>
            <input class="form-control" id="meta_title" name="meta_title" value="{{ old('meta_title', $service->meta_title) }}">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="meta_description">SEO description</label>
            <input class="form-control" id="meta_description" name="meta_description" value="{{ old('meta_description', $service->meta_description) }}">
        </div>
        <div class="col-12">
            <div class="form-check">
                <input class="form-check-input" id="is_published" name="is_published" value="1" type="checkbox" @checked(old('is_published', $service->is_published))>
                <label class="form-check-label" for="is_published">Published on public website</label>
            </div>
        </div>
        <div class="col-12 pt-2">
            <button class="btn btn-brand" type="submit">{{ $editing ? 'Save changes' : 'Create service' }}</button>
        </div>
    </div>
</form>
@endsection
