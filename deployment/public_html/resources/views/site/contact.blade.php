@extends('layouts.site')
@section('title', 'Contact Us | MEGHA ELECTRONICS')
@section('meta_description', 'Contact Megha Electronics to discuss your electronics and technology requirements.')
@section('content')
    <main>
        <section class="page-hero"><div class="container"><span class="eyebrow">Contact us</span><h1>Let’s start a conversation</h1><p>Tell us what you are looking for and the Megha Electronics team can get back to you.</p></div></section>
        <section class="section-space"><div class="container"><div class="row g-5">
            <div class="col-lg-7">
                <div class="contact-card">
                    <h2 class="h3 fw-bold text-navy mb-4">Send an enquiry</h2>
                    @if ($errors->any())<div class="alert alert-danger" role="alert">Please review the highlighted fields and try again.</div>@endif
                    <form method="post" action="{{ route('contact.submit') }}">
                        @csrf
                        <div class="honeypot" aria-hidden="true"><label for="website">Leave this field empty</label><input id="website" type="text" name="website" tabindex="-1" autocomplete="off"></div>
                        <div class="row g-3">
                            <div class="col-md-6"><label class="form-label" for="name">Customer name <span aria-hidden="true">*</span></label><input class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" autocomplete="name" required>@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                            <div class="col-md-6"><label class="form-label" for="email">Email address <span aria-hidden="true">*</span></label><input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                            <div class="col-md-6"><label class="form-label" for="phone">Phone number</label><input class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel">@error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                            <div class="col-md-6"><label class="form-label" for="company_name">Company name</label><input class="form-control @error('company_name') is-invalid @enderror" id="company_name" name="company_name" value="{{ old('company_name') }}" autocomplete="organization">@error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                            <div class="col-12"><label class="form-label" for="interested_in">Product / service interested in</label><input class="form-control @error('interested_in') is-invalid @enderror" id="interested_in" name="interested_in" value="{{ old('interested_in', request('interest')) }}">@error('interested_in')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                            <div class="col-12"><label class="form-label" for="message">Message <span aria-hidden="true">*</span></label><textarea class="form-control @error('message') is-invalid @enderror" id="message" name="message" rows="5" required>{{ old('message') }}</textarea>@error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                            <div class="col-12"><button class="btn btn-brand" type="submit">Send enquiry <span aria-hidden="true">&rarr;</span></button><span class="text-secondary small ms-2">Required fields are marked with *.</span></div>
                        </div>
                    </form>
                </div>
            </div>
            <aside class="col-lg-5">
                <h2 class="h3 fw-bold text-navy mb-3">Contact information</h2>
                <p class="text-secondary mb-4">Company contact details will be shown here once configured by an administrator.</p>
                @if (!empty($settings['company_email']))<div class="contact-card mb-3"><span class="eyebrow">Email</span><p class="mb-0 mt-2"><a href="mailto:{{ $settings['company_email'] }}">{{ $settings['company_email'] }}</a></p></div>@endif
                @if (!empty($settings['company_phone']))<div class="contact-card mb-3"><span class="eyebrow">Phone</span><p class="mb-0 mt-2"><a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings['company_phone']) }}">{{ $settings['company_phone'] }}</a></p></div>@endif
                @if (!empty($settings['company_whatsapp']))<div class="contact-card mb-3"><span class="eyebrow">WhatsApp</span><p class="mb-0 mt-2"><a href="https://wa.me/{{ preg_replace('/\D/', '', $settings['company_whatsapp']) }}" target="_blank" rel="noopener noreferrer">Chat with our team</a></p></div>@endif
                @if (!empty($settings['company_address']))<div class="contact-card"><span class="eyebrow">Address</span><p class="mb-0 mt-2">{{ $settings['company_address'] }}</p></div>@endif
            </aside>
        </div></div></section>
    </main>
@endsection
