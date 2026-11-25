@extends('layouts.app')

@section('title', 'Ajouter une catégorie')

@section('content')

<section class="mx-auto max-w-xl" aria-labelledby="create-category-title">
    <div class="card bg-base-200 border border-base-300 shadow-xl">
        <div class="card-body gap-6 p-6 sm:p-8">
            <header>
                <p class="text-sm font-semibold uppercase tracking-widest text-primary">
                    Catalogue WishFlix
                </p>
                <h1 id="create-category-title" class="card-title mt-2 text-3xl">
                    Ajouter une catégorie
                </h1>
                <p class="mt-2 text-base-content/70">
                    Créez une catégorie pour organiser les jeux du catalogue.
                </p>
            </header>

            <form method="POST" action="{{ route('categories.store') }}" class="space-y-6">
                @csrf

                <fieldset class="fieldset">
                    <legend class="fieldset-legend">Nom de la catégorie</legend>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="input w-full @error('name') input-error @enderror"
                        placeholder="Ex. Aventure"
                        value="{{ old('name') }}"
                        maxlength="100"
                    >
                    @error('name')
                        <p class="text-sm text-error">{{ $message }}</p>
                    @enderror
                </fieldset>

                <div class="card-actions justify-end border-t border-base-300 pt-5">
                    <a href="{{ route('categories.index') }}" class="btn btn-ghost">
                        Annuler
                    </a>
                    <button type="submit" class="btn btn-primary">
                        Ajouter la catégorie
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

@endsection
