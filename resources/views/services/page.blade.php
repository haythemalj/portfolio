@php
  // One service page (restaurant websites, site vitrine, refonte...). Copy lives in
  // config/service_pages.php; prices come from config/pricing.php.
  use App\Support\Pricing;

  $siteUrl = rtrim(config('app.url'), '/');
  $p = $page;
  $lang = $p['lang'];
  $home = $lang === 'en' ? '/' : '/'.$lang;
  $url = $siteUrl.$p['path'];
  $packages = config('pricing.packages', []);
  $extras = config('pricing.extras', []);
  $pt = Pricing::text($lang);

  // :landing, :business, :shop, :fix, :care become live prices; :*_days delivery times.
  $vars = [];
  foreach ($packages as $key => $pk) {
      $vars[':'.$key.'_days'] = (string) $pk['days'];
      $vars[':'.$key] = Pricing::money($pk['price'], $lang);
  }
  foreach ($extras as $key => $ex) {
      $vars[':'.$key] = Pricing::money($ex['price'], $lang);
  }
  // Longest keys first, so ":landing_days" is not eaten by ":landing".
  uksort($vars, fn ($a, $b) => strlen($b) <=> strlen($a));
  $fill = fn (?string $text) => $text === null ? null : strtr($text, $vars);

  // Price cards: packages and extras share one list.
  $cards = [];
  foreach ($p['packages'] as $key) {
      if (isset($packages[$key])) {
          $cards[] = ['key' => $key, 'name' => $pt['packages'][$key]['name'] ?? $key, 'price' => Pricing::money($packages[$key]['price'], $lang), 'suffix' => '', 'days' => Pricing::days($packages[$key]['days'], $lang), 'plan' => $key];
      } elseif (isset($extras[$key])) {
          $cards[] = ['key' => $key, 'name' => $pt['extras'][$key]['name'] ?? $key, 'price' => Pricing::money($extras[$key]['price'], $lang), 'suffix' => !empty($extras[$key]['monthly']) ? $pt['month'] : '', 'days' => null, 'plan' => null];
      }
  }

  $alternates = [];
  if (!empty($p['pair']) && ($pair = config('service_pages.'.$p['pair']))) {
      $alternates = [$lang => $url, $pair['lang'] => $siteUrl.$pair['path']];
      $alternates['x-default'] = $lang === 'en' ? $url : $siteUrl.$pair['path'];
  }

  // Other service pages in the same language, for the "more services" links.
  $siblings = collect(config('service_pages', []))->filter(fn ($s, $k) => $k !== $slug && $s['lang'] === $lang);

  $ui = [
      'en' => ['packages' => ['Prices', 'for your site'], 'from' => 'from', 'more' => 'Digital services for small businesses', 'more_text' => 'I also design user interfaces, improve sites for Google and create logos and social media visuals.'],
      'fr' => ['packages' => ['Tarifs', 'pour votre site'], 'from' => 'à partir de', 'more' => 'Services digitaux pour petites entreprises', 'more_text' => 'Je conçois aussi des interfaces (UI/UX), j’améliore le référencement Google et je crée logos et visuels pour vos réseaux sociaux.'],
  ][$lang];

  $faq = array_map(fn ($qa) => [$fill($qa[0]), $fill($qa[1])], $p['faq'] ?? []);

  $schema = [
      '@context' => 'https://schema.org',
      '@graph' => [
          [
              '@type' => 'WebPage',
              '@id' => $url.'#page',
              'url' => $url,
              'name' => $p['title'],
              'description' => $fill($p['description']),
              'inLanguage' => $lang,
              'isPartOf' => ['@id' => $siteUrl.'/#website'],
              'about' => ['@id' => $url.'#service'],
              'breadcrumb' => [
                  '@type' => 'BreadcrumbList',
                  'itemListElement' => [
                      ['@type' => 'ListItem', 'position' => 1, 'name' => $p['home_label'], 'item' => $siteUrl.$home],
                      ['@type' => 'ListItem', 'position' => 2, 'name' => $p['crumb'], 'item' => $url],
                  ],
              ],
          ],
          [
              '@type' => 'Service',
              '@id' => $url.'#service',
              'name' => $p['schema_service'],
              'serviceType' => $p['schema_service'],
              'description' => $fill($p['description']),
              'url' => $url,
              'areaServed' => 'Worldwide',
              'provider' => ['@id' => $siteUrl.'/#service'],
              'offers' => array_map(fn ($c) => [
                  '@type' => 'Offer',
                  'name' => $c['name'],
                  'priceSpecification' => ['@type' => 'PriceSpecification', 'minPrice' => ($packages[$c['key']]['price'] ?? $extras[$c['key']]['price'] ?? null), 'priceCurrency' => 'EUR'],
              ], $cards),
          ],
          [
              '@type' => 'FAQPage',
              '@id' => $url.'#faq',
              'mainEntity' => array_map(fn ($qa) => ['@type' => 'Question', 'name' => $qa[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $qa[1]]], $faq),
          ],
      ],
  ];

  $waIcon = '<svg width="18" height="18" viewBox="0 0 32 32" aria-hidden="true"><path fill="currentColor" d="M16.04 3C9.4 3 4 8.33 4 14.9c0 2.3.66 4.45 1.82 6.28L4 29l8.05-1.78a12.2 12.2 0 0 0 3.99.67C22.68 27.9 28 22.56 28 16S22.68 3 16.04 3zm5.4 15.3c-.3-.15-1.75-.86-2.02-.96-.27-.1-.47-.15-.67.15-.2.3-.77.96-.94 1.16-.17.2-.35.22-.64.07-.3-.15-1.25-.46-2.38-1.47-.88-.79-1.47-1.76-1.64-2.05-.17-.3-.02-.46.13-.6.13-.14.3-.35.44-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.5h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.01-1.04 2.47s1.06 2.86 1.21 3.06c.15.2 2.09 3.2 5.07 4.48.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.08 1.75-.72 2-1.41.25-.69.25-1.28.17-1.41-.07-.12-.27-.2-.57-.35z"/></svg>';
@endphp
@extends('layouts.site', [
  'lang' => $lang,
  'title' => $p['title'],
  'description' => $fill($p['description']),
  'canonical' => $url,
  'alternates' => $alternates,
  'ogLocale' => $lang === 'fr' ? 'fr_FR' : 'en_US',
  'schema' => $schema,
])

@section('content')
<style>
.svc-price{font-family:'Bebas Neue',sans-serif;font-size:2.2rem;color:#fff;letter-spacing:1px;line-height:1.1;margin:6px 0 2px}
.svc-price small{font-family:'Outfit',sans-serif;font-size:.8rem;color:var(--muted);letter-spacing:0;margin-right:6px}
.svc-days{color:var(--red);font-size:.85rem;font-weight:600;margin:0 0 10px!important}
.faq details{background:var(--card);border:1px solid var(--border);border-radius:12px;padding:14px 18px;margin-bottom:10px}
.faq summary{cursor:pointer;color:#fff;font-weight:600}
.faq details p{margin:10px 0 0;color:var(--text)}
.btn-wa{background:#25d366;color:#08130c;border:0}
.btn-wa:hover{background:#1ebe5b;transform:translateY(-2px)}
.svc-links{display:flex;flex-wrap:wrap;gap:10px;margin-top:14px}
.svc-links a{border:1px solid var(--border);border-radius:999px;padding:6px 14px;font-size:.9rem;color:#fff}
.svc-links a:hover{border-color:var(--red)}
@media(max-width:640px){.btns .btn{flex:1 1 100%;justify-content:center}}
@media(prefers-reduced-motion:reduce){.btn-wa:hover{transform:none}}
</style>
<div class="wrap">
  <section class="hero">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ $home }}">{{ $p['home_label'] }}</a> / <span aria-current="page">{{ $p['crumb'] }}</span></nav>
    <span class="kicker">{{ $p['kicker'] }}</span>
    <h1>{{ $p['h1'][0] }} <span>{{ $p['h1'][1] }}</span></h1>
    <p class="lead" style="margin-top:18px">{{ $fill($p['lead']) }}</p>
    <div class="btns">
      <a class="btn btn-wa" href="/whatsapp?lang={{ $lang }}" target="_blank" rel="noopener noreferrer nofollow">{!! $waIcon !!} {{ $p['btn_whatsapp'] }}</a>
      <a class="btn btn-ghost" href="{{ $home }}#contact">{{ $p['btn_quote'] }}</a>
    </div>
  </section>

  <section>
    <h2>{{ $p['includes_title'][0] }} <span>{{ $p['includes_title'][1] }}</span></h2>
    <div class="grid">
      @foreach($p['includes'] as [$name, $text])
        <div class="card"><h3>{{ $name }}</h3><p>{{ $fill($text) }}</p></div>
      @endforeach
    </div>
  </section>

  <section>
    <h2>{{ $ui['packages'][0] }} <span>{{ $ui['packages'][1] }}</span></h2>
    <div class="grid">
      @foreach($cards as $c)
        <div class="card">
          <h3>{{ $c['name'] }}</h3>
          <p class="svc-price"><small>{{ $ui['from'] }}</small>{{ $c['price'] }}{{ $c['suffix'] }}</p>
          @if($c['days'])<p class="svc-days">{{ $c['days'] }}</p>@endif
          <p>{{ $p['package_notes'][$c['key']] ?? '' }}</p>
          @if($c['plan'])<a class="more" href="/whatsapp?lang={{ $lang }}&amp;plan={{ $c['plan'] }}" target="_blank" rel="noopener noreferrer nofollow">{{ $pt['whatsapp'] }}</a>@endif
        </div>
      @endforeach
    </div>
    <p class="note" style="margin-top:18px">{{ $pt['note'] }}</p>
    <div class="btns"><a class="btn btn-ghost" href="{{ $home }}#pricing">{{ $p['btn_pricing'] }}</a></div>
  </section>

  @if(!empty($p['examples']))
  <section>
    <h2>{{ $p['examples_title'][0] }} <span>{{ $p['examples_title'][1] }}</span></h2>
    <p>{{ $p['examples_intro'] }}</p>
    <div class="grid row-phone">
      @foreach($p['examples'] as $ex)
        @php
          $exText = $ex['text'];
          if ($exText === null) {
              foreach (config('client_work', []) as $cw) {
                  if (($cw['url'] ?? null) === $ex['url']) { $exText = $cw['summary'][$lang] ?? $cw['summary']['en'] ?? ''; }
              }
          }
          $external = \Illuminate\Support\Str::startsWith($ex['url'], 'http');
        @endphp
        <div class="card">
          <div class="thumb"><img src="{{ $ex['image'] }}" alt="{{ $ex['title'] }}, {{ $ex['type'] }}" loading="lazy" decoding="async" width="1200" height="750"></div>
          <h3>{{ $ex['title'] }}</h3>
          <p>{{ $exText }}</p>
          <a class="more" href="{{ $ex['url'] }}" @if($external) target="_blank" rel="noopener noreferrer" @endif>{{ $p['demo_label'] }}</a>
        </div>
      @endforeach
    </div>
  </section>
  @endif

  <section class="faq">
    <h2>{{ $p['faq_title'][0] }} <span>{{ $p['faq_title'][1] }}</span></h2>
    @foreach($faq as [$q, $a])
      <details><summary>{{ $q }}</summary><p>{{ $a }}</p></details>
    @endforeach
  </section>

  <section>
    <h2>{{ $ui['more'] }}</h2>
    <p>{{ $ui['more_text'] }}</p>
    <div class="svc-links">
      <a href="{{ $home }}#services">{{ $lang === 'fr' ? 'Tous les services' : 'All services' }}</a>
      @foreach($siblings as $s)
        <a href="{{ $s['path'] }}">{{ $s['crumb'] }}</a>
      @endforeach
    </div>
  </section>

  <section id="contact">
    <div class="cta" style="margin:0 0 60px">
      <h2>{{ $p['cta_title'][0] }} <span>{{ $p['cta_title'][1] }}</span></h2>
      <p>{{ $p['cta_text'] }}</p>
      <div class="btns">
        <a class="btn btn-wa" href="/whatsapp?lang={{ $lang }}" target="_blank" rel="noopener noreferrer nofollow">{!! $waIcon !!} {{ $p['btn_whatsapp'] }}</a>
        <a class="btn btn-primary" href="{{ $home }}#contact">{{ $p['btn_quote'] }}</a>
      </div>
    </div>
  </section>
</div>
@endsection
