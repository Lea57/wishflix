## Palier 1 - Observation 

1-L'URL définie est /
Elle retourne la vue welcome grâce à return view('welcome');.
Le fichier qui contient cette vue est resources/views/welcome.blade.php.

2- La valeurs sont 
APP_ENV=local
DB_CONNECTION=mariadb
SESSION_DRIVER=database

3- Les services définis sont laravel.test, mariadb, redis. 
laravel.test sert la page `http://localhost` on peut le voir grâce on port 80
La base de données est exposée sur le port 3306

4- Il a 3 fichies dans `database/migrations/` que j'ai vu avec la commande ls
Il crée la table : users, cache et jobs et il s'exécute bien avec la commande `./vendor/bin/sail artisan migrate:status`

## Palier 2 — Relier (suivre le fil entre deux fichiers)

5- Le premier fichier chargé est maintenance.php. 
Et il appartient on dossier `/../storage/framework/maintenance.php`
 
6- Les fichiers de route déclarés sont web.php et console.php.
L'URL de health est /up. 

7- Il existe 4 routes. On retrouve bien l'URL de /up dans le dernière ligne 

8- La ligne qui définit name dans est 'name' => env('APP_NAME', 'Laravel'). Elle utilser la fonction env() pour lire la valeur. Si APP_NAME est absente du fichier .env, Laravel utilisera la valeur par défaut.


## Palier 3 — Raisonner (expliquer un choix du framework)

9- Il contient le modèle User.php.Il correspond à la table users. Laravel fait automatiquement le lien en transforme automatiquement User en users

10- Il ne contient qu'un seul fichier Controller.php. Non, il n'est pas utilisé par la route / qu'on peut vérifier avec la commande ./vendor/bin/sail artisan route:list. 
La route produit une réponse grâce à une fonction définie dans routes/web.php, qui retourne la vue welcome.

11- Le .env figure dans le .gitignore parce que c'est un fichier qui est sensible et il contient des informations secrètes et locales. 
Le .env.example ne contient aucune donnée sensible ; il sert juste d'un exemple. 
Le dossier vendor/ figure car il contient toutes les dépendances Composer. 
Pour que mon collègue clone mon dépôt il doit utiliser composer install pour reconstituer le dossier 

12- Cela évite la fuite d'informations confidentielles et réduit les risques d'attaque

## Séance 2 — Sous le capot

1. La ligne `{{ $game['title'] }}` est devenu <?php echo e($game['title']); ?> dans le fichier complié

2. Quand on recherche @forelse on trouve pas car le fichier compilé est devenue du PHP.  @forelse a été transformée en foreach : <?php $__empty_1 = true; $__currentLoopData = $games; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $game): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

3. La fonction `e()` de Laravel revoie `htmlspecialchars()`.

4. Avec {{ $game['title'] }}, le code JavaScript s'affiche comme du texte et ne s'exécute pas. Avec {!! $game['title'] !!}, le script s'exécute et affiche une fenêtre d'alerte « XSS »

5. Après avoir exécuté php artisan view:clear, le dossier storage/framework/views/ devient vide. Lorsque je recharge la page d'accueil, Laravel recrée automatiquement les fichiers PHP compilés. aravel compile les vues Blade à la demande, lorsqu'une page est consultée

6. Le mot-clé utilisé à la place de class est trait. La méthode whereNumber() utilise l'expression régulière [0-9]+, qui signifie qu'il faut au moins un chiffre

7. La méthode assignExpressionToParameters() appelle finalement where() et associe le paramètre id [0-9]+ afin d'autoriser uniquement les chiffres

8. Le mot-clé `use` apparaît dans la classe `Route`. Il permet d'intégrer le trait `CreatesRegularExpressionRouteConstraints` dans cette classe.

9. La méthode `where()` range la contrainte dans la propriété `$this->wheres`.

10. 

11. whereNumber permet déjà de vérifier qui contient uniquement des chiffre

12. abort() délègue le traitement de l'erreur à la méthode abort() de l'application Laravel (app()).

13. Si le code vaut 404 la méthode lance une expception NotFoundHttpException, sinon il lance une expcetion HttpException

14. Il enregistre les chemins des veu d'erreur, puis cherche une vue qui correspond au code d'erreur. Pour l'erreur 404, le nom de vue reposondoà erros::404

15. Si errors::404 n’existe pas, Laravel essaie la vue errors::4xx. Si elle n’existe pas non plus, il n’utilise aucune vue personnalisée

16. Les dossiers sotn cherchés dans cet ordre : resources/views/errors.
Notre resources/views/errors/404.blade.php est le premier à être trouve donc prioritaire

17. Trouve avec grep -rn "The route %s could not be found" vendor/laravel/framework/src/Illuminate/Routing/
La méthode handleMatchedRoute() du fichier AbstractRouteCollection.php lance une NotFoundHttpException.

19. Quand on appelle abort(404), Laravel utilise la méthode abort() dans helpers.php, puis celle de l'application. Elle déclenche une exception NotFoundHttpException. Laravel cherche ensuite la vue errors::404 dans RegisterErrorViewPaths.php. Il trouve notre fichier resources/views/errors/404.blade.php et affiche notre page 404 WishFlix.

## Séance 3 - Sous le capot

# C1 — Comment Game devine sa table (Observer, ~10 min)

1. \vendor\laravel\framework\src\Illuminate\Database\Eloquent -> methode getTable
Le return de la méthode getTable est  return $this->table ?? Str::snake(Str::pluralStudly(class_basename($this)));
L'expression $this->table ?? ... signifie que si je définis un nom de table personnalisé ($table) dans mon modèle, Laravel l'utilise ; sinon, il génère automatiquement le nom de la table à partir du nom de ma classe.

2. > class_basename(App\Models\Game::class)
= "Game"

> \Illuminate\Support\Str::pluralStudly('Game')
= "Games"

> \Illuminate\Support\Str::snake('Games')
= "games"

> (new App\Models\Game)->getTable()
= "games"

3. Prédiction 
class_basename(App\Models\GameReview::class)
= "GameReview"
\Illuminate\Support\Str::pluralStudly('GameReview')
="GameReviews"
\Illuminate\Support\Str::snake('GameReviews')
= "gamesreviews"
(new App\Models\GameReview)->getTable()
= "gamesreviews"

Résultat vérifié
> class_basename(App\Models\GameReview::class)
= "GameReview"

> \Illuminate\Support\Str::pluralStudly('GameReview')
= "GameReviews"

> \Illuminate\Support\Str::snake('GameReviews')
= "game_reviews"

> (new App\Models\GameReview)->getTable()
Error  Class "App\Models\GameReview" not found.

Mes péridiction est le résultat ne sont pas exactement le même 

4. 

# Comment belongsToMany devine la table pivot

5. \vendor\laravel\framework\src\Illuminate\Database\Eloquent\Concerns -> methode balongsToMany 
Quand on arrive à is_null($table) la fonction revoir $table = $this->joiningTable($related, $instance);donc la méthode joiningTable est appelle quand Laraval quand on ne donne pas le nom de la table

6. \vendor\laravel\framework\src\Illuminate\Database\Eloquent\Concerns -> methode joiningTable
Les deux morceaux empilés sont sont 'platform' et 'game'.

7. \vendor\laravel\framework\src\Illuminate\Database\Eloquent\Concerns -> methode joiningTable
sort($segments) permet de trie dans l'odre croissant ce qui à dans le $segements
strtolower(implode('_',$segments)) permet d'assemble les éléments du table $segments avec des tirets du bas (_) puis convertit le réslutat en minuscule

8. Avant le sort : ['game', 'platform']
Après le sort : ['game', 'platform'] (trié par ordre alphabétique).
Le tri garantit que peu importe le modèle de départ, Laravel obtiendra toujours le même nom de table (game_platform) au lieu d'en chercher deux différentes

9. > (new App\Models\Game)->joiningTable(App\Models\Platform::class)
= "game_platform"

10. La convention attendra le nom de table pivot "game_user"

# C3 $game->title et $game->category : deux lectures, deux chemins

11. \vendor\laravel\framework\src\Illuminate\Database\Eloquent -> methode _get
Game n'a pas besoin de public $title car PHP appelle automatiquement la méthode __get() lorsqu'on tente de lire une propriété qui n'existe pas
La méthode _get redirige la lecture sur $this->getAttribute($key)

12. \vendor\laravel\framework\src\Illuminate\Database\Eloquent\Concerns\HasAttributes.php -> methode getAtttibute
C'est le if ($this->hasAttribute($key)) {
return $this->getAttributeValue($key);} qui triue le cas "colonne" du cas "ralation". La méthodes appelées dans chachun des deux cas est getAttributeValue

13. 

14. \vendor\laravel\framework\src\Illuminate\Database\Eloquent\Concerns\HasAttributes.php -> methode getRelationshipFromMethod
Quand la vue lit $game->category, la ligne $relation = $this->$method(); appelle directement la méthode category() de mon modèle Game.

15. 
\vendor\laravel\framework\src\Illuminate\Database\Eloquent\Concerns\HasAttributes.php -> methode getRelationshipFromMethod
L'execption est LogicException
Le message d'erreur est '%s::%s must return a relationship instance, but "null" was returned. Was the "return" keyword used?'

16. Avant la lecture de category relationLoaded revoir false
Après la lecture de category relationLoaded revoir true
En lisant $g->category, on la mis en mémoire grâce à la ligne $this->setRelation($method, $results);

17. Nombre de requêtes : 2 
Lors de la première lecture, on a mis la catégorie en mémoire dans l'objet. Lors de la deuxième lecture, il lit directement le résultat déjà en cache sans interroger la base de données.

18. 1 requête pour récupérer tous les jeux (Game::all()) et puis 20 requêtes (1 par jeu dans la boucle) pour récupérer la catégorie de chaque jeu ($game->category). Ce qui fait un total de 21 requêtes en SQL

19. Quand la vue lit $game->category, PHP appelle la méthode magique __get('category') qui redirige vers getAttribute('category'). Comme ce n'est pas une colonne mais une méthode du modèle, Laravel passe par getRelationValue() puis getRelationshipFromMethod() pour exécuter votre méthode category(). Une requête SQL (SELECT * FROM categories...) est alors lancée pour récupérer la catégorie correspondante. Enfin, Laravel garde cette catégorie en mémoire grâce à setRelation() pour ne pas refaire la requête si on la relit plus tard, et la vue affiche son nom.



## Séance 4 - N+1 

Étape A3.3 - Le nombre de requêtes de la page d’accueil est de 27 requêtes avec 17 doublons et 10 unique
Le SQL qui se reperte est : 
select * from `categories` where `categories`.`id` = ? limit 1

Étape A4.3 - Le nombre de requêtes après rechargement est de 17 requêtes avec 6 doublons et 10 unique
L'ajout de with('category') a remplacé les multiples requêtes par une seule requête SQL globale


## Séance 5 - Sous le capot 

C1. GET passe sans vrification car il ne modifie pas les données. Les autres requêtes doivent avoir un jeton valide. Le jeton est récupéré dans la session

C2. _method fonctionne avec POST si le remplacement est activé. Avec GET, _method=DELETE ne fonctionne pas

C3. Laravel reconnaît Game $game grâce au type du paramètre.resolveRouteBinding() recherche le jeu.
Si le jeu n'existe pas, Laravel renvoie une erreur 404.

