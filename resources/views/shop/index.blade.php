@php
  // Digital products. Data in config/products.php. A reusable checkout in 'buy_url'
  // shows "Buy now"; 'order' => true shows "Order" (an email to Haythem, who replies
  // with a one-time payment link); otherwise the product says "Coming soon".
  $siteUrl = rtrim(config('app.url'), '/');
  $cur = config('products.currency', '$');
  $items = config('products.items', []);
  $orderEmail = config('portfolio.contact_email');
  $orderLink = function ($p) use ($orderEmail, $cur) {
      $price = $cur.($p['launch_price'] ?? $p['price']);
      $subject = 'Order: '.$p['name'].' ('.$price.')';
      $body = "Hi Haythem,\n\nI'd like to buy ".$p['name'].' ('.$p['type'].', '.$price.").\n\nMy name:\nMy country:\n\nThank you!";
      return 'mailto:'.$orderEmail.'?subject='.rawurlencode($subject).'&body='.rawurlencode($body);
  };
  $schema = [
      '@context' => 'https://schema.org',
      '@type' => 'ItemList',
      'name' => 'AH Web Design shop',
      'itemListElement' => array_values(array_map(fn ($p, $i) => [
          '@type' => 'ListItem',
          'position' => $i + 1,
          'item' => [
              '@type' => 'CreativeWork',
              'name' => $p['name'].': '.$p['type'],
              'description' => $p['tagline'],
              'image' => $siteUrl.$p['image'],
              'url' => $siteUrl.$p['page'],
              'author' => ['@type' => 'Person', '@id' => $siteUrl.'/#person', 'name' => 'Haythem Aljane'],
          ],
      ], $items, array_keys(array_values($items)))),
  ];
@endphp
@extends('layouts.site', [
  'title' => 'Shop: Website Kits and UI Templates by Haythem Aljane',
  'description' => 'Website kits, WordPress and Shopify templates, a game UI kit, Canva packs, a freelancer toolkit and an e-book by Haythem Aljane, web developer and UI/UX designer. Digital files sent by email.',
  'canonical' => $siteUrl.'/shop',
  'schema' => $schema,
  'ogImage' => '/images/projects/lumen-website-kit.webp',
])

@section('content')
<style>
.shop-grid{grid-template-columns:repeat(auto-fill,minmax(290px,1fr))}
.prod{display:flex;flex-direction:column}
.prod .type{font-size:.75rem;letter-spacing:.14em;text-transform:uppercase;color:var(--red);font-weight:600;margin:0 0 6px}
.prod h3{margin:0 0 8px}
.prod ul{margin:12px 0 0;padding-left:18px;color:var(--muted);font-size:.9rem}
.prod ul li{margin:3px 0}
.prod .foot{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-top:auto;padding-top:18px}
.prod .price{font-family:'Bebas Neue',sans-serif;font-size:2.1rem;color:#fff;letter-spacing:1px;line-height:1}
.prod .acts{display:flex;gap:8px;flex-wrap:wrap;justify-content:flex-end}
.prod .price s{font-family:'Outfit',sans-serif;font-size:1rem;color:var(--muted);letter-spacing:0;margin-left:4px}
.btn-sm{height:40px;padding:0 16px;font-size:.88rem}
.btn-soon{background:#1d1d1d;color:#bdbdbd;border:1px dashed #4a4a4a;cursor:not-allowed}
.shop-free{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:16px}
.shop-store{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:16px;background:linear-gradient(135deg,rgba(229,0,0,.16),var(--card) 60%);border-color:rgba(229,0,0,.45);position:relative;overflow:hidden}
.shop-store::before{content:"";position:absolute;left:0;top:0;bottom:0;width:4px;background:var(--red)}
.shop-store .type{font-size:.75rem;letter-spacing:.14em;text-transform:uppercase;color:var(--red);font-weight:600;margin:0 0 6px}
.shop-store h2{font-family:'Bebas Neue',sans-serif;font-size:2rem;letter-spacing:1px;color:#fff;line-height:1.05;margin:0 0 6px}
.shop-store p{margin:0;color:var(--muted);font-size:.95rem}
.shop-store .btn{flex:0 0 auto}
.shop-store-sec{padding-top:0}
.shop-fiverr{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:16px;background:var(--card);border:1px solid var(--line);position:relative;overflow:hidden}
.shop-fiverr::before{content:"";position:absolute;left:0;top:0;bottom:0;width:4px;background:var(--red)}
.shop-fiverr .type{font-size:.75rem;letter-spacing:.14em;text-transform:uppercase;color:var(--red);font-weight:600;margin:0 0 6px}
.shop-fiverr h2{font-family:'Bebas Neue',sans-serif;font-size:2rem;letter-spacing:1px;color:#fff;line-height:1.05;margin:0 0 6px}
.shop-fiverr p{margin:0;color:var(--muted);font-size:.95rem}
.shop-fiverr .btn{flex:0 0 auto}
@media(max-width:600px){.shop-store .btn,.shop-fiverr .btn{width:100%;justify-content:center}}
</style>
<div class="wrap">
  <section class="hero">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="/">Home</a> / <span aria-current="page">Shop</span></nav>
    <span class="kicker">AH Web Design shop · Haythem Aljane</span>
    <h1>Templates and kits <span>made to sell for you</span></h1>
    <p class="lead" style="margin-top:18px">Website kits, WordPress and Shopify templates, a game UI kit, Canva packs and guides I designed as a web developer and UI/UX designer for small businesses and freelancers. One-time price, no subscription.</p>
    <p class="note" style="margin-top:10px">How to buy: press <strong>Order</strong> and send the email. I'll reply with a secure card payment link, and send your files by email once you've paid. No email app? Write to <a href="mailto:{{ $orderEmail }}" style="color:#fff;text-decoration:underline">{{ $orderEmail }}</a> with the product name.</p>
  </section>

  <section class="shop-store-sec">
    <div class="card shop-store">
      <div>
        <p class="type">New · AH Web Design on Shopify</p>
        <h2>Our templates and services are now on Shopify</h2>
        <p>Browse the full catalog of templates and services on our Shopify store.</p>
      </div>
      <a class="btn btn-primary" href="https://shop.haythemdev.site" target="_blank" rel="noopener noreferrer">Browse on our Shopify Store <span aria-hidden="true">→</span></a>
    </div>
  </section>

  <section class="shop-store-sec">
    <div class="card shop-fiverr">
      <div>
        <p class="type">Also on Fiverr</p>
        <h2>Order WordPress, Elementor and Shopify work</h2>
        <p>Hire Haythem on Fiverr for WordPress and Elementor websites, WordPress fixes and landing pages, and Shopify or WooCommerce stores.</p>
      </div>
      <a class="btn btn-ghost" href="/fiverr" target="_blank" rel="noopener noreferrer nofollow">Open Fiverr profile <span aria-hidden="true">→</span></a>
    </div>
  </section>

  <section class="shop-store-sec">
    <div class="card shop-fiverr">
      <div>
        <p class="type">Services</p>
        <h2>Website audits, care plans, logos and brand kits</h2>
        <p>Need a speed and SEO check, monthly care, or a logo? Those services are listed in euros on the services page.</p>
      </div>
      <a class="btn btn-ghost" href="/services">See services <span aria-hidden="true">→</span></a>
    </div>
  </section>

  <section>
    <div class="grid shop-grid">
      @foreach($items as $slug => $p)
        <article class="card prod" id="{{ $slug }}">
          <a class="thumb" href="{{ $p['page'] }}"><img src="{{ $p['image'] }}" alt="{{ $p['name'] }}, {{ $p['type'] }}" loading="lazy" decoding="async" width="1200" height="750"></a>
          <p class="type">{{ $p['type'] }}</p>
          <h3>{{ $p['name'] }}</h3>
          <p>{{ $p['tagline'] }}</p>
          <ul>@foreach($p['includes'] as $inc)<li>{{ $inc }}</li>@endforeach</ul>
          <div class="foot">
            <span class="price">@if(!empty($p['launch_price'])){{ $cur }}{{ $p['launch_price'] }} <s>{{ $cur }}{{ $p['price'] }}</s>@else{{ $cur }}{{ $p['price'] }}@endif</span>
            <span class="acts">
              <a class="btn btn-ghost btn-sm" href="{{ $p['page'] }}">View details</a>
              @if(!empty($p['buy_url']))
                <a class="btn btn-primary btn-sm" href="{{ $p['buy_url'] }}" target="_blank" rel="noopener noreferrer">Buy now</a>
              @elseif(!empty($p['order']))
                <a class="btn btn-primary btn-sm" href="{{ $orderLink($p) }}" data-order="{{ $slug }}">Order</a>
              @else
                <span class="btn btn-soon btn-sm" aria-disabled="true" data-buy="{{ $slug }}">{{ $p['soon_note'] ?? 'Coming soon' }}</span>
              @endif
            </span>
          </div>
        </article>
      @endforeach
    </div>
    <p class="note" style="margin-top:18px">Prices are in US dollars. Need a custom version of a template for your business? <a href="/#contact" style="color:#fff;text-decoration:underline">Send me a message</a>.</p>
  </section>

  <section>
    <div class="card shop-free">
      <div>
        <h3 style="margin:0 0 6px">Free: the short version of Found</h3>
        <p>Seven quick wins to get more customers from your website, in a short PDF.</p>
      </div>
      <a class="btn btn-primary" href="/free-guide">Get the free guide</a>
    </div>
  </section>
</div>
@endsection
