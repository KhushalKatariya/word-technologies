@extends('layouts.admin')
@section('title', 'Admin Login | MEGHA ELECTRONICS')
@section('content')
    <div class="row justify-content-center align-items-center" style="min-height:75vh">
        <div class="col-sm-10 col-md-7 col-lg-5">
            <div class="admin-panel shadow-sm">
                <a href="{{ route('home') }}" class="eyebrow">MEGHA ELECTRONICS</a>
                <h1 class="h2 fw-bold text-navy mt-2">Administrator sign in</h1>
                <p class="text-secondary">This area is for authorized administrators.</p>
                @if ($errors->any())<div class="alert alert-danger" role="alert">The supplied credentials could not be verified.</div>@endif
                <form method="post" action="{{ route('admin.login.store') }}" class="mt-4">
                    @csrf
                    <div class="mb-3"><label class="form-label" for="email">Email address</label><input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus></div>
                    <div class="mb-3"><label class="form-label" for="password">Password</label><input class="form-control" id="password" name="password" type="password" autocomplete="current-password" required></div>
                    <div class="form-check mb-4"><input class="form-check-input" id="remember" name="remember" type="checkbox" value="1"><label class="form-check-label" for="remember">Remember me</label></div>
                    <button class="btn btn-brand w-100" type="submit">Sign in</button>
                </form>
                <a href="{{ route('home') }}" class="text-link">Return to website</a>
            </div>
        </div>
    </div>
@endsection
