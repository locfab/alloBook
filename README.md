# Allo Book

Réseau social autour des livres : livres, auteurs, catégories, avis, notes, amis, espace utilisateur.

Application portée de **Laravel 5.2** vers **Laravel 13** (PHP 8.4), avec une stack Docker (Apache + PHP 8.4, MySQL 8).

## Démarrage rapide (Docker)

Prérequis : Docker avec le plugin Compose.

```bash
docker compose up -d --build
```

Au premier démarrage, l'entrypoint (`docker/entrypoint.sh`) fait tout seul :
copie `.env.example` vers `.env`, `composer install`, génération de `APP_KEY`, attente de MySQL,
`php artisan migrate --force`, et chargement des données de démonstration si la base est vide.
La première fois, comptez 1 à 2 minutes (installation des dépendances) : suivez avec `docker compose logs -f app`.

L'application est alors disponible sur <http://localhost:8081>.

Commandes manuelles équivalentes (si vous avez mis `AUTO_SEED=false`, ou pour repartir de zéro) :

```bash
docker compose exec app php artisan migrate --seed          # migrations + données de démo
docker compose exec app php artisan migrate:fresh --seed    # base remise à zéro
```

### Comptes de démonstration

Mot de passe commun : `password`

| Email               | Nom   |
|---------------------|-------|
| alice@example.com   | alice |
| bob@example.com     | bob   |
| carol@example.com   | carol |

Les données de démo (livres, auteurs, catégories, notes, avis) sont fictives ; alice et bob sont amis,
carol a une demande d'ami en attente vers alice.

### Tests

```bash
docker compose exec app php artisan test
```

Les tests tournent sur SQLite en mémoire (`phpunit.xml`) et ne touchent jamais la base MySQL.

### Arrêt / nettoyage

```bash
docker compose down        # arrête la stack (données MySQL conservées dans le volume dbdata)
docker compose down -v     # arrête et supprime aussi la base
```

## Configuration

- `.env` est ignoré par git ; seul `.env.example` est versionné (valeurs de démo, branchées sur `docker-compose.yml`).
- Le port MySQL n'est pas publié sur l'hôte (accessible uniquement entre conteneurs) ; le web est sur le port 8081.
- Les e-mails (réinitialisation de mot de passe) sont écrits dans `storage/logs/laravel.log` (`MAIL_MAILER=log`).

## Notes de migration

- Authentification : `laravel/ui` (`Auth::routes()`) avec les vues Blade d'origine. La déconnexion se fait désormais en `POST /logout`.
- `laravelcollective/html` n'est plus maintenu pour Laravel 13 : les formulaires sont en HTML + `@csrf` / `@method`.
- `hootlex/laravel-friendships` (Laravel 5 uniquement) est remplacé par `App\Concerns\Friendable`
  + `App\Models\Friendship` (mêmes noms de méthodes). Les groupes d'amis (jamais utilisés) ont été supprimés.
- Modèles dans `App\Models`, migrations réécrites dans le bon ordre (contraintes de clés étrangères avec suppression en cascade).
- Le middleware `noGuestRed` est conservé comme alias dans `bootstrap/app.php` (classe `NoGuestRedirection`).
- Barre de recherche du menu : toujours décorative comme dans l'original (non branchée).
