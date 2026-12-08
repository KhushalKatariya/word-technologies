@extends('layouts.admin')

@section('title', 'Categories | MEGHA ELECTRONICS')

@section('content')
<div class="mb-4">
    <span class="eyebrow">Catalog</span>
    <h1 class="h2 fw-bold text-navy mt-1 mb-0">Product categories</h1>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <form class="admin-panel" method="post" action="{{ route('admin.categories.store') }}">
            @csrf
            <h2 class="h5 fw-bold text-navy mb-3">Add category</h2>
            <div class="mb-3">
                <label class="form-label" for="name">Name *</label>
                <input class="form-control" id="name" name="name" required>
            </div>
            <div class="mb-3">
                <label class="form-label" for="slug">Slug *</label>
                <input class="form-control" id="slug" name="slug" required>
            </div>
            <div class="mb-3">
                <label class="form-label" for="description">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3"></textarea>
            </div>
            <button class="btn btn-brand w-100" type="submit">Add category</button>
        </form>
    </div>

    <div class="col-lg-8">
        <div class="admin-panel">
            @if ($categories->isNotEmpty())
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Slug</th>
                                <th>Products</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($categories as $category)
                                <tr>
                                    <td colspan="4">
                                        <form class="row g-2 align-items-center" method="post" action="{{ route('admin.categories.update', $category) }}">
                                            @csrf
                                            @method('PUT')
                                            <div class="col-md-3">
                                                <input class="form-control form-control-sm" name="name" value="{{ $category->name }}" required aria-label="Category name">
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-control form-control-sm" name="slug" value="{{ $category->slug }}" required aria-label="Category slug">
                                            </div>
                                            <div class="col-md-3">
                                                <span class="text-secondary small">{{ $category->products_count }} product(s)</span>
                                            </div>
                                            <div class="col-md-3 text-end">
                                                <button class="btn btn-sm btn-outline-primary rounded-pill px-3" type="submit">Save</button>
                                            </div>
                                            <input type="hidden" name="description" value="{{ $category->description }}">
                                        </form>
                                        <form class="mt-2 text-end" method="post" action="{{ route('admin.categories.destroy', $category) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger rounded-pill px-3" type="submit">Delete category</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">{{ $categories->links() }}</div>
            @else
                <p class="text-secondary mb-0">No categories have been created.</p>
            @endif
        </div>
    </div>
</div>
@endsection
