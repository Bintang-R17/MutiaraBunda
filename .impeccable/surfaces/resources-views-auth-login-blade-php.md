---
version: 1
slug: "resources-views-auth-login-blade-php"
primary_target: "resources/views/auth/login.blade.php"
related_targets: ["public/css/adminlte-custom.css","public/js/admin-ui.js"]
---

Scope: `/login`, Operate mode. Audience: clinic staff beginning an administration session. The page must make credential entry obvious, calm, and consistent with the teal panel they already use.

## Direction contract

THESIS: A staff sign-in is a decision, not a marketing moment. One card, two labeled fields, one primary action, and no decorative dependencies.

OWN-WORLD: Admin Ground (`#F4F6F9`) around a white card, Primary Teal (`#147D73`) action, Primary Dark (`#0F665E`) hover, Soft Teal (`#E6F4F2`) focus/support, and Hairline Rule (`#E5E7EB`). Inline SVG icons share one stroke weight.

STORY: The staff member recognizes the clinic's teal, reads a clear purpose line, enters credentials without guessing, sees errors inline, and can reveal the password or return to the public site without leaving the flow.

FIRST VIEWPORT: A centered card on desktop and a full-width card on phones. Header carries the Mutiara Bunda wordmark, `Masuk ke panel administrasi`, and one sentence of purpose. The form shows real labels, placeholder hints, a password toggle, remember checkbox, and full primary submit on small screens.

FORM: Existing AdminLTE teal identity, refined in place. No CDN font, Font Awesome, or Bootstrap bundle; styling lives in the blade plus `adminlte-custom.css`, behavior in `admin-ui.js`.

FINISH: Verified with compiled Blade, detector `[]`, authenticated login POST `302` to `/management`, and passing `npm run build` / `php artisan test`. Error state renders an assertive `role="alert"` summary with links to `#username` / `#password`; `.login-submit` and `.login-toggle` now share the canonical teal hover/focus/disabled/loading states. Fresh first-viewport captures at `.impeccable/review/buttons/login/desktop.png` and `mobile.png`; the automated click probe reports no navigation because the empty submit is validation-guarded, while the authenticated POST check remains `302`. `vendor/bin/pint --test` remains red only on pre-existing PHP style issues. Finish disposition: ship (degraded inline review; image viewing unavailable).
