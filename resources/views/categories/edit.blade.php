
@extends('layouts.app')

@section('title', 'Modifier une catégorie')

@section('content')

<h1>Modifier la catégorie</h1>

<form method="POST" action="{{ route('categories.update', $category) }}">
    @csrf
    @method('PUT')

    <label for="name">Nom de la catégorie</label>

    <input
        type="text"
        id="name"
        name="name"
        value="{{ old('name', $category->name) }}"
    >

    @error('name')
        <p>{{ $message }}</p>
    @enderror

    <button type="submit">Enregistrer les modifications</button>
</form>

<a href="{{ route('categories.index') }}">Retour</a>

@endsection
