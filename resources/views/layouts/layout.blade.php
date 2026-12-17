<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="Meubles Tozeur">
    <link rel="shortcut icon" href="{{ asset('furni/favicon.png') }}">

    <meta name="description" content="Boutique de meubles et décoration à Tozeur">
    <meta name="keywords" content="meubles, décoration, tozeur, boutique">

    <link href="{{ asset('furni/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('furni/css/tiny-slider.css') }}" rel="stylesheet">
    <link href="{{ asset('furni/css/style.css') }}" rel="stylesheet">

    <title>@yield('title', 'Meubles Tozeur')</title>
</head>
<body>

    <!-- Start Header/Navigation -->
    <nav class="custom-navbar navbar navbar-expand-md navbar-dark bg-dark" aria-label="Furni navigation bar">
        <div class="container">
            <a class="navbar-brand" href="{{ route('front.home') }}">Meubles Tozeur<span>.</span></a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsFurni" aria-controls="navbarsFurni" aria-expanded="false" aria-label="Toggle navigation">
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
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('front.cart') }}">
                            <img src="{{ asset('furni/images/cart.svg') }}" alt="Panier">
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- End Header/Navigation -->

    @yield('content')

    <!-- Start Footer Section -->
    <footer class="footer-section">
        <div class="container relative">
            <div class="row g-5 mb-5">
                <div class="col-lg-4">
                    <div class="mb-4 footer-logo-wrap">
                        <a href="{{ route('front.home') }}" class="footer-logo">Meubles Tozeur<span>.</span></a>
                    </div>
                    <p class="mb-4">Meubles Tozeur — mobilier et décoration à Tozeur.</p>
                </div>

                <div class="col-lg-8">
                    <div class="row links-wrap">
                        <div class="col-6 col-sm-6 col-md-3">
                            <ul class="list-unstyled">
                                <li><a href="{{ route('front.about') }}">About us</a></li>
                                <li><a href="{{ route('front.services') }}">Services</a></li>
                                <li><a href="{{ route('front.blog') }}">Blog</a></li>
                                <li><a href="{{ route('front.contact') }}">Contact us</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-top copyright">
                <div class="row pt-4">
                    <div class="col-lg-6">
                        <p class="mb-2 text-center text-lg-start">
                            Copyright &copy;<script>document.write(new Date().getFullYear());</script>. Tous droits réservés. &mdash; Meubles Tozeur
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- End Footer Section -->

    <script src="{{ asset('furni/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('furni/js/tiny-slider.js') }}"></script>
    <script src="{{ asset('furni/js/custom.js') }}"></script>
</body>
</html>