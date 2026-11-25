@extends('layouts.app')


@section('title', 'Ajouter une catégorie')

@section('content')

<h1>Ajouter une catégorie</h1>

<form method="POST" action="{{ route('categories.store') }}">
    @csrf

    <label for="name">Nom de la catégorie</label>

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

<a href="{{ route('categories.index') }}">Retour</a>

@endsection
