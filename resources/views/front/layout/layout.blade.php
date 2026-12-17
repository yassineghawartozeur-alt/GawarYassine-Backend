<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="Meubles Tozeur">
    <link rel="shortcut icon" href="{{ asset('furni/favicon.png') }}">

    <title>@yield('title', 'Meubles Tozeur')</title>

    <link href="{{ asset('furni/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('furni/css/tiny-slider.css') }}" rel="stylesheet">
    <link href="{{ asset('furni/css/style.css') }}" rel="stylesheet">
    {{-- علّقنا سطر Tailwind/Vite باش ما يتعارضش مع Bootstrap و Furni --}}
    {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
</head>
<body>

    {{-- Header / Navbar --}}
    <nav class="custom-navbar navbar navbar-expand-md navbar-dark bg-dark" aria-label="Navigation Meubles Tozeur">
        <div class="container">
            <a class="navbar-brand text-nowrap" href="{{ route('front.home') }}">Meubles Tozeur<span>.</span></a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsMeublesTozeur"
                aria-controls="navbarsMeublesTozeur" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarsMeublesTozeur">
                <ul class="custom-navbar-nav navbar-nav ms-auto mb-2 mb-md-0">
                    <li class="nav-item {{ request()->routeIs('front.home') ? 'active' : '' }}">
                        <a class="nav-link text-nowrap" href="{{ route('front.home') }}">Accueil</a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('front.shop') ? 'active' : '' }}">
                        <a class="nav-link text-nowrap" href="{{ route('front.shop') }}">Boutique</a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('front.about') ? 'active' : '' }}">
                        <a class="nav-link text-nowrap" href="{{ route('front.about') }}">À propos</a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('front.services') ? 'active' : '' }}">
                        <a class="nav-link text-nowrap" href="{{ route('front.services') }}">Services</a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('front.blog') ? 'active' : '' }}">
                        <a class="nav-link text-nowrap" href="{{ route('front.blog') }}">Blog</a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('front.contact') ? 'active' : '' }}">
                        <a class="nav-link text-nowrap" href="{{ route('front.contact') }}">Contact</a>
                    </li>
                </ul>

                <ul class="custom-navbar-cta navbar-nav mb-2 mb-md-0 ms-5">
                    @auth
                        <li class="nav-item me-2">
                            <a class="nav-link text-nowrap" href="{{ url('/dashboard') }}">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-light mt-1">Déconnexion</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}"><img src="{{ asset('furni/images/user.svg') }}" alt="Connexion"></a>
                        </li>
                    @endauth
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('front.cart') }}"><img src="{{ asset('furni/images/cart.svg') }}" alt="Panier"></a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    {{-- Page Content --}}
    @yield('content')

    {{-- Footer --}}
    <footer class="footer-section">
        <div class="container relative">
            <div class="border-top copyright pt-4">
                <div class="row pt-2">
                    <div class="col-lg-6">
                        <p class="mb-2 text-center text-lg-start">
                            Copyright &copy; {{ date('Y') }} Meubles Tozeur. Tous droits réservés.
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