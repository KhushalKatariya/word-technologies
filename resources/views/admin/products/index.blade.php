@extends('layouts.admin')

@section('title', 'Products | MEGHA ELECTRONICS')

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center mb-4 gap-3">
    <div>
        <span class="eyebrow">Catalog</span>
        <h1 class="h2 fw-bold text-navy mt-1 mb-0">Products</h1>
    </div>
    <a class="btn btn-brand" href="{{ route('admin.products.create') }}">+ Add product</a>
</div>

<div class="admin-panel">
    @if ($products->isNotEmpty())
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Slug</th>
                        <th>Visibility</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td class="fw-semibold text-navy">{{ $product->name }}</td>
                            <td>{{ $product->category?->name ?: '—' }}</td>
                            <td class="text-secondary small">{{ $product->slug }}</td>
                            <td>
                                <span class="admin-badge {{ $product->is_published ? 'admin-badge--resolved' : 'admin-badge--in_progress' }}">
                                    {{ $product->is_published ? 'Published' : 'Draft' }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-primary rounded-pill px-3" href="{{ route('admin.products.edit', $product) }}">Edit</a>
                                <form class="d-inline" method="post" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Delete this product?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger rounded-pill px-3" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $products->links() }}</div>
    @else
        <p class="text-secondary mb-0">No products yet. Add verified product information to publish it.</p>
    @endif
</div>
@endsection
