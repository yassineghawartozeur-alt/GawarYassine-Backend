@extends('back.layout.layout')

@section('title', 'Modifier un témoignage')

@section('content')
    <h1 class="h4 mb-3">Modifier le témoignage</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('back.testimonials.update', $testimonial) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nom (unique)</label>
                    <input type="text" name="name" value="{{ old('name', $testimonial->name) }}" class="form-control @error('name') is-invalid @enderror">
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Poste / Métier</label>
                    <input type="text" name="job" value="{{ old('job', $testimonial->job) }}" class="form-control @error('job') is-invalid @enderror">
                    @error('job') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Description (max. 100 caractères)</label>
                    <textarea name="description" rows="3" maxlength="100" class="form-control @error('description') is-invalid @enderror">{{ old('description', $testimonial->description) }}</textarea>
                    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label d-block">Image actuelle</label>
                    <img src="{{ asset('storage/' . $testimonial->image) }}" alt="{{ $testimonial->name }}" width="90" class="rounded mb-2">
                    <input type="file" name="image" accept=".jpg,.jpeg,.png,.svg" class="form-control @error('image') is-invalid @enderror">
                    @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                <a href="{{ route('back.testimonials.index') }}" class="btn btn-secondary">Retour</a>
            </form>
        </div>
    </div>
@endsection