# 02 — Features & User Journeys

## 1. Web Page Map
| Route | Page | Access | Controller/Component |
|---|---|---|---|
| `GET /` | Home + latest 6 reports | Public | `Web\\HomeController` |
| `GET /reports` | Report list + filters + pagination | Public | `Web\\ReportController@index` + Livewire `ReportFilters` |
| `GET /reports/create` | Create report | citizen | `@create` + Livewire `ReportForm` |
| `GET /reports/{report}` | Details + timeline | Public | `@show` (+ `ReportStatusManager` for admin) |
| `GET /reports/{report}/edit` | Edit report | Owner + pending | `@edit` + `ReportForm` |
| `DELETE /reports/{report}` | Delete report | Owner + pending | `@destroy` |
| `GET /my-reports` | My reports | citizen | `Web\\MyReportController` + `ReportFilters(scope=mine)` |
| `GET /admin/reports` | Report management table | admin | `Web\\Admin\\ReportController` + `ReportFilters(scope=admin)` |
| `GET/POST /login`, `POST /logout` | Login/logout | guest / auth | `Web\\AuthController` |
| `GET/POST /register` | Registration | guest | `Web\\AuthController` |

Register `/reports/create` before `/reports/{report}`. After login, redirect admins to `/admin/reports`; redirect citizens to the intended URL or `/my-reports`. After registration, redirect to `/my-reports`.

Admins change a report's status from its details page (`ReportStatusManager`). The management table has a “Review” link on each row.

## 2. User Journeys
**Citizen:** Visit `/` → select “Report a problem” → if not signed in, log in/register and return → complete the report form → save → redirect to report details with a success message → track it through `/my-reports` or its details page.

**Admin:** Log in → open `/admin/reports` and filter by status/category → select “Review” → choose only an allowed next status and optionally add a note → save → status and timeline update immediately.

**Guest:** Browse `/`, `/reports`, and report details without an account.

## 3. Acceptance Criteria (Given/When/Then, Condensed)
| # | Criterion |
|---|---|
| F-01 | Valid registration creates a `citizen` and signs them in. Any submitted `role` is ignored. |
| F-02 | Valid login regenerates the session. Invalid login shows one generic message. After 5 attempts per minute, return 429. |
| F-03 | Logout (POST) invalidates the session. |
| F-04 | Valid report creation sets `status=pending`, uses the current user's `user_id`, and stores an uploaded image under a generated filename. |
| F-05 | Report list: 10 per page, newest first, status/category/search filters, filters preserved during pagination, clear empty state. |
| F-06 | Details show all fields and the timeline (newest first), with edit/delete actions for the owner only while `pending`. |
| F-07 | Editing a pending report updates its fields without changing `status` or `user_id`; a new image replaces the old one. |
| F-08 | After confirmation, deleting a pending report removes the report, image, and history. |
| F-09 | Once a report leaves `pending`, edit/delete are rejected with 403, including direct requests. |
| F-10 | `/my-reports` lists only the current user's reports and supports status filtering. |
| F-11 | Admin sees all reports and can change status. Only allowed transitions are offered; terminal states have no action. |
| F-12 | Every status change atomically creates a `report_updates` row (old/new/note/admin_id). |
| F-13 | A disallowed transition, including a direct request, returns 422 and leaves the database unchanged. |
| F-14 | Citizens cannot access `/admin/*` (403) or change report status. |
| F-15 | Every data page supports Loading, Empty, Error, Validation, and Success states. |
| F-16 | Every API feature has one successful and one negative Postman request. |
