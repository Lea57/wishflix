@extends('layouts.app')

@section('title', 'Accueil')

@section('styles')
    @vite('resources/css/home.css')
@endsection

@section('content')

@if ($featured)



    <section class="hero wishflix-hero" aria-labelledby="hero-title">
        <figure class="wishflix-hero__backdrop">
            <img
                src="{{ $featured->cover_url }}"
                alt="Image de couverture de {{ $featured->title }}"
                width="1600"
                height="900"
            />
        </figure>

        <div class="wishflix-hero__veil" aria-hidden="true"></div>

        <div class="hero-content wishflix-hero__content">
            <div class="wishflix-hero__text">
                <p class="wishflix-hero__kicker">Nouveaute WishFlix</p>

                <div class="wishflix-hero__meta">
                    <span class="badge badge-primary">A la une</span>

                    <span class="badge badge-ghost">
                        {{ $featured->category->name }}
                    </span>

                    <span class="badge badge-outline">
                        @foreach ($featured->platforms as $platform)
                            {{ $platform->name }}@if (!$loop->last), @endif
                        @endforeach
                    </span>
                </div>

                <h1 id="hero-title" class="wishflix-hero__title">
                    {{ $featured->title }}
                </h1>

                <p class="wishflix-hero__description">
                    {{ $featured->synopsis }}
                </p>

                <p class="wishflix-hero__details">
                    {{ $featured->release_year }} |
                    {{ $featured->rating }}/5 |
                    {{ $featured->playtime_hours }}h de jeu
                </p>

                <div class="wishflix-hero__actions">
                    <a
                        class="btn btn-primary btn-lg"
                        href="{{ route('games.show', $featured->id) }}"
                    >
                        Voir la fiche du jeu
                    </a>

                    <button class="btn btn-outline btn-lg">
                        Ajouter a la wishlist
                    </button>
                </div>
            </div>
        </div>
    </section>
@endif

@if ($topRated->isNotEmpty())
    <section class="wish-section" aria-labelledby="top-rated-title">

        <header class="wish-section__header">
            <div>
                <h2 class="wish-section__title" id="top-rated-title">
                    Mieux notes
                </h2>

                <p class="wish-section__subtitle">
                    Les 6 jeux les mieux notes par la communaute
                </p>
            </div>
        </header>

        <div class="wish-section__content">
            <div class="wish-home__grid">

                @foreach ($topRated as $game)
                    <article
                        class="card movie-card game-card"
                        aria-label="Jeu {{ $game->title }}"
                    >

                        <figure class="game-card__cover">
                            <img
                                src="{{ $game->cover_url }}"
                                alt="Affiche de {{ $game->title }}"
                                 width="300"
                                height="450"
                            />
                        </figure>

                        <div class="card-body game-card__body">

                            <div class="game-card__badges">
                                <span class="badge badge-secondary">
                                    {{ $game->category->name }}
                                </span>
                            </div>

                            <h3 class="card-title game-card__title">
                                {{ $game->title }}
                            </h3>

                            <div class="game-card__rating" aria-label="Note moyenne">
                                <span class="game-card__rating-value">
                                    {{ $game->rating }}
                                </span>

                                <span class="game-card__rating-max">/5</span>
                            </div>

                            <div class="card-actions game-card__actions">
                                <a
                                    class="btn btn-sm btn-ghost"
                                    href="{{ route('games.show', $game->id) }}"
                                >
                                    Détails
                                </a>
                            </div>

                        </div>
                    </article>
                @endforeach

            </div>
        </div>
    </section>
@endif

<section class="wish-section" aria-labelledby="catalogue-title">

    <header class="wish-section__header">
        <div>
            <h2 class="wish-section__title" id="catalogue-title">
                Catalogue
            </h2>

            <p class="wish-section__subtitle">
                Filtres, navigation et cards dynamiques
            </p>
        </div>
   
<div class="wish-section__actions">
    <div class="wish-home__filters">
        <form method="GET" action="{{ url('/') }}" class="flex flex-wrap items-end gap-3">

            <!-- Barre de recherche -->
            <label class="form-control flex-1">
                <div class="label">
                    <span class="label-text">Rechercher un jeu</span>
                </div>
                <input
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Rechercher..."
                    class="input input-bordered w-full"
                />
            </label>

            <!-- Filtre par catégorie -->
            <label class="form-control">
                <div class="label">
                    <span class="label-text">Catégorie</span>
                </div>
                <select name="category" class="select select-bordered w-full">
                    <option value="">Toutes les catégories</option>
                    @foreach ($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            @selected(request('category') == $category->id)
                        >
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </label>

            <!-- Bouton filtrer -->
            <button type="submit" class="btn btn-primary">
                Filtrer
            </button>

            <!-- Disponibles uniquement -->
            <button
                type="submit"
                name="available"
                value="1"
                class="btn btn-secondary"
            >
                Disponibles uniquement
            </button>

        </form>
    </div>
</div>


    </header>

    @if (session('success'))
    <div class="alert alert-success" role="alert">
        {{ session('success') }}
    </div>
@endif
    <div class="wish-section__stats">
        <div
            class="stats shadow wish-home__stats"
            role="group"
            aria-label="Statistiques catalogue"
        >
            <div class="stat">
                <div class="stat-title">Jeux disponibles</div>
                <div class="stat-value text-primary">
                    {{ count($games) }}
                </div>
            </div>

            <div class="stat">
                <div class="stat-title">Resultats filtres</div>
                <div class="stat-value text-secondary">
                    {{ count($games) }}
                </div>
            </div>

            <div class="stat">
                <div class="stat-title">Ma wishlist</div>
                <div class="stat-value text-accent">{{ count($wishlistIds) }}</div>
            </div>

        
        </div>
    </div>

    <div class="wish-section__content">
        <div class="wish-home__grid">


            @forelse ($games as $game)

                <article
                    class="card movie-card game-card"
                    aria-label="Jeu {{ $game->title }}"
                >

                    <figure class="game-card__cover">
                        <img
                            src="{{ $game->cover_url }}"
                            alt="Affiche de {{ $game->title }}"
                            width="300"
                            height="450"
                        />
                    </figure>

                    <div class="card-body game-card__body">

                        <div class="game-card__badges">
                            <span class="badge badge-secondary">
                                {{ $game->category->name }}
                            </span>

                            <span class="badge badge-success">
                                {{ $game->status }}
                            </span>
                        </div>

                        <h3 class="card-title game-card__title">
                            {{ $game->title }}
                        </h3>

                        <p class="game-card__meta">
                            {{ $game->release_year }} -
                            @foreach ($game->platforms as $platform)
                                {{ $platform->name }}@if (!$loop->last), @endif
                            @endforeach
                        </p>

                        <div class="game-card__rating" aria-label="Note moyenne">
                            <span class="game-card__rating-value">
                                {{ $game->rating }}
                            </span>

                            <span class="game-card__rating-max">/5</span>
                        </div>

                        <p class="game-card__synopsis">
                            {{ $game->synopsis }}
                        </p>

                        <div class="card-actions game-card__actions">
                            <a
                                class="btn btn-sm btn-ghost"
                                href="{{ route('games.show', $game->id) }}"
                            >
                                Détails
                            </a>
                    
                             @auth
                                @if (in_array($game->id, $wishlistIds))
                                <span class="badge badge-sm badge-success">Dans ma wishlist</span>
                                @else
                                <form action="{{ route('wishlist.store', $game) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline">Wishlist</button>
                                </form>
                                @endif
                            @endauth
                        </div>
                    </div>
                </article>

            @empty

                <p>Aucun jeu disponible pour le moment.</p>

            @endforelse

        </div>
    </div>

</section>

@endsection
