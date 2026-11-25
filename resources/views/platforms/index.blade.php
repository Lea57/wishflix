
@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Liste des plateformes</h1>

        {{-- Messages de confirmation ou d'erreur --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <a href="{{ route('platforms.create') }}" class="btn btn-primary mb-3">
            Créer une plateforme
        </a>

        <table class="table">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Nombre de jeux</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($platforms as $platform)
                    <tr>
                        <td>{{ $platform->name }}</td>
                        <td>{{ $platform->games_count }}</td>
                        <td>
                            <a href="{{ route('platforms.edit', $platform->id) }}"
                               class="btn btn-sm btn-warning">
                                Modifier
                            </a>

                            <form action="{{ route('platforms.destroy', $platform->id) }}"
                                  method="POST"
                                  style="display:inline;">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Voulez-vous vraiment supprimer cette plateforme ?')">
                                    Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3">Aucune plateforme trouvée.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
