
@extends('layouts.app')

@section('title', 'Ajouter une plateforme')

@section('content')

<h1>Ajouter une plateforme</h1>

<form method="POST" action="{{ route('platforms.store') }}">
    @csrf

    <label for="name">Nom de la plateforme</label>

    <input
        type="text"
        id="name"
        name="name"
        value="{{ old('name') }}"
    >

    @error('name')
        <p>{{ $message }}</p>
    @enderror

    <button type="submit">Ajouter</button>
</form>

<a href="{{ route('platforms.index') }}">Retour</a>

@endsection
