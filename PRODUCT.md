# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

Primary users are prospective and existing patients, especially mothers and families seeking maternal, newborn, and child healthcare. Inferred from the brief: visitors span different ages and arrive on phones or desktops, often needing to understand services quickly and decide whether to contact or visit the clinic.

## Product Purpose

MutiaraBunda is a healthcare clinic website whose public landing pages establish trust, explain the clinic's services, provide essential information, and encourage visitors to contact or visit. Success is a visitor who can understand the care offered, find practical information, and complete the existing WhatsApp consultation path or locate the clinic.

## Positioning

The verified positioning is intentionally narrow: maternal and child health care, expressed in current CMS copy as continuity from pregnancy and birth to child growth and family consultation. No additional specialty, credential, coverage area, pricing, or outcome claim is confirmed.

## Operating Context

- Public site language is Indonesian (`lang="id"` in `resources/views/LandingPage/layout.blade.php`).
- Public routes are `/`, `/about`, `/services`, and `/contact` in `routes/web/public.php`.
- Content is loaded by `app/Http/Controllers/LandingPageController.php` from `SiteSetting`, `HeroSection`, `Service`, `AboutSection`, `Facility`, `ContactSection`, `Team`, and `Testimonial` records.
- Clinic staff manage content through authenticated `/management/marketing/*` CRUD screens.
- Conversion is link-based: WhatsApp deep links, `tel:`, `mailto:`, and a Google Maps embed. There is no public contact form.
- The live CMS publishes the name **Klinik Bunda Sejahtera**; the user confirmed this is the identity the redesigned public pages must display.

## Capabilities and Constraints

- Preserve Laravel 10 server-rendered Blade architecture, Tailwind 3, Vite 5, public routes, CMS models, admin CRUD, and all existing integrations.
- Do not modify unrelated application modules, backend routes, database records, or seeders for this redesign.
- Do not invent services, doctors, credentials, testimonials, addresses, phone numbers, email addresses, hours, ratings, or other factual claims.
- The user confirmed that existing CMS contact values remain unchanged even where they are placeholders.
- Existing WhatsApp normalization, prefilled message templates, `tel:` / `mailto:` links, anchor links, and map embed behavior must keep working.
- Visible image assets must come from the CMS or existing local files; missing files must not appear as broken images.
- No new dependencies are required or desired.

## Brand Commitments

- Public name: **Klinik Bunda Sejahtera**, as published by the live CMS and confirmed by the user.
- User-confirmed character: professional and trustworthy, warm and welcoming, human, clean, modern, calm, comfortable, and accessible to visitors of different ages.
- User-confirmed rejections: generic AI-generated website aesthetics, excessive gradients and glassmorphism, unnecessary animations, overly decorative elements, cluttered layouts, excessive rounded cards, and generic stock-template appearance.
- User-confirmed visual source: public colors must derive from the existing admin panel teal system (`#147D73` primary, `#0F665E` hover, `#F4F6F9` ground); the cream/booklet palette is rejected as too AI.
- User chose the familiar institutional healthcare canon on 2026-11-26: public pages should sit alongside RS Kariadi, Siloam Hospitals, and RS Pondok Indah at full craft fidelity, while keeping the Mutiara Bunda teal palette and the confirmed public name.
- User redirected the landing page on 2026-12-16: more interactive like bidanvitacare.id, but light and never excessive; teal and orange both carry the palette (orange is no longer a rare accent and may mark conversion actions). The user again chose the category standard (canon), now to sit alongside bidanvitacare.id, Halodoc, and RS Pondok Indah. The result must not feel stiff or hospital-cold, and must not read as a template or AI-generated.
- User pinned on 2026-12-16 (after seeing the dark-rendered mockup): a light page with white as the true base like Halodoc, teal about 30% of the surface and orange about 10%, a soft overall feel, a Halodoc-like professional layout, light animation allowed, and the schedule shown as this month's doctor calendar. The page is light-only; it must not render dark.
- User clarified on 2026-12-16 the real business: a Praktik Mandiri Bidan (PMB), not a clinic. Midwives practise daily; each month a partner obstetrician (dokter kandungan) visits on set dates for USG and pregnancy examinations, and the public schedule exists so patients know when the doctor is present. There is no appointment system: patients walk in, and WhatsApp is for questions. Besides midwifery care (pregnancy consultation and monitoring, child health, general family complaints), the PMB runs Spa Baby & Mom (for pregnant and postpartum mothers and children under five) and a pregnancy yoga class. Dummy prices for spa, yoga, and USG may be shown in the mockup, clearly marked as examples, until the PMB supplies real ones. Ask before replacing the CMS public name, which still says "Klinik".
- User confirmed on 2026-12-16 that the clinic will supply per-day practice schedules and an FAQ; prices and BPJS information are not confirmed and must not be shown. The primary action is a ready-to-send WhatsApp message.
- Existing logo files carry the Mutiara Bunda name and are admin assets; do not substitute them for the confirmed public identity unless the CMS explicitly sets a logo.
- User-confirmed admin scope on 2026-11-26: refine the login page and CRUD/manajemen screens in the current teal admin identity; JS changes are allowed. Siloam is not a design reference.
- Admin refinement changes presentation only: no backend, routes, CMS models, seeders, or data values were changed for this request.
- Private admin test credentials were supplied for verification and are deliberately not recorded in product documentation.

## Evidence on Hand

- Live CMS content: hero copy, about copy, vision/mission, services, facilities, team profiles, contact details, social links, testimonials, operating hours, and map embed.
- Local assets: `public/assets/branding/logo-mutiara-bunda.png`, uploaded hero images under `storage/app/public/hero/`, an uploaded about image under `storage/app/public/about-sections/`, a team photo under `storage/app/public/teams/`, and uploaded logo copies under `storage/app/public/site-settings/logo/`.
- Confirmed uncertainty: several live contact values are placeholders (`.example` emails/socials, `000` phone numbers, `Kota Contoh`, fake map coordinates); do not replace them without verified data.
- Confirmed uncertainty: the live CMS name conflicts with repository, README, and admin branding naming; the user resolved this for the public site in favor of the live CMS name.
- Confirmed uncertainty: some CMS image paths point to missing local files; view-level fallbacks are required.

## Product Principles

- Trust comes from verifiable specifics, not fabricated proof.
- The CMS is the source of public truth; presentation changes must not silently rewrite it.
- Healthcare information must be legible, calm, and usable across ages and devices.
- Warmth should be expressed through clarity and care in details, not decoration.

## Accessibility & Inclusion

- Public copy is Indonesian.
- The visitor population includes different ages; avoid tiny labels, weak contrast, unclear controls, and motion-dependent content.
- Preserve and strengthen keyboard navigation, visible focus, semantic headings/landmarks, meaningful alt text, and reduced-motion behavior.
