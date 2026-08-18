# Implementation Plan

- [x] 1. Create shared.css with common styles





  - Extract `:root` CSS variables, reset, base `body`, `a`, `h1/h2/h3`, `.wrap`, `.eyebrow` (base, no `::before`), `.btn` variants, `.brand`, `footer`, `::selection`, `.texture`, `.bg-plates`, `.bg-plate` from the common prefix block found in all views
  - Write to `public/css/shared.css`
  - _Requirements: 1.1, 1.3_

- [x] 2. Create landing.css with landing-page-only styles





  - Extract all remaining styles from `landing.php`'s `<style>` block that are not in shared.css — includes `.eyebrow::before`, nav/hero/features/pricing/crowd/reviews/location/footer variants
  - Write to `public/css/landing.css`
  - _Requirements: 4.1_


- [x] 3. Create login.css with login-page-only styles



  - Extract all remaining styles from `login.php`'s `<style>` block — includes `.card`, `.back-link`, `.row-between`, `.chk`, `.divider`, `.foot-note`, `.error`
  - Write to `public/css/login.css`
  - _Requirements: 4.2_



- [x] 4. Create member.css with member portal styles



  - Extract the union of all styles from the 6 member view files that are not in shared.css — nav (yellow dot), `.appnav`, all member-specific components listed in the design
  - Write to `public/css/member.css`
  - _Requirements: 2.1, 2.3_

- [x] 5. Create admin.css with admin portal styles





  - Extract the union of all styles from the 6 admin view files that are not in shared.css — nav (rust dot), `.admin-tag`, all admin-specific components listed in the design
  - Write to `public/css/admin.css`
  - _Requirements: 3.1, 3.3_

- [x] 6. Update public-facing views to use external CSS





  - 6.1 Remove the `<style>` block from `landing.php` and add `<link>` tags for `shared.css` and `landing.css` using `base_url()`
    - _Requirements: 4.3, 5.1_
  - 6.2 Remove the `<style>` block from `login.php` and add `<link>` tags for `shared.css` and `login.css` using `base_url()`
    - _Requirements: 4.4, 5.1_
-

- [x] 7. Update member views to use external CSS











  - 7.1 Remove `<style>` block from `soniers member/homepage.php`, add `shared.css` + `member.css` links
    - _Requirements: 2.2, 5.1_
  - 7.2 Remove `<style>` block from `soniers member/profile.php`, add `shared.css` + `member.css` links
    - _Requirements: 2.2, 5.1_
  - 7.3 Remove `<style>` block from `soniers member/attendance-history.php`, add `shared.css` + `member.css` links
    - _Requirements: 2.2, 5.1_
  - 7.4 Remove `<style>` block from `soniers member/community.php`, add `shared.css` + `member.css` links
    - _Requirements: 2.2, 5.1_
  - 7.5 Remove `<style>` block from `soniers member/membership-plans.php`, add `shared.css` + `member.css` links
    - _Requirements: 2.2, 5.1_
  - 7.6 Remove `<style>` block from `soniers admin/attendance-history.php` (member-nav variant), add `shared.css` + `member.css` links
    - _Requirements: 2.2, 5.1_
- [x] 8. Update admin views to use external CSS














- [ ] 8. Update admin views to use external CSS

  - 8.1 Remove `<style>` block from `soniers admin/admin-homepage.php`, add `shared.css` + `admin.css` links
    - _Requirements: 3.2, 5.1_
  - 8.2 Remove `<style>` block from `soniers admin/admin-dashboard.php`, add `shared.css` + `admin.css` links
    - _Requirements: 3.2, 5.1_
  - 8.3 Remove `<style>` block from `soniers admin/admin-postings.php`, add `shared.css` + `admin.css` links
    - _Requirements: 3.2, 5.1_
  - 8.4 Remove `<style>` block from `soniers admin/admin-manage-members.php`, add `shared.css` + `admin.css` links
    - _Requirements: 3.2, 5.1_
  - 8.5 Remove `<style>` block from `soniers admin/admin-membership-history.php`, add `shared.css` + `admin.css` links
    - _Requirements: 3.2, 5.1_
  - 8.6 Remove `<style>` block from `soniers admin/admin-attendance-history.php`, add `shared.css` + `admin.css` links
    - _Requirements: 3.2, 5.1_
