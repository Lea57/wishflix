
@extends('layouts.app')

@section('title', 'Ajouter un jeu')

@section('content')

<h1>Ajouter un jeu</h1>

<form method="POST" action="{{ route('games.store') }}">
    @csrf

    <div>
        <label for="title">Titre</label>
        <input
            id="title"
            name="title"
            type="text"
            value="{{ old('title') }}"
        >
        @error('title')
            <p class="text-error text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="synopsis">Synopsis</label>
        <textarea id="synopsis" name="synopsis">{{ old('synopsis') }}</textarea>
        @error('synopsis')
            <p class="text-error text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="release_year">Année de sortie</label>
        <input
            id="release_year"
            type="number"
            name="release_year"
            value="{{ old('release_year') }}"
        >
        @error('release_year')
            <p class="text-error text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="rating">Note</label>
        <input
            id="rating"
            type="number"
            step="0.1"
            name="rating"
            value="{{ old('rating') }}"
        >
        @error('rating')
            <p class="text-error text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="playtime_hours">Durée de jeu (heures)</label>
        <input
            id="playtime_hours"
            type="number"
            name="playtime_hours"
            value="{{ old('playtime_hours') }}"
        >
        @error('playtime_hours')
            <p class="text-error text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="cover_url">URL de la couverture</label>
        <input
            id="cover_url"
            type="text"
            name="cover_url"
            value="{{ old('cover_url') }}"
        >
        @error('cover_url')
            <p class="text-error text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="status">Statut</label>
        <select name="status" id="status">
            <option value="disponible" @selected(old('status') == 'disponible')>Disponible</option>
            <option value="à venir" @selected(old('status') == 'à venir')>À venir</option>
            <option value="accès anticipé" @selected(old('status') == 'accès anticipé')>Accès anticipé</option>
        </select>
        @error('status')
            <p class="text-error text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="category_id">Catégorie</label>
        <select name="category_id" id="category_id">
            <option value="">-- Choisir une catégorie --</option>
            @foreach($categories as $category)
                <option
                    value="{{ $category->id }}"
                    @selected(old('category_id') == $category->id)
                >
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <p class="text-error text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label>Plateformes</label>
        @foreach($platforms as $platform)
            <div class="form-check">
                <input
                    type="checkbox"
                    name="platform_ids[]"
                    value="{{ $platform->id }}"
                    id="platform_{{ $platform->id }}"
                    class="form-check-input"
                    @checked(in_array($platform->id, old('platform_ids', [])))
                >
                <label for="platform_{{ $platform->id }}" class="form-check-label">
                    {{ $platform->name }}
                </label>
            </div>
        @endforeach
        @error('platform_ids')
            <p class="text-error text-sm">{{ $message }}</p>
        @enderror
    </div>

    <label>
        <input type="hidden" name="featured" value="0">
        <input
            type="checkbox"
            name="featured"
            value="1"
            @checked(old('featured', false))
        >
        Jeu à la une
    </label>

    <button type="submit" class="btn btn-primary">
        Ajouter le jeu
    </button>
</form>

@endsection
