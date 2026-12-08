# Task Understanding

## Summary
I will build a responsive, custom classic WordPress theme for a university website. The
work will include the Figma-inspired home page, a listing of program cards, related
program detail pages, an enquiry modal, and a thank-you state. I will create a public
`program` custom post type with a hierarchical `program-type` taxonomy and 10 sample
programs. The implementation will also include a React metabox for programme metadata,
custom routes, an Interactivity API filter, and a REST-based click tracking log.

## Task breakdown and order
1. DDEV WordPress setup and repository branches (1 hour)
2. Task understanding, theme shell, and responsive home layout (1.5 hours)
3. CPT, taxonomy, custom fields, and sample content (1 hour)
4. React admin repeater metabox and build (1.5 hours)
5. Frontend routes, card/detail templates, modal, and breadcrumbs (1.5 hours)
6. Interactivity filter and tracking REST endpoint (1 hour)
7. WXR/DB export, README, verification, and Git promotion (0.5 hour)

## Architecture
The theme will contain all custom code. The intended structure is:

```text
web/wp-content/themes/university-programs/
  assets/css/style.css
  assets/js/frontend.js
  src/admin/program-meta.js
  build/
  template-parts/program-card.php
  front-page.php
  header.php
  footer.php
  archive-program.php
  single-program.php
  functions.php
  style.css
```

A classic theme is chosen because it provides direct control over routing and template
output with no third-party dependencies. WordPress core rewrite rules and REST routes
will provide the required behaviour.

## Technical approach
**(a) Building:** The CPT and taxonomy will be registered in `functions.php`; custom
rewrite query variables will map `/programmes`, term URLs, and programme detail URLs
to theme templates. Reusable card markup will live in `template-parts/program-card.php`.
React will use `@wordpress/element`, `@wordpress/components`, `@wordpress/media-utils`,
and `@wordpress/scripts`.

**(b) Tracking:** One PHP helper will build and escape JSON payloads. Delegated vanilla
JavaScript will send `navigator.sendBeacon` or `fetch(... keepalive: true)` to a public
REST endpoint. The endpoint will strictly validate and append JSON Lines events to
`wp-content/uploads/logs/data-track.log`, with locking and unknown-key removal.

**(c) Interactivity:** The filter bar will use WordPress Interactivity API directives
and a store. It will update history, preserve no-JS links, and expose loading and empty
states. Static card markup is the fallback and REST supplies bonus dynamic updates.

## Assumptions
The Figma file is a design reference and its exact content cannot be extracted because
the shared file requires Figma editor access. I will reproduce the visible style:
deep navy backgrounds, warm white surfaces, blue accents, a compact header, and card
grids. “Related programmes” will use the central programs listing style.

## Questions
No confirmation is required for implementation if the shared brief and design are the
only sources. The final repository owner and hosting URL will be supplied separately.

## Risks
Figma access, browser/editor differences, WordPress rewrite caching, and React build
compatibility are the highest risks. If time runs short, I will keep REST bonus behaviour,
Schema.org, and animation polish lower priority than routing, CPT data, admin UI,
tracking, and the requested layouts.
