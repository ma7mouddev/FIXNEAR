# 09 — Delivery Plan

Eight sequential phases. Do not move forward until the **Gate** passes. Every phase ends with: clean Pint output + passing `php artisan test` + Codes documentation for created/modified files + updated `Docs/Codes/index.md` registry. Execution protocol: `10`.

## Phase 0 — Setup
- Inspect the environment (`03` §1). If `artisan` is missing: `composer create-project laravel/laravel fixnear`, then move  `Docs/` into the `fixnear/` root (this is now the project root). Run `git init` and make an initial commit if no repository exists.
- Configure `.env`/`.env.example`, the MySQL `fixnear` database, and `config/fixnear.php` using values from `03` §4.
- Install: Sanctum (`install:api`), Livewire, fonts, `lang:publish`, `storage:link`.
- Write `Docs/Codes/00-laravel-base.md`, explaining the core files and folders **as they actually exist** in the generated project (verify with `ls`/`view`).
- **Gate:** `php artisan --version` · `php artisan migrate` succeeds on MySQL · `php artisan test` (default Laravel tests) passes · `git ls-files .env` is empty.

## Phase 1 — Database and Models
Enums · four migrations (+ users modification) · Models (fillable/casts/relationships/scopes) · Factories · `CategorySeeder` · `AdminSeeder` · `DatabaseSeeder` · `Model::preventLazyLoading`.
- **Tests:** Model relationships, casts, `ReportStatus::canTransitionTo` (all 16 pairs), seeders (6 categories, admin, failure without password = SEC-35), `scopeFilter` + SEC-30, SEC-37.
- **Gate:** `migrate:fresh --seed` succeeds twice in a row on MySQL (idempotent) + all tests pass.

## Phase 2 — Core (Policy / Actions / Rules / Limiters)
`ReportPolicy` · `ReportRules` · `StoreReport/UpdateReport/DeleteReport/ChangeReportStatus` · `EnsureUserIsAdmin` (alias `admin`) · RateLimiters · `shouldRenderJsonWhen` · `Password` defaults.
- **Tests:** Policy (every ability × every role × every status), direct Action tests: SEC-22, 23, 24, 25 (simulate transaction rollback on failure). `lockForUpdate` is not tested on SQLite; document this limitation.
- **Gate:** All Policy/Action tests pass.

## Phase 3 — API
Resources · Requests · V1 Controllers · `api/v1` routes · token expiration.
- **Feature tests:** SEC-01–06, 07–11, 14–18, 19–21, 26–27, 34 (API) + scenarios in `07` §6 + JSON shape/pagination + 404 for nonexistent IDs.
- **Postman file:** complete collection + environment.
- **Gate:** API tests pass · positive and negative Postman requests return the expected codes (one manual check or `newman` if already available, without installing extra packages).

## Phase 4 — Web: Identity, Layout, and Authentication
Tokens + fonts + `layouts` + core components + `Web\\AuthController` + Login/Register + `SecurityHeaders` + `lang/ar/validation.php` + `fixnear.php` + error pages + `Web\\HomeController` (no statistics).
- **Tests:** F-01..F-03 · SEC-02(web), 03(web), 36 · SEC-29 (`_token` presence) · SEC-33 · pages return 200 · role-based redirects.
- **Gate:** `npm run build` succeeds · tests pass · Design QA (`08` §7) on both pages.

## Phase 5 — Web: Citizen Reports
`ReportFilters` · `ReportForm` · index/show/create/edit/my-reports pages · deletion (Alpine confirm) · Timeline · rate limit.
- **Tests:** F-04..F-10 · SEC-07,08,12,13 (web/Livewire) · SEC-14,15 · SEC-16, 19, 20, 22 through Livewire · SEC-28 · SEC-30 · Empty/Validation states.
- **Gate:** tests pass + manually complete the citizen journey in a browser (create with image, edit, delete) + QA at 360px.

## Phase 6 — Web: Admin
`Web\\Admin\\ReportController` · admin table (`ReportFilters scope=admin`) · `ReportStatusManager` on report details.
- **Tests:** F-11..F-14 · SEC-09,10,11,13,23–27 through Livewire/web · SEC-34 (`admin-write`).
- **Gate:** tests pass + manually complete the admin journey (`pending→in_progress→resolved`) and verify the citizen can see the Timeline.

## Phase 7 — Hardening and Delivery
Full SEC catalog review (every item has a passing test or documented manual check) · `composer audit`/`npm audit` · manual checks in `06` §3 · `config:cache` works and no `env()` exists outside config · `npm run build` · Pint · run the demo scenario below · check Codes documentation against code · complete the file registry.
- **Final Gate (Project Definition of Done):** all `php artisan test` tests pass · `migrate:fresh --seed` succeeds · no Pint errors · no SEC item lacks evidence · every code file is documented · demo scenario succeeds.

## Demo Scenario
1. Log in as admin (Seeder account). 2. Register and log in as a citizen. 3. Create a report with an image. 4. Verify it appears in `/reports`. 5. Open its details. 6. Admin sets `in_progress` and adds a note. 7. Citizen sees status and Timeline and can no longer edit. 8. Admin sets `resolved`. 9. Attempt to change a terminal status: action unavailable/422. 10. Run the Postman collection.

## Definition of Done for Each Feature
Works locally · validation exists · server-side authorization · success and failure tested · no sensitive/debug data · no duplicated logic · documented in Codes.
