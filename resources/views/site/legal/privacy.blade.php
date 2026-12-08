@extends('layouts.site')

@section('title', 'Privacy Policy | MEGHA ELECTRONICS')
@section('meta_description', 'Privacy information for visitors and customers contacting Megha Electronics.')

@section('content')
<main>
    <section class="page-hero-modern">
        <div class="container">
            <x-breadcrumb :items="[['label' => 'Privacy Policy']]" />
            <span class="eyebrow-pill">
                <span class="eyebrow-dot" aria-hidden="true"></span>
                Legal
            </span>
            <h1>Privacy Policy</h1>
            <p>Review how information submitted through this website is handled.</p>
        </div>
    </section>

    <section class="section-space bg-surface">
        <div class="container">
            <div class="contact-card legal-copy mx-auto">
                <div class="alert alert-info border-0 rounded-3 mb-4">
                    <strong>Implementation note:</strong> This policy is a draft template. The company must review and update it with its legal entity details, retention practices, applicable jurisdiction and actual privacy processes before publication.
                </div>

                <h2>Information you provide</h2>
                <p>When you use the enquiry form, the website stores the name, email address, optional phone and company name, selected product or service, and message you submit so the company can respond to your enquiry.</p>

                <h2>Use and retention</h2>
                <p>Enquiry information is available to authorized administrators through the protected admin area. The company should define and apply its own retention schedule and access practices.</p>

                <h2>Cookies and hosting</h2>
                <p>This Laravel website uses session and security mechanisms needed to operate the site. Hosting providers and operational logs may process technical request information as part of service delivery.</p>

                <h2>Your requests</h2>
                <p>To ask about information you have submitted, contact the company using the verified contact details published on the <a href="{{ route('contact') }}">Contact page</a>.</p>

                <h2>Policy updates</h2>
                <p class="mb-0">This draft should be revised whenever the company’s practices or legal obligations change.</p>
            </div>
        </div>
    </section>
</main>
@endsection
