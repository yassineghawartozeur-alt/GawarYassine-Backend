@extends('back.layout.layout')

@section('title', 'Modifier un article')

@section('content')
    <h1 class="h4 mb-3">Modifier l'article</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('back.posts.update', $post) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Titre</label>
                    <input type="text" name="title" value="{{ old('title', $post->title) }}" class="form-control @error('title') is-invalid @enderror">
                    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Auteur</label>
                    <input type="text" name="author" value="{{ old('author', $post->author) }}" class="form-control @error('author') is-invalid @enderror">
                    @error('author') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Description (min. 20 caractères)</label>
                    <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $post->description) }}</textarea>
                    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label d-block">Image actuelle</label>
                    <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" width="120" class="rounded mb-2">
                    <input type="file" name="image" accept=".jpg,.jpeg,.png" class="form-control @error('image') is-invalid @enderror">
                    @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                <a href="{{ route('back.posts.index') }}" class="btn btn-secondary">Retour</a>
            </form>
        </div>
    </div>
@endsection