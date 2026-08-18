# Requirements Document

## Introduction

All 12 view files in Sonier's Fitness Gym currently embed their CSS inside `<style>` blocks. This feature extracts that CSS into dedicated files under `public/css/` and replaces the `<style>` blocks with `<link>` tags using CodeIgniter's `base_url()` helper. The visual design, layout, and all JavaScript behavior must remain identical after the refactor.

## Glossary

- **View file**: A PHP file in `app/Views/` rendered by CodeIgniter controllers
- **Inline CSS**: CSS written inside a `<style>` tag within a view file's `<head>`
- **External CSS**: CSS stored in a separate `.css` file under `public/css/` and loaded via `<link rel="stylesheet">`
- **Shared styles**: CSS rules that appear in two or more view files with identical or near-identical declarations
- **Page-specific styles**: CSS rules that are unique to a single view file
- **base_url()**: CodeIgniter helper that resolves to the application's public root URL
- **Member views**: Views under `app/Views/soniers member/`
- **Admin views**: Views under `app/Views/soniers admin/`
- **Public views**: `landing.php` and `login.php` at `app/Views/`

---

## Requirements

### Requirement 1

**User Story:** As a developer, I want shared CSS extracted into a common file, so that design tokens and global rules are defined once and not duplicated across 12 files.

#### Acceptance Criteria

1. THE System SHALL create a file `public/css/shared.css` containing CSS variables (`:root`), reset rules, base typography, `.eyebrow`, `.btn`/`.btn-solid`/`.btn-ghost`, `.wrap`, `.brand`, `.texture`, `.bg-plates`, and `footer` styles that appear across multiple views.
2. WHEN a view file is loaded in the browser, THE System SHALL apply all shared styles correctly with no visual difference from the current inline version.
3. THE System SHALL define CSS custom properties (`--concrete-dark`, `--concrete-mid`, `--chalk`, `--plate-yellow`, `--rust`, `--line`) exactly once in `shared.css`.

---

### Requirement 2

**User Story:** As a developer, I want member-area CSS in its own file, so that styles specific to the member portal are grouped together.

#### Acceptance Criteria

1. THE System SHALL create `public/css/member.css` containing nav, layout, and component styles used exclusively by member views (`homepage.php`, `profile.php`, `attendance-history.php`, `community.php`, `membership-plans.php`).
2. WHEN any member view is loaded, THE System SHALL link both `shared.css` and `member.css` — and no inline `<style>` block SHALL remain.
3. THE System SHALL preserve all member-specific component styles (`.status-card`, `.stats`, `.announce`, `.quicklinks`, `.grid`, `.log`, `.filter-chip`, `.visit-bars`, `.leaderboard`, `.board`, `.compose`, `.challenge`, `.plate`, `.panel`, `.field`, `.progress-wrap`, `.meta-row`, `.faq`, etc.).

---

### Requirement 3

**User Story:** As a developer, I want admin-area CSS in its own file, so that styles specific to the admin portal are grouped together.

#### Acceptance Criteria

1. THE System SHALL create `public/css/admin.css` containing nav, layout, and component styles used exclusively by admin views (`admin-homepage.php`, `admin-dashboard.php`, `admin-postings.php`, `admin-manage-members.php`, `admin-membership-history.php`, `admin-attendance-history.php`).
2. WHEN any admin view is loaded, THE System SHALL link both `shared.css` and `admin.css` — and no inline `<style>` block SHALL remain.
3. THE System SHALL preserve all admin-specific component styles (`.admin-tag`, `.kpi-grid`, `.kpi`, `.activity-list`, `.expiring`, `.split`, `.box`, `.toolbar`, `.data-table-wrap`, `table.data`, `.status-dot`, `.action-tag`, `.announce`, `.compose-panel`, `.board`, `.challenge`, `.section-head-row`, `.plan-bar-row`, etc.).

---

### Requirement 4

**User Story:** As a developer, I want landing-page and login-page CSS in their own files, so that public-facing page styles are isolated from the app portal styles.

#### Acceptance Criteria

1. THE System SHALL create `public/css/landing.css` containing styles used only by `landing.php` (`.hero`, `.hero-inner`, `.hero-cta`, `.plate-badge`, `.rating-row`, `.features`, `.feature`, `.pricing-grid`, `.plate`, `.crowd`, `.crowd-bars`, `.crowd-legend`, `.reviews`, `.review-track`, `.location`, `.loc-box`, `.loc-map`, `.pin`, `.nav-inner`, `.nav-login`, `.sec-head`, `.swatch`).
2. THE System SHALL create `public/css/login.css` containing styles used only by `login.php` (`.card`, `.card::before`, `.back-link`, `.row-between`, `.chk`, `.divider`, `.foot-note`, `.error`).
3. WHEN `landing.php` is loaded, THE System SHALL link `shared.css` and `landing.css` only.
4. WHEN `login.php` is loaded, THE System SHALL link `shared.css` and `login.css` only.

---

### Requirement 5

**User Story:** As a developer, I want every `<link>` tag to use `base_url()`, so that CSS resolves correctly regardless of where CodeIgniter is hosted.

#### Acceptance Criteria

1. THE System SHALL use `<?= base_url('css/shared.css') ?>` syntax for all stylesheet `href` attributes in every view file.
2. WHEN CodeIgniter is hosted in a subdirectory, THE System SHALL resolve CSS paths correctly via `base_url()` without manual path changes.

---

### Requirement 6

**User Story:** As a developer, I want the visual output of every page to be identical before and after the extraction, so that no regressions are introduced.

#### Acceptance Criteria

1. AFTER extraction, THE System SHALL render each view with the same layout, colors, typography, spacing, and component appearance as before.
2. THE System SHALL preserve all inline `style="..."` attributes on individual HTML elements (e.g., bar heights like `style="height:30%"`) — these SHALL NOT be moved to CSS files.
3. THE System SHALL NOT alter any JavaScript, PHP logic, routing, controller code, or HTML structure in any view file.
4. IF a CSS rule appears in only one view, THEN THE System SHALL place it in that view's corresponding CSS file and SHALL NOT include it in a shared file.
