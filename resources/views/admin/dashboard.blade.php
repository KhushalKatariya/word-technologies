@extends('layouts.admin')

@section('title', 'Dashboard | MEGHA ELECTRONICS')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3">
    <div>
        <span class="eyebrow">Admin Panel</span>
        <h1 class="h2 fw-bold text-navy mt-1 mb-0">Dashboard</h1>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <span class="badge theme-mini-card text-secondary border px-3 py-2 rounded-pill">
            Signed in as {{ auth()->user()->name }}
        </span>
        <a href="{{ route('admin.products.create') }}" class="btn btn-sm btn-brand">+ Add Product</a>
        <a href="{{ route('admin.settings.edit') }}" class="btn btn-sm btn-outline-brand">Site Settings</a>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-sm-4" data-reveal>
        <div class="admin-stat">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <span class="eyebrow">Catalog</span>
                    <span class="d-block text-secondary small mt-1">Total Products</span>
                </div>
                <span class="icon-tile mb-0" style="width:42px;height:42px;" aria-hidden="true">
                    <x-service-icon name="elv-solutions" />
                </span>
            </div>
            <strong>{{ $productCount }}</strong>
            <a class="service-read-more" href="{{ route('admin.products.index') }}">Manage products &rarr;</a>
        </div>
    </div>

    <div class="col-sm-4" data-reveal>
        <div class="admin-stat">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <span class="eyebrow">Offerings</span>
                    <span class="d-block text-secondary small mt-1">Published / Draft Services</span>
                </div>
                <span class="icon-tile mb-0" style="width:42px;height:42px;" aria-hidden="true">
                    <x-service-icon name="it-security-solutions" />
                </span>
            </div>
            <strong>{{ $serviceCount }}</strong>
            <a class="service-read-more" href="{{ route('admin.services.index') }}">Manage services &rarr;</a>
        </div>
    </div>

    <div class="col-sm-4" data-reveal>
        <div class="admin-stat">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <span class="eyebrow">Inbox</span>
                    <span class="d-block text-secondary small mt-1">New Enquiries</span>
                </div>
                <span class="icon-tile mb-0" style="width:42px;height:42px;" aria-hidden="true">
                    <x-service-icon name="epabx-system" />
                </span>
            </div>
            <strong>{{ $newEnquiries }}</strong>
            <a class="service-read-more" href="{{ route('admin.enquiries.index') }}">View enquiries &rarr;</a>
        </div>
    </div>
</div>

<section class="admin-panel" data-reveal>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 fw-bold text-navy mb-0">Recent enquiries</h2>
        <a class="small fw-bold" href="{{ route('admin.enquiries.index') }}">All enquiries &rarr;</a>
    </div>

    @if ($recentEnquiries->isNotEmpty())
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Interested in</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($recentEnquiries as $enquiry)
                        <tr>
                            <td class="fw-semibold text-navy">{{ $enquiry->name }}</td>
                            <td>{{ $enquiry->email }}</td>
                            <td>{{ $enquiry->interested_in ?: '—' }}</td>
                            <td>
                                <span class="admin-badge admin-badge--{{ $enquiry->status }}">
                                    {{ str_replace('_', ' ', $enquiry->status) }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-primary rounded-pill px-3" href="{{ route('admin.enquiries.show', $enquiry) }}">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="text-secondary mb-0">No enquiries have been received yet.</p>
    @endif
</section>
@endsection
