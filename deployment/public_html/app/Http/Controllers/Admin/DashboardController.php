<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\Product;
use App\Models\Service;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'productCount' => Product::query()->count(),
            'serviceCount' => Service::query()->count(),
            'newEnquiries' => Enquiry::query()->where('status', 'new')->count(),
            'recentEnquiries' => Enquiry::query()->latest()->take(6)->get(),
        ]);
    }
}
