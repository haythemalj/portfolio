<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="google-site-verification" content="7rU4mvL7O9VyGljf8gxO3VGD92mVBhu-vEwdT6fckGE" />
@php $siteUrl = rtrim(config('app.url'), '/'); @endphp
<meta name="description" content="Haythem Aljane is a remote web developer and UI/UX designer for small businesses. Web development, websites, e-commerce and online shops, plus UI/UX design, SEO, branding and social media content.">
<meta name="robots" content="index, follow, max-image-preview:large">
<meta name="author" content="Haythem Aljane">
<meta http-equiv="content-language" content="en">
<title>Haythem Aljane | Web Developer &amp; UI/UX Designer</title>
<link rel="canonical" href="{{ $siteUrl }}/">
<link rel="alternate" hreflang="en" href="{{ $siteUrl }}/">
<link rel="alternate" hreflang="x-default" href="{{ $siteUrl }}/">
<link rel="icon" href="{{ $siteUrl }}/favicon.ico" sizes="48x48">
<link rel="icon" type="image/png" sizes="32x32" href="{{ $siteUrl }}/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="{{ $siteUrl }}/favicon-16x16.png">
<link rel="apple-touch-icon" sizes="180x180" href="{{ $siteUrl }}/apple-touch-icon.png">
<link rel="manifest" href="{{ $siteUrl }}/site.webmanifest">
<meta name="theme-color" content="#080808">
<meta property="og:type" content="website">
<meta property="og:locale" content="en_US">
<meta property="og:site_name" content="Haythem Aljane">
<meta property="og:title" content="Haythem Aljane | Web Developer &amp; UI/UX Designer">
<meta property="og:description" content="Haythem Aljane is a remote web developer and UI/UX designer for small businesses. Web development, websites, e-commerce and online shops, plus UI/UX design, SEO, branding and social media content.">
<meta property="og:url" content="{{ $siteUrl }}/">
<meta property="og:image" content="{{ $siteUrl }}/images/og-cover.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Haythem Aljane, web developer and UI/UX designer for small businesses">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Haythem Aljane | Web Developer &amp; UI/UX Designer">
<meta name="twitter:description" content="Haythem Aljane is a remote web developer and UI/UX designer for small businesses. Web development, websites, e-commerce and online shops, plus UI/UX design, SEO, branding and social media content.">
<meta name="twitter:image" content="{{ $siteUrl }}/images/og-cover.jpg">
<script type="application/ld+json">
{!! json_encode([
  '@context' => 'https://schema.org',
  '@graph' => [
    \App\Support\SiteSchema::person($siteUrl),
    [
      '@type' => 'ProfessionalService',
      '@id' => $siteUrl.'/#service',
      'name' => 'AH Web Design',
      'alternateName' => ['Haythem Aljane', 'Haythem', 'Haythem Aljane, Web Design'],
      'description' => 'Haythem Aljane is a remote web developer and UI/UX designer. AH Web Design offers web development, UI/UX design, online shops, landing pages, SEO, branding and social media content for small businesses.',
      'logo' => $siteUrl.'/logo.png',
      'knowsAbout' => ['Web development', 'Web design', 'E-commerce', 'Shopify', 'WordPress', 'UI/UX design', 'SEO', 'Branding', 'Social media content'],
      'url' => $siteUrl.'/',
      'image' => $siteUrl.'/images/og-cover.jpg',
      'founder' => ['@id' => $siteUrl.'/#person'],
      'sameAs' => \App\Support\SiteSchema::sameAs(),
      'areaServed' => 'Worldwide',
    ],
    [
      '@type' => 'WebSite',
      '@id' => $siteUrl.'/#website',
      'url' => $siteUrl.'/',
      'name' => 'Haythem Aljane',
      'inLanguage' => 'en',
      'publisher' => ['@id' => $siteUrl.'/#person'],
    ],
    [
      '@type' => 'ItemList',
      '@id' => $siteUrl.'/#projects',
      'name' => 'Projects by Haythem Aljane',
      'itemListElement' => $projects->values()->map(function ($project, $i) use ($siteUrl) {
          $url = $project->url ?: $siteUrl.'/#projects';
          if (\Illuminate\Support\Str::startsWith($url, '/')) { $url = $siteUrl.$url; }
          $item = [
              '@type' => 'CreativeWork',
              'name' => $project->title,
              'description' => \Illuminate\Support\Str::limit(strip_tags((string) $project->description), 300),
              'url' => $url,
              'creator' => ['@id' => $siteUrl.'/#person'],
          ];
          if ($project->image) {
              $item['image'] = \Illuminate\Support\Str::startsWith($project->image, 'http') ? $project->image : $siteUrl.'/'.ltrim($project->image, '/');
          }
          return ['@type' => 'ListItem', 'position' => $i + 1, 'item' => $item];
      })->all(),
    ],
  ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="preload" as="image" href="{{ asset('images/profile.webp') }}" type="image/webp" media="(min-width: 768px)">
@include('partials.site-styles')
</head>
<body class="page-home">
<a class="skip-link" href="#main-content">Skip to content</a>

<!-- ===== LEFT SIDEBAR NAV ===== -->
<aside class="leftnav" id="leftnav">
  <button class="nav-mob-toggle" type="button" aria-label="Toggle navigation">
    <span></span><span></span><span></span>
  </button>

  <a class="nav-logo-wrap" href="/">
    <img class="nav-logo-img" src="/logo.png" alt="AH Web Design" width="76" height="40">
  </a>

  <div class="nav-links">
    <a href="#hero" class="nav-link active" data-section="hero" aria-label="Home">
      {!! \App\Support\Icons::html('house', 18) !!}<span class="nav-label">Home</span>
    </a>
    <a href="#services" class="nav-link" data-section="services" aria-label="Services">
      {!! \App\Support\Icons::html('code', 18) !!}<span class="nav-label">Services</span>
    </a>
    <a href="#pricing" class="nav-link" data-section="pricing" aria-label="Prices">
      {!! \App\Support\Icons::html('tags', 18) !!}<span class="nav-label">Prices</span>
    </a>
    <a href="#projects" class="nav-link" data-section="projects" aria-label="Work">
      {!! \App\Support\Icons::html('layers', 18) !!}<span class="nav-label">Work</span>
    </a>
    <a href="#process" class="nav-link" data-section="process" aria-label="Process">
      {!! \App\Support\Icons::html('list', 18) !!}<span class="nav-label">Process</span>
    </a>
    <a href="#contact" class="nav-link" data-section="contact" aria-label="Contact">
      {!! \App\Support\Icons::html('mail', 18) !!}<span class="nav-label">Contact</span>
    </a>
  </div>

  <div class="nav-bottom">
    <a href="https://www.linkedin.com/in/aljane-haythem-077713193/" target="_blank" rel="noopener noreferrer" class="nav-social" title="LinkedIn" aria-label="LinkedIn">
      {!! \App\Support\Icons::html('linkedin', 18) !!}<span class="nav-social-label">LinkedIn</span>
    </a>
    <a href="https://github.com/haythemalj" target="_blank" rel="noopener noreferrer" class="nav-social" title="GitHub" aria-label="GitHub">
      {!! \App\Support\Icons::html('github', 18) !!}<span class="nav-social-label">GitHub</span>
    </a>
    <a href="/whatsapp" target="_blank" rel="noopener noreferrer nofollow" class="nav-social" title="Chat on WhatsApp" aria-label="Chat on WhatsApp">
      {!! \App\Support\Icons::html('whatsapp', 18) !!}<span class="nav-social-label">WhatsApp</span>
    </a>
    <a href="/fiverr" target="_blank" rel="noopener noreferrer nofollow" class="nav-social" title="Hire on Fiverr" aria-label="Hire on Fiverr">
      {!! \App\Support\Icons::html('briefcase', 18) !!}<span class="nav-social-label">Fiverr</span>
    </a>
    <a href="/cv" class="nav-social" style="color:var(--red-label)" aria-label="My CV">
      {!! \App\Support\Icons::html('id-card', 18) !!}<span class="nav-social-label" style="color:var(--red-label)">CV</span>
    </a>
  </div>
</aside>

<!-- ===== HERO ===== -->
<main class="portfolio-main" id="main-content">
<section class="hero" id="hero">
  <div class="hero-bg"></div>
  <div class="hero-grid"></div>
  <div class="hero-inner">
    <div class="hero-content">
      <div class="hero-tools">
        @include('partials.language-switcher', ['pageLang' => 'en'])
      </div>
      <div class="hero-tag"><span class="hero-dot"></span>Web developer and UI/UX designer</div>
      <p class="hero-name notranslate" translate="no">Haythem <span>Aljane</span></p>
      <h1>Web development and UI/UX design for <span class="red">small businesses</span></h1>
      {{-- Proof line: prices and delivery times from config/pricing.php. --}}
      <p class="hero-proof">@foreach(\App\Support\Pricing::proof('en', ':name from :price', 'Live in :min–:max days') as $part)<span>{{ $part }}</span>@endforeach</p>
      <p class="hero-desc">I am Haythem, a remote web developer and UI/UX designer. I build clear websites and online shops at a fixed price, fast on phones and easy to update, plus UI/UX design, SEO, branding and social media content. I work with businesses worldwide, in English only, and reply myself within 24 h.</p>
      <div class="hero-btns">
        <a href="/whatsapp?lang=en" class="btn btn-wa" target="_blank" rel="noopener noreferrer nofollow">{!! \App\Support\Icons::html('whatsapp', 18) !!}Message me on WhatsApp</a>
        <a href="#contact" class="btn btn-outline">{!! \App\Support\Icons::html('send', 18) !!}Get a quote</a>
      </div>
      <div class="hero-stats">
        <div class="hero-stat"><p class="hero-stat-value">5–15</p><p>Days to launch</p></div>
        <div class="hero-stat"><p class="hero-stat-value">€290</p><p>Prices from</p></div>
        <div class="hero-stat"><p class="hero-stat-value">Mobile</p><p>First design</p></div>
        <div class="hero-stat"><p class="hero-stat-value">EN</p><p>English only</p></div>
      </div>
    </div>
    <div class="hero-img-wrap">
      <div class="hero-img-ring">
        {{-- Hidden below 768px, so phones must not download the portrait. --}}
        <picture>
          <source media="(min-width: 768px)" srcset="{{ asset('images/profile.webp') }}" type="image/webp">
          <img class="hero-avatar" alt="Portrait of Haythem Aljane" width="536" height="536" decoding="async" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7">
        </picture>
      </div>
    </div>
  </div>
  <div class="hero-scroll"><span>Scroll</span><div class="hero-scroll-line"></div></div>
</section>

<!-- ===== SERVICES ===== -->
<section class="services" id="services">
  <div class="section-label">What I Build</div>
  <h2 class="section-title">Web development and <span>UI/UX design</span></h2>
  <div class="services-grid reveal-stagger">
    <div class="service-card">{!! \App\Support\Icons::html('briefcase', 32) !!}<h3>Business website</h3><p>A professional site of up to five pages that tells people what you do and makes it easy to contact you.</p></div>
    <div class="service-card">{!! \App\Support\Icons::html('store', 32) !!}<h3>Online shop</h3><p>Sell online with payments, shipping and stock tracking, on WooCommerce or a custom Laravel store.</p></div>
    <div class="service-card">{!! \App\Support\Icons::html('rocket', 32) !!}<h3>Landing page</h3><p>One focused page for a product, an offer or a campaign, ready in about five days.</p></div>
    <div class="service-card">{!! \App\Support\Icons::html('spark', 32) !!}<h3>Redesign</h3><p>Give an old or slow site a modern look that works well on phones, without losing your content.</p></div>
    <div class="service-card">{!! \App\Support\Icons::html('wordpress', 32) !!}<h3>WordPress</h3><p>A site you can edit yourself: change text, photos and prices without calling a developer.</p></div>
    <div class="service-card">{!! \App\Support\Icons::html('wrench', 32) !!}<h3>Care &amp; fixes</h3><p>Updates, backups and quick fixes, as a one-off job or a small monthly plan.</p></div>
    <div class="service-card">{!! \App\Support\Icons::html('pen', 32) !!}<h3>UI/UX design</h3><p>Clear, easy-to-use screens for your website or app, from the first wireframe to the final design.</p></div>
    <div class="service-card">{!! \App\Support\Icons::html('search', 32) !!}<h3>SEO</h3><p>Titles, descriptions, speed and a Google Search Console setup, so customers can find you on Google.</p></div>
    <div class="service-card">{!! \App\Support\Icons::html('tags', 32) !!}<h3>Branding &amp; social media</h3><p>A logo, colours and ready-to-post visuals for your social media, on request.</p></div>
  </div>
  <p class="services-more">See <a href="/services">all services and prices</a>, ready-made templates in <a href="/shop">the shop</a>, order WordPress, Elementor, WooCommerce or Shopify work on <a href="/fiverr" target="_blank" rel="noopener noreferrer nofollow">Fiverr</a>, or get <a href="/free-guide">the free website guide</a>. Run a restaurant or café? See <a href="/restaurant-websites">websites for restaurants and cafés</a>.</p>
</section>

<!-- ===== SERVICES & PRICES ===== -->
<section class="pricing" id="pricing">
  <div class="section-label">Pricing</div>
  <h2 class="section-title">Services &amp; <span>Prices</span></h2>
  @include('partials.pricing', ['pricingLang' => 'en'])
</section>

<!-- ===== PROJECTS ===== -->
<section class="projects" id="projects">
  <div class="section-label">Recent Work</div>
  <h2 class="section-title">Recent <span>work</span></h2>
  @include('partials.client-work', [
    'cwLang' => 'en',
    'cwItems' => config('client_work'),
    'cwId' => 'clientWork',
    'cwHeading' => config('work_labels.client.en'),
  ])
  @include('partials.client-work', [
    'cwLang' => 'en',
    'cwItems' => config('concept_work'),
    'cwId' => 'conceptWork',
    'cwHeading' => config('work_labels.concept.en'),
    'cwNote' => config('work_labels.concept_note.en'),
  ])
  @php
    // Sites already shown above stay out of the row below.
    $shownTitles = array_merge(
      array_column(config('client_work', []), 'project'),
      array_column(config('concept_work', []), 'project')
    );
    $otherProjects = $projects->reject(fn ($p) => in_array($p->title, $shownTitles, true));
  @endphp
  <h3 class="other-work-title">Other work</h3>
  <p class="case-links">Case studies:
    @foreach(config('case_studies') as $csSlug => $cs)<a href="/case-studies/{{ $csSlug }}">{{ \Illuminate\Support\Str::before($cs['title'], ':') }}</a>@endforeach
    <a href="/case-studies" class="all">All case studies →</a>
  </p>
  {{-- Shop product pages. Other demos are already linked from project cards; the
       Strikeline UI kit shares the Strikeline card, so this row is its homepage link. --}}
  <p class="case-links">Shop:
    @foreach(config('products.items') as $product)
      @if($product['home'] ?? true)
        <a href="{{ $product['page'] }}">{{ $product['name'] }}</a>
      @endif
    @endforeach
    <a href="/shop" class="all">All products →</a>
  </p>
  <div class="projects-filter">
    <button class="filter-btn active" data-filter="all">All</button>
    <button class="filter-btn" data-filter="web">Web Dev</button>
    <button class="filter-btn" data-filter="design">Design</button>
    <button class="filter-btn" data-filter="ai">AI / Tech</button>
  </div>
  @if($otherProjects->isEmpty())
    <p style="color:var(--muted);text-align:center;padding:40px">No projects yet.</p>
  @else
  <div class="proj-row-bar">
    <span class="proj-row-count" id="projCount" aria-live="polite"></span>
    <div class="proj-row-track" aria-hidden="true"><span class="proj-row-thumb" id="projThumb"></span></div>
    <button type="button" class="row-arrow" id="projPrev" aria-label="Previous projects" aria-controls="projectsRow">{!! \App\Support\Icons::html('arrow-left', 18) !!}</button>
    <button type="button" class="row-arrow" id="projNext" aria-label="Next projects" aria-controls="projectsRow">{!! \App\Support\Icons::html('arrow-right', 18) !!}</button>
  </div>
  <div class="proj-row-wrap at-start" id="projRowWrap">
    <div class="projects-row" id="projectsRow" tabindex="0" role="region" aria-label="Projects, scroll sideways to see more">
      @foreach($otherProjects as $project)
        @include('partials.project-card', ['project' => $project])
      @endforeach
    </div>
  </div>
  @endif
</section>

<!-- ===== HOW IT WORKS ===== -->
<section class="services process" id="process">
  <div class="section-label">How It Works</div>
  <h2 class="section-title">From idea to <span>launch</span></h2>
  <p class="swipe-hint" aria-hidden="true">Swipe {!! \App\Support\Icons::html('arrow-right', 14) !!}</p>
  <div class="services-grid reveal-stagger phone-swipe">
    <div class="service-card"><span class="step-num">1</span><h3>Tell me what you need</h3><p>Send a message or a WhatsApp. I reply within a day with questions and a fixed price.</p></div>
    <div class="service-card"><span class="step-num">2</span><h3>I design it</h3><p>You see the design before anything is built, so there are no surprises.</p></div>
    <div class="service-card"><span class="step-num">3</span><h3>You review</h3><p>Two rounds of changes are included. I build the site and you try it on your own phone.</p></div>
    <div class="service-card"><span class="step-num">4</span><h3>Launch and support</h3><p>Your site goes live on your domain, and I stay available for fixes and updates.</p></div>
  </div>
</section>

<!-- ===== WHY ME ===== -->
<section class="services why" id="why">
  <div class="section-label">Why Work With Me</div>
  <h2 class="section-title">Simple, fast, <span>personal</span></h2>
  <p class="swipe-hint" aria-hidden="true">Swipe {!! \App\Support\Icons::html('arrow-right', 14) !!}</p>
  <div class="services-grid reveal-stagger phone-swipe">
    <div class="service-card">{!! \App\Support\Icons::html('bolt', 32) !!}<h3>Fast delivery</h3><p>Landing pages in about five days, full business sites in about two weeks.</p></div>
    <div class="service-card">{!! \App\Support\Icons::html('phone', 32) !!}<h3>Mobile-first</h3><p>Most of your customers will find you on a phone, so every page is designed for phones first.</p></div>
    <div class="service-card">{!! \App\Support\Icons::html('pen', 32) !!}<h3>Easy to edit</h3><p>You can update text, photos and prices yourself, and I show you how.</p></div>
    <div class="service-card">{!! \App\Support\Icons::html('languages', 32) !!}<h3>English only</h3><p>I work with clients in English only.</p></div>
    <div class="service-card">{!! \App\Support\Icons::html('handshake', 32) !!}<h3>One person, start to finish</h3><p>You talk directly to the person who designs and builds your site. No agency layers.</p></div>
  </div>
  <p class="why-cv">Want to know more about my background? <a href="/cv">See my CV →</a></p>
</section>

<!-- ===== CONTACT ===== -->
<section class="contact" id="contact">
  <div class="section-label">Get a Quote</div>
  <h2 class="section-title">Tell me about <span>your project</span></h2>
  <div class="contact-grid contact-with-faq">
    <div class="reveal contact-aside">
      <p class="contact-intro">Tell me what your business does and what you need. I reply within a day with a fixed price and a timeline. No obligation.</p>
      @php $hireLinks = array_values(array_filter(config('portfolio.freelance', []), fn ($l) => !empty($l['url']))); @endphp
      <div class="contact-item"><div class="contact-item-icon">{!! \App\Support\Icons::html('whatsapp', 20) !!}</div><div><div class="contact-item-label">WhatsApp</div><div class="contact-item-value"><a href="/whatsapp" target="_blank" rel="noopener noreferrer nofollow" style="color:inherit">Chat with me on WhatsApp →</a></div></div></div>
      <div class="contact-item"><div class="contact-item-icon">{!! \App\Support\Icons::html('mail', 20) !!}</div><div><div class="contact-item-label">Email</div><div class="contact-item-value"><a href="mailto:haythem@haythemdev.site" style="color:inherit">haythem@haythemdev.site</a></div></div></div>
      <div class="contact-item"><div class="contact-item-icon">{!! \App\Support\Icons::html('pin', 20) !!}</div><div><div class="contact-item-label">Location</div><div class="contact-item-value">Remote · businesses worldwide, in English only</div></div></div>
      <div class="contact-socials">
        <a href="https://www.facebook.com/ahwebdesign.studio" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="AH Web Design on Facebook">{!! \App\Support\Icons::html('facebook', 18) !!}</a>
        <a href="https://github.com/haythemalj" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="Haythem Aljane on GitHub">{!! \App\Support\Icons::html('github', 18) !!}</a>
        <a href="https://www.instagram.com/ah_web_design/" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="AH Web Design on Instagram">{!! \App\Support\Icons::html('instagram', 18) !!}</a>
        <a href="https://www.linkedin.com/in/aljane-haythem-077713193/" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="Haythem Aljane on LinkedIn">{!! \App\Support\Icons::html('linkedin', 18) !!}</a>
        <a href="/whatsapp" class="social-link" target="_blank" rel="noopener noreferrer nofollow" title="Chat on WhatsApp" aria-label="Chat on WhatsApp">{!! \App\Support\Icons::html('whatsapp', 18) !!}</a>
      </div>
    </div>
    <div class="reveal form-slot">
      <form class="contact-form" id="contactForm" action="{{ route('contact.send') }}" method="POST">
        @csrf
        <div class="form-row">
          <div class="form-group"><label class="form-label" for="cName">Your Name</label><input type="text" name="name" class="form-input" placeholder="John Doe" id="cName" required></div>
          <div class="form-group"><label class="form-label" for="cEmail">Your Email</label><input type="email" name="email" class="form-input" placeholder="john@example.com" id="cEmail" required></div>
        </div>
        <div class="form-row">
          <div class="form-group"><label class="form-label" for="cPhone">Phone or WhatsApp (optional)</label><input type="tel" name="phone" class="form-input" id="cPhone" maxlength="40" autocomplete="tel"></div>
          <div class="form-group"><label class="form-label" for="cSubject">Subject (optional)</label><input type="text" name="subject" class="form-input" placeholder="Website for my business" id="cSubject" maxlength="200"></div>
        </div>
        <div class="form-group"><label class="form-label" for="cMsg">Message</label><textarea name="message" class="form-textarea" placeholder="What does your business do, and what do you need?" id="cMsg" required></textarea></div>
        <div class="send-row">
          <button type="submit" class="btn btn-primary" id="sendBtn">{!! \App\Support\Icons::html('send', 16) !!}Ask for a quote</button>
          <a href="/whatsapp?lang=en" class="btn btn-wa" target="_blank" rel="noopener noreferrer nofollow">{!! \App\Support\Icons::html('whatsapp', 16) !!}WhatsApp</a>
          <a href="/fiverr" class="btn btn-outline" target="_blank" rel="noopener noreferrer nofollow">{!! \App\Support\Icons::html('briefcase', 16) !!}Fiverr</a>
        </div>
        <p class="form-note">Reply within 24 h, free quote, no obligation.</p>
        <div id="formMsg" style="font-size:.82rem;display:none;margin-top:8px"></div>
      </form>
    </div>
    <div class="faq-slot">
      @include('partials.faq', ['faqLang' => 'en'])
    </div>
  </div>
</section>

</main>

<!-- ===== PROJECT MODAL ===== -->
<div class="modal" id="projectModal">
  <div class="modal-box">
    <button class="modal-close" onclick="closeModal()" aria-label="Close">{!! \App\Support\Icons::html('x', 18) !!}</button>
    <h3 id="modalTitle"></h3>
    <p id="modalDesc"></p>
    <p id="modalDetails" style="font-size:.82rem"></p>
    <div class="modal-tech" id="modalTech"></div>
    <div class="modal-links" id="modalLinks"></div>
  </div>
</div>

<!-- ===== FOOTER ===== -->
<footer>
  <div class="footer-copy">© {{ date('Y') }} <span>Haythem Aljane</span> · All rights reserved · Websites for small businesses, worldwide</div>
  <div class="footer-links">
    <a href="#hero">Home</a><a href="#projects">Work</a><a href="#pricing">Prices</a><a href="#contact">Contact</a><a href="/services">Services</a><a href="/shop">Shop</a><a href="https://shop.haythemdev.site" target="_blank" rel="noopener noreferrer">Shopify Store ↗</a><a href="/fiverr" target="_blank" rel="noopener noreferrer nofollow">Fiverr ↗</a><a href="/free-guide">Free guide</a><a href="/case-studies">Case studies</a><a href="/cv">CV</a>
  </div>
  @if(count($hireLinks))
  {{-- Freelance platforms, moved here from the contact section. --}}
  <div class="footer-links" id="hire">
    @foreach($hireLinks as $link)<a href="{{ ($link['key'] ?? '') === 'fiverr' ? '/fiverr' : $link['url'] }}" target="_blank" rel="noopener noreferrer{{ ($link['key'] ?? '') === 'fiverr' ? ' nofollow' : '' }}">{{ $link['label'] }} ↗</a>@endforeach
  </div>
  @endif

</footer>

<script>
// Old links to CV sections (e.g. /#experience) now live on /cv.
(function(){var h=location.hash.slice(1);if(['about','experience','resume','certs','leadership'].indexOf(h)>-1)location.replace('/cv#'+h);})();
// FILTER
document.querySelectorAll('.filter-btn').forEach(btn=>{
  btn.addEventListener('click',()=>{
    document.querySelectorAll('.filter-btn').forEach(b=>b.classList.remove('active'));
    btn.classList.add('active');
    const f=btn.dataset.filter;
    document.querySelectorAll('.project-card').forEach(c=>c.classList.toggle('hidden',f!=='all'&&c.dataset.cat!==f));
    const row=document.getElementById('projectsRow');
    if(row){row.scrollLeft=0;row.dispatchEvent(new Event('scroll'));}
  });
});

// PROJECTS ROW: arrows, counter, progress line, and drag-to-scroll with a mouse.
// Touch swipe, trackpads, shift+wheel and arrow keys use the browser's own scrolling.
(function(){
  const row=document.getElementById('projectsRow');
  if(!row)return;
  const wrap=document.getElementById('projRowWrap');
  const prev=document.getElementById('projPrev'),next=document.getElementById('projNext');
  const count=document.getElementById('projCount'),thumb=document.getElementById('projThumb');
  const smooth=window.matchMedia('(prefers-reduced-motion: reduce)').matches?'auto':'smooth';
  const gap=()=>parseFloat(getComputedStyle(row).columnGap)||0;
  const cards=()=>[...row.querySelectorAll('.project-card:not(.hidden)')];
  const step=()=>{const c=cards()[0];return c?c.getBoundingClientRect().width+gap():row.clientWidth};
  function update(){
    const list=cards(),n=list.length,max=row.scrollWidth-row.clientWidth,x=Math.abs(row.scrollLeft);
    const atStart=x<4,atEnd=x>=max-4;
    wrap.classList.toggle('at-start',atStart);wrap.classList.toggle('at-end',atEnd);
    prev.disabled=atStart;next.disabled=atEnd;
    const w=step(),vis=Math.max(1,Math.floor((row.clientWidth+gap()+8)/w));
    let first=Math.min(n,Math.round(x/w)+1),last=Math.min(n,first+vis-1);
    if(atEnd){last=n;first=Math.max(1,n-vis+1);}
    count.textContent=n?(first===last?first+' / '+n:first+'–'+last+' / '+n):'';
    thumb.style.width=(row.scrollWidth?Math.min(100,row.clientWidth/row.scrollWidth*100):100)+'%';
    thumb.style.insetInlineStart=(row.scrollWidth?x/row.scrollWidth*100:0)+'%';
  }
  // Aim from where the row is heading, so quick repeated clicks add up instead of being lost.
  let target=null,settle=0;
  function page(dir){
    const w=step(),vis=Math.max(1,Math.floor((row.clientWidth+gap()+8)/w));
    const max=row.scrollWidth-row.clientWidth;
    const from=target===null?row.scrollLeft:target;
    target=Math.max(0,Math.min(max,Math.round((from+dir*w*Math.max(1,vis-1))/w)*w));
    row.scrollTo({left:target,behavior:smooth});
  }
  row.addEventListener('scroll',()=>{clearTimeout(settle);settle=setTimeout(()=>{target=null},180)},{passive:true});
  prev.addEventListener('click',()=>page(-1));
  next.addEventListener('click',()=>page(1));
  let raf=0;
  row.addEventListener('scroll',()=>{cancelAnimationFrame(raf);raf=requestAnimationFrame(update)},{passive:true});
  addEventListener('resize',update);
  // Mouse drag. A drag of more than 6px does not open the card or follow a link.
  let down=null,dragged=false;
  row.addEventListener('pointerdown',e=>{
    if(e.pointerType!=='mouse'||e.button!==0)return;
    down={x:e.clientX,left:row.scrollLeft};dragged=false;
  });
  addEventListener('pointermove',e=>{
    if(!down)return;
    const dx=e.clientX-down.x;
    if(!dragged&&Math.abs(dx)>6){dragged=true;row.classList.add('dragging');}
    if(dragged){row.scrollLeft=down.left-dx;e.preventDefault();}
  });
  addEventListener('pointerup',()=>{
    if(!down)return;
    down=null;
    if(!dragged)return;
    row.classList.remove('dragging');
    // Snap to the nearest card after a drag.
    const w=step();row.scrollTo({left:Math.round(row.scrollLeft/w)*w,behavior:smooth});
    // Swallow only the click that ends this drag (it fires in the same task as pointerup).
    const eat=ev=>{ev.preventDefault();ev.stopPropagation();};
    row.addEventListener('click',eat,true);
    setTimeout(()=>{row.removeEventListener('click',eat,true);dragged=false},0);
  });
  row.addEventListener('dragstart',e=>e.preventDefault());
  // Entrance: the cards in view slide in one after another, once. This uses the Web
  // Animations API, not classes: a class change on a card while the row scrolls makes
  // Chrome re-snap and stops the arrow buttons mid-scroll.
  if(row.animate&&!window.matchMedia('(prefers-reduced-motion: reduce)').matches){
    const io=new IntersectionObserver(es=>{
      if(!es.some(x=>x.isIntersecting))return;
      io.disconnect();
      const box=row.getBoundingClientRect();
      cards().filter(c=>c.getBoundingClientRect().left<box.right).forEach((c,i)=>c.animate(
        [{opacity:0,transform:'translateY(32px)'},{opacity:1,transform:'none'}],
        {duration:650,delay:i*110,easing:'cubic-bezier(.2,.7,.2,1)',fill:'backwards'}));
    },{threshold:.12});
    io.observe(row);
  }
  update();
})();

// CONTACT FORM
document.getElementById('contactForm').addEventListener('submit', async function(e) {
  e.preventDefault();
  const msg = document.getElementById('formMsg');
  const btn = document.getElementById('sendBtn');
  const formData = new FormData(this);
  btn.innerHTML = '{!! \App\Support\Icons::html('loader', 16, 'ico-spin') !!} Sending...';
  btn.disabled = true;
  msg.style.display = 'none';
  try {
    const res = await fetch('{{ route('contact.send') }}', {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      },
      body: formData
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) throw new Error(data.message || 'Failed to send');
    msg.style.display = 'block';
    msg.style.color = '#4ade80';
    msg.textContent = '✓ Message sent! I will get back to you soon.';
    btn.innerHTML = '{!! \App\Support\Icons::html('check', 16) !!} Sent!';
    btn.style.background = '#166534';
    this.reset();
  } catch (err) {
    msg.style.display = 'block';
    msg.style.color = 'var(--red)';
    msg.textContent = '⚠ ' + (err.message || 'Could not send. Check mail settings.');
    btn.innerHTML = '{!! \App\Support\Icons::html('send', 16) !!}Ask for a quote';
    btn.disabled = false;
  }
});

// PROJECT MODAL
document.querySelectorAll('.project-card[data-modal]').forEach(card => {
  card.style.cursor = 'pointer';
  card.addEventListener('click', e => {
    if (e.target.closest('a')) return;
    const m = document.getElementById('projectModal');
    document.getElementById('modalTitle').textContent = card.dataset.title;
    document.getElementById('modalDesc').textContent = card.dataset.desc;
    document.getElementById('modalDetails').textContent = card.dataset.details || card.dataset.desc;
    const tech = document.getElementById('modalTech');
    tech.innerHTML = (card.dataset.tech || '').split(',').filter(Boolean).map(t => `<span>${t.trim()}</span>`).join('');
    const links = document.getElementById('modalLinks');
    links.innerHTML = '';
    if (card.dataset.url) links.innerHTML += `<a href="${card.dataset.url}" target="_blank" rel="noopener noreferrer" class="btn btn-primary">View Live</a>`;
    if (card.dataset.github) links.innerHTML += `<a href="${card.dataset.github}" target="_blank" rel="noopener noreferrer" class="btn btn-outline">GitHub</a>`;
    m.classList.add('open');
    document.body.style.overflow = 'hidden';
  });
});
function closeModal() {
  document.getElementById('projectModal').classList.remove('open');
  document.body.style.overflow = '';
}
document.getElementById('projectModal').addEventListener('click', e => { if (e.target.id === 'projectModal') closeModal(); });
</script>
@include('partials.site-nav-script')
@include('partials.whatsapp-button', ['pageLang' => 'en'])
@include('partials.chatbot')
</body>
</html>
