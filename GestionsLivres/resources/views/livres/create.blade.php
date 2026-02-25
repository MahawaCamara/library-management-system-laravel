@extends('welcome')
@section('contenu')
    <div class="bg-body-tertiary p-5 pb-5 rounded">
        <div class="container d-flex justify-content-center align-items-end">
            <h1 class="d-inline-block">L4 UBO | </h1>
            <h6 class="d-inline-block text-decoration-underline">Ajouter un livre📖📕📚</h6>
        </div>

        <form action="{{ route('livres.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            {{-- Prénom --}}
            <div class="mb-3">
                <label for="author_first_name" class="form-label">Prénom de l’auteur</label>
                <input
                    type="text"
                    name="author_first_name"
                    id="author_first_name"
                    class="form-control @error('author_first_name') is-invalid @enderror"
                    value="{{ old('author_first_name') }}"
                >
                @error('author_first_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Nom --}}
            <div class="mb-3">
                <label for="author_last_name" class="form-label">Nom de l’auteur</label>
                <input
                    type="text"
                    name="author_last_name"
                    id="author_last_name"
                    class="form-control @error('author_last_name') is-invalid @enderror"
                    value="{{ old('author_last_name') }}"
                >
                @error('author_last_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Email --}}
            <div class="mb-3">
                <label for="author_email" class="form-label">Email de l’auteur</label>
                <input
                    type="email"
                    name="author_email"
                    id="author_email"
                    class="form-control @error('author_email') is-invalid @enderror"
                    value="{{ old('author_email') }}"
                >
                @error('author_email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Téléphone --}}
            <div class="mb-3">
                <label for="author_phone" class="form-label">Numéro de téléphone de l’auteur</label>
                <input
                    type="tel"
                    name="author_phone"
                    id="author_phone"
                    class="form-control @error('author_phone') is-invalid @enderror"
                    value="{{ old('author_phone') }}"
                >
                @error('author_phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Titre du livre --}}
            <div class="mb-3">
                <label for="title" class="form-label">Titre du livre📕</label>
                <input
                    type="text"
                    name="title"
                    id="title"
                    class="form-control @error('title') is-invalid @enderror"
                    value="{{ old('title') }}"
                >
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Catégorie --}}
            <div class="mb-3">
                <label for="category" class="form-label">Catégorie</label>
                <select
                    name="category"
                    id="category"
                    class="form-select @error('category') is-invalid @enderror"
                >
                    <option value="" disabled {{ old('category') ? '' : 'selected' }}>Choisir une catégorie</option>
                    <option value="Roman"      {{ old('category')==='Roman'       ? 'selected' : '' }}>Roman</option>
                    <option value="Science"    {{ old('category')==='Science'     ? 'selected' : '' }}>Science</option>
                    <option value="Biographie" {{ old('category')==='Techonologie'  ? 'selected' : '' }}>Biographie</option>
                </select>
                @error('category')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Description --}}
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea
                    name="description"
                    id="description"
                    class="form-control @error('description') is-invalid @enderror"
                    rows="4"
                >{{ old('description') }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Date de création --}}
            <div class="mb-3">
                <label for="publication_date" class="form-label">Date de création</label>
                <input
                    type="date"
                    name="publication_date"
                    id="publication_date"
                    class="form-control @error('publication_date') is-invalid @enderror"
                    value="{{ old('publication_date') }}"
                >
                @error('publication_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Photo de couverture --}}
            <div class="mb-3">
                <label for="cover_image" class="form-label">Photo de couverture</label>
                <input
                    type="file"
                    name="cover_image"
                    id="cover_image"
                    class="form-control @error('cover_image') is-invalid @enderror"
                >
                @error('cover_image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Boutons --}}
            <div class="mt-5">
                <button type="submit" class="btn btn-primary me-3">Enregistrer</button>
                <a href="{{ route('livres.index') }}" class="btn btn-danger">Annuler</a>
            </div>
        </form>
    </div>
@endsection
