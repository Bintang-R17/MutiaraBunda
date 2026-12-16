---
version: 1
slug: "admin-crud-management"
primary_target: "resources/views/Admin/marketing/services/index.blade.php"
related_targets: ["resources/views/Admin/marketing/services/create.blade.php","resources/views/Admin/marketing/services/edit.blade.php","resources/views/Receptionist/bayi/index.blade.php","public/js/admin-ui.js","public/css/adminlte-custom.css"]
---

Scope: Admin and Receptionist CRUD/manajemen screens, Operate mode. Audience: staff creating, editing, toggling, reviewing, and deleting CMS or patient records. No backend, route, model, or data changes are in scope.

## Direction contract

THESIS: A management screen is a working register. It makes the current records, their state, and the next action obvious without decorative chrome.

OWN-WORLD: Admin teal tokens from `adminlte-custom.css`. Primary actions are filled teal; secondary actions are outline teal; destructive and quiet actions use tonal flat buttons. Badges use soft teal. Tables use uppercase hairline headers and soft teal hover.

STORY: The staff member reads a short purpose line, finds a record in a scannable table, opens or toggles it with a consistent control, and deletes only after a shared confirmation. Empty states explain the next step instead of showing a blank cell.

FIRST VIEWPORT: Page heading, alert area, table or form card, and toolbar. On phones the table scrolls inside its card and footer actions remain reachable.

FORM: `data-confirm`, `data-loading`, `data-icon-preview`, and `data-auto-dismiss` replace repeated inline jQuery and `onsubmit` handlers. Shared CSS utilities replace hardcoded blue/pink values and the unused `btn-theme-outline` class is now defined.

FINISH: Verified with compiled Blade, no remaining `onsubmit=` confirm handlers, detector `[]`, and passing `npm run build` / `php artisan test`. Services row actions have visible labels, record-specific accessible names, a stable `.btn-toggle[aria-pressed]`, and a separated `.admin-action-danger`. All legacy `btn-*` classes, inline button styles, and dynamic `btn {{ ... }}` patterns are gone from `resources/views`; authenticated marker checks pass on `/administrasi/pasien`, `/administrasi/obat`, `/administrasi/pemeriksaan`, and `/administrasi/laporan/pemeriksaan`. The `.impeccable/review/a11y/services/` capture remains from the prior a11y pass because authenticated visual capture is unavailable. `vendor/bin/pint --test` remains red only on pre-existing PHP style issues. Finish disposition: ship (degraded inline review; image viewing unavailable).
