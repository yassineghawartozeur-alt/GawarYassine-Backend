<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="shortcut icon" href="{{ asset('furni/favicon.png') }}">
    <title>@yield('title', 'Accueil') - Meubles Tozeur</title>

    <link href="{{ asset('furni/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('furni/css/tiny-slider.css') }}" rel="stylesheet">
    <link href="{{ asset('furni/css/style.css') }}" rel="stylesheet">
    {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}

    <style>
        .custom-navbar .custom-navbar-nav li a,
        .custom-navbar .custom-navbar-cta li a {
            color: #ffffff !important;
            opacity: 1 !important;
            visibility: visible !important;
        }
        .custom-navbar .navbar-brand {
            color: #ffffff !important;
            opacity: 1 !important;
            visibility: visible !important;
        }
    </style>
</head>
<body>

    <header>
        <nav class="custom-navbar navbar navbar-expand-md navbar-dark bg-dark" aria-label="Furni navigation bar">
            <div class="container">
                <a class="navbar-brand" href="{{ route('front.home') }}">Meubles Tozeur<span>.</span></a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsFurni"
                    aria-controls="navbarsFurni" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarsFurni">
                    <ul class="custom-navbar-nav navbar-nav ms-auto mb-2 mb-md-0">
                        <li class="nav-item {{ request()->routeIs('front.home') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('front.home') }}">Home</a>
                        </li>
                        <li class="nav-item {{ request()->routeIs('front.shop') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('front.shop') }}">Shop</a>
                        </li>
                        <li class="nav-item {{ request()->routeIs('front.about') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('front.about') }}">About us</a>
                        </li>
                        <li class="nav-item {{ request()->routeIs('front.services') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('front.services') }}">Services</a>
                        </li>
                        <li class="nav-item {{ request()->routeIs('front.blog') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('front.blog') }}">Blog</a>
                        </li>
                        <li class="nav-item {{ request()->routeIs('front.contact') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('front.contact') }}">Contact us</a>
                        </li>
                    </ul>

                    <ul class="custom-navbar-cta navbar-nav mb-2 mb-md-0 ms-5">
                        @auth
                            <li class="nav-item me-2">
                                <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                            </li>
                            <li class="nav-item">
                                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-light mt-1">Logout</button>
                                </form>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login') }}">
                                    <img src="{{ asset('furni/images/user.svg') }}" alt="Login">
                                </a>
                            </li>
                        @endauth
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('front.cart') }}">
                                <img src="{{ asset('furni/images/cart.svg') }}" alt="Cart">
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    @yield('content')

    <footer class="footer-section">
        <div class="container relative">
            <div class="border-top copyright pt-4">
                <div class="row pt-2">
                    <div class="col-lg-6">
                        <p class="mb-2 text-center text-lg-start">
                            Copyright &copy; {{ date('Y') }} Meubles Tozeur. All Rights Reserved.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="{{ asset('furni/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('furni/js/tiny-slider.js') }}"></script>
    <script src="{{ asset('furni/js/custom.js') }}"></script>
</body>
</html>