<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="google-site-verification" content="7rU4mvL7O9VyGljf8gxO3VGD92mVBhu-vEwdT6fckGE" />
@php $siteUrl = rtrim(config('app.url'), '/'); @endphp
<meta name="description" content="Haythem Aljane, remote Web UI/UX Designer &amp; E-commerce Developer for clients in Europe, the USA and worldwide. Websites, online stores and UI/UX design.">
<meta name="robots" content="index, follow, max-image-preview:large">
<meta name="author" content="Haythem Aljane">
<title>Haythem Aljane | Remote Web UI/UX Designer & E-commerce Developer</title>
<link rel="canonical" href="{{ $siteUrl }}/">
<link rel="alternate" hreflang="en" href="{{ $siteUrl }}/">
<link rel="alternate" hreflang="fr" href="{{ $siteUrl }}/fr">
<link rel="alternate" hreflang="ar" href="{{ $siteUrl }}/ar">
<link rel="alternate" hreflang="tr" href="{{ $siteUrl }}/tr">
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
<meta property="og:title" content="Haythem Aljane | Remote Web UI/UX Designer &amp; E-commerce Developer">
<meta property="og:description" content="Remote Web UI/UX Designer and E-commerce Developer for clients in Europe, the USA and worldwide. Websites, online stores, WordPress, UI/UX design and AI projects.">
<meta property="og:url" content="{{ $siteUrl }}/">
<meta property="og:image" content="{{ $siteUrl }}/images/og-cover.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Haythem Aljane, Web UI/UX Designer and E-commerce Developer">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Haythem Aljane | Remote Web UI/UX Designer &amp; E-commerce Developer">
<meta name="twitter:description" content="Websites, online stores, WordPress, UI/UX design and AI projects by Haythem Aljane. Remote, working with clients in Europe, the USA and worldwide.">
<meta name="twitter:image" content="{{ $siteUrl }}/images/og-cover.jpg">
<script type="application/ld+json">
{!! json_encode([
  '@context' => 'https://schema.org',
  '@graph' => [
    [
      '@type' => 'Person',
      '@id' => $siteUrl.'/#person',
      'name' => 'Haythem Aljane',
      'url' => $siteUrl.'/',
      'image' => $siteUrl.'/images/profile.jpg',
      'jobTitle' => 'Web UI/UX Designer and E-commerce Developer',
      'description' => 'Remote Web UI/UX Designer and E-commerce Developer working with clients in Europe, the USA and worldwide.',
      'knowsLanguage' => ['English', 'French', 'Arabic'],
      'hasOccupation' => [
        '@type' => 'Occupation',
        'name' => 'Web UI/UX Designer and E-commerce Developer',
        'skills' => 'UI/UX design, web design, e-commerce development, WordPress, Laravel, game UI, digital marketing',
      ],
      'knowsAbout' => ['Web design', 'UI/UX design', 'E-commerce development', 'WordPress', 'Laravel', 'Digital marketing', 'SEO', 'AI agents'],
      'sameAs' => [
        'https://github.com/haythemalj',
        'https://www.linkedin.com/in/aljane-haythem-077713193/',
        'https://www.instagram.com/haythem_alj',
        'https://www.facebook.com/haythem.aljane',
      ],
    ],
    [
      '@type' => 'ProfessionalService',
      '@id' => $siteUrl.'/#service',
      'name' => 'Haythem Aljane, Web UI/UX Design & E-commerce Development',
      'url' => $siteUrl.'/',
      'image' => $siteUrl.'/images/og-cover.jpg',
      'founder' => ['@id' => $siteUrl.'/#person'],
      'areaServed' => 'Worldwide',
      'hasOfferCatalog' => \App\Support\Pricing::offerCatalog('en', $siteUrl),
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
      '@type' => 'ProfilePage',
      '@id' => $siteUrl.'/#profile',
      'url' => $siteUrl.'/',
      'name' => 'Haythem Aljane | Remote Web UI/UX Designer & E-commerce Developer',
      'mainEntity' => ['@id' => $siteUrl.'/#person'],
      'isPartOf' => ['@id' => $siteUrl.'/#website'],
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
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
@include('partials.site-styles')
</head>
<body>

<!-- ===== LEFT SIDEBAR NAV ===== -->
<aside class="leftnav" id="leftnav">
  <button class="nav-mob-toggle" type="button" aria-label="Toggle navigation">
    <span></span><span></span><span></span>
  </button>

  <div class="nav-links">
    <a href="#hero" class="nav-link active" data-section="hero" aria-label="Home">
      <i class="fas fa-house"></i><span class="nav-label">Home</span>
    </a>
    <a href="#about" class="nav-link" data-section="about" aria-label="About">
      <i class="fas fa-user"></i><span class="nav-label">About</span>
    </a>
    <a href="#services" class="nav-link" data-section="services" aria-label="Services">
      <i class="fas fa-code"></i><span class="nav-label">Services</span>
    </a>
    <a href="#pricing" class="nav-link" data-section="pricing" aria-label="Prices">
      <i class="fas fa-tags"></i><span class="nav-label">Prices</span>
    </a>
    <a href="#projects" class="nav-link" data-section="projects" aria-label="Projects">
      <i class="fas fa-layer-group"></i><span class="nav-label">Projects</span>
    </a>
    <a href="#experience" class="nav-link" data-section="experience" aria-label="Experience">
      <i class="fas fa-briefcase"></i><span class="nav-label">Experience</span>
    </a>
    <a href="#certs" class="nav-link" data-section="certs" aria-label="Certificates">
      <i class="fas fa-certificate"></i><span class="nav-label">Certificates</span>
    </a>
    <a href="#leadership" class="nav-link" data-section="leadership" aria-label="Leadership">
      <i class="fas fa-people-group"></i><span class="nav-label">Leadership</span>
    </a>
    <a href="#contact" class="nav-link" data-section="contact" aria-label="Contact">
      <i class="fas fa-envelope"></i><span class="nav-label">Contact</span>
    </a>
  </div>

  <div class="nav-bottom">
    <a href="https://www.linkedin.com/in/aljane-haythem-077713193/" target="_blank" class="nav-social" title="LinkedIn" aria-label="LinkedIn">
      <i class="fab fa-linkedin-in"></i><span class="nav-social-label">LinkedIn</span>
    </a>
    <a href="https://github.com/haythemalj" target="_blank" class="nav-social" title="GitHub" aria-label="GitHub">
      <i class="fab fa-github"></i><span class="nav-social-label">GitHub</span>
    </a>
    <a href="/whatsapp" target="_blank" rel="noopener nofollow" class="nav-social" title="Chat on WhatsApp" aria-label="Chat on WhatsApp">
      <i class="fab fa-whatsapp"></i><span class="nav-social-label">WhatsApp</span>
    </a>
    <a href="/CV_Haythem_Aljane.pdf" download class="nav-social" style="color:var(--red)" aria-label="Download CV">
      <i class="fas fa-download"></i><span class="nav-social-label" style="color:var(--red)">Download CV</span>
    </a>
  </div>
</aside>

<!-- ===== HERO ===== -->
<main class="portfolio-main">
<section class="hero" id="hero">
  <div class="hero-bg"></div>
  <div class="hero-grid"></div>
  <div class="hero-inner">
    <div class="hero-content">
      <div class="hero-tag"><span class="hero-dot"></span>Open to Web & UI/UX Opportunities</div>
      <h1><span class="notranslate" translate="no">HAYTHEM<br> <span class="red">ALJANE</span></span><span class="sr-only"> – Remote Web UI/UX Designer and E-commerce Developer</span></h1>
      <div class="hero-typed-wrap">I am a <span id="typed-text"></span><span class="cursor-blink">|</span></div>
      <p class="hero-desc">Remote Web UI/UX Designer and E-commerce Developer working with clients in Europe, the USA and worldwide. I combine interface design, web development, and marketing skills to create useful digital experiences.</p>
      <div class="hero-btns">
        <a href="#hire" class="btn btn-primary"><i class="fas fa-paper-plane"></i>Hire Me</a>
        <a href="/CV_Haythem_Aljane.pdf" download class="btn btn-outline"><i class="fas fa-download"></i>Download CV</a>
      </div>
      <div class="hero-stats">
        <div class="hero-stat"><h3>UI/UX</h3><p>Interface Design</p></div>
        <div class="hero-stat"><h3>Web</h3><p>Development</p></div>
        <div class="hero-stat"><h3>Shop</h3><p>E-commerce</p></div>
        <div class="hero-stat"><h3>3</h3><p>Languages</p></div>
      </div>
    </div>
    <div class="hero-img-wrap">
      <div class="hero-img-ring">
        <img class="hero-avatar" src="{{ asset('images/profile.jpg') }}" alt="Haythem Aljane">
      </div>
    </div>
  </div>
  <div class="hero-scroll"><span>Scroll</span><div class="hero-scroll-line"></div></div>
</section>

<!-- ===== ABOUT ===== -->
<section class="about" id="about">
  <div class="section-label">Who I Am</div>
  <h2 class="section-title">About <span>Me</span></h2>
  <div class="about-grid">
    <div class="about-text reveal">
      <p>I am a <strong>Web UI/UX Designer and E-commerce Developer</strong> with a BTS in Marketing and Multimedia. My experience combines interface design, web development, e-commerce content, and digital creative work.</p>
      <p>I enjoy working with design and marketing teams to turn user needs into clear digital experiences. I bring a collaborative approach, problem-solving skills, and a strong interest in building practical products.</p>
      <div class="about-info-grid">
        <div class="about-info-item"><div class="label">Name</div><div class="value">Haythem Aljane</div></div>
        <div class="about-info-item"><div class="label">Location</div><div class="value">Remote · Working worldwide</div></div>
        <div class="about-info-item"><div class="label">Status</div><div class="value" style="color:var(--red)">Open to Opportunities</div></div>
        <div class="about-info-item"><div class="label">Languages</div><div class="value">AR · EN · FR</div></div>
        <div class="about-info-item"><div class="label">Email</div><div class="value" style="font-size:.76rem">haythem@haythemdev.site</div></div>
      </div>
    </div>
    <div class="about-right reveal">
      <div class="skills-title">Skills from my CV</div>
      <div class="skill-groups">
        <div class="skill-group"><h3>Web Development</h3><p>Build and maintain responsive web applications and e-commerce websites.</p></div>
        <div class="skill-group"><h3>UI/UX & Digital Design</h3><p>User-centered interfaces, design thinking, wireframes, prototyping, and visual content.</p></div>
        <div class="skill-group"><h3>E-commerce & Marketing</h3><p>Website management, product and content integration, and B2B/B2C communication.</p></div>
        <div class="skill-group"><h3>Embedded & Connected Projects</h3><p>Arduino UNO, STM32, Android Studio, and Proteus (ISIS).</p></div>
      </div>
      <div class="tech-tags">
        <span class="tech-tag">HTML</span><span class="tech-tag">CSS</span><span class="tech-tag">JavaScript</span><span class="tech-tag">PHP</span><span class="tech-tag">Laravel</span><span class="tech-tag">React.js</span><span class="tech-tag">Node.js</span><span class="tech-tag">Python</span><span class="tech-tag">Java</span><span class="tech-tag">MySQL</span><span class="tech-tag">WordPress</span><span class="tech-tag">Photoshop</span><span class="tech-tag">Illustrator</span><span class="tech-tag">After Effects</span><span class="tech-tag">Premiere Pro</span><span class="tech-tag">CapCut</span><span class="tech-tag">Google Workspace</span>
      </div>
    </div>
  </div>
</section>

<!-- ===== EXPERIENCE ===== -->
<section class="experience" id="experience">
  <div class="section-label">My Journey</div>
  <h2 class="section-title">Education & <span>Experience</span></h2>
  <div class="exp-grid">
    <div class="reveal">
      <div class="exp-col-title">Education</div>
      <div class="timeline">
        <div class="timeline-item"><div class="tl-date">2021</div><div class="tl-title">Baccalaureate in Technology</div><div class="tl-org">High School March 2, 1934 – Ghomrasen</div></div>
        <div class="timeline-item"><div class="tl-date">2023 – 2025</div><div class="tl-title">BTS Multimedia & Marketing</div><div class="tl-org">Media Formation, Tunisia</div><div class="tl-desc">Web development, multimedia design, digital marketing and community management.</div></div>
      </div>
    </div>
    <div class="reveal">
      <div class="exp-col-title">Professional Experience</div>
      <div class="timeline">
        <div class="timeline-item"><div class="tl-date">Sep 2025 – Mar 2026 · Chemek Brothers Advertising Agency</div><div class="tl-title">Web UI/UX Designer & E-commerce Developer</div><div class="tl-org">Sousse, Tunisia</div><div class="tl-desc">Designed user-friendly interfaces, improved navigation, developed and maintained e-commerce websites, integrated content and products, and created marketing-aligned digital assets.</div></div>
        <div class="timeline-item"><div class="tl-date">Feb 2025 – Jun 2025 · Top Niveau Training Center</div><div class="tl-title">Web Development Intern</div><div class="tl-org">Monastir, Tunisia</div><div class="tl-desc">Contributed to web development work and applied development skills in a professional training environment.</div></div>
      </div>
    </div>
  </div>
</section>

<!-- ===== RESUME ===== -->
<section class="resume" id="resume">
  <div class="section-label">Professional Profile</div>
  <div class="resume-card reveal">
    <div>
      <h3>Ready to review my experience?</h3>
      <p>Download my latest CV for a clear overview of my education, technical skills, projects, and leadership experience.</p>
    </div>
    <a href="/CV_Haythem_Aljane.pdf" download class="btn btn-primary"><i class="fas fa-file-arrow-down"></i>Download CV</a>
  </div>
</section>

<!-- ===== PROJECTS ===== -->
<section class="projects" id="projects">
  <div class="section-label">Portfolio</div>
  <h2 class="section-title">My <span>Projects</span></h2>
  <p class="case-links">Case studies:
    @foreach(config('case_studies') as $csSlug => $cs)<a href="/case-studies/{{ $csSlug }}">{{ \Illuminate\Support\Str::before($cs['title'], ':') }}</a>@endforeach
    <a href="/case-studies" class="all">All case studies →</a>
  </p>
  <div class="projects-filter">
    <button class="filter-btn active" data-filter="all">All</button>
    <button class="filter-btn" data-filter="web">Web Dev</button>
    <button class="filter-btn" data-filter="design">Design</button>
    <button class="filter-btn" data-filter="ai">AI / Tech</button>
  </div>
  <div class="projects-grid">
    @forelse($projects as $project)
      @include('partials.project-card', ['project' => $project])
    @empty
      <p style="grid-column:1/-1;color:var(--muted);text-align:center;padding:40px">No projects yet.</p>
    @endforelse
  </div>
</section>

<!-- ===== SERVICES ===== -->
<section class="services" id="services">
  <div class="section-label">What I Offer</div>
  <h2 class="section-title">Services & <span>Solutions</span></h2>
  <div class="services-grid reveal">
    <div class="service-card"><i class="fas fa-code"></i><h3>Web Development</h3><p>Responsive websites and web applications using modern web technologies.</p></div>
    <div class="service-card"><i class="fas fa-paint-brush"></i><h3>UI/UX Design</h3><p>User-centered interfaces, wireframes, prototypes, and design thinking.</p></div>
    <div class="service-card"><i class="fas fa-store"></i><h3>E-commerce</h3><p>Online storefront development, product content integration, and platform management.</p></div>
    <div class="service-card"><i class="fas fa-brain"></i><h3>WordPress</h3><p>Website setup, content updates, and responsive presentation with WordPress.</p></div>
    <div class="service-card"><i class="fas fa-film"></i><h3>Digital Creative</h3><p>Visual assets, graphic design, and video editing for digital communication.</p></div>
    <div class="service-card"><i class="fas fa-palette"></i><h3>Marketing Support</h3><p>Digital content and B2B/B2C communication informed by a marketing background.</p></div>
  </div>
</section>

<!-- ===== SERVICES & PRICES ===== -->
<section class="pricing" id="pricing">
  <div class="section-label">Pricing</div>
  <h2 class="section-title">Services &amp; <span>Prices</span></h2>
  @include('partials.pricing', ['pricingLang' => 'en'])
</section>

<!-- ===== STATS ===== -->
<section class="stats-section" id="stats">
  <div class="stats-grid reveal">
    <div class="stat-item"><h3>UI/UX</h3><p>User-centered design</p></div>
    <div class="stat-item"><h3>Web</h3><p>Application development</p></div>
    <div class="stat-item"><h3>Shop</h3><p>E-commerce solutions</p></div>
    <div class="stat-item"><h3>CMS</h3><p>WordPress</p></div>
    <div class="stat-item"><h3>Creative</h3><p>Visual and digital content</p></div>
    <div class="stat-item"><h3>3</h3><p>Languages: Arabic, French, English</p></div>
  </div>
</section>

<!-- ===== CERTIFICATES ===== -->
<section class="certs" id="certs">
  <div class="section-label">Credentials</div>
  <h2 class="section-title">My <span>Certificates</span></h2>
  <p class="cert-intro">Verified certificates and professional training documents. Each credential appears once with its supporting document, issuer, and date where available.</p>
  <div class="cert-gallery reveal">
    <a class="cert-gallery-card" href="/images/certificates/english-b2.jpeg" target="_blank" rel="noopener">
      <img loading="lazy" decoding="async" width="700" height="986" src="/images/certificates/english-b2.webp" alt="General English B2 certificate"><div class="cert-gallery-body"><div class="cert-gallery-title">General English – Intermediate (CEFR B2)</div><span class="cert-gallery-link">Imperial English UK · 2025 · View</span></div>
    </a>
    <a class="cert-gallery-card" href="/images/certificates/ux-ui.jpeg" target="_blank" rel="noopener">
      <img loading="lazy" decoding="async" width="700" height="986" src="/images/certificates/ux-ui.webp" alt="UI/UX Design certificate"><div class="cert-gallery-body"><div class="cert-gallery-title">UI/UX Design Professional Training</div><span class="cert-gallery-link">Media Training · 2026 · View</span></div>
    </a>
    <a class="cert-gallery-card" href="/images/certificates/wordpress.jpeg" target="_blank" rel="noopener">
      <img loading="lazy" decoding="async" width="700" height="986" src="/images/certificates/wordpress.webp" alt="WordPress certificate"><div class="cert-gallery-body"><div class="cert-gallery-title">WordPress Professional Training</div><span class="cert-gallery-link">Media Training · 2026 · View</span></div>
    </a>
    <a class="cert-gallery-card document" href="/images/certificates/artificial-intelligence.pdf" target="_blank" rel="noopener">
      <div class="cert-gallery-body"><div class="cert-gallery-title">Artificial Intelligence</div><span class="cert-gallery-link">Media Training · Open PDF</span></div>
    </a>
    <a class="cert-gallery-card document" href="/images/certificates/computer-networks-simulation.pdf" target="_blank" rel="noopener">
      <div class="cert-gallery-body"><div class="cert-gallery-title">Computer Networks & Simulation</div><span class="cert-gallery-link">Media Training · Open PDF</span></div>
    </a>
    <a class="cert-gallery-card document" href="/images/certificates/web-development-hawdaoui.pdf" target="_blank" rel="noopener"><div class="cert-gallery-body"><div class="cert-gallery-title">Web Development</div><span class="cert-gallery-link">Hawdaoui Academy · Open PDF</span></div></a>
    <a class="cert-gallery-card document" href="/images/certificates/ux-ui-training.pdf" target="_blank" rel="noopener"><div class="cert-gallery-body"><div class="cert-gallery-title">UX/UI Design Training</div><span class="cert-gallery-link">Marwen Salah · Open PDF</span></div></a>
    <a class="cert-gallery-card document" href="/images/certificates/arduino-training.pdf" target="_blank" rel="noopener"><div class="cert-gallery-body"><div class="cert-gallery-title">Arduino Training & Workshop</div><span class="cert-gallery-link">GNR ISIMM · Open PDF</span></div></a>
    <a class="cert-gallery-card document" href="/images/certificates/stm32-training.pdf" target="_blank" rel="noopener"><div class="cert-gallery-body"><div class="cert-gallery-title">STM32 Training</div><span class="cert-gallery-link">GNR ISIMM · Open PDF</span></div></a>
    <a class="cert-gallery-card document" href="/images/certificates/emotional-intelligence.pdf" target="_blank" rel="noopener"><div class="cert-gallery-body"><div class="cert-gallery-title">Emotional Intelligence</div><span class="cert-gallery-link">Salah Chrait · Open PDF</span></div></a>
    <a class="cert-gallery-card document" href="/images/certificates/aiesec-membership.pdf" target="_blank" rel="noopener"><div class="cert-gallery-body"><div class="cert-gallery-title">AIESEC Membership</div><span class="cert-gallery-link">AIESEC in Monastir · 2024–2025 · Open PDF</span></div></a>
  </div>
</section>

<!-- ===== LEADERSHIP ===== -->
<section class="leadership" id="leadership">
  <div class="section-label">Community</div>
  <h2 class="section-title">Leadership & <span>Engagement</span></h2>
  <div class="leadership-grid">
    <div class="lead-card reveal"><div class="lead-org">AIESEC in Ruspina · Monastir</div><div class="lead-role">Team Leader – Incoming Global Talent (iGT) · Oct 2024–Oct 2025</div><div class="lead-desc">Led an Incoming Global Talent team and supported international exchange activities.</div></div>
    <div class="lead-card reveal"><div class="lead-org">AIESEC Ruspina · Monastir</div><div class="lead-role">International Volunteer – Skill Up Project · Aug–Sep 2024</div><div class="lead-desc">Contributed as an international volunteer to the Skill Up project.</div></div>
    <div class="lead-card reveal"><div class="lead-org">Tunivisions of ISIMM</div><div class="lead-role">President → VP → Member</div><div class="lead-desc">Led 40 students to deliver workshops and seminars across Monastir and Tunisia.</div></div>
    <div class="lead-card reveal"><div class="lead-org">JCI Junior</div><div class="lead-role">Financial Responsible</div><div class="lead-desc">Managed cash flow and financial planning for the Junior Chamber International.</div></div>
    <div class="lead-card reveal"><div class="lead-org">Tunisian Scout</div><div class="lead-role">Community Leader</div><div class="lead-desc">Active member and community leader in the Tunisian Scouts movement.</div></div>
    <div class="lead-card reveal"><div class="lead-org">Youth Speak Forum 2025</div><div class="lead-role">OC Sales Vice President</div><div class="lead-desc">Spearheaded B2B partnerships with local companies to fund and organize the event.</div></div>
  </div>
</section>

<!-- ===== CONTACT ===== -->
<section class="contact" id="contact">
  <div class="section-label">Get in Touch</div>
  <h2 class="section-title">Contact <span>Me</span></h2>
  <div class="contact-grid">
    <div class="reveal">
      <p class="contact-intro">Open to opportunities in web UI/UX design, e-commerce development, and digital projects. Let’s create useful experiences together.</p>
      @php $hireLinks = array_values(array_filter(config('portfolio.freelance', []), fn ($l) => !empty($l['url']))); @endphp
      @if(count($hireLinks))
      <div class="hire" id="hire">
        <div class="hire-head"><span class="dot"></span>Available for freelance work</div>
        <p>Web UI/UX design, WordPress and e-commerce development. Hire me through a platform with payment protection, or message me directly below.</p>
        <div class="hire-links">
          @foreach($hireLinks as $i => $link)
            <a href="{{ $link['url'] }}" class="hire-link {{ $i === 0 ? 'primary' : '' }}" target="_blank" rel="noopener"><i class="{{ $link['icon'] }}"></i>{{ $i === 0 ? 'Hire me on ' : '' }}{{ $link['label'] }}</a>
          @endforeach
        </div>
      </div>
      @endif
      <div class="contact-item"><div class="contact-item-icon"><i class="fab fa-whatsapp"></i></div><div><div class="contact-item-label">WhatsApp</div><div class="contact-item-value"><a href="/whatsapp" target="_blank" rel="noopener nofollow" style="color:inherit">Chat with me on WhatsApp →</a></div></div></div>
      <div class="contact-item"><div class="contact-item-icon"><i class="fas fa-envelope"></i></div><div><div class="contact-item-label">Email</div><div class="contact-item-value"><a href="mailto:haythem@haythemdev.site" style="color:inherit">haythem@haythemdev.site</a></div></div></div>
      <div class="contact-item"><div class="contact-item-icon"><i class="fas fa-location-dot"></i></div><div><div class="contact-item-label">Location</div><div class="contact-item-value">Remote · Europe, USA &amp; worldwide</div></div></div>
      <div class="contact-socials">
        <a href="https://www.facebook.com/haythem.aljane" class="social-link" target="_blank"><i class="fab fa-facebook-f"></i></a>
        <a href="https://github.com/haythemalj" class="social-link" target="_blank"><i class="fab fa-github"></i></a>
        <a href="https://www.instagram.com/haythem_alj" class="social-link" target="_blank"><i class="fab fa-instagram"></i></a>
        <a href="https://www.linkedin.com/in/aljane-haythem-077713193/" class="social-link" target="_blank"><i class="fab fa-linkedin-in"></i></a>
        <a href="/whatsapp" class="social-link" target="_blank" rel="noopener nofollow" title="Chat on WhatsApp" aria-label="Chat on WhatsApp"><i class="fab fa-whatsapp"></i></a>
        @foreach($hireLinks as $link)
        <a href="{{ $link['url'] }}" class="social-link" target="_blank" rel="noopener" title="{{ $link['label'] }}"><i class="{{ $link['icon'] }}"></i></a>
        @endforeach
      </div>
    </div>
    <div class="reveal">
      <form class="contact-form" id="contactForm" action="{{ route('contact.send') }}" method="POST">
        @csrf
        <div class="form-row">
          <div class="form-group"><label class="form-label">Your Name</label><input type="text" name="name" class="form-input" placeholder="John Doe" id="cName" required></div>
          <div class="form-group"><label class="form-label">Your Email</label><input type="email" name="email" class="form-input" placeholder="john@example.com" id="cEmail" required></div>
        </div>
        <div class="form-group"><label class="form-label">Subject</label><input type="text" name="subject" class="form-input" placeholder="Project Inquiry" id="cSubject" required></div>
        <div class="form-group"><label class="form-label">Message</label><textarea name="message" class="form-textarea" placeholder="Tell me about your project..." id="cMsg" required></textarea></div>
        <button type="submit" class="btn btn-primary" id="sendBtn" style="align-self:flex-start"><i class="fas fa-paper-plane"></i>Send Message</button>
        <div id="formMsg" style="font-size:.82rem;display:none;margin-top:8px"></div>
      </form>
    </div>
  </div>
</section>

</main>

<!-- ===== PROJECT MODAL ===== -->
<div class="modal" id="projectModal">
  <div class="modal-box">
    <button class="modal-close" onclick="closeModal()" aria-label="Close"><i class="fas fa-times"></i></button>
    <h3 id="modalTitle"></h3>
    <p id="modalDesc"></p>
    <p id="modalDetails" style="font-size:.82rem"></p>
    <div class="modal-tech" id="modalTech"></div>
    <div class="modal-links" id="modalLinks"></div>
  </div>
</div>

<!-- ===== FOOTER ===== -->
<footer>
  <div class="footer-copy">© {{ date('Y') }} <span>Haythem Aljane</span> · All rights reserved · Built with ❤️ for clients worldwide</div>
  <div class="footer-links">
    <a href="#hero">Home</a><a href="#projects">Projects</a><a href="#pricing">Prices</a><a href="#contact">Contact</a><a href="/case-studies">Case studies</a><a href="/fr" hreflang="fr" lang="fr">Français</a><a href="/ar" hreflang="ar" lang="ar">العربية</a><a href="/tr" hreflang="tr" lang="tr">Türkçe</a>
  </div>
</footer>

<script>
// TYPING
const words=['Web UI/UX Designer','E-commerce Developer','Web Developer','Digital Designer'];
let wi=0,ci=0,del=false;
const el=document.getElementById('typed-text');
function type(){
  const w=words[wi];
  el.textContent=del?w.slice(0,ci--):w.slice(0,ci++);
  if(!del&&ci>w.length){del=true;setTimeout(type,1200);return}
  if(del&&ci<0){del=false;wi=(wi+1)%words.length;ci=0;setTimeout(type,300);return}
  setTimeout(type,del?48:88);
}
type();

// ACTIVE NAV ON SCROLL
window.addEventListener('scroll',()=>{
  document.querySelectorAll('section[id]').forEach(s=>{
    const t=s.offsetTop-120,b=t+s.offsetHeight;
    if(window.scrollY>=t&&window.scrollY<b){
      document.querySelectorAll('.nav-link').forEach(a=>{
        a.classList.toggle('active',a.dataset.section===s.id);
      });
    }
  });
});

// REVEAL
const obs=new IntersectionObserver(e=>{e.forEach(x=>{if(x.isIntersecting)x.target.classList.add('visible')})},{threshold:.12});
document.querySelectorAll('.reveal').forEach(e=>obs.observe(e));

// SKILL BARS
const skillObs=new IntersectionObserver(e=>{
  e.forEach(x=>{if(x.isIntersecting)x.target.querySelectorAll('.skill-fill').forEach(b=>b.style.width=b.dataset.width+'%')});
},{threshold:.25});
document.querySelectorAll('.about-right').forEach(e=>skillObs.observe(e));

// FILTER
document.querySelectorAll('.filter-btn').forEach(btn=>{
  btn.addEventListener('click',()=>{
    document.querySelectorAll('.filter-btn').forEach(b=>b.classList.remove('active'));
    btn.classList.add('active');
    const f=btn.dataset.filter;
    document.querySelectorAll('.project-card').forEach(c=>c.classList.toggle('hidden',f!=='all'&&c.dataset.cat!==f));
  });
});

// CONTACT FORM
document.getElementById('contactForm').addEventListener('submit', async function(e) {
  e.preventDefault();
  const msg = document.getElementById('formMsg');
  const btn = document.getElementById('sendBtn');
  const formData = new FormData(this);
  btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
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
    btn.innerHTML = '<i class="fas fa-check"></i> Sent!';
    btn.style.background = '#166534';
    this.reset();
  } catch (err) {
    msg.style.display = 'block';
    msg.style.color = 'var(--red)';
    msg.textContent = '⚠ ' + (err.message || 'Could not send. Check mail settings.');
    btn.innerHTML = '<i class="fas fa-paper-plane"></i> Send Message';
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
    if (card.dataset.url) links.innerHTML += `<a href="${card.dataset.url}" target="_blank" class="btn btn-primary">View Live</a>`;
    if (card.dataset.github) links.innerHTML += `<a href="${card.dataset.github}" target="_blank" class="btn btn-outline">GitHub</a>`;
    m.classList.add('open');
    document.body.style.overflow = 'hidden';
  });
});
function closeModal() {
  document.getElementById('projectModal').classList.remove('open');
  document.body.style.overflow = '';
}
document.getElementById('projectModal').addEventListener('click', e => { if (e.target.id === 'projectModal') closeModal(); });

// MODERN NAVBAR FUNCTIONALITY
const navbar = document.querySelector('.leftnav');
const toggleBtn = document.querySelector('.nav-mob-toggle');
const navLinks = document.querySelector('.nav-links');
const navBottom = document.querySelector('.nav-bottom');

// Scroll effect
window.addEventListener('scroll', () => {
  if (window.scrollY > 50) {
    navbar.classList.add('scrolled');
  } else {
    navbar.classList.remove('scrolled');
  }
});

// Mobile menu toggle
if (toggleBtn) {
  toggleBtn.addEventListener('click', () => {
    toggleBtn.classList.toggle('active');
    navLinks.classList.toggle('active');
    if (navBottom) navBottom.classList.toggle('active');
  });

  // Close menu when clicking on a link
  document.querySelectorAll('.nav-link, .nav-social').forEach(link => {
    link.addEventListener('click', () => {
      toggleBtn.classList.remove('active');
      navLinks.classList.remove('active');
      if (navBottom) navBottom.classList.remove('active');
    });
  });
}

// Active link highlighting
document.querySelectorAll('.nav-link').forEach(link => {
  link.addEventListener('click', e => {
    e.preventDefault();
    document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
    link.classList.add('active');
    const target = link.getAttribute('href');
    if (target && target.startsWith('#')) {
      document.querySelector(target)?.scrollIntoView({ behavior: 'smooth' });
    }
  });
});
</script>
@include('partials.whatsapp-button', ['pageLang' => 'en'])
@include('partials.language-switcher', ['pageLang' => 'en'])
</body>
</html>
