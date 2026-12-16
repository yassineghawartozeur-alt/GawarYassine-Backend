@extends('front.layout.layout')

@section('title', 'About us')

@section('content')
    <div class="hero">
        <div class="container">
            <div class="row justify-content-between align-items-center">
                <div class="col-lg-5">
                    <div class="intro-excerpt">
                        <h1>About us</h1>
                        <p class="mb-4">Meubles Tozeur allie élégance, confort et matériaux durables pour votre maison.</p>
                        <p><a href="{{ route('front.shop') }}" class="btn btn-secondary me-2">Boutique</a></p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="hero-img-wrap">
                        <img src="{{ asset('furni/images/couch.png') }}" class="img-fluid" alt="About Meubles Tozeur">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="why-choose-section">
        <div class="container">
            <div class="row justify-content-between align-items-center">
                <div class="col-lg-6">
                    <h2 class="section-title">Pourquoi choisir Meubles Tozeur ?</h2>
                    <p>Nous concevons et sélectionnons des meubles adaptés à tous les styles d'intérieur.</p>
                </div>
                <div class="col-lg-5">
                    <div class="img-wrap">
                        <img src="{{ asset('furni/images/why-choose-us-img.jpg') }}" alt="Image" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="testimonial-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 mx-auto text-center">
                    <h2 class="section-title">Témoignages</h2>
                </div>
            </div>
            <div class="row mt-4">
                @forelse($testimonials ?? [] as $testimonial)
                    <div class="col-md-4 mb-4">
                        <div class="p-4 border rounded bg-white h-100">
                            <p class="mb-3">{{ $testimonial->description }}</p>
                            <h5 class="mb-0">{{ $testimonial->name }}</h5>
                            <small class="text-muted">{{ $testimonial->role }}</small>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p>Aucun témoignage disponible pour le moment.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection