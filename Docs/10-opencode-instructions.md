## 1. Start of Every Session
1. Run `git status` and `git log -5 --oneline` to identify the latest completed phase (last commit format: `phase N: ...`). If none exists, start at Phase 0.
2. Inspect the project before editing: check for `artisan`, run `php artisan --version`, inspect `composer.json`, `package.json`, the test framework, and the files that actually exist at paths you intend to touch. **Do not assume** a file or setting exists; verify it.
3. Confirm the current test suite passes before making changes. If it fails, fix it first (or report the cause if it is outside the current phase).

## 2. Phase Loop
For each phase in `09`:
1. Perform tasks in order, making the smallest sufficient change. Use `php artisan make:*` to generate scaffolding, then edit it.
2. Write the phase's tests alongside the code, not in a later phase.
3. Run `./vendor/bin/pint` then `php artisan test`. Fix every failure **before** proceeding. Never disable a test or weaken an assertion just to make it pass. If the same failure resists repair three times, stop and report a diagnosis (error, attempts, hypothesis).
4. Complete the remaining Gate items (commands/manual checks).
5. Document every code file created or modified in this phase according to `Docs/Codes/index.md`, and update the registry.
6. Run `git add -A && git commit -m "phase N: <summary>"` (never commit `.env`, `vendor`, or `node_modules`).
7. Report one line: phase, number of passing tests, and any deviation. Then stop and wait for “continue” unless asked to execute all phases.

## 3. Mandatory Rules
- **Laravel version:** Follow what is actually installed (structure of `bootstrap/app.php`, Livewire/Tailwind/Pest syntax). If syntax differs from this document, follow the installed version and record a deviation in `Codes/index.md` → Deviations. Required behavior remains unchanged.
- **Scope:** Implement only what the documents specify. Any new idea (feature, package, table, field) is prohibited. If you find a documentation gap, record it under Deviations with the smallest compatible solution; do not expand scope.
- **Architecture:** Thin Controllers, Policy for authorization, Form Requests/`ReportRules` for validation, Resources for API, only the four Actions. No Repository/Interface/DTO and no duplicated logic between web and API.
- **Security:** `06` is fully mandatory. Never use `$guarded=[]`, `Model::unguard()`, `{!! !!}` with user content, `whereRaw` with input, `env()` outside config, UI-only authorization, accept `user_id/status/role/admin_id` from requests, print/log tokens or passwords, or commit `.env`.
- **Destructive commands:** Never run `migrate:fresh` or `db:wipe` against a database other than the local development `fixnear` database. Never run `rm -rf` outside project-created paths. Never edit files under `vendor/`.
- **Secrets:** Never put a real password in a tracked file. Set local `ADMIN_PASSWORD` in `.env` only (ask the user or generate a random local value; do not print it in the final report).
- **Language:** Code and short code comments in English; UI copy in Arabic through `lang/ar`; Codes documentation in Arabic with English identifiers.
- **Efficiency:** Do not reread/rewrite healthy files, explain at length in responses, or repeat work from an earlier phase.

## 4. Reference Commands
| Purpose | Command |
|---|---|
| Tests | `php artisan test` (filter: `--filter=Name`) |
| Formatting | `./vendor/bin/pint` |
| Routes | `php artisan route:list` |
| Rebuild local DB | `php artisan migrate:fresh --seed` |
| Assets | `npm run build` / `npm run dev` |
| Security audit | `composer audit` · `npm audit` |
| Tracked-secret check | `git ls-files .env` · `git grep -nE "ADMIN_PASSWORD\\s*=\\s*\\S"` |

## 5. Documentation During Implementation
The full format is in `Docs/Codes/index.md`. In short: create a mirror documentation file for every code file created/modified under `Docs/Codes/`, using `_file-explanation-template.md`. Write it after the code is stable and its tests pass, within the same phase, and add it to the registry. Never document a file whose existence and contents you have not verified.

## 6. Completion Requirements
Do not declare the project complete until **all** of the following are true: Phase 7 Gate · all `php artisan test` tests pass (no unjustified skips) · every SEC item has a test or documented manual check · `migrate:fresh --seed` works · `npm run build` works · Postman collection matches the API · Codes registry covers every tracked file under `app, bootstrap/app.php, config, database, routes, resources, lang, tests, postman`.

Quick coverage comparison: `git ls-files app bootstrap config database routes resources lang tests postman` versus the registry table.

## 7. Final Report (Short)
Status of every phase · test count · deviations (if any) · manual SEC items and results · how to run the project (3 lines).
