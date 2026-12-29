# Location de voitures

Projet 02, Programmation PHP et Framework. Application Laravel pour une agence de location.

## Installation

Il faut PHP 8.3 ou plus, Composer et MySQL (XAMPP).

1. Dans phpMyAdmin, créer une base de données `location_voitures`, puis y importer `database/location_voitures.sql`.
2. Mettre le bon port MySQL dans `config/database.php` (3306 sur la plupart des PC).
3. Dans le dossier du projet :

```
composer install
php artisan serve --host=localhost
```

4. Ouvrir http://localhost:8000

Pour remettre les données de départ : importer à nouveau `database/location_voitures.sql`.

## Où trouver quoi

| Fichier | Rôle |
|---|---|
| `routes/web.php` | les adresses des pages |
| `routes/api.php` | l'API REST |
| `app/Controllers` | ce que fait chaque page |
| `app/Models` | une classe par table |
| `resources/views` | les pages HTML |
| `public/style.css` | le style des pages |
| `public/reservation.js` | les voitures libres et le prix, en JavaScript |
| `database` | les tables et les données de départ |

## API

- `GET /api/voitures` : toutes les voitures
- `GET /api/voitures?debut=2027-01-10&fin=2027-01-15` : les voitures libres entre ces dates
- `GET /api/voitures/1` : une voiture
