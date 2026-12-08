@extends('layouts.admin')

@section('title', 'Services | MEGHA ELECTRONICS')

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center mb-4 gap-3">
    <div>
        <span class="eyebrow">Content</span>
        <h1 class="h2 fw-bold text-navy mt-1 mb-0">Services</h1>
    </div>
    <a class="btn btn-brand" href="{{ route('admin.services.create') }}">+ Add service</a>
</div>

<div class="admin-panel">
    @if ($services->isNotEmpty())
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Order</th>
                        <th>Visibility</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($services as $service)
                        <tr>
                            <td class="fw-semibold text-navy">{{ $service->name }}</td>
                            <td>{{ $service->sort_order }}</td>
                            <td>
                                <span class="admin-badge {{ $service->is_published ? 'admin-badge--resolved' : 'admin-badge--in_progress' }}">
                                    {{ $service->is_published ? 'Published' : 'Draft' }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-primary rounded-pill px-3" href="{{ route('admin.services.edit', $service) }}">Edit</a>
                                <form class="d-inline" method="post" action="{{ route('admin.services.destroy', $service) }}" onsubmit="return confirm('Delete this service?')">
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
        <div class="mt-3">{{ $services->links() }}</div>
    @else
        <p class="text-secondary mb-0">No custom services have been added.</p>
    @endif
</div>
@endsection
