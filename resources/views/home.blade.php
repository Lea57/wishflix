@extends('layouts.app')

@section('title', 'Accueil')

@section('styles')
    @vite('resources/css/home.css')
@endsection

@section('content')

<section class="hero wishflix-hero" aria-labelledby="hero-title">
    <figure class="wishflix-hero__backdrop">
        <img
            src="https://via.assets.so/game.png?id=1&q=95&w=1600&h=900&fit=cover"
            alt="Image de couverture"
            width="1600"
            height="900"
        >
    </figure>

    <div class="wishflix-hero__veil" aria-hidden="true"></div>

    <div class="hero-content wishflix-hero__content">
        <div class="wishflix-hero__text">

            <p class="wishflix-hero__kicker">
                NOUVEAUTE WISHFLIX
            </p>

            <div class="wishflix-hero__meta">
                <span class="badge badge-primary">A la une</span>
                <span class="badge badge-ghost">
                    {{ $games[1]['category'] }}
                </span>
                <span class="badge badge-outline">
                    {{ $games[1]['platforms'] }}
                </span>
            </div>

            <h1 id="hero-title" class="wishflix-hero__title">
                {{ $games[1]['title'] }}
            </h1>

            <p class="wishflix-hero__description">
                {{ $games[1]['synopsis'] }}
            </p>

            <p class="wishflix-hero__details">
                {{ $games[1]['release_year'] }}
                |
                {{ number_format($games[1]['rating'] / 2, 1) }}/5
                |
                100h de jeu
            </p>

            <div class="wishflix-hero__actions">
                <a
                    class="btn btn-primary btn-lg"
                    href="{{ route('games.show', 1) }}"
                >
                    Voir la fiche
                </a>

                <button class="btn btn-outline btn-lg">
                    Ajouter à la wishlist
                </button>
            </div>

        </div>
    </div>
</section>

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
    </header>

    <div class="wish-section__content">
        <div class="wish-home__grid">

            @forelse ($games as $id => $game)

                <article class="card movie-card game-card">

                    <figure class="game-card__cover">
                        <img
                            src="{{ $game['cover_url'] }}"
                            alt="{{ $game['title'] }}"
                        >
                    </figure>

                    <div class="card-body game-card__body">

                        <div class="game-card__badges">
                            <span class="badge badge-secondary">
                                {{ $game['category'] }}
                            </span>

                            <span class="badge badge-success">
                                Disponible
                            </span>
                        </div>

                        <h3 class="card-title game-card__title">
                            {{ $game['title'] }}
                        </h3>

                        <p class="game-card__meta">
                            {{ $game['release_year'] }}
                            -
                            {{ $game['platforms'] }}
                        </p>

                        <div class="game-card__rating">
                            <span class="game-card__rating-value">
                                {{ number_format($game['rating'] / 2, 1) }}
                            </span>

                            <span class="game-card__rating-max">
                                /5
                            </span>
                        </div>

                        <p class="game-card__synopsis">
                            {{ $game['synopsis'] }}
                        </p>

                        <div class="card-actions game-card__actions">

                            <a
                                class="btn btn-sm btn-ghost"
                                href="{{ route('games.show', $id) }}"
                            >
                                Details
                            </a>

                            <button class="btn btn-sm btn-outline">
                                Wishlist
                            </button>

                        </div>

                    </div>

                </article>

            @empty

                <p>Aucun jeu disponible.</p>

            @endforelse

        </div>
    </div>

</section>

@endsection