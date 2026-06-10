# CRMPlus — Laravel 12

Application CRM convertie depuis Next.js vers Laravel 12 avec Blade, MySQL et authentification complète.

## Prérequis (WSL)

- PHP 8.4+
- Composer 2.x
- MySQL 8+
- Node.js 20+ (pour les assets Vite)

## Installation

```bash
cd crmplus
cp .env.example .env
```

Configurez MySQL dans `.env` :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=crmplus
DB_USERNAME=root
DB_PASSWORD=
```

Puis :

```bash
composer install
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan storage:link
php artisan serve
```

Ouvrez [http://127.0.0.1:8000](http://127.0.0.1:8000)

## Comptes de démonstration

| Email | Mot de passe | Rôle |
|-------|--------------|------|
| admin@crmplus.com | password | Admin |
| manager@crmplus.com | password | Manager |

## Correspondance Next.js → Laravel

| Next.js | Laravel |
|---------|---------|
| `app/page.tsx` (SPA) | Routes web dédiées (`/dashboard`, `/clients`, …) |
| `CRMContext` | Models Eloquent + Controllers |
| `mockData.ts` | Seeders MySQL |
| Auth simulée | Session Laravel + Register/Login/Forgot |
| `DashboardPage` | `DashboardController` + Chart.js |
| Virtual routes | `routes/web.php` |
| `ThemeContext` | Colonne `users.theme` |
| `currency.ts` | Enum `Currency` + préférence utilisateur |

## Structure

- **Models** : User, Client, Lead, Deal, Task, CrmNotification
- **Policies** : isolation des données par `user_id`
- **Services** : DashboardService, ReportService, SearchService
- **Vues Blade** : layouts, CRUD complet, calendrier, rapports
