# FixNear — Engineering Documentation Package

A Laravel Full-Stack Monolith for reporting neighborhood issues (garbage, potholes, street lighting, water, and drainage). This package is the single implementation reference for OpenCode.

## Reading Order
| File | Contents | When to read |
|---|---|---|
| `01-project-specification.md` | Scope, roles, business rules, **settled decision log** | Project start |
| `02-features-and-user-journeys.md` | Pages, routes, acceptance criteria | When building any feature |
| `03-technology-stack.md` | Packages, configuration, installation commands | Phase 0 |
| `04-database-design.md` | Tables, constraints, indexes, seeders | Phase 1 |
| `05-architecture.md` | Layers, folder structure, Actions, Livewire | Phases 2–6 |
| `06-security.md` | Controls and SEC-xx security test catalog | Every phase |
| `07-api-reference.md` | REST API contract | Phase 3 |
| `08-ui-design-system.md` | RTL visual identity | Phases 4–6 |
| `09-delivery-plan.md` | Phases and acceptance gates | Identify the current task |
| `10-opencode-instructions.md` | Detailed execution protocol | Every session |
| `Codes/index.md` | Code-file documentation method + registry | After every file |

## Source of Truth When Documents Conflict
1. Section “Settled Decisions” in `01` (resolves conflicts with the original Blueprint).
2. The specialized document (`04` for DB, `07` for API, `06` for security, `08` for UI).

## Starting Implementation
> Implement Phase 0 from `Docs/09-delivery-plan.md`, following `Docs/10-opencode-instructions.md`.

After each phase passes its Gate, say: “Continue to the next phase.”

## Package Source
Based on the FixNear Blueprint (7 documents + 3 draw.io diagrams). The diagrams are consistent with this package and do not need changes. If any table or flow changes, update the corresponding draw.io file.
