@extends('back.layout.layout')

@section('title', $testimonial->name)

@section('content')
    <div class="card shadow-sm">
        <div class="card-body">
            <img src="{{ asset('storage/' . $testimonial->image) }}" alt="{{ $testimonial->name }}" width="100" class="rounded mb-3">
            <h1 class="h4 mb-1">{{ $testimonial->name }}</h1>
            <p class="text-muted">{{ $testimonial->job }}</p>
            <p>{{ $testimonial->description }}</p>
            <a href="{{ route('back.testimonials.index') }}" class="btn btn-secondary">Retour à la liste</a>
        </div>
    </div>
@endsection