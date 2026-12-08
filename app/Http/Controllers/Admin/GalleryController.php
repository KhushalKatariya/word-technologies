<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryImage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index(): View
    {
        return view('admin.gallery.index', ['images' => GalleryImage::query()->orderBy('sort_order')->paginate(20)]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, true);
        $data['image_path'] = $request->file('image')->store('gallery', 'public');
        GalleryImage::query()->create($data);

        return to_route('admin.gallery.index')->with('success', 'Gallery image added.');
    }

    public function update(Request $request, GalleryImage $gallery): RedirectResponse
    {
        $data = $this->validated($request, false);
        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($gallery->image_path);
            $data['image_path'] = $request->file('image')->store('gallery', 'public');
        }
        $gallery->update($data);

        return to_route('admin.gallery.index')->with('success', 'Gallery image updated.');
    }

    public function destroy(GalleryImage $gallery): RedirectResponse
    {
        Storage::disk('public')->delete($gallery->image_path);
        $gallery->delete();

        return to_route('admin.gallery.index')->with('success', 'Gallery image removed.');
    }

    private function validated(Request $request, bool $required): array
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:190'],
            'alt_text' => ['nullable', 'string', 'max:250'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999999'],
            'image' => [$required ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'is_published' => ['nullable', 'boolean'],
        ]);
        unset($data['image']);
        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }
}
