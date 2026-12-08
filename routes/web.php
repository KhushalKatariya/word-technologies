<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EnquiryController as AdminEnquiryController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\SettingsController as AdminSettingsController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\SitemapController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

// ===============================
// PUBLIC WEBSITE ROUTES
// ===============================

Route::get('/', [SiteController::class, 'home'])
    ->name('home');

Route::get('/about', [SiteController::class, 'about'])
    ->name('about');

// Products
Route::get('/products', [SiteController::class, 'products'])
    ->name('products.index');

Route::get('/products/{slug}', [SiteController::class, 'product'])
    ->name('products.show');

// Services
Route::get('/services', [SiteController::class, 'services'])
    ->name('services');

// Biometric Time & Attendance - Dedicated Page
Route::get('/services/biometric-time-attendance', [SiteController::class, 'biometric'])
    ->name('services.biometric');

// Individual Service Detail Page
Route::get('/services/{slug}', [SiteController::class, 'service'])
    ->name('services.show');

// Gallery
Route::get('/gallery', [SiteController::class, 'gallery'])
    ->name('gallery');

// Contact
Route::get('/contact', [SiteController::class, 'contact'])
    ->name('contact');

Route::post('/contact', [EnquiryController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.submit');

// Legal Pages
Route::get('/privacy-policy', [SiteController::class, 'privacy'])
    ->name('privacy');

Route::get('/terms-and-conditions', [SiteController::class, 'terms'])
    ->name('terms');

// Sitemap
Route::get('/sitemap.xml', SitemapController::class)
    ->name('sitemap');

// ===============================
// ADMIN AUTHENTICATION ROUTES
// ===============================

Route::get('/admin/login', [AdminAuthController::class, 'create'])
    ->middleware('guest')
    ->name('admin.login');

Route::post('/admin/login', [AdminAuthController::class, 'store'])
    ->middleware(['guest', 'throttle:5,1'])
    ->name('admin.login.store');

// ===============================
// ADMIN PANEL ROUTES
// ===============================

Route::middleware([AdminOnly::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Authentication
        Route::post('/logout', [AdminAuthController::class, 'destroy'])
            ->name('logout');

        // Dashboard
        Route::get('/', AdminDashboardController::class)
            ->name('dashboard');

        // Products
        Route::resource('products', AdminProductController::class)
            ->except('show');

        // Categories
        Route::get('/categories', [AdminCategoryController::class, 'index'])
            ->name('categories.index');

        Route::post('/categories', [AdminCategoryController::class, 'store'])
            ->name('categories.store');

        Route::put('/categories/{category}', [AdminCategoryController::class, 'update'])
            ->name('categories.update');

        Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy'])
            ->name('categories.destroy');

        // Services
        Route::resource('services', AdminServiceController::class)
            ->except('show');

        // Enquiries
        Route::get('/enquiries', [AdminEnquiryController::class, 'index'])
            ->name('enquiries.index');

        Route::get('/enquiries/{enquiry}', [AdminEnquiryController::class, 'show'])
            ->name('enquiries.show');

        Route::patch('/enquiries/{enquiry}', [AdminEnquiryController::class, 'update'])
            ->name('enquiries.update');

        // Gallery
        Route::get('/gallery', [AdminGalleryController::class, 'index'])
            ->name('gallery.index');

        Route::post('/gallery', [AdminGalleryController::class, 'store'])
            ->name('gallery.store');

        Route::put('/gallery/{gallery}', [AdminGalleryController::class, 'update'])
            ->name('gallery.update');

        Route::delete('/gallery/{gallery}', [AdminGalleryController::class, 'destroy'])
            ->name('gallery.destroy');

        // Website Settings
        Route::get('/settings', [AdminSettingsController::class, 'edit'])
            ->name('settings.edit');

        Route::put('/settings', [AdminSettingsController::class, 'update'])
            ->name('settings.update');
    });
