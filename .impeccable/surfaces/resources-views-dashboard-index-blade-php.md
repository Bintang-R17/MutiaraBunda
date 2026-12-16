---
version: 1
slug: "resources-views-dashboard-index-blade-php"
primary_target: "resources/views/dashboard/index.blade.php"
related_targets: ["resources/views/components/kpi-card.blade.php","resources/views/components/admin-empty-state.blade.php","public/css/adminlte-custom.css"]
---

Scope: `/dashboard`, Operate mode. Audience: staff scanning today's service state and moving between overview, insight, business, and patient panels.

## Direction contract

THESIS: A dashboard is a maintained operating sheet. It reports real CMS numbers in a quiet grid and lets a staff member leave for the related CRUD screen without hunting.

OWN-WORLD: White cards on Admin Ground, teal active tabs, soft teal table hover, tabular KPI values, and hairline rules. Accent orange stays reserved; status color only marks genuine need for action.

STORY: The operator sees today's checks, patients, revenue, and pending work first; reads compact ranked lists; switches panels by visible tabs or a deep link; and recognizes every table and control from other admin screens.

FIRST VIEWPORT: Header with one purpose line, four-tab card, and a four-column KPI row that collapses to two columns on phones. No card lifts, gradients, or decorative icon strips.

FORM: Shared `kpi-card` and `admin-empty-state` components replace repeated inline styles. Chart colors use the admin palette. Tab state remains hash-addressable.

FINISH: Verified with compiled Blade, detector `[]`, authenticated `/management` response `200` with all four KPI labels, and passing `npm run build` / `php artisan test`. Tabs expose `tablist`/`tab`/`tabpanel` semantics, roving `tabindex`, Arrow/Home/End navigation, and JS-only panel hiding. Finance/report links now use `.btn-theme-primary` / `.btn-theme-outline` with `data-loading-link`; authenticated marker checks pass on `/management`. The `.impeccable/review/a11y/dashboard/` capture remains from the prior tab pass because authenticated visual capture is unavailable. `vendor/bin/pint --test` remains red only on pre-existing PHP style issues. Finish disposition: ship (degraded inline review; image viewing unavailable).
