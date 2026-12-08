<?php
namespace App\Http\Controllers;

use App\Models\GalleryImage;
use App\Models\Product;
use App\Models\Service;
use App\Models\WebsiteSetting;
use Illuminate\Contracts\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        return view('site.home', [
            'products' => Product::query()
                ->where('is_published', true)
                ->latest()
                ->take(3)
                ->get(),

            'services' => Service::query()
                ->where('is_published', true)
                ->orderBy('sort_order')
                ->take(3)
                ->get(),

            'gallery' => GalleryImage::query()
                ->where('is_published', true)
                ->orderBy('sort_order')
                ->take(4)
                ->get(),

            'settings' => $this->settings(),
        ]);
    }

    public function about(): View
    {
        return view('site.about', [
            'settings' => $this->settings(),
        ]);
    }

    public function products(): View
    {
        return view('site.products', [
            'products' => Product::query()
                ->with('category')
                ->where('is_published', true)
                ->latest()
                ->paginate(9),

            'settings' => $this->settings(),
        ]);
    }

    public function product(string $slug): View
    {
        return view('site.product', [
            'product' => Product::query()
                ->with('category')
                ->where('is_published', true)
                ->where('slug', $slug)
                ->firstOrFail(),

            'settings' => $this->settings(),
        ]);
    }

    public function services(): View
    {
        return view('site.services', [
            'services' => Service::query()
                ->where('is_published', true)
                ->orderBy('sort_order')
                ->get(),

            'settings' => $this->settings(),
        ]);
    }

    public function biometric(): View
    {
        return view('site.biometric', [
            'settings' => $this->settings(),
        ]);
    }

    public function gallery(): View
    {
        return view('site.gallery', [
            'gallery' => GalleryImage::query()
                ->where('is_published', true)
                ->orderBy('sort_order')
                ->paginate(24),

            'settings' => $this->settings(),
        ]);
    }

    public function contact(): View
    {
        return view('site.contact', [
            'settings' => $this->settings(),
        ]);
    }

    public function privacy(): View
    {
        return view('site.legal.privacy', [
            'settings' => $this->settings(),
        ]);
    }

    public function terms(): View
    {
        return view('site.legal.terms', [
            'settings' => $this->settings(),
        ]);
    }

    private function settings(): array
    {
        return WebsiteSetting::query()
            ->pluck('value', 'key')
            ->all();
    }
}
