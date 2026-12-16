@extends('front.layout.layout')

@section('title', 'Contact us')

@section('content')
    <div class="hero">
        <div class="container">
            <div class="row justify-content-between align-items-center">
                <div class="col-lg-5">
                    <div class="intro-excerpt">
                        <h1>Contact us</h1>
                        <p class="mb-4">Besoin d'un devis ou d'un renseignement ? Contactez Meubles Tozeur.</p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="hero-img-wrap">
                        <img src="{{ asset('furni/images/couch.png') }}" class="img-fluid" alt="Contact Meubles Tozeur">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="untree_co-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="p-4 border rounded bg-white">
                        <h3 class="mb-3">Meubles Tozeur</h3>
                        <p class="mb-2"><strong>Adresse :</strong> Tozeur, Tunisie</p>
                        <p class="mb-2"><strong>Email :</strong> contact@meubles-tozeur.tn</p>
                        <p class="mb-0"><strong>Horaires :</strong> Lundi - Samedi, 08h30 - 18h30</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection