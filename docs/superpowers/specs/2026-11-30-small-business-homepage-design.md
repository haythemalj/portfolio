# Small-business homepage, CV on its own page

Date: 2026-11-30
Status: draft, waiting for the owner's approval

## Intent

haythemdev.site is a personal portfolio today. The homepage reads like a CV: hero
with "Open to Web & UI/UX Opportunities", about, experience, resume, projects,
services, prices, stats, certificates, leadership, contact.

The owner wants the homepage to sell web design to **small-business owners who
need a website**, under **his own name** (Haythem Aljane, Web Design). A visitor
should leave the homepage thinking: "he can build mine, I know what it costs,
and I know how to start." The CV stays, on its own page, because the owner is
also applying for jobs and recruiters must still find it.

## Goals

- The homepage (`/`) speaks to business owners: what he builds, prices, recent
  work, how a project runs, why him, and a clear way to ask for a quote.
- A new `/cv` page holds everything recruiters need: about, experience, resume,
  certificates, leadership, skills, and the PDF download.
- The French, Arabic and Turkish pages (`/fr`, `/ar`, `/tr`) follow the same
  business order and get the new "How it works" section.
- Every existing link keeps working (no 404s from old `/#experience` style links).

## Non-goals

- No new visual design. Keep the current look, colours, fonts and animations.
- No price changes. The packages in `config/pricing.php` stay as they are.
- No studio name, new logo or new domain.
- No changes to the admin panel, contact form handling or WhatsApp route.
- No `/cv` translations. The CV page is English only, like the CV PDF.

## Anti-goals (would count as failure even if it works)

- Recruiters can no longer find the CV or the PDF.
- The site looks like a job seeker on the homepage ("Open to opportunities",
  "Hire me" aimed at employers) after the change.
- Search ranking for the existing pages drops because URLs or canonical tags
  break, or `/` and `/cv` compete for the same title.
- Anything is deployed or merged without the owner's explicit yes.

## Constraints

- Laravel 8. `/` renders `resources/views/home.blade.php` (a standalone page
  with inline CSS and JS, about 1,130 lines); project cards come from the admin
  panel (`App\Models\Project::active()`).
- `/fr`, `/ar`, `/tr` render `resources/views/landing.blade.php` with text from
  `config/landing.php` and use `layouts.site`. Arabic is right-to-left.
- Prices come from `config/pricing.php` through `partials/pricing.blade.php`.
- The homepage nav is built into `home.blade.php` (lines ~660-700) and
  highlights the section in view with `section[id]` observers.
- Links to `/#about`, `/#projects`, `/#contact`, `/#services` exist in
  `inc/navbar`, `inc/footer`, `layouts/site` and the case-study pages.
- `public/sitemap.xml` is a static file; `SiteStats::sitemapUrls()` counts it.
- Work happens on branch `claude/loving-ptolemy-49m9vd` and goes up as a draft
  pull request. The owner merges and deploys.

## Approaches considered

1. **Rework the English homepage in place (chosen).** Reorder `home.blade.php`
   into the business layout, add "How it works", move the CV sections to a new
   `/cv` page in the same style, and mirror the order on the three translated
   pages. Keeps the design and admin-managed projects. Trade-off: two templates
   to keep in step, as today.
2. **Use the lighter landing template everywhere.** One template for four
   languages, less upkeep. Trade-off: the English homepage loses its richer
   design, and projects stop coming from the admin panel. Rejected.
3. **New design from scratch.** Rejected: no reason given to change the look,
   and much more work.

## Decided by the owner

- Audience: business owners who need a website.
- Brand: his own name, Haythem Aljane, Web Design.
- Keep the CV, on its own page.
- Approach 1.

## Design

### Homepage `/` (English, `home.blade.php`)

New section order:

1. **Hero** (`#hero`): headline aimed at business owners, e.g. "Websites for
   small businesses", with his name and photo kept. Buttons: "Get a quote"
   (to `#contact`) and "See my work" (to `#projects`). Remove "Open to Web &
   UI/UX Opportunities", the typed job titles and "Download CV". The four hero
   stats become client-facing (e.g. delivery from 5 days, mobile-first,
   3 languages, remote worldwide).
2. **Services** (`#services`): reframe the six cards as what a business buys:
   business website, online shop, landing page, redesign, WordPress, care and
   fixes. Same card component.
3. **Prices** (`#pricing`): unchanged, existing partial.
4. **Recent work** (`#projects`): unchanged data source; heading reworded for
   clients.
5. **How it works** (`#process`, new): three or four steps, e.g. "Tell me what
   you need → I design it → you review → launch and support". Reuse existing
   card styles.
6. **Why work with me** (`#why`): replaces the stats strip with short reasons
   (fast delivery, mobile-first, easy to edit, 3 languages, direct contact with
   the person building it). A short "About me" line with a link to `/cv` lives
   here.
7. **Contact** (`#contact`, keeps `#hire`): the existing form and WhatsApp, text
   reworded around getting a quote.

Removed from the homepage: about (full), experience, resume, certificates,
leadership, stats strip.

Head and SEO: title and description reworded for small-business web design;
schema keeps `ProfessionalService` and the offer catalog; `Person` details can
move to `/cv`.

Nav: Home, Services, Prices, Work, How it works, Contact, plus a "CV" link to
`/cv`. Keep LinkedIn, GitHub, WhatsApp icons. Replace the "Download CV" icon
with the CV link.

### New page `/cv`

- Route `GET /cv`, named `cv`. View `resources/views/cv.blade.php`.
- Same look as the homepage. The CSS needed by both pages should be shared, not
  copied (how is left to the builder).
- Sections: about (the current about block), experience, resume, certificates,
  leadership, skills, a "Download CV (PDF)" button, and a link back to the
  homepage and to `#contact`.
- Own title, description and canonical (`/cv`), `Person` schema.
- Nav for this page links back to the homepage sections and to its own sections.

### Old links

- Add a small script on the homepage: if the URL hash is one of `#about`,
  `#experience`, `#resume`, `#certs`, `#leadership`, send the visitor to the
  same anchor on `/cv`. Keeps old shared links working.
- Update internal links that point at removed homepage sections
  (`inc/navbar` "#about") to `/cv`.
- `/about` currently redirects to `/#about`; point it to `/cv` instead.

### Translated pages `/fr`, `/ar`, `/tr`

- `landing.blade.php` already has intro, services, pricing, projects, why,
  contact. Move "why" after projects (it already is) and add a "How it works"
  section between projects and why, with text added to `config/landing.php` for
  each language.
- Hero: keep "Get a quote" and "See my work"; replace the CV button with a small
  link to `/cv` (or remove it; builder's call).
- Reword for small-business owners in each language: hero kicker, lead and
  `<h1>`, the page `<title>` and meta description, and the six service cards
  (to match the business-buyer cards on `/`). *(Builder's call, made so the
  four language versions of the page say the same thing; the owner can veto.)*
  Translations are written by the builder; the owner reviews them in the PR.

### Sitemap

Add `/cv` to `public/sitemap.xml`.

## Left to the builder

- Exact copy (headlines, card text, step text), within the intent above.
  The owner reviews all copy in the PR before anything goes live.
- How to share CSS between `home.blade.php` and `cv.blade.php` (a partial,
  a stylesheet, or a layout).
- Icons for the new sections.
- Tests: at least feature tests that `/` and `/cv` return 200, `/about`
  redirects to `/cv`, and `/fr`, `/ar`, `/tr` render the new section.

## Delivery

Commit on `claude/loving-ptolemy-49m9vd`, push, open a draft pull request.
Before and after screenshots (desktop and phone) of `/`, `/cv` and `/fr` are
sent to the owner in the chat, not committed to the repo, so no images ship
with the merge. "Before" shots come from the live site; "after" shots from a
local run. *(Builder's call.)*
Nothing is merged or deployed without the owner's explicit yes.
