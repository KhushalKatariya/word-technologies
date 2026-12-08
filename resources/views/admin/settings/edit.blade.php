@extends('layouts.admin')

@section('title', 'Website Settings | MEGHA ELECTRONICS')

@section('content')
<div class="mb-4">
    <span class="eyebrow">Site content</span>
    <h1 class="h2 fw-bold text-navy mt-1">Website settings</h1>
    <p class="text-secondary mb-0">Use verified company information. Leave a field blank until the correct details are available.</p>
</div>

<form class="admin-panel" method="post" enctype="multipart/form-data" action="{{ route('admin.settings.update') }}">
    @csrf
    @method('PUT')

    <h2 class="h5 fw-bold text-navy mb-3">Contact information</h2>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="company_email">Company email</label>
            <input class="form-control" id="company_email" name="company_email" type="email" value="{{ old('company_email', $settings['company_email'] ?? '') }}">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="company_phone">Company phone</label>
            <input class="form-control" id="company_phone" name="company_phone" type="tel" value="{{ old('company_phone', $settings['company_phone'] ?? '') }}">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="company_whatsapp">WhatsApp number (include country code)</label>
            <input class="form-control" id="company_whatsapp" name="company_whatsapp" type="tel" value="{{ old('company_whatsapp', $settings['company_whatsapp'] ?? '') }}">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="company_address">Company address</label>
            <textarea class="form-control" id="company_address" name="company_address" rows="2">{{ old('company_address', $settings['company_address'] ?? '') }}</textarea>
        </div>
    </div>

    <hr class="my-4">
    <h2 class="h5 fw-bold text-navy mb-3">Homepage</h2>
    <div class="row g-3">
        <div class="col-12">
            <label class="form-label" for="home_hero_title">Hero headline</label>
            <input class="form-control" id="home_hero_title" name="home_hero_title" value="{{ old('home_hero_title', $settings['home_hero_title'] ?? '') }}">
        </div>
        <div class="col-12">
            <label class="form-label" for="home_hero_text">Hero supporting text</label>
            <textarea class="form-control" id="home_hero_text" name="home_hero_text" rows="2">{{ old('home_hero_text', $settings['home_hero_text'] ?? '') }}</textarea>
        </div>
        <div class="col-12">
            <label class="form-label" for="hero_image">Hero banner image (JPG, PNG or WebP; up to 5 MB)</label>
            <input class="form-control" id="hero_image" name="hero_image" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
            @if (!empty($settings['home_hero_image']))
                <small class="text-secondary d-block mt-1">A hero banner is currently configured. Upload another image to replace it.</small>
            @endif
        </div>
    </div>

    <hr class="my-4">
    <h2 class="h5 fw-bold text-navy mb-3">Company profile</h2>
    <div class="row g-3">
        <div class="col-12">
            <label class="form-label" for="about_intro">Company introduction</label>
            <textarea class="form-control" id="about_intro" name="about_intro" rows="4">{{ old('about_intro', $settings['about_intro'] ?? '') }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="mission">Mission</label>
            <textarea class="form-control" id="mission" name="mission" rows="3">{{ old('mission', $settings['mission'] ?? '') }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="vision">Vision</label>
            <textarea class="form-control" id="vision" name="vision" rows="3">{{ old('vision', $settings['vision'] ?? '') }}</textarea>
        </div>
    </div>

    <div class="mt-4">
        <button class="btn btn-brand" type="submit">Save website settings</button>
    </div>
</form>
@endsection
