# 07 — API Reference

Base URL: `/api/v1` — always JSON. Protected routes require `Authorization: Bearer <token>` and `Accept: application/json`.

## 1. Conventions
| Code | Meaning |
|---|---|
| 200/201 | Success / created |
| 401 | Unauthenticated or invalid token |
| 403 | Forbidden (Policy/Admin) |
| 404 | Not found |
| 422 | Validation failure, disallowed status transition, or invalid login |
| 429 | Rate limit exceeded |
| 500 | Generic server error without details |

Validation errors: `{"message":"...","errors":{"field":["..."]}}`. A disallowed transition uses the same shape with `errors.status`. Lists use `data` + `links` + `meta` (guaranteed keys: `meta.current_page,last_page,per_page,total`). Successful create/update/status responses: `{"message":"...","data":{...}}`.

## 2. Resources
- **User**: `id, name, email, role`.
- **Category**: `id, name, label`.
- **Report**: `id, title, description, location, status, image_url|null, category{id,name,label}, user{id,name}, created_at, updated_at`.
- **ReportUpdate**: `id, old_status, new_status, note|null, admin{id,name}, created_at`.

## 3. Endpoints
| Method | Path | Auth | Limiter | Success |
|---|---|---|---|---|
| POST | `/auth/register` | — | `register` | 201 `{message, data:{user, token}}` |
| POST | `/auth/login` | — | `login` | 200 `{message, data:{user, token}}` |
| POST | `/auth/logout` | token | `api` | 200 `{message}` |
| GET | `/auth/me` | token | `api` | 200 `{data:User}` |
| GET | `/categories` | — | `api` | 200 `{data:[Category]}` (not paginated, ordered by id) |
| GET | `/reports` | — | `api` | 200 paginated |
| POST | `/reports` | token (citizen) | `reports-write` | 201 `{message, data:Report}` |
| GET | `/reports/{report}` | — | `api` | 200 `{data:Report}` |
| PUT | `/reports/{report}` | token (owner, pending) | `reports-write` | 200 `{message, data:Report}` |
| DELETE | `/reports/{report}` | token (owner, pending) | `reports-write` | 200 `{message}` |
| GET | `/reports/{report}/updates` | — | `api` | 200 `{data:[ReportUpdate]}` (newest first) |
| PATCH | `/admin/reports/{report}/status` | token (admin) | `admin-write` | 200 `{message, data:Report}` |

### Register — `POST /auth/register`
Body: `name` (required, string, max 100) · `email` (required, email, max 150, unique, converted to lowercase) · `password` (required, confirmed, min 8, letters + numbers) · `password_confirmation`. **No `role` field.**

### Login — `POST /auth/login`
Body: `email`, `password`. Invalid credentials → 422 `errors.email` with a generic message. Creates a new token named `api`.

### GET `/reports` — Query Parameters
`search` (string ≤100) · `status` (one of 4 values) · `category_id` (exists) · `page` (integer ≥1) · `per_page` (integer 1..20, default 10). Fixed ordering: newest first (`created_at desc, id desc`). Invalid value → 422.

### POST `/reports` — multipart/form-data
`title` (required, ≤120) · `description` (required, 20..2000) · `category_id` (required, exists) · `location` (required, ≤180) · `image` (nullable, jpg/jpeg/png/webp, ≤2048KB). Any submitted `user_id/status` is ignored.

### PUT `/reports/{id}`
Same fields as creation (the first four are required; `image` is optional: absent means keep current image, present means replace it). **With an image:** send multipart `POST` with `_method=PUT`. Without an image: JSON with `PUT` is valid.

### PATCH `/admin/reports/{id}/status` — JSON
`status` (required; only `in_progress|resolved|rejected`) · `note` (nullable, ≤500). Transition validation occurs in `ChangeReportStatus` → 422. `admin_id` comes from the authenticated user.

## 4. Short Examples
```http
POST /api/v1/auth/login
{"email":"mona@example.com","password":"Password123!"}
→ 200 {"message":"Logged in successfully.","data":{"user":{"id":12,"name":"Mona Ali","email":"mona@example.com","role":"citizen"},"token":"1|..."}}
```
```http
PATCH /api/v1/admin/reports/31/status
{"status":"resolved","note":"Fixed."}     (while the report is pending)
→ 422 {"message":"...","errors":{"status":["..."]}}
```
Success messages: `Account created successfully.` · `Logged in successfully.` · `Logged out successfully.` · `Report created successfully.` · `Report updated successfully.` · `Report deleted successfully.` · `Report status updated successfully.`

## 5. Postman
Files: `postman/FixNear.postman_collection.json` and `postman/FixNear.local.postman_environment.json` (variables: `base_url`, `token`, `admin_token`, `report_id`; **secret values are blank**). Folders: 1 Auth · 2 Categories · 3 Reports Public · 4 Reports Citizen · 5 Admin · 6 Negative Tests. Every request includes Tests for status code and response shape. Login requests save `token`/`admin_token` automatically. Negative tests: invalid credentials, missing fields, different owner, citizen status change, disallowed transition, invalid image, missing token.

## 6. Minimum Feature Test Scenarios
No token → 401 · missing data → 422 · citizen submits status → ignored (SEC-14) · edit another user's report → 403 · edit after `in_progress` → 403 · delete pending report successfully → 200 · citizen changes status → 403 · admin `pending→in_progress` → 200 + history row · admin `pending→resolved` → 422 · pagination shape · filters · `_method=PUT` with image.
