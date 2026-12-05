<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'DriveEase') · DriveEase</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>
<a class="skip-link" href="#main-content">Skip to content</a>
<header class="site-header">
    <nav class="navbar navbar-expand-lg container py-3" aria-label="Main navigation">
        <a class="navbar-brand brand-mark" href="{{ route('home') }}"><span class="brand-icon"><i class="bi bi-compass-fill"></i></span> driveease</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="mainNav">
            <div class="navbar-nav mx-auto gap-lg-3">
                <a class="nav-link" href="{{ route('home') }}">Home</a>
                <a class="nav-link" href="{{ route('vehicles.index') }}">Vehicles</a>
                <a class="nav-link" href="{{ route('how-it-works') }}">How it works</a>
                <a class="nav-link" href="{{ route('about') }}">About</a>
                <a class="nav-link" href="{{ route('contact') }}">Contact</a>
            </div>
            <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
                @auth
                    @if (auth()->user()->role === 'driver')
                        <a class="btn btn-link text-decoration-none" href="{{ route('driver.dashboard') }}">Driver desk</a>
                    @elseif (in_array(auth()->user()->role, ['administrator', 'vehicle_manager'], true))
                        <a class="btn btn-link text-decoration-none" href="{{ route('admin.dashboard') }}">Operations</a>
                    @else
                        <a class="btn btn-link text-decoration-none" href="{{ route('account.dashboard') }}">My account</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-outline-primary btn-sm">Sign out</button></form>
                @else
                    <a class="btn btn-link text-decoration-none" href="{{ route('login') }}">Log in</a>
                    <a class="btn btn-primary btn-sm px-3" href="{{ route('register') }}">Create account</a>
                @endauth
            </div>
        </div>
    </nav>
</header>

<main id="main-content">
    @if (session('success'))
        <div class="container pt-3"><div class="alert alert-success alert-dismissible fade show" role="status">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div></div>
    @endif
    @if ($errors->any())
        <div class="container pt-3"><div class="alert alert-danger" role="alert"><strong>There’s something to fix.</strong><ul class="mb-0 mt-2">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div></div>
    @endif
    @yield('content')
</main>

<footer class="site-footer">
    <div class="container footer-main">
        <div class="row gy-4 align-items-start">
            <div class="col-lg-5">
                <a class="navbar-brand brand-mark text-white" href="{{ route('home') }}"><span class="brand-icon"><i class="bi bi-compass-fill"></i></span> driveease</a>
                <p class="footer-copy mt-3">The right ride for the road ahead. Find a vehicle, see the costs, and plan your trip with confidence.</p>
            </div>
            <div class="col-6 col-lg-2"><h2 class="footer-title">Explore</h2><a href="{{ route('vehicles.index') }}">Browse vehicles</a><a href="{{ route('how-it-works') }}">How it works</a></div>
            <div class="col-6 col-lg-2"><h2 class="footer-title">DriveEase</h2><a href="{{ route('about') }}">About us</a><a href="{{ route('contact') }}">Contact</a></div>
            <div class="col-lg-3"><h2 class="footer-title">Need a hand?</h2><p class="footer-copy">Our rental team is here to help you choose the right vehicle.</p><a class="footer-email" href="mailto:hello@driveease.test">hello@driveease.test</a></div>
        </div>
        <div class="footer-bottom"><span>© {{ now()->year }} {{ $rentalSettings['company_name'] ?? 'DriveEase' }} · Academic project</span><span>Manual payment records only · No online payment processing</span></div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/app.js') }}" defer></script>
@stack('scripts')
</body>
</html>
