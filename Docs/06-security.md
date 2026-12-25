# 06 — Security

Every item consists of a control and a test. Do not close a phase until its related SEC tests pass (see `09`).

## 1. Controls
| Threat | Control | Location |
|---|---|---|
| Authentication (web) | Session guard; `session()->regenerate()` on login; `invalidate()+regenerateToken()` on POST logout; generic error; `login` throttle | `Web\\AuthController` |
| Authentication (API) | Sanctum Bearer; 7-day `expiration`; logout deletes `currentAccessToken()`; token returned only once on login/register | `Api\\V1\\AuthController` |
| Passwords | Default `Hash` (cast `hashed`); `Password::min(8)->letters()->numbers()`; never log, return, or include in a Resource | Requests/Models |
| Authorization | `ReportPolicy` + `admin` middleware; always enforced server-side. Hiding buttons does not count. | Controllers/Livewire |
| IDOR | Never accept `user_id` from input; owner comes from `$request->user()`; “My Reports” queries `user->reports()`; edit/delete use Policy; sensitive Livewire properties use `#[Locked]` and reload from DB | All layers |
| Role escalation | `role` is not in `$fillable` or any Request; admin is Seeder-only; role is read from DB on every request (not token abilities) | Models/Seeder |
| Mass assignment | Narrow `$fillable`; use only `$request->validated()`; explicitly assign `status`/`user_id`/`admin_id` | Models/Actions |
| CSRF | Default Laravel web middleware; `@csrf` in every form; Livewire protects automatically; API uses Bearer without cookies, so no CSRF | web group |
| XSS | Use `{{ }}` only; `{!! !!}` is **forbidden** except for hard-coded content; no `@php echo`; render descriptions with `whitespace-pre-line`; JSON is never executed | Views |
| SQL Injection | Eloquent/Query Builder bindings; no input in `whereRaw/DB::raw`; escape `% _` in LIKE | `Report::scopeFilter` |
| Validation | Every body/query/route input has rules for type, length, `exists`, `in`, `Rule::enum`; pagination `per_page` 1–20 | Requests/ReportRules |
| Rate limiting | `login` 5/min (email+IP) · `register` 5/min (IP) · `api` 60/min (user or IP) · `reports-write` 10/min (user) · `admin-write` 30/min (user) → 429 | `AppServiceProvider` + routes |
| API protection | `auth:sanctum` + `throttle` + always JSON + no exception disclosure + no open CORS (do not enable cross-origin access; it is not needed) | `bootstrap/app.php` |
| Image uploads | `image|mimes:jpg,jpeg,png,webp|max:2048` (inspect file content, not extension); reject SVG; same restrictions for Livewire temporary uploads | `ReportRules`, config |
| Filenames | `store('reports','public')` generates a random name; original name is neither used nor stored | `StoreReport` |
| Uploaded-file execution | Store only under `storage/app/public/reports`; on production servers, prevent PHP execution in `storage`/`public/storage`; document root must be `public/` | Deployment |
| Atomic status changes | `DB::transaction` + `lockForUpdate` for status and history update | `ChangeReportStatus` |
| Secrets | `.env` in `.gitignore`; `.env.example` has no secrets; no `env()` outside `config/`; production uses `APP_DEBUG=false` and `SESSION_SECURE_COOKIE=true`; never log tokens/passwords or print `Authorization` | Config |
| Headers | `X-Content-Type-Options: nosniff`, `X-Frame-Options: DENY`, `Referrer-Policy: strict-origin-when-cross-origin`, restrictive `Permissions-Policy`, and `Strict-Transport-Security` when `APP_ENV=production` and request is HTTPS | `SecurityHeaders` |
| Data disclosure | Resources expose only `id,name` for report owners (never email); UserResource is for the account owner only | Resources |
| Dependencies | Run `composer audit` and `npm audit` at project end; fix high-severity vulnerabilities | Phase 7 |

Intentionally accepted in the MVP: email existence can be inferred during registration (the `unique` rule), and there is no strict CSP (D-18).

## 2. Security Test Catalog (Mandatory)
**Auth**
- SEC-01 Protected routes without login → 401 (API, even without `Accept` header) / redirect to `/login` (web).
- SEC-02 Registration ignores submitted `role=admin`, `id`, and `email_verified_at` → `citizen`.
- SEC-03 Invalid login returns one generic message; the sixth attempt within a minute → 429.
- SEC-04 API logout revokes the current token (subsequent request → 401) and preserves tokens on other devices.
- SEC-05 No password/remember_token/token hash in any response.
- SEC-06 Invalid/expired token → 401.
- SEC-36 Login regenerates the session ID; logout invalidates the session.
- SEC-37 Password is stored hashed (`Hash::check` succeeds and stored value differs from plaintext).

**Authorization / IDOR**
- SEC-07 A citizen editing/deleting another user's report → 403 (API + web + Livewire).
- SEC-08 Owner editing/deleting a report in `in_progress|resolved|rejected` → 403.
- SEC-09 Guest/citizen changing status → 401/403 (API + Livewire).
- SEC-10 Admin cannot create/edit/delete reports → 403.
- SEC-11 Citizen accessing `/admin/reports` or the admin API → 403.
- SEC-12 `/my-reports` returns only the current user's reports, even if `user_id` is supplied in the query.
- SEC-13 Livewire rejects client-side changes to `reportId`/`scope`; unauthorized action calls → 403.

**Mass Assignment**
- SEC-14 Submitted `user_id,status,role,image_path,id,created_at` on create are ignored: row uses current user and `pending`.
- SEC-15 PUT/update cannot change `status` or `user_id`, even if supplied.

**Validation**
- SEC-16 For every field, test missing/too-long/wrong-type (array)/nonexistent `category_id` → 422 with a field error.
- SEC-17 `per_page` (0, 21, "x"), `page` (-1, "x") → 422 or normalized according to `IndexReportRequest` (choose 422 and test it).
- SEC-18 Invalid `status`/`category_id` filters → 422.

**Images**
- SEC-19 Image larger than 2 MB → 422.
- SEC-20 PHP/text file renamed to `.jpg`, SVG, and PDF → 422.
- SEC-21 Stored image has a generated filename on the `public` disk under `reports/`; original filename is absent.
- SEC-22 Replacing an image deletes the old one only after success; failed update keeps the old one and deletes the new one; report deletion removes its image.

**Transitions**
- SEC-23 Test all 16 pairs: only the four allowed transitions succeed. Every rejection → 422, no change in `reports`, no `report_updates` row.
- SEC-24 Successful transition creates a correct `report_updates` row (old/new/note/admin_id); simulated history-insert failure rolls back the status change.
- SEC-25 Same-state transition (`pending→pending`) → 422.
- SEC-26 Submitted `admin_id` is ignored; use the authenticated admin.
- SEC-27 `note` longer than 500 → 422; `status=pending` is not an accepted target.

**Injection and Rendering**
- SEC-28 XSS payloads (`<script>`, `"><img onerror>`) in title/description/location/note/name are escaped in HTML and never rendered raw.
- SEC-29 Every web form contains `_token`. Document a manual check: POST without token on a real server → 419 (Laravel tests disable CSRF by default).
- SEC-30 SQLi payloads and `%`/`_` in `search` are treated as literal text, without errors or extra results.

**Configuration and Runtime**
- SEC-31 `.env` is not tracked by Git (`git ls-files .env` is empty) and `.env.example` contains no secrets.
- SEC-32 With `app.debug=false`, a 500 exception returns a generic JSON/page response without a stack trace.
- SEC-33 Security headers are present on web responses.
- SEC-34 Exceeding `reports-write` (11 requests/minute) → 429; verify `api` too.
- SEC-35 `AdminSeeder` fails without `ADMIN_PASSWORD`; `grep` finds no literal password in the repository.

## 3. Final Manual Check (Phase 7)
Run on a local server: curl without CSRF (419), attempt to access `/.env` and `/storage/app` over HTTP (404/403), inspect response headers, run `composer audit` and `npm audit`.
