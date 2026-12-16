@extends('back.layout.layout')

@section('title', 'Gestion des articles')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Gestion des articles</h1>
        <a href="{{ route('back.posts.create') }}" class="btn btn-primary">Ajouter un article</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Image</th>
                        <th>Titre</th>
                        <th>Auteur</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($posts as $post)
                        <tr>
                            <td>{{ $post->id }}</td>
                            <td>
                                <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" width="70" class="rounded">
                            </td>
                            <td>{{ $post->title }}</td>
                            <td>{{ $post->author }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($post->description, 80) }}</td>
                            <td class="d-flex gap-1">
                                <a href="{{ route('back.posts.show', $post) }}" class="btn btn-sm btn-info text-white">Voir</a>
                                <a href="{{ route('back.posts.edit', $post) }}" class="btn btn-sm btn-warning">Modifier</a>
                                <form action="{{ route('back.posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Confirmer la suppression ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Aucun article trouvé.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection