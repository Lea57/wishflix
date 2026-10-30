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

12- Cela évite la fuite d'informations confidentielles et réduit les risques d'attaque.


