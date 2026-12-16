@extends('back.layout.layout')

@section('title', 'Accueil Dashboard')

@section('content')
    <div class="p-4 bg-white rounded shadow-sm">
        <h1 class="h4 mb-3">Tableau de bord - Meubles Tozeur</h1>
        <p class="mb-0">Bienvenue {{ Auth::user()->name }}. Choisissez une section dans le menu pour gérer les articles ou les témoignages.</p>
    </div>
@endsection