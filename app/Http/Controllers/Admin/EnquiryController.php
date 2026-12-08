<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EnquiryController extends Controller
{
    public function index(): View
    {
        return view('admin.enquiries.index', ['enquiries' => Enquiry::query()->latest()->paginate(25)]);
    }

    public function show(Enquiry $enquiry): View
    {
        return view('admin.enquiries.show', ['enquiry' => $enquiry]);
    }

    public function update(Request $request, Enquiry $enquiry): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['new', 'in_progress', 'resolved'])],
        ]);
        $enquiry->update([
            ...$data,
            'handled_at' => $data['status'] === 'resolved' ? now() : null,
        ]);

        return to_route('admin.enquiries.show', $enquiry)->with('success', 'Enquiry status updated.');
    }
}
