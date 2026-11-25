@extends('layouts.app')

@section('title', 'Ajouter un jeu')

@section('content')

<section class="mx-auto max-w-4xl" aria-labelledby="create-game-title">
    <div class="card bg-base-200 border border-base-300 shadow-xl">
        <div class="card-body gap-6 p-6 sm:p-8">
            <header>
                <p class="text-sm font-semibold uppercase tracking-widest text-primary">
                    Catalogue WishFlix
                </p>
                <h1 id="create-game-title" class="card-title mt-2 text-3xl">
                    Ajouter un jeu
                </h1>
                <p class="mt-2 text-base-content/70">
                    Renseignez les informations du jeu pour l'ajouter au catalogue.
                </p>
            </header>

            <form method="POST" action="{{ route('games.store') }}" class="space-y-6">
                @csrf

                <div class="grid gap-5 sm:grid-cols-2">
                    <fieldset class="fieldset sm:col-span-2">
                        <legend class="fieldset-legend">Titre</legend>
                        <input
                            type="text"
                            id="title"
                            name="title"
                            class="input w-full @error('title') input-error @enderror"
                            placeholder="Ex. The Legend of Zelda"
                            value="{{ old('title') }}"
                            maxlength="150"
                            
                        >
                        @error('title')
                            <p class="text-sm text-error">{{ $message }}</p>
                        @enderror
                    </fieldset>

                    <fieldset class="fieldset sm:col-span-2">
                        <legend class="fieldset-legend">Synopsis</legend>
                        <textarea
                            id="synopsis"
                            name="synopsis"
                            class="textarea h-32 w-full @error('synopsis') textarea-error @enderror"
                            placeholder="Présentez le jeu en quelques phrases."
                            
                        >{{ old('synopsis') }}</textarea>
                        @error('synopsis')
                            <p class="text-sm text-error">{{ $message }}</p>
                        @enderror
                    </fieldset>

                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">Année de sortie</legend>
                        <input
                            id="release_year"
                            type="number"
                            name="release_year"
                            class="input w-full @error('release_year') input-error @enderror"
                            value="{{ old('release_year') }}"
                            min="1970"
                            max="2100"
                            
                        >
                        @error('release_year')
                            <p class="text-sm text-error">{{ $message }}</p>
                        @enderror
                    </fieldset>

                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">Note sur 5</legend>
                        <input
                            id="rating"
                            type="number"
                            name="rating"
                            class="input w-full @error('rating') input-error @enderror"
                            value="{{ old('rating') }}"
                            min="0"
                            max="5"
                            step="0.1"
                            
                        >
                        @error('rating')
                            <p class="text-sm text-error">{{ $message }}</p>
                        @enderror
                    </fieldset>

                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">Durée de jeu (heures)</legend>
                        <input
                            id="playtime_hours"
                            type="number"
                            name="playtime_hours"
                            class="input w-full @error('playtime_hours') input-error @enderror"
                            value="{{ old('playtime_hours') }}"
                            min="0"
                            
                        >
                        @error('playtime_hours')
                            <p class="text-sm text-error">{{ $message }}</p>
                        @enderror
                    </fieldset>

                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">Statut</legend>
                        <select
                            name="status"
                            id="status"
                            class="select w-full @error('status') select-error @enderror"
                            
                        >
                            <option value="">Choisir un statut</option>
                            <option value="disponible" @selected(old('status') == 'disponible')>Disponible</option>
                            <option value="à venir" @selected(old('status') == 'à venir')>À venir</option>
                            <option value="accès anticipé" @selected(old('status') == 'accès anticipé')>Accès anticipé</option>
                        </select>
                        @error('status')
                            <p class="text-sm text-error">{{ $message }}</p>
                        @enderror
                    </fieldset>

                    <fieldset class="fieldset sm:col-span-2">
                        <legend class="fieldset-legend">URL de la couverture</legend>
                        <input
                            id="cover_url"
                            type="url"
                            name="cover_url"
                            class="input w-full @error('cover_url') input-error @enderror"
                            placeholder="https://exemple.com/couverture.jpg"
                            value="{{ old('cover_url') }}"
                            
                        >
                        @error('cover_url')
                            <p class="text-sm text-error">{{ $message }}</p>
                        @enderror
                    </fieldset>

                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">Catégorie</legend>
                        <select
                            name="category_id"
                            id="category_id"
                            class="select w-full @error('category_id') select-error @enderror"
                            
                        >
                            <option value="">Choisir une catégorie</option>
                            @foreach ($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    @selected(old('category_id') == $category->id)
                                >
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="text-sm text-error">{{ $message }}</p>
                        @enderror
                    </fieldset>

                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">Plateformes</legend>
                        <div class="flex flex-wrap gap-3">
                            @foreach ($platforms as $platform)
                                <label class="label cursor-pointer justify-start gap-2">
                                    <input
                                        type="checkbox"
                                        name="platform_ids[]"
                                        value="{{ $platform->id }}"
                                        id="platform_{{ $platform->id }}"
                                        class="checkbox checkbox-primary"
                                        @checked(in_array($platform->id, old('platform_ids', [])))
                                    >
                                    <span>{{ $platform->name }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('platform_ids')
                            <p class="text-sm text-error">{{ $message }}</p>
                        @enderror
                        @error('platform_ids.*')
                            <p class="text-sm text-error">{{ $message }}</p>
                        @enderror
                    </fieldset>
                </div>

                <label class="label w-fit cursor-pointer justify-start gap-3">
                    <input type="hidden" name="featured" value="0">
                    <input
                        type="checkbox"
                        name="featured"
                        value="1"
                        class="toggle toggle-primary"
                        @checked(old('featured', false))
                    >
                    <span>Mettre ce jeu à la une</span>
                </label>

                <div class="card-actions justify-end border-t border-base-300 pt-5">
                    <a href="{{ route('home') }}" class="btn btn-ghost">
                        Annuler
                    </a>
                    <button type="submit" class="btn btn-primary">
                        Ajouter le jeu
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

@endsection
