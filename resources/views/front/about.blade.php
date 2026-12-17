@extends('front.layout.layout')

@section('title', 'À propos - Meubles Tozeur')

@section('content')
    <div class="hero">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-lg-5">
                    <div class="intro-excerpt">
                        <h1>À propos</h1>
                        <p class="mb-4">Meubles Tozeur accompagne vos projets d'aménagement intérieur avec des pièces durables et élégantes.</p>
                        <p><a href="{{ route('front.shop') }}" class="btn btn-secondary me-2">Découvrir la boutique</a></p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="hero-img-wrap">
                        <img src="{{ asset('furni/images/couch.png') }}" class="img-fluid" alt="À propos - Meubles Tozeur">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="why-choose-section">
        <div class="container">
            <div class="row justify-content-between align-items-center">
                <div class="col-lg-6">
                    <h2 class="section-title">Pourquoi choisir Meubles Tozeur</h2>
                    <p>Nous sélectionnons des meubles fonctionnels et esthétiques adaptés à chaque espace de vie.</p>

                    <div class="row my-5">
                        <div class="col-6 col-md-6">
                            <div class="feature">
                                <div class="icon">
                                    <img src="{{ asset('furni/images/truck.svg') }}" alt="Livraison" class="img-fluid">
                                </div>
                                <h3>Livraison rapide</h3>
                                <p>Service de livraison organisé à Tozeur et dans les zones voisines.</p>
                            </div>
                        </div>

                        <div class="col-6 col-md-6">
                            <div class="feature">
                                <div class="icon">
                                    <img src="{{ asset('furni/images/bag.svg') }}" alt="Qualité" class="img-fluid">
                                </div>
                                <h3>Qualité soignée</h3>
                                <p>Finitions fiables et matériaux choisis pour durer au quotidien.</p>
                            </div>
                        </div>

                        <div class="col-6 col-md-6">
                            <div class="feature">
                                <div class="icon">
                                    <img src="{{ asset('furni/images/support.svg') }}" alt="Conseil" class="img-fluid">
                                </div>
                                <h3>Accompagnement</h3>
                                <p>Conseils pratiques pour harmoniser vos meubles et votre décoration.</p>
                            </div>
                        </div>

                        <div class="col-6 col-md-6">
                            <div class="feature">
                                <div class="icon">
                                    <img src="{{ asset('furni/images/return.svg') }}" alt="Service" class="img-fluid">
                                </div>
                                <h3>Relation de confiance</h3>
                                <p>Un suivi clair et attentif avant et après votre commande.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="img-wrap">
                        <img src="{{ asset('furni/images/why-choose-us-img.jpg') }}" alt="Intérieur Meubles Tozeur" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('front.partials.posts_testimonials')
@endsection