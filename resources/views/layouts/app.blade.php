<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>WishFlix - @yield('title')</title>

    <link
        href="https://cdn.jsdelivr.net/npm/daisyui@5"
        rel="stylesheet"
        type="text/css"
    >

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    @vite(['resources/css/app.css'])

    @yield('styles')
</head>

<body>

    <div class="wishflix-shell" data-theme="dark">

        <header
            class="navbar wishflix-shell__navbar"
            aria-label="Navigation principale"
        >
            <div class="navbar-start">
                <a
                    class="wishflix-shell__brand"
                    href="{{ route('home') }}"
                >
                    WishFlix
                </a>

                <span class="wishflix-shell__tagline">
                    Gaming catalog
                </span>
            </div>

            <nav
                class="navbar-center wishflix-shell__menu"
                aria-label="Liens principaux"
            >
                <a
                    class="wishflix-shell__link wishflix-shell__link--active"
                    href="{{ route('home') }}"
                >
                    Accueil
                </a>

                @auth
                    <a
                        class="wishflix-shell__link"
                        href="{{ route('wishlist') }}"
                    >
                        Wishlist

                        <span class="badge badge-secondary badge-sm">
                            {{ Auth::user()->wishlist->count() }}
                        </span>
                    </a>
                @endauth
                
                @can('admin')
                    <a 
                        class="wishflix-shell__link"
                        href="{{ route('games.create') }}"
                    >
                        Ajouter un jeu
                    </a>
                @endcan  

                <a 
                    class="wishflix-shell__link"
                    href ="{{ route('categories.index') }}"
                > 
                    Categorie
                </a>

                <a 
                    class="wishflix-shell__link"
                    href ="{{ route('platforms.index') }}"
                > 
                    Platforms
                </a>
                    
            </nav>

           <div class="navbar-end wishflix-shell__user">
                @guest
                    <span class="wishflix-shell__user-label">Invité</span>
                    <a class="btn btn-primary btn-sm" href="{{ route('login') }}">Se connecter</a>
                @endguest

                @auth
                    <span class="wishflix-shell__user-label">{{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-ghost btn-sm">Déconnexion</button>
                    </form>
                @endauth
            </div>

        </header>

        <main class="wishflix-main" id="contenu-principal">
            {{session('success')}}
            {{session('error')}}
            @yield('content')
        </main>

        <footer
            class="wishflix-footer"
            aria-label="Pied de page"
        >
            <p class="wishflix-footer__text">
                WishFlix - Gaming Catalog
            </p>
        </footer>

    </div>

</body>
</html>