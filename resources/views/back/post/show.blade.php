@extends('back.layout.layout')

@section('title', $post->title)

@section('content')
    <div class="card shadow-sm">
        <div class="card-body">
            <h1 class="h4 mb-2">{{ $post->title }}</h1>
            <p class="text-muted">Par {{ $post->author }} - {{ $post->created_at->format('d/m/Y') }}</p>
            <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="img-fluid rounded mb-3" style="max-height: 300px;">
            <p>{{ $post->description }}</p>
            <a href="{{ route('back.posts.index') }}" class="btn btn-secondary">Retour à la liste</a>
        </div>
    </div>
@endsection