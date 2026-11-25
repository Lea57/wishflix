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
