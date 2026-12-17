@extends('front.layout.layout')

@section('title', 'Boutique - Meubles Tozeur')

@section('content')
    <div class="hero">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-lg-5">
                    <div class="intro-excerpt">
                        <h1>Boutique</h1>
                        <p class="mb-4">Découvrez nos meubles et articles de décoration disponibles à Tozeur.</p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="hero-img-wrap">
                        <img src="{{ asset('furni/images/couch.png') }}" class="img-fluid" alt="Boutique Meubles Tozeur">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="untree_co-section product-section before-footer-section">
        <div class="container">
            <div class="row">
                <div class="col-12 col-md-4 col-lg-3 mb-5">
                    <a class="product-item" href="{{ route('front.cart', ['item' => 'Chaise Nordic', 'price' => 180, 'img' => 'product-1.png']) }}">
                        <img src="{{ asset('furni/images/product-1.png') }}" class="img-fluid product-thumbnail" alt="Chaise Nordic">
                        <h3 class="product-title">Chaise Nordic</h3>
                        <strong class="product-price">180 DT</strong>
                        <span class="icon-cross">
                            <img src="{{ asset('furni/images/cross.svg') }}" class="img-fluid" alt="Ajouter">
                        </span>
                    </a>
                </div>

                <div class="col-12 col-md-4 col-lg-3 mb-5">
                    <a class="product-item" href="{{ route('front.cart', ['item' => 'Fauteuil Lounge', 'price' => 320, 'img' => 'product-2.png']) }}">
                        <img src="{{ asset('furni/images/product-2.png') }}" class="img-fluid product-thumbnail" alt="Fauteuil Lounge">
                        <h3 class="product-title">Fauteuil Lounge</h3>
                        <strong class="product-price">320 DT</strong>
                        <span class="icon-cross">
                            <img src="{{ asset('furni/images/cross.svg') }}" class="img-fluid" alt="Ajouter">
                        </span>
                    </a>
                </div>

                <div class="col-12 col-md-4 col-lg-3 mb-5">
                    <a class="product-item" href="{{ route('front.cart', ['item' => 'Canapé Moderne', 'price' => 890, 'img' => 'product-3.png']) }}">
                        <img src="{{ asset('furni/images/product-3.png') }}" class="img-fluid product-thumbnail" alt="Canapé Moderne">
                        <h3 class="product-title">Canapé Moderne</h3>
                        <strong class="product-price">890 DT</strong>
                        <span class="icon-cross">
                            <img src="{{ asset('furni/images/cross.svg') }}" class="img-fluid" alt="Ajouter">
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection