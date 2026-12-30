# Laravel Multitenant

A multi-tenant Laravel application: every organisation (tenant) gets its own domain and its own database, while a central staff team manages all tenants from one admin area.

## Stack

- Laravel 13, PHP 8.5
- [spatie/laravel-multitenancy](https://github.com/spatie/laravel-multitenancy): one database per tenant
- [Laravel Fortify](https://laravel.com/docs/fortify): authentication for staff and tenant users
- TiDB Cloud (MySQL compatible, TLS required)
- Docker ([serversideup/php](https://serversideup.net/open-source/docker-php/) nginx + PHP-FPM), deployed on Render

## Architecture

|            | Landlord database                                                              | Tenant databases                         |
| ---------- | ------------------------------------------------------------------------------ | ---------------------------------------- |
| Contents   | `tenants`, `staff`, `staff_tenant`, `themes`, `layouts`, sessions, cache, jobs | `users`, `password_reset_tokens`         |
| Connection | `landlord`                                                                     | `tenant` (database switched per request) |
| Migrations | `database/migrations/landlord`                                                 | `database/migrations/tenant`             |

- **Main domain** (`ADMIN_DOMAIN`): public landing page and the staff area under `/admin`.
- **Tenant domains** (`tenants.domain`): the tenant's portal. Unknown hosts return 404.
- The tenant is found by domain before routing. `App\Multitenancy\SwitchFortifyToTenantTask` then points authentication and Fortify at tenant users, so the same Fortify routes serve staff (`/admin/login`) and tenant users (`/login`).

## Features

### Staff (landlord)

- Log in, password reset, profile and password update (`/admin`).
- Roles on `staff.role`: **admin** (access to all tenants), **manager** and **support** (only tenants assigned in `staff_tenant`).
- Tenant management (`/admin/tenants`): list, show and update. Admins and managers can change a tenant's theme and layout, with a live preview; support can only view.

### Tenant users

- Log in, password reset, profile and password update on the tenant's domain.
- Roles on `users.role`: **admin**, **employee**, **client** (default). The role is not mass assignable.

### Appearance

- **Light / dark mode** per staff member and user (`theme` column, default `dark`), switched instantly and remembered in `localStorage`.
- **Themes** (`themes` table): shared colour palettes for light and dark mode (Emerald, Rose, Amber, Ocean, or custom). A tenant without a theme uses the default colours. Colours are validated as `#rrggbb` (`App\Casts\HexColor`).
- **Layouts** (`layouts` table): nine navigation layouts, five sidebars and four top bars, in `resources/views/tenant/layouts/nav`. A tenant without a valid layout falls back to the first active one. Static previews: `/sidebar-previews/index.html`.

## Local development

Requirements: Docker, PHP 8.5 and Composer (for running `artisan` locally), a TiDB Cloud cluster.

1. Copy the environment file and fill in the database credentials:
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```
    ```dotenv
    ADMIN_DOMAIN=localhost
    DB_CONNECTION=landlord
    DB_HOST=gateway01.<region>.prod.aws.tidbcloud.com
    DB_PORT=4000
    DB_DATABASE=<landlord database>
    DB_USERNAME=<prefix>.root
    DB_PASSWORD=<password>
    MYSQL_ATTR_SSL_CA=/etc/ssl/cert.pem   # macOS; /etc/ssl/certs/ca-certificates.crt on Linux
    ```
2. Install dependencies and start the app on http://localhost:8085:
    ```bash
    composer install
    docker compose up -d --build
    ```
    `docker-compose.override.yml` mounts the project into the container, so code changes apply without a rebuild. To run the production image only: `docker compose -f docker-compose.yml up --build`.
3. Migrate and seed the landlord database (creates `staff@example.com` / `password`, admin):
    ```bash
    php artisan migrate --seed
    ```

Tenant domains like `tenant1.localhost` resolve to your machine, so they work locally on port 8085.

## Tenants

Spatie does not create databases. To add a tenant:

```bash
# 1. Create the database in TiDB Cloud, e.g. tenant_3
# 2. Create the tenant record
php artisan tinker --execute='App\Models\Tenant::create(["name" => "Tenant 3", "domain" => "tenant3.localhost", "database" => "tenant_3"]);'
# 3. Run the tenant migrations (for all tenants)
php artisan tenants:artisan "migrate --path=database/migrations/tenant --database=tenant"
```

Theme and layout are then set in the staff area under **Tenants → Update tenant**.

## Deployment (Render)

The app runs as a Docker web service (`Dockerfile`, `render.yaml`). On start the container migrates the **landlord** database and caches config, routes and views. Tenant migrations are not run automatically.

Environment variables to set on Render (without quotes):

| Key                                                    | Value                                            |
| ------------------------------------------------------ | ------------------------------------------------ |
| `APP_KEY`                                              | output of `php artisan key:generate --show`      |
| `APP_URL`                                              | `https://<service>.onrender.com` or your domain  |
| `ADMIN_DOMAIN`                                         | host of the main domain only, e.g. `example.com` |
| `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | TiDB Cloud credentials                           |
| `MYSQL_ATTR_SSL_CA`                                    | `/etc/ssl/certs/ca-certificates.crt`             |

`render.yaml` sets the rest (`DB_CONNECTION=landlord`, `DB_PORT=4000`, database sessions, cache and queue). Leave `SESSION_DOMAIN` empty so sessions are not shared between the main domain and tenant domains. Tenant subdomains need a custom (wildcard) domain; a Render service has only one `onrender.com` address.

## Project structure

| Path                                                                               | Purpose                                                               |
| ---------------------------------------------------------------------------------- | --------------------------------------------------------------------- |
| `app/Models/Tenant.php`, `Staff.php`, `User.php`, `Theme.php`, `Layout.php`        | Models (tenant users live in the tenant database)                     |
| `app/Http/Controllers/Admin/TenantController.php`, `app/Policies/TenantPolicy.php` | Tenant management in the staff area                                   |
| `app/Multitenancy/SwitchFortifyToTenantTask.php`                                   | Switches auth and Fortify to tenant users on tenant domains           |
| `app/Navigation/TenantNavigation.php`                                              | Menu shared by all tenant layouts                                     |
| `routes/web.php`                                                                   | Main domain routes and tenant routes, Fortify routes loaded per guard |
| `resources/views/staff`                                                            | Staff area: welcome page, auth, dashboard, tenants                    |
| `resources/views/tenant`                                                           | Tenant portal: welcome page, auth, dashboard, profile, layouts        |
| `resources/views/partials`                                                         | Shared styles, theme switch, tenant theme variables                   |
| `public/sidebar-previews`                                                          | Static previews of the nine layouts                                   |
