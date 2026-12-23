<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Le Bar des Vedettes — Concept redesign (aperçu) · AH Web Design</title>
<meta name="description" content="Aperçu non officiel d’une refonte conceptuelle pour Le Bar des Vedettes, bar cocktails &amp; concerts live à Nancy. Prototype partagé par AH Web Design (haythemdev.site).">
<meta name="author" content="AH Web Design">
<meta name="theme-color" content="#120b0a">
<link rel="canonical" href="https://haythemdev.site/demos/bar-des-vedettes">

<meta property="og:type" content="website">
<meta property="og:site_name" content="AH Web Design">
<meta property="og:locale" content="fr_FR">
<meta property="og:title" content="Le Bar des Vedettes — Concept redesign (aperçu) · AH Web Design">
<meta property="og:description" content="Aperçu non officiel d’une refonte conceptuelle pour Le Bar des Vedettes à Nancy. Prototype partagé par AH Web Design.">
<meta property="og:url" content="https://haythemdev.site/demos/bar-des-vedettes">
<meta property="og:image" content="{{ asset('demos/bar-des-vedettes/assets/bar-shelves.jpg') }}">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Le Bar des Vedettes — Concept redesign (aperçu) · AH Web Design">
<meta name="twitter:description" content="Aperçu non officiel d’une refonte conceptuelle pour Le Bar des Vedettes à Nancy. Prototype partagé par AH Web Design.">
<meta name="twitter:image" content="{{ asset('demos/bar-des-vedettes/assets/bar-shelves.jpg') }}">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Oswald:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
:root {
  --bg: #120b0a;
  --bg2: #1b100e;
  --card: #221412;
  --cream: #f6ecdc;
  --muted: #cdbba6;
  --gold: #e8b86a;
  --gold2: #f3cf8f;
  --red: #c8322b;
  --neon: #ff5a4e;
  --line: rgba(246, 236, 220, 0.12);
  --display: "Oswald", Impact, sans-serif;
  --serif: "Cormorant Garamond", Georgia, serif;
  --sans: "Plus Jakarta Sans", system-ui, sans-serif;
}
*, *::before, *::after { box-sizing: border-box; }
html { scroll-behavior: smooth; scroll-padding-top: 96px; }
body {
  margin: 0;
  background: var(--bg);
  color: var(--cream);
  font: 400 1rem/1.65 var(--sans);
  -webkit-font-smoothing: antialiased;
  overflow-x: hidden;
}
img { max-width: 100%; height: auto; display: block; }
a { color: inherit; text-decoration: none; }
button, input, select, textarea { font: inherit; color: inherit; }
:focus-visible { outline: 2px solid var(--gold); outline-offset: 3px; }

.wrap { width: min(1120px, calc(100% - 2.5rem)); margin-inline: auto; }
.eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 0.65rem;
  margin: 0 0 0.85rem;
  font: 600 0.72rem/1 var(--sans);
  letter-spacing: 0.22em;
  text-transform: uppercase;
  color: var(--gold);
}
.eyebrow::before {
  content: "";
  width: 1.4rem;
  height: 1px;
  background: var(--gold);
}
h1, h2, h3 { margin: 0; }
h1, h2 {
  font-family: var(--display);
  font-weight: 500;
  text-transform: uppercase;
  letter-spacing: 0.02em;
  line-height: 0.95;
}
h1 { font-size: clamp(2.8rem, 9vw, 5.6rem); }
h2 { font-size: clamp(2rem, 5vw, 3.4rem); }
h3 {
  font-family: var(--serif);
  font-weight: 600;
  font-size: clamp(1.45rem, 2.4vw, 1.85rem);
  line-height: 1.15;
}
.lead {
  margin: 1rem 0 0;
  color: var(--muted);
  font-size: 1.05rem;
  max-width: 36em;
}
.italic { font-family: var(--serif); font-style: italic; text-transform: none; color: var(--gold2); letter-spacing: 0; }

.btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 0.55rem;
  min-height: 3.1rem;
  padding: 0 1.45rem;
  border-radius: 2px;
  border: 1px solid transparent;
  background: transparent;
  font: 600 0.84rem/1 var(--sans);
  letter-spacing: 0.08em;
  text-transform: uppercase;
  cursor: pointer;
  transition: transform 0.25s ease, background 0.25s ease, border-color 0.25s ease, color 0.25s ease, box-shadow 0.25s ease;
}
.btn:hover { transform: translateY(-2px); }
.btn-gold {
  background: linear-gradient(135deg, var(--gold), var(--gold2));
  color: #1a100c;
  box-shadow: 0 10px 28px rgba(232, 184, 106, 0.18);
}
.btn-gold:hover { box-shadow: 0 14px 34px rgba(232, 184, 106, 0.28); }
.btn-ghost {
  border-color: rgba(246, 236, 220, 0.28);
  color: var(--cream);
}
.btn-ghost:hover {
  border-color: var(--gold);
  color: var(--gold2);
  background: rgba(232, 184, 106, 0.06);
}
.cta-row { display: flex; flex-wrap: wrap; gap: 0.85rem; margin-top: 1.6rem; }

/* Prototype banner */
.proto {
  position: relative;
  z-index: 60;
  background: #070403;
  border-bottom: 1px solid rgba(232, 184, 106, 0.28);
  color: var(--muted);
  font-size: 0.84rem;
  line-height: 1.45;
}
.proto .wrap {
  display: flex;
  flex-wrap: wrap;
  align-items: baseline;
  justify-content: space-between;
  gap: 0.45rem 1.1rem;
  padding: 0.55rem 0;
}
.proto strong { color: var(--cream); font-weight: 600; }
.proto a {
  color: var(--gold2);
  text-decoration: underline;
  text-underline-offset: 3px;
  white-space: nowrap;
}

/* Nav */
.nav {
  position: sticky;
  top: 0;
  z-index: 50;
  background: rgba(18, 11, 10, 0.86);
  backdrop-filter: blur(14px);
  -webkit-backdrop-filter: blur(14px);
  border-bottom: 1px solid transparent;
  transition: border-color 0.3s ease;
}
.nav.scrolled { border-bottom-color: var(--line); }
.nav .wrap {
  display: flex;
  align-items: center;
  gap: 1.25rem;
  min-height: 4.5rem;
}
.brand {
  display: flex;
  align-items: center;
  gap: 0.8rem;
  margin-right: auto;
}
.brand img {
  width: 42px;
  height: 46px;
  object-fit: contain;
}
.brand b {
  font: 500 1.05rem/1.05 var(--display);
  letter-spacing: 0.06em;
  text-transform: uppercase;
}
.brand small {
  display: block;
  margin-top: 0.22rem;
  font: 500 0.65rem/1 var(--sans);
  letter-spacing: 0.18em;
  text-transform: uppercase;
  color: var(--muted);
}
.nav-links {
  display: flex;
  align-items: center;
  gap: 1.35rem;
  color: var(--muted);
  font-size: 0.9rem;
}
.nav-links a {
  position: relative;
  padding: 0.35rem 0;
}
.nav-links a::after {
  content: "";
  position: absolute;
  left: 0;
  right: 100%;
  bottom: 0;
  height: 1px;
  background: var(--gold);
  transition: right 0.3s ease;
}
.nav-links a:hover { color: var(--cream); }
.nav-links a:hover::after { right: 0; }
.menu-btn {
  display: none;
  width: 2.75rem;
  height: 2.75rem;
  border: 1px solid var(--line);
  border-radius: 2px;
  background: transparent;
  cursor: pointer;
  place-items: center;
}
.menu-btn span,
.menu-btn span::before,
.menu-btn span::after {
  display: block;
  width: 1.1rem;
  height: 1.5px;
  background: var(--cream);
  position: relative;
  transition: transform 0.3s ease, background 0.2s ease;
}
.menu-btn span::before,
.menu-btn span::after { content: ""; position: absolute; left: 0; }
.menu-btn span::before { top: -6px; }
.menu-btn span::after { top: 6px; }
.nav.open .menu-btn span { background: transparent; }
.nav.open .menu-btn span::before { transform: translateY(6px) rotate(45deg); }
.nav.open .menu-btn span::after { transform: translateY(-6px) rotate(-45deg); }

/* Hero */
.hero {
  position: relative;
  min-height: min(84vh, 760px);
  display: grid;
  align-items: end;
  overflow: hidden;
  isolation: isolate;
}
.hero-media {
  position: absolute;
  inset: 0;
  z-index: -2;
  background:
    linear-gradient(180deg, rgba(18, 11, 10, 0.35) 0%, rgba(18, 11, 10, 0.55) 42%, rgba(18, 11, 10, 0.94) 100%),
    url("{{ asset('demos/bar-des-vedettes/assets/bar-shelves.jpg') }}") center/cover no-repeat;
  transform: scale(1.06);
  animation: heroDrift 18s ease-in-out infinite alternate;
}
.hero-glow {
  position: absolute;
  inset: auto 0 0;
  height: 45%;
  z-index: -1;
  background: radial-gradient(ellipse at 50% 100%, rgba(232, 184, 106, 0.18), transparent 62%);
  pointer-events: none;
}
.hero .wrap {
  padding: 5.5rem 0 3.6rem;
  animation: riseIn 0.9s ease both;
}
.hero .kicker {
  margin: 0 0 1rem;
  font: 600 0.78rem/1 var(--sans);
  letter-spacing: 0.24em;
  text-transform: uppercase;
  color: var(--gold2);
}
.hero p.lead { font-size: 1.12rem; }

@keyframes heroDrift {
  from { transform: scale(1.06) translate3d(0, 0, 0); }
  to { transform: scale(1.12) translate3d(0, -1.5%, 0); }
}
@keyframes riseIn {
  from { opacity: 0; transform: translateY(22px); }
  to { opacity: 1; transform: translateY(0); }
}

.section { padding: 5.5rem 0; }
.section-tint {
  background:
    linear-gradient(180deg, rgba(27, 16, 14, 0.92), rgba(18, 11, 10, 0.96)),
    url("{{ asset('demos/bar-des-vedettes/assets/section-bg.jpg') }}") center/cover fixed;
}
.sec-head { max-width: 40rem; margin-bottom: 2.4rem; }
.sec-head .lead { margin-top: 0.85rem; }

.reveal {
  opacity: 0;
  transform: translateY(24px);
  transition: opacity 0.7s ease, transform 0.7s ease;
}
.reveal.in { opacity: 1; transform: none; }

.grid-2 {
  display: grid;
  grid-template-columns: 1.05fr 0.95fr;
  gap: 2.5rem;
  align-items: center;
}
.photo-stack {
  position: relative;
  min-height: 26rem;
}
.photo-stack img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  border-radius: 2px;
}
.photo-stack .main {
  aspect-ratio: 4/5;
  box-shadow: 0 24px 60px rgba(0, 0, 0, 0.45);
}
.photo-stack .float {
  position: absolute;
  right: -8%;
  bottom: -8%;
  width: min(58%, 260px);
  aspect-ratio: 1;
  border: 1px solid rgba(232, 184, 106, 0.35);
  box-shadow: 0 18px 40px rgba(0, 0, 0, 0.4);
  animation: floatSoft 5.5s ease-in-out infinite;
}
@keyframes floatSoft {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-10px); }
}
.facts {
  display: grid;
  gap: 1rem;
  margin-top: 1.75rem;
}
.fact {
  padding: 1rem 1.1rem;
  background: rgba(34, 20, 18, 0.72);
  border-left: 2px solid var(--gold);
}
.fact strong {
  display: block;
  font: 500 0.95rem/1.2 var(--display);
  letter-spacing: 0.06em;
  text-transform: uppercase;
  color: var(--gold2);
  margin-bottom: 0.3rem;
}
.fact span { color: var(--muted); font-size: 0.95rem; }

/* Menu gallery */
.menu-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 0.9rem;
}
.menu-card {
  position: relative;
  padding: 0;
  border: 1px solid var(--line);
  border-radius: 2px;
  background: var(--card);
  overflow: hidden;
  cursor: zoom-in;
  transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
}
.menu-card:hover,
.menu-card:focus-visible {
  transform: translateY(-4px);
  border-color: rgba(232, 184, 106, 0.55);
  box-shadow: 0 16px 36px rgba(0, 0, 0, 0.35);
}
.menu-card img {
  width: 100%;
  aspect-ratio: 566 / 800;
  object-fit: cover;
  background: #1a1210;
}
.menu-card span {
  position: absolute;
  left: 0.7rem;
  top: 0.7rem;
  padding: 0.35rem 0.55rem;
  background: rgba(18, 11, 10, 0.82);
  border: 1px solid rgba(232, 184, 106, 0.35);
  font: 600 0.68rem/1 var(--sans);
  letter-spacing: 0.14em;
  text-transform: uppercase;
  color: var(--gold2);
}
.menu-note {
  margin-top: 1.1rem;
  color: var(--muted);
  font-size: 0.92rem;
}
.menu-note a { color: var(--gold2); text-decoration: underline; text-underline-offset: 3px; }

/* Events */
.events {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 1rem;
}
.event {
  background: var(--card);
  border: 1px solid var(--line);
  overflow: hidden;
  display: flex;
  flex-direction: column;
  transition: border-color 0.25s ease, transform 0.25s ease;
}
.event:hover {
  border-color: rgba(232, 184, 106, 0.4);
  transform: translateY(-3px);
}
.event img {
  width: 100%;
  aspect-ratio: 16/11;
  object-fit: cover;
  background: #160e0c;
}
.event-body { padding: 1.15rem 1.2rem 1.35rem; }
.event-body .tag {
  display: inline-block;
  margin-bottom: 0.55rem;
  font: 600 0.68rem/1 var(--sans);
  letter-spacing: 0.16em;
  text-transform: uppercase;
  color: var(--neon);
}
.event-body p {
  margin: 0.55rem 0 0;
  color: var(--muted);
  font-size: 0.95rem;
}

/* Hours / contact strip */
.info-strip {
  display: grid;
  grid-template-columns: 1.1fr 0.9fr;
  gap: 1.25rem;
}
.info-card {
  background: var(--card);
  border: 1px solid var(--line);
  padding: 1.6rem 1.5rem;
}
.info-card h3 { margin-bottom: 0.9rem; }
.hours {
  width: 100%;
  border-collapse: collapse;
  font-size: 0.95rem;
}
.hours th,
.hours td {
  padding: 0.55rem 0;
  border-bottom: 1px solid var(--line);
  text-align: left;
  font-weight: 400;
}
.hours th { color: var(--muted); width: 42%; }
.hours td { color: var(--cream); }
.hours tr:last-child th,
.hours tr:last-child td { border-bottom: 0; }
.closed { color: var(--neon); }
.addr {
  margin: 0;
  color: var(--muted);
  font-size: 1.02rem;
}
.addr strong {
  display: block;
  color: var(--cream);
  font-family: var(--serif);
  font-size: 1.35rem;
  font-weight: 600;
  margin-bottom: 0.35rem;
}
.socials {
  display: flex;
  flex-wrap: wrap;
  gap: 0.7rem;
  margin-top: 1.2rem;
}

/* Reservation demo */
.reserve {
  display: grid;
  grid-template-columns: 0.9fr 1.1fr;
  gap: 1.5rem;
  align-items: start;
}
.reserve-copy .badge {
  display: inline-block;
  margin-bottom: 0.9rem;
  padding: 0.4rem 0.65rem;
  border: 1px solid rgba(255, 90, 78, 0.45);
  color: var(--neon);
  font: 600 0.7rem/1 var(--sans);
  letter-spacing: 0.16em;
  text-transform: uppercase;
}
.form {
  background: var(--card);
  border: 1px solid var(--line);
  padding: 1.4rem;
}
.form-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 0.9rem;
}
.field { display: grid; gap: 0.4rem; }
.field.full { grid-column: 1 / -1; }
.field label {
  font: 600 0.72rem/1 var(--sans);
  letter-spacing: 0.14em;
  text-transform: uppercase;
  color: var(--muted);
}
.field input,
.field select,
.field textarea {
  width: 100%;
  min-height: 2.85rem;
  padding: 0.7rem 0.85rem;
  border: 1px solid var(--line);
  border-radius: 2px;
  background: rgba(18, 11, 10, 0.65);
  color: var(--cream);
}
.field textarea { min-height: 6.5rem; resize: vertical; }
.form-note {
  margin: 0.95rem 0 0;
  color: var(--muted);
  font-size: 0.88rem;
}
.form-msg {
  display: none;
  margin-top: 0.9rem;
  padding: 0.85rem 0.95rem;
  border: 1px solid rgba(232, 184, 106, 0.4);
  background: rgba(232, 184, 106, 0.08);
  color: var(--gold2);
  font-size: 0.92rem;
}
.form-msg.show { display: block; }

footer.site-foot {
  border-top: 1px solid var(--line);
  padding: 2rem 0 2.6rem;
  color: var(--muted);
  font-size: 0.9rem;
}
footer.site-foot .wrap {
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
  gap: 1rem;
}
footer.site-foot a {
  color: var(--gold2);
  text-decoration: underline;
  text-underline-offset: 3px;
}

/* Lightbox */
.lightbox {
  position: fixed;
  inset: 0;
  z-index: 100;
  display: none;
  place-items: center;
  padding: 1.25rem;
  background: rgba(7, 4, 3, 0.92);
  backdrop-filter: blur(8px);
}
.lightbox.open { display: grid; }
.lightbox-inner {
  position: relative;
  width: min(560px, 100%);
  max-height: min(90vh, 900px);
  animation: riseIn 0.28s ease both;
}
.lightbox-inner img {
  width: 100%;
  max-height: min(82vh, 860px);
  object-fit: contain;
  background: #160e0c;
  border: 1px solid rgba(232, 184, 106, 0.25);
}
.lightbox-caption {
  margin-top: 0.75rem;
  text-align: center;
  color: var(--muted);
  font-size: 0.9rem;
}
.lb-close,
.lb-prev,
.lb-next {
  position: absolute;
  border: 1px solid rgba(246, 236, 220, 0.25);
  background: rgba(18, 11, 10, 0.8);
  color: var(--cream);
  cursor: pointer;
  transition: border-color 0.2s ease, color 0.2s ease;
}
.lb-close:hover,
.lb-prev:hover,
.lb-next:hover {
  border-color: var(--gold);
  color: var(--gold2);
}
.lb-close {
  top: -0.4rem;
  right: -0.4rem;
  width: 2.5rem;
  height: 2.5rem;
  border-radius: 2px;
  font-size: 1.2rem;
}
.lb-prev,
.lb-next {
  top: 50%;
  transform: translateY(-50%);
  width: 2.6rem;
  height: 2.6rem;
  border-radius: 2px;
}
.lb-prev { left: -3.1rem; }
.lb-next { right: -3.1rem; }

@media (max-width: 980px) {
  .grid-2,
  .info-strip,
  .reserve,
  .events { grid-template-columns: 1fr; }
  .menu-grid { grid-template-columns: repeat(3, 1fr); }
  .photo-stack { min-height: 0; }
  .photo-stack .float { right: 4%; bottom: -6%; }
  .lb-prev { left: 0.35rem; }
  .lb-next { right: 0.35rem; }
  .lb-close { top: 0.35rem; right: 0.35rem; }
  .lightbox-inner img { max-height: min(74vh, 760px); }
}
@media (max-width: 760px) {
  .menu-btn { display: grid; }
  .nav-links {
    display: none;
    position: absolute;
    left: 0;
    right: 0;
    top: 100%;
    flex-direction: column;
    align-items: stretch;
    gap: 0;
    padding: 0.5rem 1.25rem 1rem;
    background: rgba(18, 11, 10, 0.97);
    border-bottom: 1px solid var(--line);
  }
  .nav.open .nav-links { display: flex; }
  .nav-links a {
    padding: 0.85rem 0;
    border-bottom: 1px solid var(--line);
  }
  .nav-links .btn { margin-top: 0.65rem; width: 100%; }
  .menu-grid { grid-template-columns: repeat(2, 1fr); }
  .form-grid { grid-template-columns: 1fr; }
  .hero {
    min-height: auto;
  }
  .hero .wrap { padding: 3.4rem 0 2.6rem; }
  .section { padding: 4.2rem 0; }
  .proto { font-size: 0.78rem; }
  .proto .wrap { flex-direction: column; gap: 0.35rem; }
  .lightbox {
    align-items: end;
    padding: 0.75rem 0.75rem 1.1rem;
  }
  .lb-prev,
  .lb-next {
    top: auto;
    bottom: 0.35rem;
    transform: none;
  }
  .lb-prev { left: 0.35rem; }
  .lb-next { right: 0.35rem; }
  .lightbox-caption { margin-bottom: 2.8rem; }
}
@media (prefers-reduced-motion: reduce) {
  html { scroll-behavior: auto; }
  .hero-media,
  .photo-stack .float,
  .reveal,
  .hero .wrap,
  .lightbox-inner { animation: none !important; transition: none !important; }
  .reveal { opacity: 1; transform: none; }
  .hero-media { transform: none; }
}
</style>
</head>
<body>

<div class="proto" role="note">
  <div class="wrap">
    <span>
      <strong>Aperçu conceptuel non officiel</strong> —
      refonte imaginée par <strong>AH Web Design</strong>
      (<a href="https://haythemdev.site">haythemdev.site</a>).
      Pas le site officiel · ne signifie pas un client.
    </span>
    <a href="https://www.lebardesvedettes.com" target="_blank" rel="noopener noreferrer">Site officiel ↗</a>
  </div>
</div>

<header class="nav" id="nav">
  <div class="wrap">
    <a class="brand" href="#accueil">
      <img src="{{ asset('demos/bar-des-vedettes/assets/letters-logo.png') }}" width="42" height="46" alt="">
      <span>
        <b>Le Bar des Vedettes</b>
        <small>Nancy · Cocktails &amp; live</small>
      </span>
    </a>
    <nav class="nav-links" id="navLinks" aria-label="Navigation principale">
      <a href="#ambiance">Ambiance</a>
      <a href="#carte">La carte</a>
      <a href="#soirees">Soirées</a>
      <a href="#infos">Infos</a>
      <a class="btn btn-gold" href="#reserver">Réserver</a>
    </nav>
    <button class="menu-btn" type="button" id="menuBtn" aria-expanded="false" aria-controls="navLinks" aria-label="Ouvrir le menu">
      <span></span>
    </button>
  </div>
</header>

<main>
  <section class="hero" id="accueil">
    <div class="hero-media" aria-hidden="true"></div>
    <div class="hero-glow" aria-hidden="true"></div>
    <div class="wrap">
      <p class="kicker">146 rue Saint-Dizier · 54000 Nancy</p>
      <h1>Le Bar <span class="italic">des Vedettes</span></h1>
      <p class="lead">
        Cocktails savoureux, concerts live et soirées animées dans un cadre intimiste au cœur de Nancy.
        Ouvert du lundi au samedi, de 17h00 à 02h00.
      </p>
      <div class="cta-row">
        <a class="btn btn-gold" href="#carte">Voir la carte</a>
        <a class="btn btn-ghost" href="#soirees">Prochaines soirées</a>
      </div>
    </div>
  </section>

  <section class="section" id="ambiance">
    <div class="wrap grid-2">
      <div class="reveal">
        <p class="eyebrow">L’ambiance</p>
        <h2>Bonne musique, <span class="italic">bonne compagnie</span></h2>
        <p class="lead">
          Venez vibrer au rythme de la musique et savourer des cocktails créatifs.
          Un endroit où la musique prend vie : concerts acoustiques, DJ sets, blind tests
          et fêtes animées dans un cadre intime et convivial.
        </p>
        <div class="facts">
          <div class="fact">
            <strong>Cocktails &amp; apéritifs</strong>
            <span>Un bon goût à petit coût — vins, cocktails et planches à partager.</span>
          </div>
          <div class="fact">
            <strong>Live &amp; DJ</strong>
            <span>Concerts live, DJ sets et blind tests pour animer vos soirées.</span>
          </div>
          <div class="fact">
            <strong>Soirées à thèmes</strong>
            <span>Ambiance différente chaque semaine — y compris soirées étudiantes.</span>
          </div>
        </div>
      </div>
      <div class="photo-stack reveal">
        <img class="main" src="{{ asset('demos/bar-des-vedettes/assets/hero-bg.jpg') }}" width="2000" height="1125" alt="Ambiance du Bar des Vedettes à Nancy">
        <img class="float" src="{{ asset('demos/bar-des-vedettes/assets/planches.jpg') }}" width="600" height="600" alt="Planches apéritives préparées au Bar des Vedettes">
      </div>
    </div>
  </section>

  <section class="section section-tint" id="carte">
    <div class="wrap">
      <div class="sec-head reveal">
        <p class="eyebrow">La carte</p>
        <h2>Feuilleter <span class="italic">la carte</span></h2>
        <p class="lead">
          Les 7 pages de la carte officielle, affichées telles quelles.
          Cliquez pour agrandir — les détails et tarifs restent ceux du document d’origine.
        </p>
      </div>
      <div class="menu-grid reveal" id="menuGrid">
        @foreach (range(1, 7) as $page)
          <button
            type="button"
            class="menu-card"
            data-menu-index="{{ $page - 1 }}"
            aria-label="Ouvrir la page {{ $page }} de la carte"
          >
            <img
              src="{{ asset('demos/bar-des-vedettes/assets/menu-'.$page.'.png') }}"
              width="566"
              height="800"
              alt="Carte du Bar des Vedettes — page {{ $page }}"
              loading="lazy"
            >
            <span>Page {{ $page }}</span>
          </button>
        @endforeach
      </div>
      <p class="menu-note reveal">
        Source : carte publiée sur
        <a href="https://www.lebardesvedettes.com/la-carte.html" target="_blank" rel="noopener noreferrer">lebardesvedettes.com/la-carte</a>.
        Aucun tarif n’est recopié dans le texte de cette page.
      </p>
    </div>
  </section>

  <section class="section" id="soirees">
    <div class="wrap">
      <div class="sec-head reveal">
        <p class="eyebrow">Soirées &amp; artistes</p>
        <h2>Sur scène <span class="italic">aux Vedettes</span></h2>
        <p class="lead">
          Affiches et artistes présentés sur le site du bar : concerts, DJ sets et blind tests.
          Suivez-les pour les prochaines dates.
        </p>
      </div>
      <div class="events">
        <article class="event reveal">
          <img src="{{ asset('demos/bar-des-vedettes/assets/poster-4.png') }}" width="634" height="575" alt="Affiche LISKO DJ SET" loading="lazy">
          <div class="event-body">
            <span class="tag">DJ set</span>
            <h3>LISKO</h3>
            <p>DJ set présenté sur le site du Bar des Vedettes.</p>
          </div>
        </article>
        <article class="event reveal">
          <img src="{{ asset('demos/bar-des-vedettes/assets/poster-5.png') }}" width="650" height="597" alt="Affiche Chicken Diamond — punk blues one-man band" loading="lazy">
          <div class="event-body">
            <span class="tag">Concert</span>
            <h3>Chicken Diamond</h3>
            <p>Punk blues one-man band — Les Vedettes, 146 rue Saint-Dizier, Nancy.</p>
          </div>
        </article>
        <article class="event reveal">
          <img src="{{ asset('demos/bar-des-vedettes/assets/poster-2.png') }}" width="385" height="216" alt="Affiche Blind Test années 90-2000" loading="lazy">
          <div class="event-body">
            <span class="tag">Blind test</span>
            <h3>Années 90–2000</h3>
            <p>Mercredi 12 mars · à partir de 20h30 · 146 rue Saint-Dizier, Nancy.</p>
          </div>
        </article>
      </div>
      <p class="menu-note reveal" style="margin-top:1.4rem">
        Blind tests, concerts, DJ sets et soirées étudiantes font partie de la programmation annoncée par le bar.
        Retrouvez les prochaines dates sur
        <a href="https://www.instagram.com/bar_les_vedettes_nancy/" target="_blank" rel="noopener noreferrer">Instagram</a>
        et
        <a href="https://www.facebook.com/p/Bar-Les-Vedettes-100061183221245/" target="_blank" rel="noopener noreferrer">Facebook</a>.
      </p>
    </div>
  </section>

  <section class="section section-tint" id="infos">
    <div class="wrap">
      <div class="sec-head reveal">
        <p class="eyebrow">Infos pratiques</p>
        <h2>Horaires &amp; <span class="italic">adresse</span></h2>
      </div>
      <div class="info-strip">
        <div class="info-card reveal">
          <h3>Horaires</h3>
          <table class="hours">
            <tbody>
              <tr><th>Lundi</th><td>17h00 – 02h00</td></tr>
              <tr><th>Mardi</th><td>17h00 – 02h00</td></tr>
              <tr><th>Mercredi</th><td>17h00 – 02h00</td></tr>
              <tr><th>Jeudi</th><td>17h00 – 02h00</td></tr>
              <tr><th>Vendredi</th><td>17h00 – 02h00</td></tr>
              <tr><th>Samedi</th><td>17h00 – 02h00</td></tr>
              <tr><th>Dimanche</th><td class="closed">Fermé</td></tr>
            </tbody>
          </table>
        </div>
        <div class="info-card reveal">
          <h3>Nous trouver</h3>
          <p class="addr">
            <strong>Le Bar des Vedettes</strong>
            146 rue Saint-Dizier<br>
            54000 Nancy, France
          </p>
          <p class="addr" style="margin-top:1rem">
            Tél. <a href="tel:+33698870461">(+33) 06 98 87 04 61</a>
          </p>
          <div class="socials">
            <a class="btn btn-ghost" href="https://www.lebardesvedettes.com" target="_blank" rel="noopener noreferrer">Site officiel</a>
            <a class="btn btn-ghost" href="https://www.instagram.com/bar_les_vedettes_nancy/" target="_blank" rel="noopener noreferrer">Instagram</a>
            <a class="btn btn-ghost" href="https://www.facebook.com/p/Bar-Les-Vedettes-100061183221245/" target="_blank" rel="noopener noreferrer">Facebook</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="section" id="reserver">
    <div class="wrap reserve">
      <div class="reserve-copy reveal">
        <span class="badge">Démo — n’envoie rien</span>
        <p class="eyebrow">Réserver une table</p>
        <h2>Prenez place <span class="italic">pour la soirée</span></h2>
        <p class="lead">
          Formulaire prototype pour illustrer une prise de réservation en ligne.
          Aucune demande n’est transmise au bar depuis cette page.
          Pour une vraie réservation, contactez Le Bar des Vedettes via son site ou ses réseaux.
        </p>
        <div class="cta-row">
          <a class="btn btn-ghost" href="https://www.lebardesvedettes.com" target="_blank" rel="noopener noreferrer">Contacter le bar ↗</a>
        </div>
      </div>
      <form class="form reveal" id="demoReserve" action="#" method="post" novalidate>
        <div class="form-grid">
          <div class="field">
            <label for="name">Nom</label>
            <input id="name" name="name" type="text" autocomplete="name" placeholder="Votre nom">
          </div>
          <div class="field">
            <label for="guests">Convives</label>
            <select id="guests" name="guests">
              <option value="2">2</option>
              <option value="3">3</option>
              <option value="4">4</option>
              <option value="5">5</option>
              <option value="6">6+</option>
            </select>
          </div>
          <div class="field">
            <label for="date">Date</label>
            <input id="date" name="date" type="date">
          </div>
          <div class="field">
            <label for="time">Heure</label>
            <input id="time" name="time" type="time" value="20:00">
          </div>
          <div class="field full">
            <label for="note">Message</label>
            <textarea id="note" name="note" placeholder="Anniversaire, concert, privatisation…"></textarea>
          </div>
        </div>
        <div class="cta-row">
          <button class="btn btn-gold" type="submit">Envoyer (démo)</button>
        </div>
        <p class="form-note">Prototype AH Web Design — ce formulaire ne collecte ni n’envoie aucune donnée.</p>
        <div class="form-msg" id="demoMsg" role="status" aria-live="polite">
          Merci — ceci est une démo. Aucune réservation n’a été envoyée.
          Contactez le bar via son site officiel pour une vraie demande.
        </div>
      </form>
    </div>
  </section>
</main>

<footer class="site-foot">
  <div class="wrap">
    <span>
      Concept redesign non officiel ·
      <a href="https://haythemdev.site">AH Web Design</a>
      · Photos &amp; carte © Le Bar des Vedettes
    </span>
    <span>
      <a href="https://www.lebardesvedettes.com" target="_blank" rel="noopener noreferrer">lebardesvedettes.com</a>
    </span>
  </div>
</footer>

<div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Aperçu de la carte" hidden>
  <div class="lightbox-inner">
    <button type="button" class="lb-close" id="lbClose" aria-label="Fermer">×</button>
    <button type="button" class="lb-prev" id="lbPrev" aria-label="Page précédente">‹</button>
    <img id="lbImage" src="" alt="">
    <button type="button" class="lb-next" id="lbNext" aria-label="Page suivante">›</button>
    <p class="lightbox-caption" id="lbCaption"></p>
  </div>
</div>

<script>
(function () {
  var nav = document.getElementById('nav');
  var menuBtn = document.getElementById('menuBtn');
  var navLinks = document.getElementById('navLinks');

  function closeMenu() {
    nav.classList.remove('open');
    menuBtn.setAttribute('aria-expanded', 'false');
  }

  menuBtn.addEventListener('click', function () {
    var open = nav.classList.toggle('open');
    menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
  });

  navLinks.querySelectorAll('a').forEach(function (link) {
    link.addEventListener('click', closeMenu);
  });

  window.addEventListener('scroll', function () {
    nav.classList.toggle('scrolled', window.scrollY > 12);
  }, { passive: true });

  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('in');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.14, rootMargin: '0px 0px -40px 0px' });
    document.querySelectorAll('.reveal').forEach(function (el) { io.observe(el); });
  } else {
    document.querySelectorAll('.reveal').forEach(function (el) { el.classList.add('in'); });
  }

  var pages = [
@foreach (range(1, 7) as $page)
    {
      src: @json(asset('demos/bar-des-vedettes/assets/menu-'.$page.'.png')),
      alt: @json('Carte du Bar des Vedettes — page '.$page),
      caption: @json('La carte — page '.$page.' / 7')
    }{{ $page < 7 ? ',' : '' }}
@endforeach
  ];

  var lightbox = document.getElementById('lightbox');
  var lbImage = document.getElementById('lbImage');
  var lbCaption = document.getElementById('lbCaption');
  var index = 0;

  function show(i) {
    index = (i + pages.length) % pages.length;
    lbImage.src = pages[index].src;
    lbImage.alt = pages[index].alt;
    lbCaption.textContent = pages[index].caption;
  }

  function openAt(i) {
    show(i);
    lightbox.hidden = false;
    lightbox.classList.add('open');
    document.body.style.overflow = 'hidden';
    document.getElementById('lbClose').focus();
  }

  function closeLb() {
    lightbox.classList.remove('open');
    lightbox.hidden = true;
    document.body.style.overflow = '';
    lbImage.removeAttribute('src');
  }

  document.querySelectorAll('[data-menu-index]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      openAt(parseInt(btn.getAttribute('data-menu-index'), 10));
    });
  });

  document.getElementById('lbClose').addEventListener('click', closeLb);
  document.getElementById('lbPrev').addEventListener('click', function () { show(index - 1); });
  document.getElementById('lbNext').addEventListener('click', function () { show(index + 1); });
  lightbox.addEventListener('click', function (e) {
    if (e.target === lightbox) closeLb();
  });
  document.addEventListener('keydown', function (e) {
    if (!lightbox.classList.contains('open')) return;
    if (e.key === 'Escape') closeLb();
    if (e.key === 'ArrowLeft') show(index - 1);
    if (e.key === 'ArrowRight') show(index + 1);
  });

  document.getElementById('demoReserve').addEventListener('submit', function (e) {
    e.preventDefault();
    document.getElementById('demoMsg').classList.add('show');
  });
})();
</script>
</body>
</html>
