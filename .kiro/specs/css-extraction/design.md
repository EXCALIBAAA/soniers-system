# Design Document — CSS Extraction

## Overview

Extract all inline `<style>` blocks from 12 view files into 5 external CSS files under `public/css/`. Each view's `<style>` block is replaced with one or two `<link>` tags. No visual output, JavaScript, PHP logic, or HTML structure changes.

## Architecture

```
public/css/
  shared.css      ← loaded by ALL views
  landing.css     ← loaded by landing.php only
  login.css       ← loaded by login.php only
  member.css      ← loaded by all 6 member views
  admin.css       ← loaded by all 6 admin views
```

Each view head becomes:

```html
<!-- member view example -->
<link rel="stylesheet" href="<?= base_url('css/shared.css') ?>">
<link rel="stylesheet" href="<?= base_url('css/member.css') ?>">
```

```html
<!-- admin view example -->
<link rel="stylesheet" href="<?= base_url('css/shared.css') ?>">
<link rel="stylesheet" href="<?= base_url('css/admin.css') ?>">
```

## Components and Interfaces

### shared.css — used by all 12 views

Extracted from the common prefix block every view shares:

- `:root` — all 6 CSS custom properties
- `*` reset (margin/padding/box-sizing)
- `body` base styles
- `a` reset
- `h1, h2, h3` base font/transform
- `.wrap` max-width container
- `.eyebrow` label style
- `.btn`, `.btn-solid`, `.btn-ghost`, `.btn-outline`, `.btn-danger` — button variants
- `.brand`, `.brand .dot`
- `footer` base
- `::selection`
- `.texture`, `.bg-plates`, `.bg-plate` — decorative backgrounds (login/landing only but defined once)

> Note: `.eyebrow` has a `::before` pseudo-element with a yellow line in `landing.php` and `membership-plans.php`, but NOT in the other views. That variant stays in `landing.css` and `member.css` respectively, scoped to those files, rather than overriding the shared rule. The base `.eyebrow` in `shared.css` omits the `::before`.

### landing.css — landing.php only

All styles unique to the landing page:

- `html { scroll-behavior: smooth }`
- `@media (prefers-reduced-motion)` override
- `body { overflow-x: hidden }`
- Landing nav: `.nav-inner`, `nav .links`, `.nav-login` and their responsive breakpoints
- `.eyebrow::before` (yellow bar variant)
- `.hero`, `.hero-inner`, `.hero h1`, `.hero .sub`, `.hero-cta`
- `.plate-badge`, `.rating-row`
- `.sec-head`
- `.features`, `.feature`, `.feature .fnum`
- `.pricing-grid`, `.plate`, `.plate.p-walkin`, `.plate.p-monthly`, `.plate .price`, `.plate .unit`, `.plate .tag`
- `.pricing-note`
- `.crowd`, `.crowd-bars`, `.cbar`, `.crowd-labels`, `.crowd-legend`, `.swatch`
- `.reviews`, `.review-track`, `.review`
- `.location`, `.loc-box`, `.loc-info`, `.loc-map`, `.pin`
- `footer .brand`, `footer .fine`, `.foot-row`

### login.css — login.php only

- `body { display: flex; flex-direction: column; min-height: 100svh }`
- Login nav: `nav { display: flex; justify-content: space-between; ... }`
- `.back-link`
- `main` (login centered layout)
- `.card`, `.card::before`
- `.eyebrow` (login variant — no `::before`)
- `.card h1`, `.card .sub`
- `form` layout
- `.field label`, `.field input`, `.field input:focus`, `.field input::placeholder`
- `.row-between`, `.chk`
- `.divider`, `.divider .line`
- `.foot-note`
- `.error`, `.error.show`

### member.css — all 6 member views

Nav and layout shared across member portal:

- `.appnav`, `.appnav .nav-inner`
- `.brand .dot` (yellow — member accent)
- `.appnav .links` and all sub-selectors
- `main.wrap` padding
- `.sec-head`

Member-specific components (union of all 6 member view styles):

- `.greet`
- `.grid` (homepage 2-col)
- `.status-card`, `.status-plate`, `.status-info`, `.badge`
- `.stats`, `.stat`
- `.announce`, `.announce-head`, `.announce-list`, `.announce-item`, `.announce-tag`
- `.quicklinks`, `.qcard`
- `.head`, `.avatar`, `.status-pill`
- `.panel`, `.field`, `.meta-row`, `.progress-wrap`, `.progress-track`, `.progress-fill`, `.progress-label`
- `.actions`, `.saved-note`
- `.visits`, `.visit-bars`, `.vbar`, `.visit-labels`
- `.chart-box`
- `.filter-row`, `.filter-chip`
- `.log`, `.log-row`, `.log-date`, `.log-day`, `.log-duration`, `.log-status`
- `.load-more`
- `.challenge`, `.plate-mini`
- `.board`, `.post`, `.post-head`, `.post-avatar`, `.post-name`, `.post-time`, `.post-tag`
- `.leaderboard`, `.lb-row`, `.lb-rank`, `.lb-name`, `.lb-visits`
- `.events`, `.event`
- `.compose`
- `.current`, `.current-info`
- `.pricing-grid`, `.plate` (member version — slightly smaller than landing), `.plate-col`, `.plate-note`
- `table`, `thead th`, `tbody td`, `.yes`, `.no`
- `.panel-grid`, `.row2`
- `.toggle-row`, `.switch`
- `.actions-row`, `.danger-zone`
- `.faq`, `.faq-item`
- `.eyebrow::before` (yellow bar — membership-plans.php uses this variant)

### admin.css — all 6 admin views

Nav and layout shared across admin portal:

- `.appnav`, `.appnav .nav-inner`
- `.brand .dot` (rust color — admin accent)
- `.admin-tag`
- `.appnav .links` and sub-selectors
- `.wrap { padding-top: 80px }` (admin wrap)
- `.sec-head`

Admin-specific components (union of all 6 admin view styles):

- `.greet`
- `.kpi-grid`, `.kpi`
- `.section`, `.section-head-row`, `.link-more`
- `.split`, `.box`
- `.crowd-bars`, `.cbar`, `.crowd-labels`
- `.plan-split`, `.plan-bar-row`, `.plan-bar-label`, `.plan-bar-track`, `.plan-bar-fill`
- `.activity-list`, `.activity-row`, `.act-icon`, `.act-text`, `.act-time`
- `.expiring`, `.exp-row`, `.exp-name`, `.exp-date`
- `.announce`, `.announce-item`, `.announce-tag`
- `.row-actions`, `.mini-btn`
- `.todo-list`, `.todo-row`, `.todo-dot`, `.todo-text`, `.todo-meta`
- `.quicklinks`, `.qcard`
- `.toolbar`, `.search-filters`, `.search-box`
- `select.filter-select`, `input.filter-date`
- `.data-table-wrap`, `table.data`, `table.data thead th`, `table.data tbody td`
- `.table-foot`
- `.status-dot`
- `.add-panel`, `.field`, `.row3`, `.form-actions`
- `.action-tag`
- `.stat-mini-grid`, `.stat-mini`
- `.compose-panel`
- `.board`, `.post`, `.post-head`, `.post-avatar`, `.post-name`, `.post-time`, `.post-tag`
- `.challenge`, `.plate-mini`, `.challenge-info`
- `.avatar-btn`
- `.btn`, `.btn-outline`

## Data Models

No data models involved — this is a pure frontend refactor.

## Error Handling

- Inline `style="..."` attributes on HTML elements (e.g. `style="height:30%"`) must be left untouched — they are not CSS rules and must not be extracted.
- If any CSS rule appears in only one view, it goes in that view's file (not shared).
- The `attendance-history.php` inside `soniers admin/` uses the member nav style (yellow dot) — it gets `shared.css` + `member.css`.

## Testing Strategy

After each CSS file is created and views are updated:

1. Visually verify the page in a browser — layout, colors, fonts, spacing must match the original.
2. Confirm no `<style>` blocks remain in any updated view file.
3. Confirm all `<link>` tags use `base_url()`.
4. Confirm inline `style="..."` attributes on elements are untouched.
5. Confirm JavaScript behavior (filter chips, plan selection, save button, form toggles) still works.

## File-to-CSS Mapping

| View file | CSS files loaded |
|---|---|
| `landing.php` | `shared.css`, `landing.css` |
| `login.php` | `shared.css`, `login.css` |
| `soniers member/homepage.php` | `shared.css`, `member.css` |
| `soniers member/profile.php` | `shared.css`, `member.css` |
| `soniers member/attendance-history.php` | `shared.css`, `member.css` |
| `soniers member/community.php` | `shared.css`, `member.css` |
| `soniers member/membership-plans.php` | `shared.css`, `member.css` |
| `soniers admin/admin-homepage.php` | `shared.css`, `admin.css` |
| `soniers admin/admin-dashboard.php` | `shared.css`, `admin.css` |
| `soniers admin/admin-postings.php` | `shared.css`, `admin.css` |
| `soniers admin/admin-manage-members.php` | `shared.css`, `admin.css` |
| `soniers admin/admin-membership-history.php` | `shared.css`, `admin.css` |
| `soniers admin/admin-attendance-history.php` | `shared.css`, `admin.css` |
| `soniers admin/attendance-history.php` | `shared.css`, `member.css` |
