@extends('front.layout.layout')

@section('content')

<div class="hero">
    <div class="container">
        <div class="row justify-content-between align-items-center">

            <div class="col-lg-5">
                <div class="intro-excerpt">
                    <h1>Meubles Tozeur</h1>
                    <p class="mb-4">
                        Découvrez notre collection de meubles
                        pour votre maison.
                    </p>
                    <p>
                        <a href="{{ route('front.shop') }}"
                           class="btn btn-secondary me-2">
                            Acheter maintenant
                        </a>
                        <a href="{{ route('front.about') }}"
                           class="btn btn-white-outline">
                            Découvrir
                        </a>
                    </p>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="hero-img-wrap">
                    <img src="{{ asset('furni/images/couch.png') }}"
                         class="img-fluid"
                         alt="Meubles">
                </div>
            </div>

        </div>
    </div>
</div>

@endsection