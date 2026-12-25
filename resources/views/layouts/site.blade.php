@php
  $siteUrl = rtrim(config('app.url'), '/');
  $lang = 'en';
  $ogImage = $ogImage ?? '/images/og-cover.jpg';
  if (\Illuminate\Support\Str::endsWith($ogImage, '.svg')) { $ogImage = '/images/og-cover.jpg'; }
  $rtl = false;
  $home = '/';
  $ui = ['menu' => 'Main menu', 'services' => 'Services', 'projects' => 'Projects', 'contact' => 'Contact', 'home' => 'Home', 'cases' => 'Case studies', 'tagline' => 'Digital services for small businesses · remote, worldwide'];
  $alternates = $alternates ?? [];
  if (empty($alternates['en'])) { $alternates['en'] = $canonical; }
  if (empty($alternates['x-default'])) { $alternates['x-default'] = $canonical; }
@endphp
<!DOCTYPE html>
<html lang="{{ $lang }}" dir="{{ $rtl ? 'rtl' : 'ltr' }}">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $title }}</title>
<meta name="description" content="{{ $description }}">
<meta name="robots" content="{{ $robots ?? 'index, follow, max-image-preview:large' }}">
<meta name="author" content="{{ $brand ?? 'Haythem Aljane' }}">
<meta http-equiv="content-language" content="en">
<link rel="canonical" href="{{ $canonical }}">
@foreach(($alternates ?? []) as $hreflang => $href)
<link rel="alternate" hreflang="{{ $hreflang }}" href="{{ $href }}">
@endforeach
<link rel="icon" href="{{ $siteUrl }}/favicon.ico" sizes="48x48">
<link rel="icon" type="image/png" sizes="32x32" href="{{ $siteUrl }}/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="{{ $siteUrl }}/favicon-16x16.png">
<link rel="apple-touch-icon" sizes="180x180" href="{{ $siteUrl }}/apple-touch-icon.png">
<link rel="manifest" href="{{ $siteUrl }}/site.webmanifest">
<meta name="theme-color" content="#080808">
<meta property="og:type" content="{{ $ogType ?? 'website' }}">
<meta property="og:locale" content="{{ $ogLocale ?? 'en_US' }}">
<meta property="og:site_name" content="{{ $brand ?? 'Haythem Aljane' }}">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $siteUrl.$ogImage }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ $siteUrl.$ogImage }}">
@if(!empty($schema))
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endif
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Outfit:wght@300;400;500;600;700{{ $rtl ? '&family=Cairo:wght@400;600;700;800' : '' }}&display=swap" rel="stylesheet">
<style>
:root{--red:#e50000;--red-dark:#b30000;--black:#080808;--card:#141414;--border:rgba(229,0,0,.2);--text:#d8d8d8;--muted:#a3a3a3;--white:#fff}
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth}
body{font-family:'Outfit',sans-serif;background:radial-gradient(circle at top,rgba(229,0,0,.08),transparent 30%),var(--black);color:var(--text);line-height:1.65;font-size:17px}
a{color:inherit;text-decoration:none}
img{max-width:100%;display:block}
.wrap{max-width:1080px;margin:0 auto;padding:0 20px}
.top{position:sticky;top:0;z-index:50;background:rgba(8,8,8,.88);backdrop-filter:blur(10px);border-bottom:1px solid var(--border)}
.top .wrap{display:flex;align-items:center;justify-content:space-between;gap:16px;height:64px}
.brand{display:inline-flex;align-items:center;flex:0 0 auto;min-width:44px;min-height:44px;line-height:0}
.brand img{width:76px;height:40px;object-fit:contain}
.top nav{display:flex;align-items:center;gap:20px;font-size:.88rem}
.top nav a{color:var(--muted);transition:color .2s}
.top nav a:hover,.top nav a[aria-current="page"]{color:var(--white)}
.lang{border:1px solid var(--border);border-radius:999px;padding:4px 10px;color:var(--white)!important;font-weight:600;font-size:.78rem;letter-spacing:.06em}
.kicker{display:inline-block;color:#ff4d4d;font-weight:600;letter-spacing:.18em;text-transform:uppercase;font-size:.78rem;margin-bottom:14px}
h1,h2{font-family:'Bebas Neue',sans-serif;color:var(--white);letter-spacing:1px;line-height:1}
h1{font-size:clamp(2.6rem,7vw,4.6rem)}
h2{font-size:clamp(1.9rem,4.4vw,2.6rem);margin-bottom:16px}
h2 span,h1 span{color:var(--red)}
h3{color:var(--white);font-size:1.15rem;font-weight:600;margin-bottom:6px}
p{margin-bottom:14px}
.lead{font-size:1.15rem;color:#eee;max-width:720px}
.hero{padding:72px 0 40px}
section{padding:44px 0}
.btn{display:inline-flex;align-items:center;gap:8px;padding:12px 22px;border-radius:999px;font-weight:600;font-size:.95rem;transition:transform .2s,background .2s}
.btn-primary{background:var(--red);color:#fff}
.btn-primary:hover{background:var(--red-dark);transform:translateY(-2px)}
.btn-ghost{border:1px solid var(--border);color:#fff}
.btn-ghost:hover{border-color:var(--red)}
.btns{display:flex;flex-wrap:wrap;gap:12px;margin-top:24px}
.grid{display:grid;gap:20px;grid-template-columns:repeat(auto-fill,minmax(250px,1fr))}
.card{background:var(--card);border:1px solid var(--border);border-radius:16px;padding:22px;transition:border-color .2s,transform .2s}
.step-num{display:inline-flex;align-items:center;justify-content:center;width:36px;height:36px;border-radius:50%;background:rgba(229,0,0,.12);color:var(--red);font-weight:700;margin-bottom:12px}
.cv-link{display:inline-block;margin-top:14px;color:var(--muted);font-size:.9rem;text-decoration:underline;text-underline-offset:3px}
.cv-link:hover{color:#fff}
a.card:hover{border-color:var(--red);transform:translateY(-4px)}
.card .thumb{aspect-ratio:16/10;border-radius:10px;overflow:hidden;margin:-6px -6px 16px;background:#0e0e0e}
.card .thumb img{width:100%;height:100%;object-fit:cover}
.card p{color:var(--muted);font-size:.95rem;margin:0}
.more{display:inline-block;margin-top:12px;color:var(--red);font-weight:600;font-size:.9rem}
.tags{display:flex;flex-wrap:wrap;gap:8px;margin-top:12px}
.tags span{font-size:.78rem;border:1px solid var(--border);border-radius:999px;padding:3px 10px;color:#ccc}
ul.list{list-style:none;display:grid;gap:10px}
ul.list li{padding-left:26px;position:relative}
ul.list li::before{content:"";position:absolute;left:4px;top:.62em;width:9px;height:9px;border-radius:50%;background:var(--red)}
.crumbs{font-size:.82rem;color:var(--muted);margin-bottom:22px}
.crumbs a:hover{color:#fff}
.facts{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px;margin:28px 0}
.facts div{background:var(--card);border:1px solid var(--border);border-radius:12px;padding:14px 16px}
.facts b{display:block;font-size:.72rem;letter-spacing:.14em;text-transform:uppercase;color:var(--red);margin-bottom:4px}
.shot{border-radius:18px;overflow:hidden;border:1px solid var(--border);background:#0e0e0e}
.note{font-size:.88rem;color:var(--muted);border-left:3px solid var(--red);padding-left:12px}
.cta{background:linear-gradient(135deg,rgba(229,0,0,.16),rgba(229,0,0,.03));border:1px solid var(--border);border-radius:20px;padding:34px;margin:30px 0 60px}
.form{display:grid;gap:12px;max-width:620px}
.form input,.form textarea{width:100%;background:#0f0f0f;border:1px solid var(--border);border-radius:10px;padding:12px 14px;color:#fff;font:inherit;font-size:.95rem}
.form input:focus,.form textarea:focus{outline:2px solid var(--red);border-color:transparent}
.form .row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
footer{border-top:1px solid var(--border);padding:26px 0;font-size:.82rem;color:var(--muted)}
footer .wrap{display:flex;flex-wrap:wrap;gap:12px 22px;justify-content:space-between}
footer nav{display:flex;flex-wrap:wrap;gap:16px}
footer a:hover{color:#fff}
.card-links{display:flex;flex-wrap:wrap;gap:4px 16px}
/* Motion: cards lift on hover, screenshots zoom a little, grids slide in one card after another. */
.grid>.card{transition:border-color .25s,transform .25s,box-shadow .25s}
.grid>.card:hover{border-color:rgba(229,0,0,.55);transform:translateY(-4px);box-shadow:0 18px 40px rgba(0,0,0,.35)}
.card .thumb img{transition:transform .6s ease}
.card:hover .thumb img{transform:scale(1.05)}
.card.pre{opacity:0;transform:translateY(24px)}
.card.rise{transition:opacity .6s ease,transform .6s ease}
/* Phones: long card lists become a swipe row (one card plus a peek of the next). */
@media(max-width:640px){
  .grid.row-phone{display:flex;gap:14px;overflow-x:auto;scroll-snap-type:x mandatory;overscroll-behavior-x:contain;scrollbar-width:none;padding:6px 2px 18px;margin:-6px -2px -18px;
    -webkit-mask-image:linear-gradient(to right,#000 calc(100% - 22px),transparent);mask-image:linear-gradient(to right,#000 calc(100% - 22px),transparent)}
  [dir="rtl"] .grid.row-phone{-webkit-mask-image:linear-gradient(to left,#000 calc(100% - 22px),transparent);mask-image:linear-gradient(to left,#000 calc(100% - 22px),transparent)}
  .grid.row-phone::-webkit-scrollbar{display:none}
  .grid.row-phone>*{flex:0 0 82%;scroll-snap-align:start}
}
@media(prefers-reduced-motion:reduce){html{scroll-behavior:auto}.grid>.card,.card .thumb img{transition:none}.grid>.card:hover,.card:hover .thumb img{transform:none}}
/* Right-to-left (Arabic) */
[dir="rtl"] body{font-family:'Cairo','Outfit',sans-serif}
[dir="rtl"] h1,[dir="rtl"] h2{font-family:'Cairo',sans-serif;font-weight:800;letter-spacing:0;line-height:1.3}
[dir="rtl"] h1{font-size:clamp(2rem,5.4vw,3.4rem)}
[dir="rtl"] h2{font-size:clamp(1.6rem,3.6vw,2.2rem)}
[dir="rtl"] .kicker{letter-spacing:.04em}
[dir="rtl"] ul.list li{padding-left:0;padding-right:26px}
[dir="rtl"] ul.list li::before{left:auto;right:4px}
[dir="rtl"] .brand{direction:ltr}
a:focus-visible,button:focus-visible{outline:2px solid #fff;outline-offset:3px}
.skip-link{position:absolute;left:16px;top:0;transform:translateY(-140%);z-index:10000;background:#fff;color:#080808;font-weight:700;padding:10px 16px;border-radius:0 0 10px 10px}
.skip-link:focus,.skip-link:focus-visible{transform:none}
.btn,.lsw-btn{min-height:44px}
@media(max-width:640px){.top nav a:not(.lang):not(.keep){display:none}.form .row{grid-template-columns:1fr}.hero{padding:48px 0 24px}body{font-size:16px}}
</style>
</head>
<body>
<a class="skip-link" href="#content">Skip to content</a>
<header class="top">
  <div class="wrap">
    <a class="brand notranslate" translate="no" href="{{ $home }}"><img src="/logo.png" alt="AH Web Design" width="76" height="40"></a>
    <nav aria-label="{{ $ui['menu'] }}">
      <a href="/services" @if(request()->is('services')) aria-current="page" @endif>Services</a>
      <a href="/#projects">Projects</a>
      <a href="/shop" @if(request()->is('shop')) aria-current="page" @endif>Shop</a>
      <a href="/case-studies" @if(request()->is('case-studies')) aria-current="page" @endif>Case studies</a>
      <a href="/#contact" class="keep">Contact</a>
    </nav>
  </div>
</header>

<main id="content">
@yield('content')
</main>

<footer>
  <div class="wrap">
    <div>© {{ date('Y') }} Haythem Aljane · {{ $ui['tagline'] }}</div>
    <nav class="notranslate" translate="no">
      <a href="{{ $home }}">{{ $ui['home'] }}</a><a href="/services">Services</a><a href="/shop">Shop</a><a href="https://shop.haythemdev.site" target="_blank" rel="noopener noreferrer">Shopify Store ↗</a><a href="/fiverr" target="_blank" rel="noopener noreferrer nofollow">Fiverr ↗</a><a href="/free-guide">Free guide</a><a href="/case-studies">{{ $ui['cases'] }}</a>
      {{-- Freelance platforms live here, away from the contact form. --}}
      @foreach(array_filter(config('portfolio.freelance', []), fn ($l) => !empty($l['url'])) as $link)
        <a href="{{ ($link['key'] ?? '') === 'fiverr' ? '/fiverr' : $link['url'] }}" target="_blank" rel="noopener noreferrer{{ ($link['key'] ?? '') === 'fiverr' ? ' nofollow' : '' }}">{{ $link['label'] }} ↗</a>
      @endforeach
    </nav>
  </div>
</footer>
@include('partials.whatsapp-button', ['pageLang' => $lang])
@include('partials.language-switcher', ['pageLang' => $lang])
<script>
// Each card slides in when it enters the screen. A tall grid can never reach a
// 10% threshold on a phone, so the observer watches cards, not the grid.
// Swipe rows are the exception: cards past the first sit off to the side, so the
// whole row is revealed when the row itself enters the screen.
(function () {
  if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  function reveal(card, i) {
    setTimeout(function () {
      card.classList.add('rise'); card.classList.remove('pre');
      setTimeout(function () { card.classList.remove('rise'); }, 650);
    }, Math.min(i, 6) * 90);
  }
  var obs = new IntersectionObserver(function (entries) {
    entries.forEach(function (x) {
      if (!x.isIntersecting) return;
      obs.unobserve(x.target);
      if (x.target.classList.contains('row-phone')) {
        [].slice.call(x.target.children).forEach(function (card, i) {
          if (card.classList.contains('card')) reveal(card, i);
        });
        return;
      }
      var card = x.target;
      var cards = [].slice.call(card.parentElement.children).filter(function (c) { return c.classList.contains('card'); });
      reveal(card, Math.max(0, cards.indexOf(card)));
    });
  }, { threshold: 0, rootMargin: '0px 0px -40px 0px' });
  document.querySelectorAll('.grid').forEach(function (grid) {
    var cards = [].slice.call(grid.children).filter(function (c) { return c.classList.contains('card'); });
    if (grid.classList.contains('row-phone')) {
      if (grid.getBoundingClientRect().top < innerHeight) return; // already on screen
      cards.forEach(function (card) { card.classList.add('pre'); });
      obs.observe(grid);
      return;
    }
    cards.forEach(function (card) {
      if (card.getBoundingClientRect().top < innerHeight) return; // already on screen
      card.classList.add('pre');
      obs.observe(card);
    });
  });
})();
</script>
@stack('scripts')
</body>
</html>
