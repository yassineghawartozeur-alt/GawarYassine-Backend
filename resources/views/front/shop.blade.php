@extends('front.layout.layout')

@section('title', 'Shop')

@section('content')
    <div class="hero">
        <div class="container">
            <div class="row justify-content-between align-items-center">
                <div class="col-lg-5">
                    <div class="intro-excerpt">
                        <h1>Shop</h1>
                        <p class="mb-4">Découvrez notre collection de meubles modernes et artisanaux - Meubles Tozeur.</p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="hero-img-wrap">
                        <img src="{{ asset('furni/images/couch.png') }}" class="img-fluid" alt="Shop Meubles Tozeur">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="untree_co-section product-section before-footer-section">
        <div class="container">
            <div class="row">
                <div class="col-12 col-md-4 col-lg-3 mb-5">
                    <a class="product-item" href="{{ route('front.cart', ['item' => 'Fauteuil Bois', 'price' => 420, 'img' => 'product-1.png']) }}">
                        <img src="{{ asset('furni/images/product-1.png') }}" class="img-fluid product-thumbnail" alt="Nordic Chair">
                        <h3 class="product-title">Fauteuil Bois</h3>
                        <strong class="product-price">420 TND</strong>
                        <span class="icon-cross">
                            <img src="{{ asset('furni/images/cross.svg') }}" class="img-fluid" alt="Ajouter">
                        </span>
                    </a>
                </div>

                <div class="col-12 col-md-4 col-lg-3 mb-5">
                    <a class="product-item" href="{{ route('front.cart', ['item' => 'Siège Moderne', 'price' => 580, 'img' => 'product-2.png']) }}">
                        <img src="{{ asset('furni/images/product-2.png') }}" class="img-fluid product-thumbnail" alt="Kruzo Aero Chair">
                        <h3 class="product-title">Siège Moderne</h3>
                        <strong class="product-price">580 TND</strong>
                        <span class="icon-cross">
                            <img src="{{ asset('furni/images/cross.svg') }}" class="img-fluid" alt="Ajouter">
                        </span>
                    </a>
                </div>

                <div class="col-12 col-md-4 col-lg-3 mb-5">
                    <a class="product-item" href="{{ route('front.cart', ['item' => 'Chaise Salon', 'price' => 350, 'img' => 'product-3.png']) }}">
                        <img src="{{ asset('furni/images/product-3.png') }}" class="img-fluid product-thumbnail" alt="Ergonomic Chair">
                        <h3 class="product-title">Chaise Salon</h3>
                        <strong class="product-price">350 TND</strong>
                        <span class="icon-cross">
                            <img src="{{ asset('furni/images/cross.svg') }}" class="img-fluid" alt="Ajouter">
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection