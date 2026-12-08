@extends('layouts.admin')
@section('title', 'Dashboard | MEGHA ELECTRONICS')
@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3">
        <div><span class="eyebrow">Admin panel</span><h1 class="h2 fw-bold text-navy mt-1 mb-0">Dashboard</h1></div>
        <span class="text-secondary">Signed in as {{ auth()->user()->name }}</span>
    </div>
    <div class="row g-3 mb-4">
        <div class="col-sm-4"><div class="admin-stat"><span class="text-secondary">Products</span><strong>{{ $productCount }}</strong><a href="{{ route('admin.products.index') }}">Manage products &rarr;</a></div></div>
        <div class="col-sm-4"><div class="admin-stat"><span class="text-secondary">Services</span><strong>{{ $serviceCount }}</strong><a href="{{ route('admin.services.index') }}">Manage services &rarr;</a></div></div>
        <div class="col-sm-4"><div class="admin-stat"><span class="text-secondary">New enquiries</span><strong>{{ $newEnquiries }}</strong><a href="{{ route('admin.enquiries.index') }}">View enquiries &rarr;</a></div></div>
    </div>
    <section class="admin-panel">
        <div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h5 fw-bold mb-0">Recent enquiries</h2><a href="{{ route('admin.enquiries.index') }}">All enquiries</a></div>
        @if ($recentEnquiries->isNotEmpty())
            <div class="table-responsive"><table class="table align-middle"><thead><tr><th>Name</th><th>Email</th><th>Interested in</th><th>Status</th><th></th></tr></thead><tbody>
                @foreach ($recentEnquiries as $enquiry)<tr><td>{{ $enquiry->name }}</td><td>{{ $enquiry->email }}</td><td>{{ $enquiry->interested_in ?: '—' }}</td><td><span class="badge text-bg-light">{{ str_replace('_', ' ', $enquiry->status) }}</span></td><td><a href="{{ route('admin.enquiries.show', $enquiry) }}">View</a></td></tr>@endforeach
            </tbody></table></div>
        @else
            <p class="text-secondary mb-0">No enquiries have been received yet.</p>
        @endif
    </section>
@endsection
