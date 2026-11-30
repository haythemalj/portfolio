# Small-Business Homepage Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Turn `/` into a page that sells web design to small-business owners under Haythem Aljane's name, move the CV content to a new `/cv` page, and give `/fr`, `/ar`, `/tr` the same business order.

**Architecture:** Rework `resources/views/home.blade.php` in place. Its inline `<style>` block moves to a partial that both `home` and a new `cv` view include, so the two pages share one look without a build step. Translated pages keep `landing.blade.php` + `config/landing.php`, with new text keys for a "How it works" section.

**Tech Stack:** Laravel 8, Blade, PHP 8.3, PHPUnit feature tests on in-memory SQLite.

**Spec:** `docs/superpowers/specs/2026-11-30-small-business-homepage-design.md`

## Global Constraints

- Keep the current look: colours, fonts, animations, card components. No new design.
- No price changes: `config/pricing.php` is not edited.
- Brand is "Haythem Aljane, Web Design". No studio name, logo or domain change.
- No changes to the admin panel, `ContactController`, the `/whatsapp` route or `partials/whatsapp-button`.
- `/cv` is English only.
- Every old link keeps working: `/about`, `/#about`, `/#experience`, `/#resume`, `/#certs`, `/#leadership` reach the matching place on `/cv`.
- The homepage keeps `#hero`, `#services`, `#pricing`, `#projects`, `#contact` and `#hire` anchors (linked from other pages).
- Work on branch `claude/loving-ptolemy-49m9vd`; push to it and update draft PR haythemalj/portfolio#39. **Never merge, never deploy.**
- Screenshots go to the owner in chat, not into the repo.
- Commit messages end with the session's attribution lines.

## Review Focus

1. Someone opens an old shared link like `/#experience` → they land on `/cv#experience`, not the top of the business page. (Task 4 test + Task 6 browser check.)
2. No active projects in the database → the homepage still renders with the other sections. (Task 4 test runs on an empty database.)
3. The quote form still submits from the homepage → `id="contactForm"` and the `contact.send` route stay in the page. (Task 4 test.)
4. Arabic page is right-to-left → the new "How it works" section reads right-to-left like the rest. (Task 5 test asserts `dir="rtl"`; Task 6 screenshot.)
5. Phone width (390px) → new sections stack without horizontal scroll. (Task 6 browser check.)

---

### Task 1: Test harness

The suite cannot boot today: no `APP_KEY` and no database in tests.

**Files:**
- Modify: `phpunit.xml` (the commented `DB_CONNECTION` / `DB_DATABASE` lines near line 24)
- Modify: `tests/Feature/ExampleTest.php`

**Interfaces:**
- Produces: feature tests that use `Illuminate\Foundation\Testing\RefreshDatabase` get a migrated in-memory SQLite database.

- [ ] **Step 1: Run the suite to see it fail**

Run: `php artisan test`
Expected: FAIL, `MissingAppKeyException`.

- [ ] **Step 2: In `phpunit.xml`, set `APP_KEY` to a fixed test value (`base64:` + 32 random bytes, generated once), and uncomment `DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`**

- [ ] **Step 3: Add `use RefreshDatabase;` to `ExampleTest`**

- [ ] **Step 4: Run the suite**

Run: `php artisan test`
Expected: 2 passed. If a migration fails on SQLite, fix the migration only if the fix is SQLite-safe and MySQL-neutral; otherwise stop and report.

- [ ] **Step 5: Commit** — `git commit -m "Make the test suite run on in-memory SQLite"`

---

### Task 2: Shared page styles

**Files:**
- Create: `resources/views/partials/site-styles.blade.php`
- Modify: `resources/views/home.blade.php:117-650` (the `<style>…</style>` block)
- Test: `tests/Feature/SitePagesTest.php`

**Interfaces:**
- Produces: `@include('partials.site-styles')` emits the complete `<style>` block both pages use.

- [ ] **Step 1: Write the failing test**

```php
class SitePagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_uses_shared_styles()
    {
        $html = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('--nav-w', $html);
        $this->assertSame(1, substr_count($html, '<style>'));
    }
}
```

- [ ] **Step 2: Run it** — `php artisan test --filter=SitePagesTest` → passes already (styles are inline). This is a guard, not a red test; continue.

- [ ] **Step 3: Move lines 117–650 verbatim into `partials/site-styles.blade.php`; replace them in `home.blade.php` with `@include('partials.site-styles')`**

- [ ] **Step 4: Run** `php artisan test` → all pass. Also `diff` the rendered `/` HTML before and after (save with `php artisan tinker` or a test dump): no change.

- [ ] **Step 5: Commit** — `git commit -m "Move homepage styles into a shared partial"`

---

### Task 3: The `/cv` page

**Files:**
- Create: `resources/views/cv.blade.php`
- Modify: `routes/web.php` (add route; change `/about` redirect at line 87)
- Modify: `public/sitemap.xml` (add `/cv` after `/tr`, `lastmod` = commit date, `changefreq` monthly, `priority` 0.7)
- Test: `tests/Feature/SitePagesTest.php`

**Interfaces:**
- Consumes: `partials.site-styles` (Task 2).
- Produces: route `GET /cv` named `cv`; anchors `#about`, `#experience`, `#resume`, `#certs`, `#leadership` on that page (Task 4 redirects to them).

- [ ] **Step 1: Write the failing tests**

```php
public function test_cv_page_has_the_cv_sections()
{
    $html = $this->get('/cv')->assertOk()->getContent();
    foreach (['about', 'experience', 'resume', 'certs', 'leadership'] as $id) {
        $this->assertStringContainsString('id="'.$id.'"', $html);
    }
    $this->assertStringContainsString('/CV_Haythem_Aljane.pdf', $html);
    $this->assertStringContainsString('<link rel="canonical" href="'.rtrim(config('app.url'), '/').'/cv">', $html);
    $this->assertStringContainsString('"@type":"Person"', $html);
}

public function test_about_redirects_to_cv()
{
    $this->get('/about')->assertRedirect('/cv');
}

public function test_sitemap_lists_cv()
{
    $this->assertStringContainsString('<loc>https://haythemdev.site/cv</loc>', file_get_contents(public_path('sitemap.xml')));
}
```

- [ ] **Step 2: Run** `php artisan test --filter=SitePagesTest` → the three new tests FAIL (404 / wrong redirect / missing loc).

- [ ] **Step 3: Build `cv.blade.php`**

- `<head>`: title `Haythem Aljane | CV, Web UI/UX Designer & E-commerce Developer`; description about his experience and skills for recruiters; canonical `{$siteUrl}/cv`; OG tags mirroring the homepage's; JSON-LD with the `Person` node moved from the homepage schema (`json_encode`, same flags as today, so the output contains `"@type":"Person"`); `@include('partials.site-styles')`.
- Nav: same markup as the homepage nav, links to `#about`, `#experience`, `#resume`, `#certs`, `#leadership` on this page, a "Home" link to `/` and a "Get a quote" link to `/#contact`; LinkedIn, GitHub, WhatsApp icons; PDF download icon.
- Hero strip: name, "Open to Web & UI/UX Opportunities" tag, the typed job titles, "Download CV (PDF)" and "Contact me" (`/#contact`) buttons.
- Sections, moved verbatim from `home.blade.php`: about (738–767), experience (769–789), resume (791–801), certificates (859–887), leadership (889–901).
- Footer line linking back to `/`.
- Script: only what these sections use (typing, active nav, reveal, skill bars).

- [ ] **Step 4: Routes** — `Route::get('/cv', fn () => view('cv'))->name('cv');` placed before the `/{locale}` route; change line 87 to `Route::redirect('/about', '/cv');`.

- [ ] **Step 5: Add the sitemap entry**

- [ ] **Step 6: Run** `php artisan test` → all pass.

- [ ] **Step 7: Commit** — `git commit -m "Add a /cv page and point /about to it"`

---

### Task 4: Business homepage

**Files:**
- Modify: `resources/views/home.blade.php`
- Modify: `resources/views/inc/navbar.blade.php:17` (`#about` → `route('cv')`)
- Test: `tests/Feature/SitePagesTest.php`

**Interfaces:**
- Consumes: route `cv` and its anchors (Task 3).

- [ ] **Step 1: Write the failing tests**

```php
public function test_homepage_speaks_to_business_owners()
{
    $html = $this->get('/')->assertOk()->getContent();
    $this->assertStringContainsString('Websites for small businesses', $html);
    foreach (['hero', 'services', 'pricing', 'projects', 'process', 'why', 'contact', 'hire'] as $id) {
        $this->assertStringContainsString('id="'.$id.'"', $html);
    }
    $this->assertStringContainsString('href="/cv"', $html);
    $this->assertStringContainsString('id="contactForm"', $html);
    $this->assertStringContainsString(route('contact.send'), $html);
}

public function test_homepage_no_longer_holds_the_cv()
{
    $html = $this->get('/')->getContent();
    foreach (['experience', 'resume', 'certs', 'leadership', 'stats'] as $id) {
        $this->assertStringNotContainsString('id="'.$id.'"', $html);
    }
    $this->assertStringNotContainsString('Open to Web', $html);
    $this->assertStringNotContainsString('typed-text', $html);
}

public function test_old_cv_anchors_forward_to_cv_page()
{
    $html = $this->get('/')->getContent();
    $this->assertStringContainsString("['about','experience','resume','certs','leadership']", $html);
}
```

- [ ] **Step 2: Run** → the three tests FAIL.

- [ ] **Step 3: Rework `home.blade.php` in this order** (copy is written by the implementer within the spec; these strings are fixed because tests and SEO depend on them):

1. `#hero`: tag "Web design for small businesses"; `<h1>` keeps the name markup, `sr-only` text becomes " – Websites for small businesses"; visible headline line "Websites for small businesses"; one-sentence lead; buttons "Get a quote" → `#contact`, "See my work" → `#projects`; four stats: "5 days / to launch a landing page", "Mobile / first", "3 / languages", "Remote / worldwide". Remove the typed line.
2. `#services`: six cards, same component — Business website, Online shop, Landing page, Redesign, WordPress, Care & fixes.
3. `#pricing`: unchanged.
4. `#projects`: heading "Recent work"; data and filters unchanged.
5. `#process` (new, title "How it works"): four steps — 1 Tell me what you need, 2 I design it, 3 You review, 4 Launch and support — using `.service-card` styling with a step number.
6. `#why` (replaces `#stats`, title "Why work with me"): five short reasons (fast delivery, mobile-first, easy to edit, 3 languages, you talk to the person building it) plus one line "Want my background? See my CV" linking `href="/cv"`.
7. `#contact` / `#hire`: copy reworded around getting a quote; form, WhatsApp and IDs unchanged.

Delete about, experience, resume, stats, certs, leadership sections and their now-unused script (typing, skill bars).

- [ ] **Step 4: Head and nav**

- `<title>` and OG/Twitter title: `Haythem Aljane | Websites for Small Businesses`; description: websites and online shops for small businesses, from €290, remote. Canonical and hreflang unchanged.
- JSON-LD: keep `ProfessionalService` + offer catalog; drop the `Person` node (now on `/cv`), keep `founder` pointing at `{$siteUrl}/cv#person`.
- Nav links: Home, Services, Prices, Work, How it works, Contact; replace the "Download CV" icon with a CV link `href="/cv"`.

- [ ] **Step 5: Old-anchor forwarder** — first thing in the page script:

```js
(function(){var h=location.hash.slice(1);if(['about','experience','resume','certs','leadership'].indexOf(h)>-1)location.replace('/cv#'+h);})();
```

- [ ] **Step 6: Navbar partial** — `inc/navbar.blade.php` line 17 `{{ route('landing') }}#about` → `{{ route('cv') }}`.

- [ ] **Step 7: Run** `php artisan test` → all pass.

- [ ] **Step 8: Commit** — `git commit -m "Turn the homepage into a small-business page"`

---

### Task 5: Translated pages

**Files:**
- Modify: `config/landing.php` (keys under `fr`, `ar`, `tr`)
- Modify: `resources/views/landing.blade.php`
- Test: `tests/Feature/SitePagesTest.php`

**Interfaces:**
- Produces: config keys `process_kicker` (string), `process_title` (array of 2 strings), `process` (array of 4 `[name, text]` pairs) in each locale.

- [ ] **Step 1: Write the failing test**

```php
/** @dataProvider locales */
public function test_translated_pages_have_how_it_works($locale)
{
    $html = $this->get('/'.$locale)->assertOk()->getContent();
    $this->assertStringContainsString('id="process"', $html);
    $this->assertSame(4, substr_count($html, 'class="card step"'));
    $this->assertStringNotContainsString('href="/CV_Haythem_Aljane.pdf"', $html);
    $this->assertStringContainsString('href="/cv"', $html);
    if ($locale === 'ar') {
        $this->assertStringContainsString('dir="rtl"', $html);
    }
}

public function locales(): array
{
    return [['fr'], ['ar'], ['tr']];
}
```

- [ ] **Step 2: Run** → FAIL for all three.

- [ ] **Step 3: `landing.blade.php`** — add `<section id="process">` between `#projects` and the why section: kicker, two-part title, four `<div class="card step"><h3>…</h3><p>…</p></div>`. Replace the hero CV button with a small text link `<a href="/cv" hreflang="en">` using the existing `btn_cv` text.

- [ ] **Step 4: `config/landing.php`** — for each of `fr`, `ar`, `tr`: add the three process keys (same four steps as the English page); rewrite `title`, `description`, `kicker`, `h1`, `lead` and the six `services` entries for small-business owners, matching the English homepage's meaning. Arabic in Modern Standard Arabic; French with `vous`; Turkish with `siz`.

- [ ] **Step 5: Run** `php artisan test` → all pass.

- [ ] **Step 6: Commit** — `git commit -m "Give the French, Arabic and Turkish pages the business layout"`

---

### Task 6: Browser check, push, hand-off

**Files:** none in the repo. Screenshots go in the session scratchpad.

- [ ] **Step 1: Run the site locally** — `php artisan serve` with `APP_KEY` set and SQLite (a scratch file DB, migrated and seeded with the three case-study projects so project cards show).

- [ ] **Step 2: Playwright checks** (script in the scratchpad):
- `/#experience` ends on `/cv#experience`.
- At 390×844, `/`, `/cv`, `/ar` have `document.documentElement.scrollWidth <= 390`.
- No console errors on `/`, `/cv`, `/fr`, `/ar`, `/tr`.

- [ ] **Step 3: Screenshots** at deviceScaleFactor 2, desktop 1440×900 and phone 390×844: "before" of live `https://haythemdev.site/` and `/fr`; "after" of local `/`, `/cv`, `/fr`, `/ar`. Send them to the owner in chat.

- [ ] **Step 4: Push** — `git push -u origin claude/loving-ptolemy-49m9vd`; update PR #39's description (planned → done, list of what changed, note that nothing is merged or deployed).

- [ ] **Step 5: Stop.** Ask the owner to review copy and screenshots. Merge and deploy only on their explicit yes.
