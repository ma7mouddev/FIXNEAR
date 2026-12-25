# 03 — Technology Stack

## 1. Versions
Do not pin versions in this document. Use the version produced by `composer create-project laravel/laravel fixnear` at implementation time (latest stable), or the version already installed if the project exists (`artisan` is present). If the wording/API syntax in this document differs from the installed version, follow the installed version and its official Laravel documentation, then record the deviation in `Docs/Codes/index.md` under “Deviations”. The required behavior does not change.

Before starting, run: `php -v`, `composer -V`, `node -v`, `npm -v`, `php artisan --version`. Inspect `composer.json`, the test framework (`pestphp/pest` if installed, otherwise PHPUnit), and the Tailwind version in `package.json`.

## 2. Components
| Component | Purpose |
|---|---|
| Laravel + compatible PHP | Full-Stack Monolith; `bootstrap/app.php` for middleware and exception handling |
| MySQL 8 | Development/production database (`utf8mb4`) |
| Eloquent | Models and relationships |
| Blade | All pages, layouts, and components |
| Livewire (latest compatible stable release) | The three components only (D-14) |
| Alpine.js | Small interactions (mobile menu, delete confirmation, filter toggle). If bundled with Livewire, do not install it twice. |
| Tailwind CSS | Styling through tokens (`08`) |
| Vite | Asset bundling |
| Session Auth (`web` guard) | Web authentication |
| Sanctum | API authentication (Bearer) |
| Policies + Middleware | Authorization |
| Form Requests + API Resources | Validation and responses |
| PHPUnit or Pest | Use whichever test framework is already installed |
| Laravel Pint | Code formatting (included with the project) |
| Postman | Collection + environment under `postman/` |
| `@fontsource/ibm-plex-sans-arabic`, `@fontsource/manrope`, `@fontsource/ibm-plex-mono` | Local fonts. If IBM Plex Sans Arabic is unavailable, use `@fontsource/noto-sans-arabic`. |

**Prohibited:** React, Vue, Inertia, a separate frontend, Starter Kits, generic Repository/Interface/DTO layers, packages not listed here unless a documented necessity exists, and CDN-hosted fonts/scripts.

## 3. Commands (Verify Against the Installed Version Before Running)
```bash
composer create-project laravel/laravel fixnear        # only if artisan does not exist
cd fixnear
php artisan install:api                                # Sanctum + routes/api.php (check --help for options)
composer require livewire/livewire
npm install
npm install @fontsource/ibm-plex-sans-arabic @fontsource/manrope @fontsource/ibm-plex-mono
php artisan lang:publish                               # then create lang/ar
php artisan storage:link
php artisan migrate --seed
composer run dev   # or: php artisan serve + npm run dev
php artisan test
./vendor/bin/pint
```
After `install:api`, verify that `User` uses `HasApiTokens`, the `personal_access_tokens` migration exists, and `routes/api.php` is registered in `bootstrap/app.php`.

## 4. Required Configuration
**`.env` / `.env.example`** (secret values must be blank in `.example`):
```env
APP_NAME=FixNear
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
APP_LOCALE=ar
APP_FALLBACK_LOCALE=ar
APP_FAKER_LOCALE=ar_SA
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fixnear
DB_USERNAME=
DB_PASSWORD=
SESSION_DRIVER=database
SESSION_SECURE_COOKIE=false   # true in production
ADMIN_EMAIL=admin@fixnear.local
ADMIN_PASSWORD=               # strong local value; never commit it
```
**`config/fixnear.php`** (the only place that reads application-specific values through `env()`, because `env()` returns null outside config when `config:cache` is used):
`admin_email`, `admin_password`, `display_timezone` (`Africa/Cairo`), `image_max_kb` (2048), `image_mimes` (`jpg,jpeg,png,webp`), `per_page_default` (10), `per_page_max` (20), `home_latest_count` (6).

**Sanctum:** `expiration` = 10080 minutes (7 days). **Session:** `http_only=true`, `same_site=lax`, `secure` from environment. **Livewire:** `temporary_file_upload.rules` must enforce image, `mimes:jpg,jpeg,png,webp`, and `max:` from `image_max_kb`, because the default is much larger. Check the installed version's configuration.

## 5. Testing
Use the project's default `phpunit.xml` test database (usually in-memory SQLite) with `RefreshDatabase`. Run `php artisan migrate:fresh --seed` against MySQL as a smoke test at the end of every phase that touches the database. Do not change migration columns to accommodate SQLite.
