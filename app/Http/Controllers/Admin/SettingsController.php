<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    private const FIELDS = [
        'company_email' => ['nullable', 'email', 'max:190'],
        'company_phone' => ['nullable', 'string', 'max:40'],
        'company_whatsapp' => ['nullable', 'string', 'max:40'],
        'company_address' => ['nullable', 'string', 'max:1000'],
        'home_hero_title' => ['nullable', 'string', 'max:190'],
        'home_hero_text' => ['nullable', 'string', 'max:500'],
        'about_intro' => ['nullable', 'string', 'max:5000'],
        'mission' => ['nullable', 'string', 'max:3000'],
        'vision' => ['nullable', 'string', 'max:3000'],
    ];

    public function edit(): View
    {
        return view('admin.settings.edit', [
            'settings' => WebsiteSetting::query()->pluck('value', 'key')->all(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate(self::FIELDS);
        $request->validate([
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
        foreach ($validated as $key => $value) {
            WebsiteSetting::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        }
        if ($request->hasFile('hero_image')) {
            $currentImage = WebsiteSetting::get('home_hero_image');
            if ($currentImage) {
                Storage::disk('public')->delete($currentImage);
            }
            WebsiteSetting::query()->updateOrCreate(
                ['key' => 'home_hero_image'],
                ['value' => $request->file('hero_image')->store('banners', 'public')],
            );
        }

        return to_route('admin.settings.edit')->with('success', 'Website settings saved.');
    }
}
