# University Programs WordPress Site

A custom DDEV-hosted WordPress 7.1.5 site built for the practical test. The theme is a
classic theme so PHP templates, rewrite rules, reusable card markup, and REST tracking
can remain explicit and dependency-free.

## Requirements

- DDEV
- Docker
- Node.js and npm

## Local setup

```powershell
ddev start
ddev wp core install --url=https://university-website.ddev.site --title="University Programs" --admin_user=admin --admin_password="Admin123!" --admin_email=admin@example.com --skip-email
ddev wp theme activate university-programs
ddev wp rewrite flush --hard
ddev wp university seed
```

Then visit `https://university-website.ddev.site`.

WP admin: `https://university-website.ddev.site/wp-admin/`

## Homepage design

The homepage follows the supplied six-screen reference: dark navy header with a yellow
Apply Now button, a three-slide carousel using the same city image with different text,
Careers and Employability, two linked programme cards, and the footer. The header color
is `#111D2F`, the programme/hero gradient uses `#082B40`, and CTA yellow is `#FBCB3B`.
The homepage programme cards open their Undergraduate or Postgraduate listing without
filter controls; Study and Admission in the header open all programmes with filters.

The local photos are bundled so the page does not depend on remote image requests.
The photo credits/source pages are:

- City hero: [Unsplash photo](https://images.unsplash.com/photo-1477959858617-67f85cf4f1df)
- Careers and student collaboration: [Unsplash photo](https://images.unsplash.com/photo-1529156069898-49953e39b3ac)
- Undergraduate study photo: [Unsplash photo](https://images.unsplash.com/photo-1516321318423-f06f85e504b3)
- Postgraduate study photo: [Unsplash photo](https://images.unsplash.com/photo-1521737711867-e3b97375f902)

Programme detail pages use a responsive hero and a local study-level image when no
custom featured image is set. Apply Now opens the interest form and preselects the
current programme; Enquire now links to the contact section.

## Build the React metabox

The source is in `web/wp-content/themes/university-programs/src/admin/program-meta.js`.
The custom Program Information panel supports draggable and button-based section
reordering, collapsible rows, and Media Library images. It saves through the WordPress
REST API with a REST nonce and post-specific edit capability checks; metadata is
validated and sanitized on the server. The compiled file is committed in `build/`.

The Programs admin menu opens a custom dashboard with programme counts, search,
type/status filters, paginated results, and links to edit or view each programme.

```powershell
cd web/wp-content/themes/university-programs
npm install
npm run build
```

## Routes

- `/` - Home
- `/programmes/` - All programmes grouped by type
- `/programmes/undergraduate/` - Undergraduate programmes without filter controls
- `/programmes/postgraduate/` - Postgraduate programmes without filter controls
- `/programmes/{program-slug}/` - Programme detail

## Theme folder structure

```text
TASK-UNDERSTANDING.md
university-programs.xml
README.md
AI-PROMPTS.md
web/wp-content/themes/university-programs/
  assets/css/
  assets/js/
  build/
  inc/
  src/admin/
  template-parts/
  archive-program.php
  front-page.php
  header.php
  footer.php
  functions.php
  index.php
  single-program.php
```

## Tracking

The public `POST /wp-json/programs/v1/track` route validates the click payload and strips
unknown keys. It is public because the brief requires tracking without user login and
strict allowlists, size limits, slugs, string limits, and JSON validation protect it.
No IP address, email, cookie, or personal data is stored.

Logs are written with `LOCK_EX` to:

`wp-content/uploads/logs/data-track.log`

The directory contains `index.php` and `.htaccess` deny/index protection. The directory
and log path are filterable with `university_programs_tracking_log_directory` and
`university_programs_tracking_log_path`.

Sample log lines:

```json
{"timestamp":"2026-12-07T16:02:34+00:00","page_url":"/programmes/","payload":{"type":"click","event":"link","link":{"label":"home-logo"},"content_data":{"sectionName":"global-header","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-07T16:05:11+00:00","page_url":"/programmes/undergraduate/","payload":{"type":"click","event":"link","link":{"label":"filter-undergraduate"},"content_data":{"sectionName":"programme-listing","uiComponent":"componentLink"}}}
```

Sample tracked events: 
{"timestamp":"2026-12-07T16:02:34+00:00","page_url":"\/programmes\/","payload":{"type":"click","event":"link","link":{"label":"home-logo"},"content_data":{"sectionName":"global-header","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-07T16:05:11+00:00","page_url":"\/programmes\/undergraduate\/","payload":{"type":"click","event":"link","link":{"label":"filter-undergraduate"},"content_data":{"sectionName":"programme-listing","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-07T16:08:28+00:00","page_url":"\/","payload":{"type":"click","event":"button","button":{"label":"open-enquiry-form"},"content_data":{"sectionName":"home-hero","uiComponent":"componentButton"}}}
{"timestamp":"2026-12-07T16:08:34+00:00","page_url":"\/","payload":{"type":"click","event":"button","button":{"label":"close-enquiry-form"},"content_data":{"sectionName":"programme-overview","uiComponent":"componentButton"}}}
{"timestamp":"2026-12-07T16:08:35+00:00","page_url":"\/","payload":{"type":"click","event":"link","link":{"label":"hero-explore-programmes"},"content_data":{"sectionName":"home-hero","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-07T16:12:08+00:00","page_url":"\/","payload":{"type":"click","event":"link","link":{"label":"footer-undergraduate"},"content_data":{"sectionName":"global-footer","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-07T16:12:09+00:00","page_url":"\/","payload":{"type":"click","event":"link","link":{"label":"footer-postgraduate"},"content_data":{"sectionName":"global-footer","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-07T16:12:17+00:00","page_url":"\/programmes\/postgraduate\/","payload":{"type":"click","event":"link","link":{"label":"filter-postgraduate"},"content_data":{"sectionName":"programme-listing","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-07T16:12:19+00:00","page_url":"\/programmes\/","payload":{"type":"click","event":"link","link":{"label":"filter-all"},"content_data":{"sectionName":"programme-listing","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-07T16:12:30+00:00","page_url":"\/programmes\/","payload":{"type":"click","event":"link","link":{"label":"filter-all"},"content_data":{"sectionName":"programme-listing","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-07T16:12:31+00:00","page_url":"\/programmes\/undergraduate\/","payload":{"type":"click","event":"link","link":{"label":"filter-undergraduate"},"content_data":{"sectionName":"programme-listing","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-07T16:12:31+00:00","page_url":"\/programmes\/postgraduate\/","payload":{"type":"click","event":"link","link":{"label":"filter-postgraduate"},"content_data":{"sectionName":"programme-listing","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-07T16:12:47+00:00","page_url":"\/programmes\/","payload":{"type":"click","event":"link","link":{"label":"ba-business-management"},"content_data":{"sectionName":"programme-listing","uiComponent":"componentCard"}}}
{"timestamp":"2026-12-07T16:12:57+00:00","page_url":"\/programmes\/ba-business-management\/","payload":{"type":"click","event":"link","link":{"label":"apply-now"},"content_data":{"sectionName":"programme-overview","uiComponent":"componentLink"}}}



## Git workflow

Branches should be promoted as:

`main <- uat <- dev <- feature/*`

The local repository was initialized with `main`, `uat`, and `dev`. Feature work was
kept on `feature/*` branches rather than committed directly to protected branches.

PR workflow 
PR	              Base	   Compare
Feature → Dev	    dev	     feature/programs
Dev → UAT	        uat	     dev
UAT → Main	      main	   uat

## Plan vs Actual

The implementation followed the task understanding plan. Figma access was read-only,
so the exact proprietary frame content could not be copied. A close navy/cream,
responsive interpretation was used for the six requested screens and interactions.

## Deliverables

- `TASK-UNDERSTANDING.md`
- `AI-PROMPTS.md`
- `university-programs.xml`
- Theme source and committed `build/`
- Database export (if available in the repository as `university-programs.sql`)

