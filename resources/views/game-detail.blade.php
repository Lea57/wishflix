@extends('layouts.app')

@section('title', $game['title'])

@section('styles')
    @vite('resources/css/game-detail.css')
@endsection

@section('content')

<div class="game-detail">

    <h1>{{ $game['title'] }}</h1>

    <img
        src="{{ $game['cover_url'] }}"
        alt="{{ $game['title'] }}"
        width="250"
    >

    <p>{{ $game['synopsis'] }}</p>

    <ul>
        <li><strong>Catégorie :</strong> {{ $game['category'] }}</li>
        <li><strong>Année :</strong> {{ $game['release_year'] }}</li>
        <li><strong>Note :</strong> {{ $game['rating'] }}/10</li>
        <li><strong>Plateformes :</strong> {{ $game['platforms'] }}</li>
    </ul>

    <a href="{{ route('home') }}" class="btn btn-primary">
        Retour à l'accueil
    </a>

</div>

@endsection