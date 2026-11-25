@extends('layouts.app')

@section('title', 'Catégories')

@section('content')

<section class="space-y-6" aria-labelledby="categories-title">
    <header class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-sm font-semibold uppercase tracking-widest text-primary">
                Catalogue WishFlix
            </p>
            <h1 id="categories-title" class="mt-2 text-3xl font-bold">
                Catégories
            </h1>
            <p class="mt-2 text-base-content/70">
                Organisez les jeux par genre ou univers.
            </p>
        </div>
        <a href="{{ route('categories.create') }}" class="btn btn-primary">
            Ajouter une catégorie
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
                        @forelse ($categories as $category)
                            <tr>
                                <th scope="row" class="font-semibold">{{ $category->name }}</th>
                                <td>
                                    <span class="badge badge-ghost">
                                        {{ $category->games_count }}
                                    </span>
                                </td>
                                <td>
                                    <div class="flex justify-end gap-2">
                                        <a
                                            href="{{ route('categories.edit', $category->id) }}"
                                            class="btn btn-sm btn-outline btn-warning"
                                        >
                                            Modifier
                                        </a>
                                        <form
                                            action="{{ route('categories.destroy', $category->id) }}"
                                            method="POST"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-outline btn-error"
                                                onclick="return confirm('Voulez-vous vraiment supprimer cette catégorie ?')"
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
                                    Aucune catégorie trouvée.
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
