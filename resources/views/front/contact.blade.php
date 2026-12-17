@extends('front.layout.layout')

@section('title', 'Contact - Meubles Tozeur')

@section('content')
    <div class="hero">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-lg-5">
                    <div class="intro-excerpt">
                        <h1>Contact</h1>
                        <p class="mb-4">Contactez Meubles Tozeur pour toute question sur nos produits ou disponibilités.</p>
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
            <div class="block">
                <div class="row justify-content-center">
                    <div class="col-md-8 col-lg-8 pb-4">
                        <form action="#" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="text-black" for="fname">Prénom</label>
                                        <input type="text" class="form-control" id="fname" name="first_name">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="text-black" for="lname">Nom</label>
                                        <input type="text" class="form-control" id="lname" name="last_name">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mt-3">
                                <label class="text-black" for="email">Adresse email</label>
                                <input type="email" class="form-control" id="email" name="email">
                            </div>

                            <div class="form-group mt-3 mb-4">
                                <label class="text-black" for="message">Message</label>
                                <textarea name="message" class="form-control" id="message" cols="30" rows="5"></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary-hover-outline">Envoyer le message</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection