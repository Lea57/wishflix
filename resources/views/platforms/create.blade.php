@extends('layouts.app')

@section('title', 'Ajouter une plateforme')

@section('content')

<section class="mx-auto max-w-xl" aria-labelledby="create-platform-title">
    <div class="card bg-base-200 border border-base-300 shadow-xl">
        <div class="card-body gap-6 p-6 sm:p-8">
            <header>
                <p class="text-sm font-semibold uppercase tracking-widest text-primary">
                    Catalogue WishFlix
                </p>
                <h1 id="create-platform-title" class="card-title mt-2 text-3xl">
                    Ajouter une plateforme
                </h1>
                <p class="mt-2 text-base-content/70">
                    Ajoutez une plateforme sur laquelle les jeux du catalogue sont disponibles.
                </p>
            </header>

            <form method="POST" action="{{ route('platforms.store') }}" class="space-y-6">
                @csrf

                <fieldset class="fieldset">
                    <legend class="fieldset-legend">Nom de la plateforme</legend>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="input w-full @error('name') input-error @enderror"
                        placeholder="Ex. PC"
                        value="{{ old('name') }}"
                        maxlength="50"
                    >
                    @error('name')
                        <p class="text-sm text-error">{{ $message }}</p>
                    @enderror
                </fieldset>

                <div class="card-actions justify-end border-t border-base-300 pt-5">
                    <a href="{{ route('platforms.index') }}" class="btn btn-ghost">
                        Annuler
                    </a>
                    <button type="submit" class="btn btn-primary">
                        Ajouter la plateforme
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

@endsection
