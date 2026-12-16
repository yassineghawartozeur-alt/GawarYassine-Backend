@extends('front.layout.layout')

@section('title', 'Services')

@section('content')
    <div class="hero">
        <div class="container">
            <div class="row justify-content-between align-items-center">
                <div class="col-lg-5">
                    <div class="intro-excerpt">
                        <h1>Services</h1>
                        <p class="mb-4">Livraison, montage et conseil déco sur mesure avec Meubles Tozeur.</p>
                        <p><a href="{{ route('front.shop') }}" class="btn btn-secondary me-2">Boutique</a></p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="hero-img-wrap">
                        <img src="{{ asset('furni/images/couch.png') }}" class="img-fluid" alt="Services Meubles Tozeur">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="why-choose-section">
        <div class="container">
            <div class="row my-5">
                <div class="col-6 col-md-3 mb-4">
                    <div class="feature">
                        <div class="icon">
                            <img src="{{ asset('furni/images/truck.svg') }}" alt="Livraison" class="img-fluid">
                        </div>
                        <h3>Livraison rapide</h3>
                        <p>Transport sécurisé jusqu'à votre domicile.</p>
                    </div>
                </div>
                <div class="col-6 col-md-3 mb-4">
                    <div class="feature">
                        <div class="icon">
                            <img src="{{ asset('furni/images/bag.svg') }}" alt="Commande" class="img-fluid">
                        </div>
                        <h3>Commande simple</h3>
                        <p>Accompagnement personnalisé pour chaque projet.</p>
                    </div>
                </div>
                <div class="col-6 col-md-3 mb-4">
                    <div class="feature">
                        <div class="icon">
                            <img src="{{ asset('furni/images/support.svg') }}" alt="Support" class="img-fluid">
                        </div>
                        <h3>Support client</h3>
                        <p>Une équipe disponible pour répondre à vos besoins.</p>
                    </div>
                </div>
                <div class="col-6 col-md-3 mb-4">
                    <div class="feature">
                        <div class="icon">
                            <img src="{{ asset('furni/images/return.svg') }}" alt="Garantie" class="img-fluid">
                        </div>
                        <h3>Qualité garantie</h3>
                        <p>Des finitions vérifiées avant chaque livraison.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection