# 05 — Architecture

Full-Stack Monolith: Blade + Livewire + Alpine. Web and API are entry layers over the same core (Models/Policy/Actions).

```text
Browser ──► Web routes ─► Controllers / Livewire ─┐
Postman ──► api/v1 routes ─► API Controllers ─────┼─► Form Request / ReportRules (validation)
                                                   ├─► Policy (authorization)
                                                   └─► Actions (logic + transaction) ─► Models ─► MySQL / Storage
```

## 1. Layers and Responsibilities (Practical SOLID)
| Layer | Single responsibility | Must not contain |
|---|---|---|
| Controller | HTTP coordination: receive validated Request, call `authorize`, invoke Action, return Resource/View/Redirect | Status-transition logic, file uploads, complex queries |
| Form Request | Validation; `authorize()` returns true only when the Policy check passes | Database ownership checks |
| `ReportRules` | Shared field rules for Form Requests and Livewire (single source of truth) | Anything else |
| Policy | Who can do what (`ReportPolicy`) | Validation |
| Action | One business operation, `handle(...)`, transaction, file operations | HTTP/Request knowledge |
| Model | Relationships, casts, scopes, `fillable` | Multi-step business workflows |
| Resource | Public JSON shape | Queries |
| Livewire component | UI state only; delegates to Actions/Policy | Duplicated business logic |

No Repositories, Interfaces, DTOs, or generic Service Layer. Create only the four Actions because they are genuinely shared by web and API (Open/Closed without unnecessary complexity).

## 2. Target File Structure
```text
app/
  Actions/Reports/{StoreReport,UpdateReport,DeleteReport,ChangeReportStatus}.php
  Enums/{ReportStatus,UserRole}.php
  Http/
    Controllers/
      Api/V1/{AuthController,CategoryController,ReportController}.php
      Api/V1/Admin/ReportStatusController.php
      Web/{HomeController,AuthController,ReportController,MyReportController}.php
      Web/Admin/ReportController.php
    Middleware/{EnsureUserIsAdmin,SecurityHeaders}.php
    Requests/Auth/{RegisterRequest,LoginRequest}.php
    Requests/Report/{IndexReportRequest,StoreReportRequest,UpdateReportRequest}.php
    Requests/Admin/UpdateReportStatusRequest.php
    Resources/{UserResource,CategoryResource,ReportResource,ReportUpdateResource}.php
  Livewire/Reports/{ReportFilters,ReportForm}.php
  Livewire/Admin/ReportStatusManager.php
  Models/{User,Category,Report,ReportUpdate}.php
  Policies/ReportPolicy.php
  Providers/AppServiceProvider.php        (RateLimiters, Model strictness)
  Support/ReportRules.php
config/fixnear.php
lang/ar/{validation.php,fixnear.php}
resources/views/{layouts,components,pages,livewire,errors}/...
routes/{web.php,api.php}
database/{migrations,factories,seeders}
tests/{Feature,Unit}/...
postman/{FixNear.postman_collection.json,FixNear.local.postman_environment.json}
```
Views: `layouts/{app,guest}`, `components/{header,footer,status-badge,report-card,alert,empty-state,timeline,form/{input,textarea,select,file}}`, `pages/{home,auth/{login,register},reports/{index,show,create,edit,my-reports},admin/reports/index}`, `livewire/{reports/{report-filters,report-form},admin/report-status-manager}`, `errors/{403,404,419,429,500}`.

## 3. Action Contracts
| Action | Inputs | Behavior |
|---|---|---|
| `StoreReport` | `User $user, array $validated, ?UploadedFile $image` | Store image if present, then create through `$user->reports()->create()` (`status=pending`). If the DB operation fails, delete the new image. |
| `UpdateReport` | `Report $report, array $validated, ?UploadedFile $image` | Transaction + `lockForUpdate` + re-check `pending` (otherwise `AuthorizationException`); update; delete old image after commit. On failure, delete the new image. |
| `DeleteReport` | `Report $report` | Transaction + lock + re-check `pending`; delete row; delete image after commit. |
| `ChangeReportStatus` | `Report $report, User $admin, ReportStatus $to, ?string $note` | Transaction: lock row → check `canTransitionTo`, otherwise `ValidationException` (key `status`) → `forceFill(['status'])->save()` → create `ReportUpdate` (old/new/note/admin_id) → return report. |

Store images with `$file->store('reports', 'public')` (Laravel-generated random filename; never use the original filename).

## 4. Authorization (`ReportPolicy`)
| Ability | Rule |
|---|---|
| `viewAny`, `view` | Everyone, including guests (`?User`) |
| `create` | `isCitizen()` |
| `update`, `delete` | `user_id === $user->id` **and** `status === pending` |
| `updateStatus` | `isAdmin()` |

Routes use `can:`/`authorize()`. A disallowed transition is rejected by the Action with 422 (not 403). Call `Gate::authorize` for every Livewire action.

## 5. Routes
- `routes/api.php` uses `prefix('v1')` (therefore `/api/v1`). Protection: `auth:sanctum` + `throttle`. No route accepts `user_id`.
- `routes/web.php` uses `guest`, `auth`, and `auth + admin` groups. Static routes (`/reports/create`) must precede `/reports/{report}`. Use default route model binding; never use `->withTrashed()`.
- Middleware alias `admin` maps to `EnsureUserIsAdmin` (403 if the user is not an admin). Add `SecurityHeaders` to the web group.

## 6. Errors
In `bootstrap/app.php`, configure `shouldRenderJsonWhen(fn($r) => $r->is('api/*') || $r->expectsJson())` so the API always returns JSON (401/403/404/422/429/500, without a stack trace). `errors/*` pages are Arabic for the web. Set `APP_DEBUG=false` in production.

## 7. Livewire
- `ReportFilters`: properties `search, status, category_id` (`#[Url]`), `#[Locked] scope` (`public|mine|admin`), `WithPagination`; `updating*` resets to page one. Validate filter values through `ReportRules::filters()` (invalid values are cleared). `mine` queries `auth()->user()->reports()`; `admin` requires `Gate::authorize('updateStatus', Report::class)`. Eager-load `category:id,name,label`, `user:id,name`.
- `ReportForm`: `WithFileUploads`; `#[Locked] ?int $reportId`; call `authorize('create'|'update')` in `mount` and `save`; validate through `ReportRules`; delegate to `StoreReport/UpdateReport`; rate limit `reports-write`.
- `ReportStatusManager`: `#[Locked] reportId`; show only `allowedTransitions()`; `save` calls `authorize('updateStatus')` then `ChangeReportStatus`; rate limit `admin-write`.
- Never trust a public property supplied by the client to identify the owner or current status. Reload the report from the database inside every action.

Use the `#[Locked]`/`#[Url]` syntax supported by the installed Livewire version; check that version's documentation.

## 8. Quality Standards
Clean Pint output · no dead code · no duplicated rules (`ReportRules`) · no N+1 queries (lazy loading is prohibited outside production) · every feature has appropriate test coverage.
