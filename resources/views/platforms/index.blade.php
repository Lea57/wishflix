@extends('layouts.app')

@section('title', 'Plateformes')

@section('content')

<section class="space-y-6" aria-labelledby="platforms-title">
    <header class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-sm font-semibold uppercase tracking-widest text-primary">
                Catalogue WishFlix
            </p>
            <h1 id="platforms-title" class="mt-2 text-3xl font-bold">
                Plateformes
            </h1>
            <p class="mt-2 text-base-content/70">
                Gérez les plateformes sur lesquelles les jeux sont disponibles.
            </p>
        </div>
        <a href="{{ route('platforms.create') }}" class="btn btn-primary">
            Ajouter une plateforme
        </a>
    </header>

    @if (session('success'))
        <div class="alert alert-success" role="status">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-error" role="alert">
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <div class="card bg-base-200 border border-base-300 shadow-xl">
        <div class="card-body p-0">
            <div class="overflow-x-auto">
                <table class="table table-zebra">
                    <thead>
                        <tr>
                            <th scope="col">Nom</th>
                            <th scope="col">Nombre de jeux</th>
                            <th scope="col" class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($platforms as $platform)
                            <tr>
                                <th scope="row" class="font-semibold">{{ $platform->name }}</th>
                                <td>
                                    <span class="badge badge-ghost">
                                        {{ $platform->games_count }}
                                    </span>
                                </td>
                                <td>
                                    <div class="flex justify-end gap-2">
                                        <a
                                            href="{{ route('platforms.edit', $platform->id) }}"
                                            class="btn btn-sm btn-outline btn-warning"
                                        >
                                            Modifier
                                        </a>
                                        <form
                                            action="{{ route('platforms.destroy', $platform->id) }}"
                                            method="POST"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-outline btn-error"
                                                onclick="return confirm('Voulez-vous vraiment supprimer cette plateforme ?')"
                                            >
                                                Supprimer
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-10 text-center text-base-content/70">
                                    Aucune plateforme trouvée.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

@endsection
