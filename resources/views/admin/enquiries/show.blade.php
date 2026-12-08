@extends('layouts.admin')

@section('title', 'Enquiry Details | MEGHA ELECTRONICS')

@section('content')
<div class="mb-4">
    <a class="small fw-semibold" href="{{ route('admin.enquiries.index') }}">&larr; Back to enquiries</a>
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-2">
        <h1 class="h2 fw-bold text-navy mb-0">Enquiry from {{ $enquiry->name }}</h1>
        <span class="admin-badge admin-badge--{{ $enquiry->status }}">
            {{ str_replace('_', ' ', $enquiry->status) }}
        </span>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <section class="admin-panel">
            <dl class="row mb-0">
                <dt class="col-sm-4 mb-2 text-secondary">Received</dt>
                <dd class="col-sm-8">{{ $enquiry->created_at->format('Y-m-d H:i') }}</dd>

                <dt class="col-sm-4 mb-2 text-secondary">Email</dt>
                <dd class="col-sm-8"><a href="mailto:{{ $enquiry->email }}">{{ $enquiry->email }}</a></dd>

                @if ($enquiry->phone)
                    <dt class="col-sm-4 mb-2 text-secondary">Phone</dt>
                    <dd class="col-sm-8"><a href="tel:{{ preg_replace('/[^0-9+]/', '', $enquiry->phone) }}">{{ $enquiry->phone }}</a></dd>
                @endif

                @if ($enquiry->company_name)
                    <dt class="col-sm-4 mb-2 text-secondary">Company</dt>
                    <dd class="col-sm-8">{{ $enquiry->company_name }}</dd>
                @endif

                @if ($enquiry->interested_in)
                    <dt class="col-sm-4 mb-2 text-secondary">Interested in</dt>
                    <dd class="col-sm-8 fw-semibold text-navy">{{ $enquiry->interested_in }}</dd>
                @endif

                <dt class="col-sm-4 text-secondary">Message</dt>
                <dd class="col-sm-8 text-break mb-0">{!! nl2br(e($enquiry->message)) !!}</dd>
            </dl>
        </section>
    </div>

    <div class="col-lg-5">
        <form class="admin-panel" method="post" action="{{ route('admin.enquiries.update', $enquiry) }}">
            @csrf
            @method('PATCH')
            <label class="form-label fw-semibold" for="status">Workflow Status</label>
            <select class="form-select mb-3" id="status" name="status">
                <option value="new" @selected($enquiry->status === 'new')>New</option>
                <option value="in_progress" @selected($enquiry->status === 'in_progress')>In progress</option>
                <option value="resolved" @selected($enquiry->status === 'resolved')>Resolved</option>
            </select>
            <button class="btn btn-brand w-100" type="submit">Update status</button>
        </form>
    </div>
</div>
@endsection
