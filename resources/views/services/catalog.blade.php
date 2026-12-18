@php
  // All digital services with "from" prices. Copy in config/service_catalog.php;
  // website package prices come from config/pricing.php.
  use App\Support\Pricing;
  $siteUrl = rtrim(config('app.url'), '/');
  $groups = config('service_catalog.groups', []);
  $packages = config('pricing.packages', []);
  $extras = config('pricing.extras', []);
  $priceOf = function (array $item) use ($packages, $extras) {
      $key = $item['pricing'] ?? null;
      if ($key && isset($packages[$key])) return [$packages[$key]['price'], false, $packages[$key]['days']];
      if ($key && isset($extras[$key])) return [$extras[$key]['price'], !empty($extras[$key]['monthly']), null];
      return [$item['price'] ?? null, !empty($item['monthly']), $item['days'] ?? null];
  };
  $offers = [];
  foreach ($groups as $g) {
      foreach ($g['items'] as $it) {
          [$price] = $priceOf($it);
          $offers[] = ['@type' => 'Offer', 'name' => $it['name'], 'description' => $it['text'], 'priceSpecification' => ['@type' => 'PriceSpecification', 'minPrice' => $price, 'priceCurrency' => 'EUR']];
      }
  }
  $schema = [
      '@context' => 'https://schema.org',
      '@type' => 'Service',
      'name' => 'Digital services for small businesses',
      'serviceType' => 'Web development, UI/UX design, e-commerce, SEO, branding and social media content',
      'provider' => ['@id' => $siteUrl.'/#service'],
      'areaServed' => 'Worldwide',
      'url' => $siteUrl.'/services',
      'hasOfferCatalog' => ['@type' => 'OfferCatalog', 'name' => 'AH Web Design services', 'itemListElement' => $offers],
  ];
@endphp
@extends('layouts.site', [
  'title' => 'Haythem Aljane | Web Development, UI/UX Design & Digital Services',
  'description' => 'Haythem Aljane, remote web developer and UI/UX designer: web development, UI/UX design, e-commerce, SEO, branding and social media content for small businesses, with clear starting prices.',
  'canonical' => $siteUrl.'/services',
  'schema' => $schema,
])

@section('content')
<style>
.svc-group{margin-top:8px}
.svc-group .gintro{color:var(--muted);margin:-6px 0 18px}
.svc-card{display:flex;flex-direction:column}
.svc-card.featured{border-color:rgba(229,0,0,.6)}
.svc-card .tag{align-self:flex-start;font-size:.7rem;letter-spacing:.12em;text-transform:uppercase;background:var(--red);color:#fff;border-radius:999px;padding:3px 10px;margin-bottom:10px}
.svc-price{font-family:'Bebas Neue',sans-serif;font-size:2.1rem;color:#fff;letter-spacing:1px;line-height:1.1;margin:4px 0 8px}
.svc-price small{font-family:'Outfit',sans-serif;font-size:.8rem;color:var(--muted);letter-spacing:0;margin-right:6px}
.svc-price em{font-style:normal;font-family:'Outfit',sans-serif;font-size:.85rem;color:var(--muted)}
.svc-days{color:var(--red);font-size:.85rem;font-weight:600;margin:0 0 8px!important}
.svc-card .more{margin-top:auto;padding-top:12px}
.jump{display:flex;flex-wrap:wrap;gap:10px;margin-top:22px}
.jump a{border:1px solid var(--border);border-radius:999px;padding:6px 14px;font-size:.9rem;color:#fff}
.jump a:hover{border-color:var(--red)}
</style>
<div class="wrap">
  <section class="hero">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="/">Home</a> / <span aria-current="page">Services</span></nav>
    <span class="kicker">Haythem Aljane · AH Web Design</span>
    <h1>Web development and <span>UI/UX design</span></h1>
    <p class="lead" style="margin-top:18px">I am Haythem Aljane, a remote web developer and UI/UX designer. Websites, app and web design, online shops, SEO, branding and social media content for small businesses. Clear packages with a starting price, and an exact quote before any work starts.</p>
    <div class="jump">
      @foreach($groups as $gk => $g)<a href="#{{ $gk }}">{{ $g['name'] }}</a>@endforeach
    </div>
  </section>

  @foreach($groups as $gk => $g)
  <section class="svc-group" id="{{ $gk }}">
    <h2>{{ $g['name'] }}</h2>
    <p class="gintro">{{ $g['intro'] }}</p>
    <div class="grid">
      @foreach($g['items'] as $it)
        @php [$price, $monthly, $days] = $priceOf($it); @endphp
        <div class="card svc-card {{ !empty($it['featured']) ? 'featured' : '' }}">
          @if(!empty($it['featured']))<span class="tag">Most chosen</span>@endif
          <h3>{{ $it['name'] }}</h3>
          <p class="svc-price"><small>from</small>{{ Pricing::money($price, 'en') }}@if($monthly)<em>/month</em>@endif</p>
          @if($days)<p class="svc-days">{{ Pricing::days($days, 'en') }}</p>@endif
          <p>{{ $it['text'] }}</p>
          <a class="more" href="/#contact">Ask for a quote</a>
        </div>
      @endforeach
    </div>
  </section>
  @endforeach

  <section>
    <p class="note">Prices are starting prices in euros. You get an exact quote before any work starts: 50% to begin, 50% when you are happy.</p>
    <div class="btns">
      <a class="btn btn-primary" href="/#contact">Tell me about your project</a>
      <a class="btn btn-ghost" href="/shop">Browse ready-made templates</a>
    </div>
  </section>
</div>
@endsection
