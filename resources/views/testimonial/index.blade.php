@extends('back.layout.layout')

@section('title', 'Gestion des Témoignages')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Gestion des Témoignages</h1>
        <a href="{{ route('back.testimonials.create') }}" class="btn btn-primary">Ajouter un témoignage</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Image</th>
                        <th>Nom</th>
                        <th>Poste</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($testimonials as $testimonial)
                        <tr>
                            <td>{{ $testimonial->id }}</td>
                            <td>
                                @if($testimonial->image)
                                    <img src="{{ asset('storage/' . $testimonial->image) }}" alt="{{ $testimonial->name }}" width="60" class="rounded">
                                @else
                                    <span class="text-muted">Aucune image</span>
                                @endif
                            </td>
                            <td>{{ $testimonial->name }}</td>
                            <td>{{ $testimonial->job }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($testimonial->description, 80) }}</td>
                            <td>
                                <div class="d-flex gap-1 align-items-center">
                                    <a href="{{ route('back.testimonials.show', $testimonial) }}" class="btn btn-sm btn-info text-white">Voir</a>
                                    <a href="{{ route('back.testimonials.edit', $testimonial) }}" class="btn btn-sm btn-warning">Modifier</a>
                                    <form action="{{ route('back.testimonials.destroy', $testimonial) }}" method="POST" onsubmit="return confirm('Confirmer la suppression ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Aucun témoignage trouvé.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection