# Wijha

Portail d’information sur les voyages réalisé en équipe en **juin 2025**. L’application permet de rechercher des hôtels par ville et de consulter les exigences de visa selon le passeport et la destination.

## Technologies

PHP 8.1+, Laravel 10, Blade, JavaScript, Vite et MySQL. Les recherches externes s’appuient sur les API Zyla et MakCorps.

## Démarrage local

1. Installer les dépendances avec `composer install` et `npm ci`.
2. Copier `.env.example` vers `.env`. Créer une base MySQL et renseigner les paramètres `DB_*` dans `.env`.
3. Exécuter `php artisan key:generate` puis `php artisan migrate`.
4. Renseigner `ZYLA_API_KEY` et `MAKCORPS_API_KEY` dans `.env` pour activer les recherches externes. Le fichier `.env` est propre à chaque installation.
5. Exécuter `npm run build` puis `php artisan serve`.
