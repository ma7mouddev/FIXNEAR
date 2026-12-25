# 01 — Project Specification

## 1. Project Overview
Citizens submit reports about problems in their neighborhoods. Administrators review each report and change its status, while citizens can track the current status and its change history. This is a small educational MVP.

## 2. Roles
| Role | Created by | Permissions |
|---|---|---|
| `citizen` | Public registration only | Register/login, create reports, view public reports and their own reports, edit/delete their own reports only while `pending` |
| `admin` | Seeder only (there is no route to create or promote an admin) | View all reports and change status through permitted transitions, with an optional note. **Cannot** create, edit, or delete reports |

## 3. Report Statuses and Transitions
`pending` · `in_progress` · `resolved` · `rejected`

| From \\ To | pending | in_progress | resolved | rejected |
|---|:-:|:-:|:-:|:-:|
| pending | ✗ | ✓ | ✗ | ✓ |
| in_progress | ✗ | ✗ | ✓ | ✓ |
| resolved | ✗ | ✗ | ✗ | ✗ |
| rejected | ✗ | ✗ | ✗ | ✗ |

`resolved` and `rejected` are terminal states. Reports cannot be reopened. A transition to the current status is rejected.

## 4. Scope
**Included:** registration/login/logout; public, paginated report listing with status/category filters and text search; report details with an update timeline; report creation (title, description, category, text location, optional image up to 2 MB); editing/deleting pending reports; “My Reports”; an admin page for reviewing reports and changing status; `report_updates`; a complete REST API; Arabic RTL interface.

**Explicitly out of scope (do not add):** Maps/GPS, chat/comments, push/SMS/email notifications, payments, mobile app, employee assignment, analytics/statistics, voting/following, multiple admin levels, reopening reports, category management in the UI, user management, password reset, email verification, remember-me, soft deletes, multiple images.

## 5. Business Rules
- The initial status is always `pending`. Never accept `status` from any create/update input.
- `user_id` comes only from the authenticated user. `admin_id` comes only from the authenticated admin.
- Every status change creates exactly one `report_updates` row (`old_status` is non-null) in the same transaction as the report update. Creating a report does not create an update row.
- Location is free text (for example, “El Nasr Street, beside the school”); do not collect a home address or coordinates.
- A report has one optional image. A newly uploaded image replaces the old one; an image cannot be removed without replacing it.
- Reports are publicly readable, including to guests. The report owner's name is visible, but their email is not.
- Deleting a pending report is a hard delete and also removes its update history and image.
- Users and categories are not deleted in the MVP; there is no UI for doing so.

## 6. Settled Decisions (Resolve Blueprint Conflicts and Ambiguities)
| # | Decision |
|---|---|
| D-01 | Web: session authentication without a Starter Kit (Breeze/Jetstream) and without remember-me. API: Sanctum Bearer tokens. Business logic is shared through Actions/Policy. |
| D-02 | Blade pages must not call the API internally. Web and API use the same Actions/Models/Policy. |
| D-03 | The admin is created by a Seeder that reads `ADMIN_EMAIL`/`ADMIN_PASSWORD` through `config/fixnear.php`; it must fail if the password is missing. Never commit a password. |
| D-04 | `report_updates.old_status` is NOT NULL; no update row is created when a report is first created. |
| D-05 | Admins cannot create/update/delete reports; they can only call `updateStatus`. |
| D-06 | `note` is optional for every transition, including `rejected`. |
| D-07 | `ReportResource` does not include `updates`; history is exposed through `GET /reports/{id}/updates` (newest first). |
| D-08 | Use Laravel's default pagination format (`data` + `links` + `meta`). Guaranteed keys: `meta.current_page/last_page/per_page/total`. |
| D-09 | Validation errors use Laravel's default format (`message` + `errors`) with status 422, for both API and web. |
| D-10 | Invalid API login returns 422 with one generic message; do not distinguish between an incorrect email and password. |
| D-11 | To update a report with an image through the API, send `POST` with `_method=PUT` (PHP does not parse raw multipart PUT requests). |
| D-12 | No counters or statistics on the home page. |
| D-13 | No API endpoint for “My Reports” or a dedicated admin list. These are web-only (`/my-reports`, `/admin/reports`). The API exposes the public list and filters. |
| D-14 | Exactly three Livewire components: `ReportFilters`, `ReportForm`, `ReportStatusManager`. Everything else uses regular Blade. |
| D-15 | API success messages are English as specified in the Blueprint. Validation and web UI messages are Arabic (`APP_LOCALE=ar`). |
| D-16 | Store timestamps in UTC; display web dates in `Africa/Cairo` (configurable in `config/fixnear.php`); API returns ISO 8601 UTC. |
| D-17 | UI microcopy uses Egyptian colloquial Arabic as specified in the Blueprint, centralized in `lang/ar/fixnear.php`. |
| D-18 | No strict CSP in the MVP (Livewire/Alpine require `unsafe-eval`). Use the other security headers listed in `06-security.md`. |
| D-19 | Load fonts locally through npm (`@fontsource/*`), not from a CDN. |
| D-20 | The Blueprint's team/role split (Ibrahim/Mostafa/Nada) is not used. OpenCode is the sole implementer. |
