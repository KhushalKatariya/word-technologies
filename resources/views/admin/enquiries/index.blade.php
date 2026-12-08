@extends('layouts.admin')

@section('title', 'Enquiries | MEGHA ELECTRONICS')

@section('content')
<div class="mb-4">
    <span class="eyebrow">Inbox</span>
    <h1 class="h2 fw-bold text-navy mt-1 mb-0">Customer enquiries</h1>
</div>

<div class="admin-panel">
    @if ($enquiries->isNotEmpty())
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Interested in</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($enquiries as $enquiry)
                        <tr>
                            <td class="text-secondary small">{{ $enquiry->created_at->format('Y-m-d H:i') }}</td>
                            <td class="fw-semibold text-navy">{{ $enquiry->name }}</td>
                            <td><a href="mailto:{{ $enquiry->email }}">{{ $enquiry->email }}</a></td>
                            <td>{{ $enquiry->interested_in ?: '—' }}</td>
                            <td>
                                <span class="admin-badge admin-badge--{{ $enquiry->status }}">
                                    {{ str_replace('_', ' ', $enquiry->status) }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-primary rounded-pill px-3" href="{{ route('admin.enquiries.show', $enquiry) }}">Open</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $enquiries->links() }}</div>
    @else
        <p class="text-secondary mb-0">No customer enquiries have been received yet.</p>
    @endif
</div>
@endsection
