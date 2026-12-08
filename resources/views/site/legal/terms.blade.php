@extends('layouts.site')

@section('title', 'Terms and Conditions | MEGHA ELECTRONICS')
@section('meta_description', 'Terms for using the Megha Electronics website.')

@section('content')
<main>
    <section class="page-hero-modern">
        <div class="container">
            <x-breadcrumb :items="[['label' => 'Terms & Conditions']]" />
            <span class="eyebrow-pill">
                <span class="eyebrow-dot" aria-hidden="true"></span>
                Legal
            </span>
            <h1>Terms &amp; Conditions</h1>
            <p>Terms for using this website.</p>
        </div>
    </section>

    <section class="section-space bg-surface">
        <div class="container">
            <div class="contact-card legal-copy mx-auto">
                <div class="alert alert-info border-0 rounded-3 mb-4">
                    <strong>Implementation note:</strong> This is a draft template and is not legal advice. The company must insert its legal entity details, applicable jurisdiction and final terms before publication.
                </div>

                <h2>Website information</h2>
                <p>Information on this website is provided for general reference. Product and service details should be confirmed directly with MEGHA ELECTRONICS before relying on them.</p>

                <h2>Enquiries</h2>
                <p>Submitting an enquiry does not create a contract or confirm product availability, pricing, delivery, or service commitments.</p>

                <h2>Intellectual property</h2>
                <p>Company names, marks, text and media published on this website remain the property of their respective owners.</p>

                <h2>Updates</h2>
                <p class="mb-0">The company may revise these terms as needed. This template should be reviewed before launch and updated to reflect actual business practices.</p>
            </div>
        </div>
    </section>
</main>
@endsection
