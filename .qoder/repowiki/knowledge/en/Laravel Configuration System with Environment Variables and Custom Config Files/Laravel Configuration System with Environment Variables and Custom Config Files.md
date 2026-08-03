---
kind: configuration_system
name: Laravel Configuration System with Environment Variables and Custom Config Files
category: configuration_system
scope:
    - '**'
source_files:
    - .env.example
    - config/app.php
    - config/sso.php
    - config/inotekda.php
    - config/database.php
    - config/services.php
    - config/filesystems.php
    - bootstrap/app.php
    - app/Models/AppSetting.php
    - compose.yaml
---

## Configuration Architecture

This application uses **Laravel's standard configuration system** with a three-layer approach:

1. **Environment variables** (`.env` file) for secrets and environment-specific values
2. **PHP config files** in `config/` directory that read from env vars with defaults
3. **Database-backed settings** via `AppSetting` model for runtime-modifiable configuration

### Core Configuration Layers

#### 1. Environment Variables (.env)
The `.env.example` file defines all required environment variables including:
- Application identity (`APP_NAME`, `APP_URL`, `APP_ENV`)
- Database credentials (`DB_CONNECTION`, `DB_HOST`, `DB_DATABASE`, etc.)
- Service credentials (`MAPBOX_TOKEN`, `GOOGLE_MAPS_API_KEY`, AWS keys)
- Session/cache/queue drivers
- Logging configuration

The `.env` file is gitignored; `.env.example` serves as the template.

#### 2. PHP Config Files
All configuration lives in `config/*.php` files returning associative arrays. Key patterns:

- **Standard Laravel configs**: `app.php`, `database.php`, `auth.php`, `cache.php`, `filesystems.php`, `mail.php`, `queue.php`, `session.php`, `logging.php`, `livewire.php`
- **Custom domain configs**:
  - `config/sso.php` — SSO integration settings (JWT secret, master URL, app slug)
  - `config/inotekda.php` — Domain-specific static data (OPD list, supporting document definitions with mandatory flags)
  - `config/services.php` — Third-party service credentials (Mapbox, Google Maps, AWS SES)
  - `config/activitylog.php` — Activity logging package configuration
  - `config/filepond.php` — File upload component settings

All config values use `env('KEY', default)` pattern for fallback safety.

#### 3. Database-Backed Settings
The `AppSetting` model provides runtime-configurable key-value pairs stored in the `app_settings` table:
- `getValue($key, $default)` — retrieve setting by key
- `setValue($key, $value)` — persist setting
- `scoringMode()` — example accessor for scoring mode ('custom' or 'category')

This enables admin users to toggle features without redeployment.

### Bootstrap Configuration

`bootstrap/app.php` uses Laravel 11's fluent `Application::configure()` API to register:
- Web routes, console commands, health check endpoint
- Rate limiter for login attempts (5/minute per email+IP)
- CSRF token exceptions for SSO callback endpoint

### Docker/Container Configuration

`compose.yaml` defines three services:
- `inotekda` — PHP/Laravel app on port 8003
- `mysql` — MySQL 8.0 database with volume persistence
- `inotekda-vite` — Node.js Vite dev server on port 5174

Environment variables flow from `.env` into container configs via `${VAR:-default}` syntax.

### Configuration Access Patterns

Code accesses configuration via:
- `config('app.name')` — dot-notation access to config arrays
- `env('APP_NAME')` — direct env var access (only in config files, not application code)
- `AppSetting::getValue('key')` — database-backed settings

Examples found:
- `config('sso.secret')` — JWT verification key in SsoController
- `config('inotekda.opds')` — OPD list in seeders and views
- `config('services.google.maps_api_key')` — Google Maps API key in controllers

### Rules for Developers

1. **Never call `env()` outside config files** — use `config()` helpers instead, since `env()` returns null when config is cached
2. **Add new config keys to `.env.example`** — keep the template synchronized with actual `.env` requirements
3. **Use custom config files for domain constants** — follow the pattern of `config/inotekda.php` for static lists and business rules
4. **Use `AppSetting` for admin-toggles** — store user-modifiable settings in the database, not in `.env`
5. **SSO secrets must match Master Web** — `SSO_SECRET` in `.env` must be identical to the Master Web portal's secret for JWT verification
6. **Sensitive values belong in `.env` only** — never commit `.env`; use `config/sso.php` and `config/services.php` as intermediaries
7. **Config caching in production** — run `php artisan config:cache` after deployment; this makes `env()` calls return null outside config files
