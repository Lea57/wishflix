
@extends('layouts.app')

@section('title', 'Modifier une plateforme')

@section('content')

<h1>Modifier la plateforme</h1>

<form method="POST" action="{{ route('platforms.update', $platform) }}">
    @csrf
    @method('PUT')

    <label for="name">Nom de la plateforme</label>

    <input
        type="text"
        id="name"
        name="name"
        value="{{ old('name', $platform->name) }}"
    >

    @error('name')
        <p>{{ $message }}</p>
    @enderror

    <button type="submit">Enregistrer</button>
</form>

<a href="{{ route('platforms.index') }}">Retour</a>

@endsection
