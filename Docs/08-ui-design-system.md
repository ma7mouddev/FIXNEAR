# 08 — UI Design System (Civic Utility / Fieldwork)

Arabic RTL, practical, and matte. **Prohibited:** gradients, heavy shadows, glow, excessive animation, an icon beside every label, and default Tailwind colors outside the defined tokens.

## 1. Tokens
| Token | Hex | Usage |
|---|---|---|
| `paper` | #EEECE4 | Page background (~55%) |
| `ink` | #202820 | Body text and headings (~25%) |
| `field-green` | #365B49 | Brand, navigation, links, secondary button (~10%) |
| `signal-lime` | #D6E65A | Accent only (~10%): primary CTA, report number, active heading marker, focus ring, important badge |
| `surface` | #F8F7F1 | Cards and forms |
| `muted` | #74796F | Placeholder, disabled state, icons, large text ≥18px |
| `line` | #D3D2C8 | Borders and dividers |
| `danger` | #A94B3C | Errors and rejection |
| `info` | #58717A | Supporting information (optional) |

`content-width: 1200px`. Spacing: 4/8/12/16/24/32/48/64. Radius: 6–10px. Use 1px `line` borders instead of shadows.

**Contrast (calculated):** `muted` on paper ≈ 3.8:1, so do not use it for small text. Secondary text uses `ink` at 75% opacity (≈6:1). `ink` on `signal-lime` ≈ 10.9:1. Never place lime text on a light background. `danger` on paper/surface ≥ 4.7:1.

**Tailwind:** define tokens according to the installed version (v4: `@theme` in `resources/css/app.css` → `bg-paper`, `text-ink`, `border-line`, etc.; v3: `theme.extend.colors`). Every color in views must use these names.

## 2. Fonts (Local via fontsource)
- Arabic (body and all Arabic text): IBM Plex Sans Arabic (fallback: Noto Sans Arabic), weights 400/500/600/700.
- Latin headings and “FixNear” wordmark: Manrope 600/700.
- Technical data (report number `#31`, dates, codes): IBM Plex Mono; set `dir="ltr"` on values.
- Provide fallbacks (`system-ui, sans-serif` / `ui-monospace`). Use `font-display: swap`.

## 3. RTL and Accessibility
`<html lang="ar" dir="rtl">` · use logical properties only (`ms-/me-/ps-/pe-/text-start/border-s`) · every input has a `<label>` · visible focus ring (2px lime outline + offset) · status uses both text and color (never color alone) · `aria-live="polite"` for success/error messages · touch targets ≥44px · do not rely on hover.

## 4. Components
| Component | Specification |
|---|---|
| Primary button | `signal-lime` background, `ink` text, weight 600 — only for the main CTA (one per screen) |
| Secondary button | `field-green` background, `surface` text |
| Ghost/outline button | `line` border, `ink` text |
| Danger button | `danger` border/text (delete/reject); confirm with Alpine dialog |
| Input/Textarea/Select/File | `surface` background, `line` border; error uses `danger` border and message below; helper text uses secondary text color |
| Card (`report-card`) | `surface` + `line` border; top row: status badge + category; then title, location, date (Mono), and optional 4:3 image |
| Status badge | Always show Arabic status text. pending: surface + `line` border + small lime dot · in_progress: 12% `field-green` tint + `field-green` text · resolved: `field-green` background + `surface` text · rejected: 10% `danger` tint + `danger` text/border |
| Timeline | Vertical `line`; each item shows transition (old ← new badges), note, admin name, and Mono date |
| Admin table | `surface` header, rows separated by bottom `line`; horizontal scrolling on mobile inside a wrapper |
| Alert | success: field-green · error: danger · no decorative icons |
| Empty state | Text + one action |
| Loading | `wire:loading` text “Loading data...” + disable the button |
| Pagination | Simple token-based style (publish pagination views if needed) |

## 5. Page Layouts
- **Header:** wordmark on the right (RTL), role-based links (guest: Home, Reports, Login, Register + CTA; citizen: Reports, My Reports + CTA + Logout; admin: Reports, Manage Reports + Logout, no CTA). Mobile menu uses Alpine. Active link has a short lime marker underneath.
- **Home:** Hero title “Problem in your neighborhood? Make sure it gets reported.” + supporting line + “Submit a report” (primary) and “View reports” (outline) buttons + latest 6 reports.
- **Report list:** title + description + filter bar (search, status, category) + card grid: 1 column mobile, 2 tablet, 3 desktop + pagination. Filters collapse on mobile.
- **Details:** main column (title, description, image, timeline) + side column (location, category, status, reporter, lime Mono report number) + owner edit/delete buttons while pending + `ReportStatusManager` for admin.
- **Forms (report/login/register):** single column, max-width ~640px, labels above fields, image preview, description character counter.
- **Admin:** table (number, title, category, status, reporter, date, “Review”) + filters. No charts/widgets.
- **Error pages:** 403/404/419/429/500 use the same layout, simple Arabic messages, and a back action.

## 6. Microcopy (`lang/ar/fixnear.php`)
CTA: “Report a problem” · empty: “There are no reports here yet.” · location helper: “Enter a clear location that helps people identify the problem.” · success: “Your report has been submitted. You can track its status here.” · forbidden: “You are not allowed to edit this report.” · loading: “Loading data...” · status labels: Pending / In progress / Resolved / Rejected (displayed in Arabic in the actual UI) · delete confirmation: “Are you sure you want to delete this report? You won't be able to restore it.” No hard-coded UI copy in views outside this file (except technical constants).

## 7. Design QA (Before Closing Phases 4–7)
One clear primary CTA · lime ≈10%, never large background areas · contrast follows section 1 · status understandable without color · layout works at 360px without page-level horizontal scrolling · Empty/Loading/Error/Validation/Success states exist · no gradients/heavy shadows · every color uses a token · RTL is correct (no `left/right`).
