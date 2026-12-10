@extends('layouts.admin')

@section('title', 'Admin Login | MEGHA ELECTRONICS')

@section('content')
<div class="admin-login-backdrop" aria-hidden="true"></div>

<div class="admin-login-shell">
    <div class="row justify-content-center w-100 mx-0">
        <div class="col-sm-10 col-md-7 col-lg-5">
            <div class="admin-panel p-4 p-md-5 shadow-lg hero-anim hero-anim--1">
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                        <a href="{{ route('home') }}" class="brand-lockup">
                            <img src="{{ asset('images/megha-logo.jpg') }}" alt="Megha Electronics" style="height:58px;width:auto;">
                        </a>
                        <x-theme-toggle />
                    </div>
                    <span class="eyebrow d-block">Admin Portal</span>
                    <h1 class="h3 fw-bold text-navy mt-1 mb-1">Administrator sign in</h1>
                    <p class="text-secondary small mb-0">Authorized access for managing Megha Electronics content and enquiries.</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger rounded-3" role="alert">
                        The supplied credentials could not be verified.
                    </div>
                @endif

                <form method="post" action="{{ route('admin.login.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="email">Email address</label>
                        <input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="password">Password</label>
                        <input class="form-control" id="password" name="password" type="password" autocomplete="current-password" required>
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" id="remember" name="remember" type="checkbox" value="1">
                        <label class="form-check-label small text-secondary" for="remember">Remember me on this device</label>
                    </div>

                    <button class="btn btn-brand w-100 py-2" type="submit">Sign in</button>
                </form>

                <div class="text-center mt-4 pt-3 border-top">
                    <a href="{{ route('home') }}" class="text-link mt-0 small">&larr; Return to public website</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
