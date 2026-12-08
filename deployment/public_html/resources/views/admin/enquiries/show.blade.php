@extends('layouts.admin')
@section('title', 'Enquiry Details | MEGHA ELECTRONICS')
@section('content')
    <div class="mb-4"><a href="{{ route('admin.enquiries.index') }}">&larr; Enquiries</a><h1 class="h2 fw-bold text-navy mt-2">Enquiry from {{ $enquiry->name }}</h1></div>
    <div class="row g-4">
        <div class="col-lg-7"><section class="admin-panel"><dl class="row mb-0">
            <dt class="col-sm-4 mb-2">Received</dt><dd class="col-sm-8">{{ $enquiry->created_at->format('Y-m-d H:i') }}</dd>
            <dt class="col-sm-4 mb-2">Email</dt><dd class="col-sm-8"><a href="mailto:{{ $enquiry->email }}">{{ $enquiry->email }}</a></dd>
            @if ($enquiry->phone)<dt class="col-sm-4 mb-2">Phone</dt><dd class="col-sm-8"><a href="tel:{{ preg_replace('/[^0-9+]/', '', $enquiry->phone) }}">{{ $enquiry->phone }}</a></dd>@endif
            @if ($enquiry->company_name)<dt class="col-sm-4 mb-2">Company</dt><dd class="col-sm-8">{{ $enquiry->company_name }}</dd>@endif
            @if ($enquiry->interested_in)<dt class="col-sm-4 mb-2">Interested in</dt><dd class="col-sm-8">{{ $enquiry->interested_in }}</dd>@endif
            <dt class="col-sm-4">Message</dt><dd class="col-sm-8 text-break">{!! nl2br(e($enquiry->message)) !!}</dd>
        </dl></section></div>
        <div class="col-lg-5"><form class="admin-panel" method="post" action="{{ route('admin.enquiries.update', $enquiry) }}">@csrf @method('PATCH')<label class="form-label fw-semibold" for="status">Status</label><select class="form-select mb-3" id="status" name="status"><option value="new" @selected($enquiry->status === 'new')>New</option><option value="in_progress" @selected($enquiry->status === 'in_progress')>In progress</option><option value="resolved" @selected($enquiry->status === 'resolved')>Resolved</option></select><button class="btn btn-brand" type="submit">Update status</button></form></div>
    </div>
@endsection
