<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Service;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        return response()
            ->view('site.sitemap', [
                'products' => Product::query()->where('is_published', true)->get(['slug', 'updated_at']),
                'services' => Service::query()->where('is_published', true)->get(['slug', 'updated_at']),
            ])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
