---
name: "Klinik Bunda Sejahtera"
description: "A public healthcare front door in institutional teal, with the admin panel's teal system preserved for authenticated work."
world: "Institutional Clinical Teal"
seed: "7ca6a276100400fb"
mode: "persuade"
last-verified: "2026-11-26"
colors:
  admin-ground: "#F4F6F9"
  surface-white: "#FFFFFF"
  body-ink: "#212529"
  body-muted: "#4B5563"
  primary-teal: "#147D73"
  primary-dark: "#0F665E"
  primary-deep: "#0D5A53"
  soft-teal: "#E6F4F2"
  panel-leaf: "#D9F2EE"
  hairline-rule: "#E5E7EB"
  accent-orange: "#FF8A1C"
  admin-ink-strong: "#111827"
  admin-muted-strong: "#6B7280"
  admin-placeholder: "#9CA3AF"
  admin-border-soft: "#D1D5DB"
  admin-danger: "#DC2626"
  admin-danger-bright: "#EF4444"
  admin-danger-ink: "#991B1B"
  admin-danger-soft: "#FEF2F2"
  admin-danger-border: "#FECACA"
  admin-success-bright: "#10B981"
  admin-sidebar-wash: "#F6FFFD"
  admin-flat-blue: "#3B82F6"
  admin-flat-amber: "#D97706"
  admin-focus-ring: "rgba(20, 125, 115, 0.18)"
  admin-shadow-soft: "rgba(0, 0, 0, 0.06)"
  admin-shadow-medium: "rgba(0, 0, 0, 0.1)"
  admin-shadow-strong: "rgba(0, 0, 0, 0.12)"
  admin-sidebar-line: "rgba(255, 255, 255, 0.18)"
  admin-sidebar-hover: "rgba(240, 255, 252, 0.72)"
  admin-sidebar-active: "rgba(242, 255, 252, 0.88)"
  admin-neutral-wash: "rgba(107, 114, 128, 0.12)"
  admin-blue-wash: "rgba(59, 130, 246, 0.12)"
  admin-amber-wash: "rgba(245, 158, 11, 0.12)"
  admin-danger-wash: "rgba(239, 68, 68, 0.12)"
typography:
  display:
    fontFamily: "Plus Jakarta Sans"
    fontSize: "clamp(1.9rem, 3.3vw, 2.75rem)"
    fontWeight: 700
    lineHeight: 1.1
    letterSpacing: "-0.035em"
  headline:
    fontFamily: "Plus Jakarta Sans"
    fontSize: "clamp(1.85rem, 3.6vw, 2.85rem)"
    fontWeight: 700
    lineHeight: 1.1
    letterSpacing: "-0.03em"
  hero-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: "1.6rem"
    fontWeight: 700
    lineHeight: 1.1
    letterSpacing: "-0.035em"
  lede:
    fontFamily: "Plus Jakarta Sans"
    fontSize: "1.0625rem"
    fontWeight: 400
    lineHeight: 1.65
  lede-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: "0.9375rem"
    fontWeight: 400
    lineHeight: 1.6
  body:
    fontFamily: "Plus Jakarta Sans"
    fontSize: "1rem"
    fontWeight: 400
    lineHeight: 1.7
    fontFeature: "tabular-nums"
  label:
    fontFamily: "Plus Jakarta Sans"
    fontSize: "0.6875rem"
    fontWeight: 700
    lineHeight: 1.4
    letterSpacing: "0.16em"
  micro:
    fontFamily: "Plus Jakarta Sans"
    fontSize: "0.625rem"
    fontWeight: 700
    lineHeight: 1.4
    letterSpacing: "0.14em"
  admin-body:
    fontFamily: "Source Sans Pro"
    fontSize: "0.9375rem"
    fontWeight: 400
    lineHeight: 1.5
  admin-small:
    fontFamily: "Source Sans Pro"
    fontSize: "0.8125rem"
    fontWeight: 400
    lineHeight: 1.45
  admin-micro:
    fontFamily: "Source Sans Pro"
    fontSize: "0.75rem"
    fontWeight: 400
    lineHeight: 1.4
  admin-control:
    fontFamily: "Source Sans Pro"
    fontSize: "0.875rem"
    fontWeight: 600
    lineHeight: 1.4
  admin-title:
    fontFamily: "Source Sans Pro"
    fontSize: "1.375rem"
    fontWeight: 700
    lineHeight: 1.25
  admin-heading:
    fontFamily: "Source Sans Pro"
    fontSize: "1.5rem"
    fontWeight: 700
    lineHeight: 1.25
  admin-value:
    fontFamily: "Source Sans Pro"
    fontSize: "2rem"
    fontWeight: 700
    lineHeight: 1.1
rounded:
  none: "0"
  xs: "0.375rem"
  sm: "0.4rem"
  md: "0.5rem"
  lg: "0.55rem"
  xl: "0.75rem"
  xxl: "1.25rem"
  pill: "999px"
spacing:
  page-inline: "1rem"
  page-inline-sm: "1.5rem"
  page-inline-lg: "2rem"
  section-block: "4rem"
  section-block-lg: "6rem"
  section-block-xl: "8rem"
components:
  button-primary:
    backgroundColor: "{colors.primary-teal}"
    textColor: "{colors.surface-white}"
    typography: "0.875rem / 600"
    rounded: "{rounded.none}"
    padding: "12px 20px"
  button-primary-hover:
    backgroundColor: "{colors.primary-dark}"
    textColor: "{colors.surface-white}"
    typography: "0.875rem / 600"
    rounded: "{rounded.none}"
    padding: "12px 20px"
  button-secondary:
    backgroundColor: "transparent"
    textColor: "{colors.body-ink}"
    typography: "0.875rem / 600"
    rounded: "{rounded.none}"
    padding: "12px 20px"
  stamp:
    backgroundColor: "transparent"
    textColor: "{colors.primary-teal}"
    typography: "0.875rem / 700 / uppercase"
    rounded: "{rounded.none}"
    padding: "12px 20px"
  ruled-row:
    backgroundColor: "{colors.surface-white}"
    textColor: "{colors.body-ink}"
    typography: "1.125rem / 600"
    rounded: "{rounded.none}"
    padding: "20px 0"
---

# Design System: Klinik Bunda Sejahtera

## Overview

**Creative North Star: "Institutional Clinical Teal"**

The public pages are a working healthcare front door: a slim utility strip, a white navigation bar, one full-field clinic photograph, and white information bands divided by hairline rules. The user chose this canon against RS Kariadi, Siloam Hospitals, and RS Pondok Indah, with Mutiara Bunda's teal palette and the confirmed public name kept intact.

The palette source remains `public/css/adminlte-custom.css`: `#147D73` primary, `#0F665E` hover, `#E6F4F2` soft wash, `#FF8A1C` accent, `#F4F6F9` content ground, and the dark-teal sidebar family. Public surfaces use the flat dark teal value, solid panels, and rules instead of admin chrome or gradient decoration.

Density is specific but calm. A twelve-column grid carries the home page; the hero uses a solid teal information rail over one full-width photograph, and later sections use white or gray bands with ruled service and case rows rather than floating panels. On phones the photograph becomes a short top field, the rail becomes the first full-width block, and the primary action stays inside the first viewport. Nothing depends on motion. The self-hosted typeface is intentionally singular; hierarchy comes from weight, scale, tabular numerals, ruled structure, and disciplined color.

**Key Characteristics:**
- Utility strip and white institutional header, not a booklet cover.
- Full-bleed clinic photograph with a solid teal information rail; no gradient scrim.
- White and gray content bands with ruled service, team, and consultation rows.
- Square corners and record edges; no rounded cards, glass surfaces, grain, or blur.
- Teal marks primary actions and active meaning; orange appears only as a true accent.
- CMS facts are treated as record entries, never embellished with invented claims.


## Colors

The public palette is the clinic's admin teal system reduced to an institutional set: ground, page, ink, one active teal, one deep teal for solid rails and footer, and one rare orange.

**Source:** `public/css/adminlte-custom.css` and the active AdminLTE sidebar class `mb-sidebar-theme`.

### Primary
- **Primary Teal** (`#147D73`): Links, checkbox marks, primary buttons, consultation stamp, active accents, and focus rings.
- **Primary Dark** (`#0F665E`): Hover, active, pressed states, and the flat consultation panel surface.
- **Primary Deep** (`#0D5A53`): Dark-teal utility strip, hero photographic tint, and footer field.
- **Soft Teal** (`#E6F4F2`): Quiet teal washes and selected-state supporting surfaces.

### Secondary
- **Accent Orange** (`#FF8A1C`): Genuine warning, highlight, or status emphasis only. It is not a second brand color.

### Neutral
- **Body Ink** (`#212529`): Primary text and high-emphasis copy.
- **Body Muted** (`#4B5563`): Body copy, captions, metadata, and secondary labels.
- **Body Ink Soft** (`#374151`): Hovered flat-action text and secondary table copy.
- **Admin Ground** (`#F4F6F9`): Page ground and quiet field between white sheets.
- **Surface White** (`#FFFFFF`): Page surfaces, tables, header, footer, and dark-panel emphasis text.
- **Hairline Rule** (`#E5E7EB`): Dividers, page edges, media frames, and quiet borders.
- **Panel Leaf** (`#D9F2EE`): Soft teal accent available for non-text marks; dark surfaces use white text instead.
- **Soft Blue** (`#DBEAFE`): Quiet blue accent and stat-rule support.
- **Soft Green** (`#D1FAE5`): Completed-status wash inside admin tables.
- **Green Ink** (`#065F46`): Completed-status text inside admin tables.
- **Soft Success** (`#F0FDF4`): Completed summary card surface.
- **Soft Warning** (`#FEF3C7`): Pending summary card surface.
- **Pink** (`#BE185D`) and **Soft Pink** (`#FDF2F8`): Gender marker only.

### Admin Action Tones
- **Action Blue** (`#2563EB`) and **Action Blue Dark** (`#1D4ED8`): Detail/preview flat actions and hover.
- **Action Amber** (`#B45309`) and **Action Amber Dark** (`#92400E`): Edit flat actions and hover.
- **Action Danger** (`#DC2626`) and **Action Danger Dark** (`#B91C1C`): Destructive flat actions and hover.

### Named Rules
**The Teal Action Rule.** Primary Teal is the only public conversion color. Consultation stamps use it in place of the rejected oxblood stamp; orange never becomes a decorative call-to-action.

**The Panel Contrast Rule.** Primary Teal lives on white and gray surfaces. Inside the flat Primary Dark consultation panel, use white labels and white/90 body copy so every line clears contrast.

**The No Cream Rule.** Bone paper, warm sheet, and cream grounds are rejected. Public surfaces stay cool and white against the admin gray ground.

## Typography

**Display Font:** Plus Jakarta Sans, self-hosted from `public/assets/fonts/`
**Body Font:** Plus Jakarta Sans, self-hosted from `public/assets/fonts/`
**Label/Mono Font:** None; labels use the same face with weight and tracking.

**Character:** One quiet grotesk carries every voice. It is deliberately not a decorative display face: authority comes from compression, weight, tabular numerals, and the record structure.

### Hierarchy
- **Display** (700, `clamp(1.9rem, 3.3vw, 2.75rem)`, line-height 1.1, tracking -0.035em): Hero statement only; mobile step is 1.6rem with no max-width.
- **Headline** (700, `clamp(1.85rem, 3.6vw, 2.85rem)`, line-height 1.1, tracking -0.03em): Section openings and footer identity.
- **Lede** (400, 1.0625rem desktop / 0.9375rem mobile, line-height 1.65): Hero and section introductions.
- **Title** (700, 1.125–1.25rem, tight leading): Row leaders such as services, facilities, team names, and testimonials.
- **Body** (400, 1rem, line-height 1.7, max 68ch): Narrative copy; `text-wrap: pretty` where supported.
- **Label** (700, 0.6875rem, tracking 0.16em, uppercase): Row labels and metadata only; never a kicker above a heading.
- **Micro** (700, 0.625rem, tracking 0.14em, uppercase): Utility strip and wordmark subtitle.

### Named Rules
**The No Kicker Rule.** No tracked uppercase label sits as its own block directly above a heading. If the words matter, they belong in the heading or in a row after it.

**The Tabular Record Rule.** Counts, ratings, folios, and figures use tabular numerals so the page reads like a maintained record.

## Layout

The public container is `max-w-7xl` with 16/24/32px inline gutters at progressive breakpoints. A 36px dark-teal utility strip carries hours and the WhatsApp link; the 72px white header below it holds the wordmark, links, and mobile disclosure. Major spreads use a twelve-column grid, commonly 5/7 or 6/6, with a wide gutter acting as the page fold. Sections use 64/80/96px vertical rhythm on white or gray bands.

The hero is one full-bleed photograph with a solid teal information rail occupying the left field; the rail holds the headline, lede, primary WhatsApp action, care phases, figures, and hours note. Its primary action must stay wholly inside the first viewport at 1440x900 and 390x844.

Narrow screens keep the same document order: a short photographic field, the teal rail as the first full-width block, then the white and gray bands. The map shrinks to 20rem. The ruled list collapses its metadata under the row title rather than hiding it. Navigation links remain reachable in the mobile disclosure and footer.

## Elevation & Depth

The system is flat. Depth is made from white surface value, admin gray ground, hairline rules, solid teal panels, and one flat photographic tint; there are no resting shadows, glows, glass layers, blur, or grain textures. Focus is expressed with a two-pixel Primary Teal outline and a three-pixel offset.

### Named Rules
**The Flat Page Rule.** Depth comes from material value and rules, never from floating card elevation.

**The Solid Field Rule.** Hero legibility comes from a solid teal information rail, not a gradient scrim or blurred overlay.

## Shapes

Every corner is square (`0px`). Surfaces are whole bands with hairline borders or inline rows divided by rules. The stamp is the only double-rule geometry. Hero photography is a full-bleed rectangle; section media are square-cornered rectangles with caption strips, not rounded crops or gradient overlays.

## Components

### Buttons
- **Shape:** Square, 48px minimum height, 20px horizontal padding.
- **Primary:** Primary Teal background, white text; hover moves to Primary Dark. Inside the teal hero rail the button inverts to white with Primary Dark text.
- **Secondary / Ghost:** Transparent with hairline border; on the dark panel the border and text become white.
- **Focus:** Two-pixel Primary Teal outline, three-pixel offset.

### Stamp
- **Character:** The consultation action reads like a stamped decision on a clinic form.
- **Shape:** Square with a 2px Primary Teal border and inset double rule; inverted to white on the dark footer.
- **State:** Rest is Primary Teal text on white; hover fills teal with white text.

### Ruled Rows
- **Character:** A clinical directory rather than a card.
- **Shape:** Checkbox or metadata column, title/description column, optional action column.
- **Rule:** One hairline divider below each row; no enclosed boxes, nested cards, or shadow.

### Navigation
- **Utility strip:** Dark teal, left-aligned hours, centered CMS site name, right-aligned WhatsApp link; the center value drops on phones.
- **Desktop:** White bar with wordmark, quiet text links, and a teal WhatsApp text link.
- **Mobile:** Square disclosure toggle; the panel opens inline below the header with full-width ruled links and Escape/resize dismissal.

### Consultation Panel
- **Character:** A dark teal page where WhatsApp templates are listed as decisions on a form.
- **Shape:** Square panel using a flat Primary Dark field, ruled template rows, white secondary buttons on the dark field.
- **Contrast:** Labels use white; body copy uses white/90, never Primary Teal on teal.

### Media & Map
- **Hero media:** Full-bleed local clinic photograph with a flat dark-teal tint and a small white caption card; no gradient or blur.
- **Section media:** Square-cornered image frame with a hairline caption strip below.
- **Map:** Square frame with a real iframe when the CMS value is a URL, raw embed markup when supplied, and a text fallback otherwise. Height is restrained so it never becomes a blank void.

## Admin Surface (Operate)

### World
- The administration keeps its existing teal identity. `public/css/adminlte-custom.css` is the source of truth; no external hospital brand was adopted.
- Working surfaces stay on Admin Ground `#F4F6F9` with white cards, `#147D73` primary, `#0F665E` hover, `#E6F4F2` soft wash, `#FF8A1C` accent, and the dark-teal sidebar family.

### Login
- One centered, responsive card with a real `Username` label, a real `Kata sandi` label, a password visibility toggle, and inline error/success alerts.
- No CDN font, Font Awesome, or Bootstrap bundle. The page uses the admin token stylesheet, inline SVG icons, and `public/js/admin-ui.js`.
- Submit state disables the button, marks the form `aria-busy`, and shows a small spinner. Focus stays as a teal ring, not a glow.

### Dashboard & CRUD
- Page headers use `.admin-page-heading` with one line of purpose. Tables use uppercase column labels, `scope="col"`, middle-aligned cells, and a soft teal hover.
- Repeated decisions share `.btn-theme-primary`, `.btn-theme-outline`, `.badge-theme-soft`, `.admin-toolbar`, `.admin-empty-state`, and `btn-flat-*` action buttons.
- Every admin button follows one role map: primary `.btn-theme-primary`, secondary/reset/export `.btn-theme-outline`, row and filter actions `.btn-flat-*`, status controls `.btn-toggle[aria-pressed]`, icon-only actions `.btn-icon-*`, and destructive actions `.btn-flat-danger`. Hover, focus-visible, active, disabled, pressed, and loading states are defined once in `adminlte-custom.css`.
- `data-loading-link` marks navigation links with the same spinner/`aria-busy` treatment as submit buttons; `data-confirm` and `data-loading` remain the form-level handlers from `public/js/admin-ui.js`.
- Delete and other destructive forms use `data-confirm` and `data-loading` from `public/js/admin-ui.js` instead of inline `onsubmit` handlers.
- KPI cards come from `components/kpi-card.blade.php`; no gradients, hover lift, or colored accent strips. Tabs remain deep-linkable by hash.
- Alerts use `role="status"` / `role="alert"` and auto-dismiss through `data-auto-dismiss`. Loading and password toggles expose `aria-busy` and `aria-pressed`.

### Boundary
- This is Operate refinement inside the authenticated surface. Public pages keep the separate Institutional Clinical Teal contract; admin branding must not be copied into public surfaces.

## Do's and Don'ts

### Do:
- **Do** use the CMS name, contact values, services, facilities, team, and testimonials as the record of truth.
- **Do** let ruled rows and checkbox marks carry rhythm instead of section numbers.
- **Do** use tabular numerals and quiet metadata to make facts feel maintained.
- **Do** keep the primary WhatsApp action visible in the first viewport and reachable in the footer.
- **Do** record provenance on rasters that ship, including pre-existing uploads.

### Don't:
- **Don't** add kickers or eyebrows above headings.
- **Don't** use cream, bone paper, oxblood, or the rejected booklet palette.
- **Don't** use rounded cards, glass blur, grain, gradient text, gradient scrims, ghost shadows, or same-size icon tiles.
- **Don't** invent credentials, addresses, hours, prices, outcomes, or doctor identities.
- **Don't** use the conflicting Mutiara Bunda admin logo on public pages.
- **Don't** attach a local photo to a named person unless the CMS record resolves to that image.
