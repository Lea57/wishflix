## TP 1 - Installation et architecture Laravel

**Question 1**
L'URL définie est /
Elle retourne la vue welcome grâce à return view('welcome');.
Le fichier qui contient cette vue est resources/views/welcome.blade.php.

**Question 2** 
Les valeurs sont : 
APP_ENV=local
DB_CONNECTION=mariadb
SESSION_DRIVER=database

**Question 3**
Les services définis sont laravel.test, mariadb, redis. 
laravel.test sert la page `http://localhost`; on peut le voir grâce au port 80.
La base de données est exposée sur le port 3306.

**Question 4**
Il y a 3 fichiers dans `database/migrations/` que j'ai vus avec la commande ls.
Il crée les tables : users, cache et jobs, et il s'exécute bien avec la commande `./vendor/bin/sail artisan migrate:status`

**Question 5**
Le premier fichier chargé est maintenance.php. 
Et il appartient au dossier `/../storage/framework/maintenance.php`
 
**Question 6**
Les fichiers de route déclarés sont web.php et console.php.
L'URL de health est /up. 

**Question 7**
Il existe 4 routes. On retrouve bien l'URL /up dans la dernière ligne. 

**Question 8**
La ligne qui définit name est 'name' => env('APP_NAME', 'Laravel'). Elle utilise la fonction env() pour lire la valeur. Si APP_NAME est absente du fichier .env, Laravel utilisera la valeur par défaut.

### Séance 1 - Sous le capot

**Question 9** 
Il contient le modèle User.php.Il correspond à la table users. Laravel fait automatiquement le lien en transforme automatiquement User en users

**Question 10**
Il ne contient qu'un seul fichier Controller.php. Non, il n'est pas utilisé par la route / qu'on peut vérifier avec la commande ./vendor/bin/sail artisan route:list. 
La route produit une réponse grâce à une fonction définie dans routes/web.php, qui retourne la vue welcome.

**Question 11**
Le .env figure dans le .gitignore parce que c'est un fichier sensible et qu'il contient des informations secrètes et locales. 
Le .env.example ne contient aucune donnée sensible ; il sert juste d'exemple. 
Le dossier vendor/ figure car il contient toutes les dépendances Composer. 
Pour que mon collègue clone mon dépôt, il doit utiliser composer install pour reconstituer le dossier. 

**Question 12** 
Cela évite la fuite d'informations confidentielles et réduit les risques d'attaque.

## TP 2 - Routing, contrôleurs et Blade
### Séance 2 — Sous le capot

**Question 1** 
La ligne `{{ $game['title'] }}` est devenue <?php echo e($game['title']); ?> dans le fichier compilé.

**Question 2** 
Quand on recherche @forelse, on ne trouve pas, car le fichier compilé est devenu du PHP.  @forelse a été transformée en foreach : <?php $__empty_1 = true; $__currentLoopData = $games; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $game): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

**Question 3** 
La fonction `e()` de Laravel renvoie `htmlspecialchars()`.

**Question 4** 
Avec {{ $game['title'] }}, le code JavaScript s'affiche comme du texte et ne s'exécute pas. Avec {!! $game['title'] !!}, le script s'exécute et affiche une fenêtre d'alerte « XSS »

**Question 5**  
Après avoir exécuté php artisan view:clear, le dossier storage/framework/views/ devient vide. Lorsque je recharge la page d'accueil, Laravel recrée automatiquement les fichiers PHP compilés. Laravel compile les vues Blade à la demande, lorsqu'une page est consultée.

**Question 6** 
Le mot-clé utilisé à la place de class est trait. La méthode whereNumber() utilise l'expression régulière [0-9]+, qui signifie qu'il faut au moins un chiffre.

**Question 7** 
La méthode assignExpressionToParameters() appelle finalement where() et associe le paramètre id [0-9]+ afin d'autoriser uniquement les chiffres.

**Question 8** 
Le mot-clé `use` apparaît dans la classe `Route`. Il permet d'intégrer le trait `CreatesRegularExpressionRouteConstraints` dans cette classe.

**Question 9** 
La méthode `where()` range la contrainte dans la propriété `$this->wheres`.

**Question 10** 

**Question 11** 
whereNumber permet déjà de vérifier qu'il ne contient que des chiffres.

**Question 12** 
abort() délègue le traitement de l'erreur à la méthode abort() de l'application Laravel (app()).

**Question 13** 
Si le code vaut 404, la méthode lance une exception NotFoundHttpException, sinon elle lance une exception HttpException.

**Question 14** 
Il enregistre les chemins des vues d'erreur, puis cherche une vue qui correspond au code d'erreur. Pour l'erreur 404, le nom de vue correspond à errors::404.

**Question 15** 
Si errors::404 n’existe pas, Laravel essaie la vue errors::4xx. Si elle n’existe pas non plus, il n’utilise aucune vue personnalisée.

**Question 16** 
Les dossiers sont cherchés dans cet ordre : resources/views/errors.
Notre resources/views/errors/404.blade.php est le premier à être trouvé, donc prioritaire.

**Question 17** 
Trouvé avec grep -rn "The route %s could not be found" vendor/laravel/framework/src/Illuminate/Routing/
La méthode handleMatchedRoute() du fichier AbstractRouteCollection.php lance une NotFoundHttpException.

**Question 19** 
Quand on appelle abort(404), Laravel utilise la méthode abort() dans helpers.php, puis celle de l'application. Elle déclenche une exception NotFoundHttpException. Laravel cherche ensuite la vue errors::404 dans RegisterErrorViewPaths.php. Il trouve notre fichier resources/views/errors/404.blade.php et affiche notre page 404 WishFlix.

## TP 3 - Eloquent : modèles, relations et seeders

### Séance 3 - Sous le capot

**Question 1** 
\vendor\laravel\framework\src\Illuminate\Database\Eloquent -> methode getTable
Le return de la méthode getTable est  return $this->table ?? Str::snake(Str::pluralStudly(class_basename($this)));
L'expression $this->table ?? ... signifie que si je définis un nom de table personnalisé ($table) dans mon modèle, Laravel l'utilise ; sinon, il génère automatiquement le nom de la table à partir du nom de ma classe.

**Question 2** 
> class_basename(App\Models\Game::class)
= "Game"

> \Illuminate\Support\Str::pluralStudly('Game')
= "Games"

> \Illuminate\Support\Str::snake('Games')
= "games"

> (new App\Models\Game)->getTable()
= "games"

**Question 3** 
Prédiction
>  
class_basename(App\Models\GameReview::class)
= "GameReview"

> \Illuminate\Support\Str::pluralStudly('GameReview')
="GameReviews"

> \Illuminate\Support\Str::snake('GameReviews')
= "gamesreviews"

> (new App\Models\GameReview)->getTable()
= "gamesreviews"

Résultat vérifié : 
> class_basename(App\Models\GameReview::class)
= "GameReview"

> \Illuminate\Support\Str::pluralStudly('GameReview')
= "GameReviews"

> \Illuminate\Support\Str::snake('GameReviews')
= "game_reviews"

> (new App\Models\GameReview)->getTable()
Error  Class "App\Models\GameReview" not found.

Mes prédictions ne sont pas exactement les mêmes que les résultats. 

**Question 4** 



**Question 5** 
`\vendor\laravel\framework\src\Illuminate\Database\Eloquent\Concerns` -> methode balongsToMany
Quand on arrive à is_null($table), la fonction renvoie $table = $this->joiningTable($related, $instance);donc la méthode joiningTable est appelée quand Laravel ne reçoit pas le nom de la table.

**Question 6**
`\vendor\laravel\framework\src\Illuminate\Database\Eloquent\Concerns` -> methode joiningTable
Les deux morceaux empilés sont sont 'platform' et 'game'.

**Question 7**
`\vendor\laravel\framework\src\Illuminate\Database\Eloquent\Concerns` -> methode joiningTable
sort($segments) permet de trier dans l'ordre croissant ce qui est dans le $segments
strtolower(implode('_',$segments)) permet d'assembler les éléments du tableau $segments avec des tirets du bas (_) puis convertit le résultat en minuscule

**Question 8**
Avant le sort : ['game', 'platform']
Après le sort : ['game', 'platform'] (trié par ordre alphabétique).
Le tri garantit que peu importe le modèle de départ, Laravel obtiendra toujours le même nom de table (game_platform) au lieu d'en chercher deux différentes.

**Question 9**
> (new App\Models\Game)->joiningTable(App\Models\Platform::class)
= "game_platform"

**Question 10**
La convention attendra le nom de table pivot "game_user"

**Question 11**
`\vendor\laravel\framework\src\Illuminate\Database\Eloquent` -> methode _get
Game n'a pas besoin de public $title car PHP appelle automatiquement la méthode __get() lorsqu'on tente de lire une propriété qui n'existe pas
La méthode _get redirige la lecture vers $this->getAttribute($key)

**Question 12**
`\vendor\laravel\framework\src\Illuminate\Database\Eloquent\Concerns\HasAttributes.php` -> methode getAtttibute
C'est le if ($this->hasAttribute($key)) {
return $this->getAttributeValue($key);} qui traite le cas "colonne" du cas "relation". La méthode appelée dans chacun des deux cas est getAttributeValue.

**Question 13**

**Question 14**
`\vendor\laravel\framework\src\Illuminate\Database\Eloquent\Concerns\HasAttributes.php` -> methode getRelationshipFromMethod
Quand la vue lit $game->category, la ligne $relation = $this->$method(); appelle directement la méthode category() de mon modèle Game.

**Question 15**
`\vendor\laravel\framework\src\Illuminate\Database\Eloquent\Concerns\HasAttributes.php` -> methode getRelationshipFromMethod
L'exception est LogicException
Le message d'erreur est '%s::%s must return a relationship instance, but "null" was returned. Was the "return" keyword used?'

**Question 16**
Avant la lecture de category relationLoaded revoir false
Après la lecture de category relationLoaded revoir true
En lisant $g->category, on la mis en mémoire grâce à la ligne $this->setRelation($method, $results);

**Question 17**
Nombre de requêtes : 2 
Lors de la première lecture, on a mis la catégorie en mémoire dans l'objet. Lors de la deuxième lecture, il lit directement le résultat déjà en cache sans interroger la base de données.

**Question 18**
1 requête pour récupérer tous les jeux (Game::all()) et puis 20 requêtes (1 par jeu dans la boucle) pour récupérer la catégorie de chaque jeu ($game->category). Ce qui fait un total de 21 requêtes en SQL.

**Question 19**
Quand la vue lit $game->category, PHP appelle la méthode magique __get('category') qui redirige vers getAttribute('category'). Comme ce n'est pas une colonne mais une méthode du modèle, Laravel passe par getRelationValue() puis getRelationshipFromMethod() pour exécuter votre méthode category(). Une requête SQL (SELECT * FROM categories...) est alors lancée pour récupérer la catégorie correspondante. Enfin, Laravel garde cette catégorie en mémoire grâce à setRelation() pour ne pas refaire la requête si on la relit plus tard, et la vue affiche son nom.


## TP 4 - Requêtes Eloquent et optimisation

### Séance 4 - N+1 

**Étape A3.3** - Le nombre de requêtes de la page d’accueil est de 27 requêtes avec 17 doublons et 10 uniques.
Le SQL qui se répète est : 
select * from `categories` where `categories`.`id` = ? limit 1

**Étape A4.3** - Le nombre de requêtes après rechargement est de 17 requêtes avec 6 doublons et 10 uniques.
L'ajout de with('category') a remplacé les multiples requêtes par une seule requête SQL globale.

### Séance 4 - Sous le capot

**Question 1**

`Illuminate/Database/Eloquent/Builder.php` -> use BuildsQueries 
`Illuminate/Database/Concerns/BuildsQueries.php` → use Conditionable

Eloquent/Builder.php -> 
Database/Concerns/BuildsQueries.php
-> Support/Traits/Conditionable.php
Trait Conditionable : contient when() et unless()

**Question 2**
Lorsque la valeur passée à when() est falsy, la méthode renvoie $this. Cela permet de continuer à chaîner les méthodes Laravel sans provoquer d'erreur. La chaîne ->when(null, ...)->orderByDesc(...) fonctionne car when() renvoie toujours le constructeur de requête.

**Question 3**
La closure reçoit deux arguments : l'objet de requête $query et la valeur $id transmise à when(). Si la closure ne renvoie rien, Laravel renvoie automatiquement $this grâce à l'opérateur ??. Cela permet de conserver le chaînage des méthodes.

**Question 4**
Prédiction :
La requête SQL contient uniquement la condition featured = ?

Résultat :
> Game::where('featured', true)->when(null, fn ($q) => $q->where('rating', '>', 9))->toSql();
= "select * from `games` where `featured` = ?"

**Question 5**
`vendor/laravel/framework/src/Illuminate/Database/Eloquent/Builder.php `-> paginate

Les trois méthodes sont : 
- Paginator::resolveCurrentPage()	Récupère le numéro de la page demandée dans l'URL.
- getCountForPagination()	Calcule le nombre total de résultats correspondant à la requête.
- forPage() : Limite les résultats à la page demandée en calculant la limite et le décalage SQL.

**Question 6**
L'exécution de Game::paginate(5) effectue deux requêtes SQL.
- La première utilise COUNT(*) pour compter le nombre total de jeux dans la base de données.
- La deuxième récupère les cinq jeux de la page demandée grâce aux clauses LIMIT et OFFSET.

Le nombre de requêtes obtenu avec count(DB::getQueryLog()) est de 2.

**Question 7**
`vendor/laravel/framework/src/Illuminate/Database/Query/Builder.php` -> forPage

Pour la page 3 avec 5 jeux par page, forPage() calcule une limite de 5 et un décalage de 10. La requête SQL récupère donc 5 jeux après avoir ignoré les 10 premiers résultats.

**Question 8**
> $p->total();
= 6

>  $p->currentPage();
= 1

> $p->lastPage();
= 2

>  $p->perPage();
= 5

> get_class($p)
= Illuminate\Pagination\LengthAwarePaginator {
    #currentPathResolver (static): Closure() {#225 …3},
    #currentPageResolver (static): Closure($pageName = 'page') {#226 …3},
    #queryStringResolver (static): Closure() {#227 …3},
    #viewFactoryResolver (static): Closure() {#224 …3},
    +defaultView (static): "pagination::tailwind",
    +defaultSimpleView (static): "pagination::simple-tailwind",
  }

Le nom de la classe de $p retourner un Illuminate\Pagination\LengthAwarePaginator

**Question 9**
Lorsque l'utilisateur demande la page 2 dans son navigateur, Laravel récupère le numéro de page grâce à resolveCurrentPage(). Ensuite, paginate() effectue une première requête SQL pour compter le nombre total de jeux disponibles. Il effectue une deuxième requête pour récupérer les cinq jeux correspondant à la page demandée. Enfin, Laravel retourne un objet LengthAwarePaginator qui permet à la vue d'afficher les jeux ainsi que les liens permettant de naviguer entre les différentes pages.

## TP 5 - Formulaires, validation et Form Requests

### Séance 5 - Sous le capot 

**C1 — Qui refuse la requête sans jeton ?**
GET passe sans vérification car il ne modifie pas les données. Les autres requêtes doivent avoir un jeton valide. Le jeton est récupéré dans la session.

**C2 - Comment _method=PUT devient un PUT ?**
_method fonctionne avec POST si le remplacement est activé. Avec GET, _method=DELETE ne fonctionne pas.

**C3 — Comment {game} devient un Game ?** 
Laravel reconnaît Game $game grâce au type du paramètre.resolveRouteBinding() recherche le jeu.
Si le jeu n'existe pas, Laravel renvoie une erreur 404.

## TP 6 - Authentification et sécurité

### Séance 6 — Sous le capot

**C1 — Qui vous renvoie vers /login ?**
`vendor/laravel/framework/src/Illuminate/Auth/Middleware/Authenticate.php` → handle() → authenticate() → unauthenticated()
`vendor/laravel/framework/src/Illuminate/Foundation/Exceptions/Handler.php` → unauthenticated()

Le middleware lance une Illuminate\Auth\AuthenticationException.
C'est la méthode unauthenticated() d'Illuminate\Foundation\Exceptions\Handler qui exécute redirect()->guest($exception->redirectTo($request) ?? route('login'))
Elle s'appelle login car c'est appelé par défaut. 

Si $request->expectsJson() est vrai, la méthode renvoie une réponse JSON ['message' => $exception->getMessage()] avec le code HTTP 401

**C2 — Comment Auth::attempt() vérifie le mot de passe ?**
`vendor/laravel/framework/src/Illuminate/Auth/SessionGuard.php` → `attempt()` → `hasValidCredentials()`
`vendor/laravel/framework/src/Illuminate/Auth/EloquentUserProvider.php` → `validateCredentials()`

Ordre des opérations :
 1. attempt() cherche d'abord l'utilisateur en base de données via $this->provider->retrieveByCredentials($credentials).
  2. Seulement si un utilisateur est trouvé, il vérifie ensuite le mot de passe via $this->hasValidCredentials($user, $credentials).



**C3 — Où la valeur liée quitte-t-elle le SQL ?**
`Illuminate/Database/Connection.php` ->select() -> bindValues()
Le texte SQL est envoyé lors de prepare(), et les valeurs sont envoyées après, au moment de execute(). 
C'est la classe native PDO (via PDOStatement).
L'apostrophe est bloquée car  qu'elle est envoyée comme une simple donnée et non comme du code SQL à exécuter.
