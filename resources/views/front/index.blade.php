@extends('front.layout.layout')

@section('title', 'Accueil - Meubles Tozeur')

@section('content')
    <!-- Start Hero Section -->
    <div class="hero">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-lg-5">
                    <div class="intro-excerpt">
                        <h1>Meubles <span class="d-block">Tozeur</span></h1>
                        <p class="mb-4">Bienvenue sur notre boutique de meubles et décoration.</p>
                        <p><a href="{{ route('front.shop') }}" class="btn btn-secondary me-2">Boutique</a></p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="hero-img-wrap">
                        <img src="{{ asset('furni/images/couch.png') }}" class="img-fluid" alt="Meubles Tozeur">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Hero Section -->

    @include('front.partials.posts_testimonials')
@endsection