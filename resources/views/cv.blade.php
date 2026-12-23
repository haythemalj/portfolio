<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="google-site-verification" content="7rU4mvL7O9VyGljf8gxO3VGD92mVBhu-vEwdT6fckGE" />
@php $siteUrl = rtrim(config('app.url'), '/'); @endphp
<meta name="description" content="CV of Haythem Aljane, remote web developer and UI/UX designer offering digital services: web development, UI/UX design, e-commerce, SEO and branding. Remote, worldwide.">
<meta name="robots" content="index, follow, max-image-preview:large">
<meta name="author" content="Haythem Aljane">
<meta http-equiv="content-language" content="en">
<title>Haythem Aljane | CV: Web Developer &amp; UI/UX Designer</title>
<link rel="canonical" href="{{ $siteUrl }}/cv">
<link rel="alternate" hreflang="en" href="{{ $siteUrl }}/cv">
<link rel="alternate" hreflang="x-default" href="{{ $siteUrl }}/cv">
<link rel="icon" href="{{ $siteUrl }}/favicon.ico" sizes="48x48">
<link rel="icon" type="image/png" sizes="32x32" href="{{ $siteUrl }}/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="{{ $siteUrl }}/favicon-16x16.png">
<link rel="apple-touch-icon" sizes="180x180" href="{{ $siteUrl }}/apple-touch-icon.png">
<link rel="manifest" href="{{ $siteUrl }}/site.webmanifest">
<meta name="theme-color" content="#080808">
<meta property="og:type" content="profile">
<meta property="og:locale" content="en_US">
<meta property="og:site_name" content="Haythem Aljane">
<meta property="og:title" content="Haythem Aljane | CV: Web Developer &amp; UI/UX Designer">
<meta property="og:description" content="Experience, education, skills and certificates of Haythem Aljane, remote web developer and UI/UX designer offering digital services.">
<meta property="og:url" content="{{ $siteUrl }}/cv">
<meta property="og:image" content="{{ $siteUrl }}/images/og-cover.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Haythem Aljane, web developer and UI/UX designer">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Haythem Aljane | CV: Web Developer &amp; UI/UX Designer">
<meta name="twitter:description" content="Experience, education, skills and certificates of Haythem Aljane, remote web developer and UI/UX designer offering digital services.">
<meta name="twitter:image" content="{{ $siteUrl }}/images/og-cover.jpg">
<script type="application/ld+json">
{!! json_encode([
  '@context' => 'https://schema.org',
  '@graph' => [
    \App\Support\SiteSchema::person($siteUrl),
    [
      '@type' => 'ProfilePage',
      '@id' => $siteUrl.'/cv#profile',
      'url' => $siteUrl.'/cv',
      'name' => 'Haythem Aljane | CV',
      'mainEntity' => ['@id' => $siteUrl.'/#person'],
      'isPartOf' => ['@id' => $siteUrl.'/#website'],
    ],
  ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preload" as="image" href="{{ asset('images/profile.webp') }}" type="image/webp" media="(min-width: 768px)">
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
@include('partials.site-styles')
</head>
<body>

<a class="skip-link" href="#main-content">Skip to content</a>

<!-- ===== NAV ===== -->
<aside class="leftnav" id="leftnav">
  <button class="nav-mob-toggle" type="button" aria-label="Toggle navigation">
    <span></span><span></span><span></span>
  </button>

  <a class="nav-logo-wrap" href="/">
    <img class="nav-logo-img" src="/logo.png" alt="AH Web Design" width="76" height="40">
  </a>

  <div class="nav-links">
    <a href="/" class="nav-link" aria-label="Home">
      {!! \App\Support\Icons::html('house', 18) !!}<span class="nav-label">Home</span>
    </a>
    <a href="#about" class="nav-link active" data-section="about" aria-label="About">
      {!! \App\Support\Icons::html('user', 18) !!}<span class="nav-label">About</span>
    </a>
    <a href="#experience" class="nav-link" data-section="experience" aria-label="Experience">
      {!! \App\Support\Icons::html('briefcase', 18) !!}<span class="nav-label">Experience</span>
    </a>
    <a href="#resume" class="nav-link" data-section="resume" aria-label="Education">
      {!! \App\Support\Icons::html('graduation', 18) !!}<span class="nav-label">Education</span>
    </a>
    <a href="#certs" class="nav-link" data-section="certs" aria-label="Certificates">
      {!! \App\Support\Icons::html('award', 18) !!}<span class="nav-label">Certificates</span>
    </a>
    <a href="#leadership" class="nav-link" data-section="leadership" aria-label="Leadership">
      {!! \App\Support\Icons::html('users', 18) !!}<span class="nav-label">Leadership</span>
    </a>
    <a href="/#contact" class="nav-link" aria-label="Contact">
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
    <a href="/CV_Haythem_Aljane.pdf" download class="nav-social" style="color:var(--red)" aria-label="Download CV">
      {!! \App\Support\Icons::html('download', 18) !!}<span class="nav-social-label" style="color:var(--red)">Download CV</span>
    </a>
  </div>
</aside>

<main class="portfolio-main" id="main-content">
<section class="hero" id="cv-top">
  <div class="hero-bg"></div>
  <div class="hero-grid"></div>
  <div class="hero-inner">
    <div class="hero-content">
      <div class="hero-tag"><span class="hero-dot"></span>Open to web development, UI/UX and digital services work</div>
      <h1><span class="notranslate" translate="no">HAYTHEM<br> <span class="red">ALJANE</span></span><span class="sr-only"> – Remote web developer and UI/UX designer</span></h1>
      <div class="hero-typed-wrap">I am a <span id="typed-text"></span><span class="cursor-blink">|</span></div>
      <p class="hero-desc">Remote web developer and UI/UX designer offering digital services to clients in Europe, the USA and worldwide: web development, UI/UX design, e-commerce, SEO, branding and social media content. I combine interface design, web development, and marketing skills to create useful digital experiences.</p>
      <div class="hero-btns">
        <a href="/CV_Haythem_Aljane.pdf" download class="btn btn-primary">{!! \App\Support\Icons::html('download', 18) !!}Download CV (PDF)</a>
        <a href="/#contact" class="btn btn-outline">{!! \App\Support\Icons::html('send', 18) !!}Contact me</a>
      </div>
      <div class="hero-stats">
        <div class="hero-stat"><p class="hero-stat-value">UI/UX</p><p>Interface Design</p></div>
        <div class="hero-stat"><p class="hero-stat-value">Web</p><p>Development</p></div>
        <div class="hero-stat"><p class="hero-stat-value">Shop</p><p>E-commerce</p></div>
        <div class="hero-stat"><p class="hero-stat-value">EN</p><p>English only</p></div>
      </div>
    </div>
    <div class="hero-img-wrap">
      <div class="hero-img-ring">
        <picture>
          <source media="(min-width: 768px)" srcset="{{ asset('images/profile.webp') }}" type="image/webp">
          <img class="hero-avatar" alt="Portrait of Haythem Aljane" width="536" height="536" decoding="async" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7">
        </picture>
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
      <p>I am a <strong>Web UI/UX Designer and E-commerce Developer</strong> offering digital services, with a BTS in Marketing and Multimedia. My experience combines interface design, web development, e-commerce content, and digital creative work.</p>
      <p>I enjoy working with design and marketing teams to turn user needs into clear digital experiences. I bring a collaborative approach, problem-solving skills, and a strong interest in building practical products.</p>
      <div class="about-info-grid">
        <div class="about-info-item"><div class="label">Name</div><div class="value">Haythem Aljane</div></div>
        <div class="about-info-item"><div class="label">Location</div><div class="value">Remote · Working worldwide</div></div>
        <div class="about-info-item"><div class="label">Status</div><div class="value" style="color:var(--red)">Open to Opportunities</div></div>
        <div class="about-info-item"><div class="label">Languages</div><div class="value">English only</div></div>
        <div class="about-info-item"><div class="label">Email</div><div class="value" style="font-size:.76rem">haythem@haythemdev.site</div></div>
      </div>
    </div>
    <div class="about-right reveal">
      <div class="skills-title">Skills from my CV</div>
      <div class="skill-groups">
        <div class="skill-group"><h3>Web Development</h3><p>Build and maintain responsive web applications and e-commerce websites.</p></div>
        <div class="skill-group"><h3>UI/UX & Digital Design</h3><p>User-centered interfaces, design thinking, wireframes, prototyping, and visual content.</p></div>
        <div class="skill-group"><h3>E-commerce & Marketing</h3><p>Website management, product and content integration, and B2B/B2C communication.</p></div>
        <div class="skill-group"><h3>Digital Services</h3><p>SEO setup, branding and social media content for small businesses, alongside websites and online shops.</p></div>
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
    <a href="/CV_Haythem_Aljane.pdf" download class="btn btn-primary">{!! \App\Support\Icons::html('download', 18) !!}Download CV</a>
  </div>
</section>

<!-- ===== CERTIFICATES ===== -->
<section class="certs" id="certs">
  <div class="section-label">Credentials</div>
  <h2 class="section-title">My <span>Certificates</span></h2>
  <p class="cert-intro">Verified certificates and professional training documents. Each credential appears once with its supporting document, issuer, and date where available.</p>
  <div class="cert-gallery reveal">
    <a class="cert-gallery-card" href="/images/certificates/english-b2.jpeg" target="_blank" rel="noopener noreferrer">
      <img loading="lazy" decoding="async" width="700" height="986" src="/images/certificates/english-b2.webp" alt="General English B2 certificate"><div class="cert-gallery-body"><div class="cert-gallery-title">General English – Intermediate (CEFR B2)</div><span class="cert-gallery-link">Imperial English UK · 2025 · View</span></div>
    </a>
    <a class="cert-gallery-card" href="/images/certificates/ux-ui.jpeg" target="_blank" rel="noopener noreferrer">
      <img loading="lazy" decoding="async" width="700" height="986" src="/images/certificates/ux-ui.webp" alt="UI/UX Design certificate"><div class="cert-gallery-body"><div class="cert-gallery-title">UI/UX Design Professional Training</div><span class="cert-gallery-link">Media Training · 2026 · View</span></div>
    </a>
    <a class="cert-gallery-card" href="/images/certificates/wordpress.jpeg" target="_blank" rel="noopener noreferrer">
      <img loading="lazy" decoding="async" width="700" height="986" src="/images/certificates/wordpress.webp" alt="WordPress certificate"><div class="cert-gallery-body"><div class="cert-gallery-title">WordPress Professional Training</div><span class="cert-gallery-link">Media Training · 2026 · View</span></div>
    </a>
    <a class="cert-gallery-card document" href="/images/certificates/artificial-intelligence.pdf" target="_blank" rel="noopener noreferrer">
      <div class="cert-gallery-body"><div class="cert-gallery-title">Artificial Intelligence</div><span class="cert-gallery-link">Media Training · Open PDF</span></div>
    </a>
    <a class="cert-gallery-card document" href="/images/certificates/computer-networks-simulation.pdf" target="_blank" rel="noopener noreferrer">
      <div class="cert-gallery-body"><div class="cert-gallery-title">Computer Networks & Simulation</div><span class="cert-gallery-link">Media Training · Open PDF</span></div>
    </a>
    <a class="cert-gallery-card document" href="/images/certificates/web-development-hawdaoui.pdf" target="_blank" rel="noopener noreferrer"><div class="cert-gallery-body"><div class="cert-gallery-title">Web Development</div><span class="cert-gallery-link">Hawdaoui Academy · Open PDF</span></div></a>
    <a class="cert-gallery-card document" href="/images/certificates/ux-ui-training.pdf" target="_blank" rel="noopener noreferrer"><div class="cert-gallery-body"><div class="cert-gallery-title">UX/UI Design Training</div><span class="cert-gallery-link">Marwen Salah · Open PDF</span></div></a>
    <a class="cert-gallery-card document" href="/images/certificates/arduino-training.pdf" target="_blank" rel="noopener noreferrer"><div class="cert-gallery-body"><div class="cert-gallery-title">Arduino Training & Workshop</div><span class="cert-gallery-link">GNR ISIMM · Open PDF</span></div></a>
    <a class="cert-gallery-card document" href="/images/certificates/stm32-training.pdf" target="_blank" rel="noopener noreferrer"><div class="cert-gallery-body"><div class="cert-gallery-title">STM32 Training</div><span class="cert-gallery-link">GNR ISIMM · Open PDF</span></div></a>
    <a class="cert-gallery-card document" href="/images/certificates/emotional-intelligence.pdf" target="_blank" rel="noopener noreferrer"><div class="cert-gallery-body"><div class="cert-gallery-title">Emotional Intelligence</div><span class="cert-gallery-link">Salah Chrait · Open PDF</span></div></a>
    <a class="cert-gallery-card document" href="/images/certificates/aiesec-membership.pdf" target="_blank" rel="noopener noreferrer"><div class="cert-gallery-body"><div class="cert-gallery-title">AIESEC Membership</div><span class="cert-gallery-link">AIESEC in Monastir · 2024–2025 · Open PDF</span></div></a>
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
</main>

<!-- ===== FOOTER ===== -->
<footer>
  <div class="footer-copy">© {{ date('Y') }} <span>Haythem Aljane</span> · All rights reserved</div>
  <div class="footer-links">
    <a href="/">Home</a><a href="/#services">Services</a><a href="/#projects">Work</a><a href="/#contact">Contact</a><a href="/CV_Haythem_Aljane.pdf" download>CV (PDF)</a>
  </div>
</footer>

<script>
// TYPING
const words=['Web UI/UX Designer','E-commerce Developer','Digital Services Provider','Web Developer','Digital Designer'];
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

// SKILL BARS
const skillObs=new IntersectionObserver(e=>{
  e.forEach(x=>{if(x.isIntersecting)x.target.querySelectorAll('.skill-fill').forEach(b=>b.style.width=b.dataset.width+'%')});
},{threshold:.25});
document.querySelectorAll('.about-right').forEach(e=>skillObs.observe(e));

</script>
@include('partials.site-nav-script')
@include('partials.whatsapp-button', ['pageLang' => 'en'])
</body>
</html>
