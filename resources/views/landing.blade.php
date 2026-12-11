@php
  $siteUrl = rtrim(config('app.url'), '/');
  $t = $copy;
  // Keep hyphenated words (e-commerce) on one line in big headings.
  $nb = fn ($text) => preg_replace('/(\S+-\S+)/u', '<span style="white-space:nowrap">$1</span>', e($text));
  $waIcon = '<svg width="18" height="18" viewBox="0 0 32 32" aria-hidden="true"><path fill="currentColor" d="M16.04 3C9.4 3 4 8.33 4 14.9c0 2.3.66 4.45 1.82 6.28L4 29l8.05-1.78a12.2 12.2 0 0 0 3.99.67C22.68 27.9 28 22.56 28 16S22.68 3 16.04 3zm5.4 15.3c-.3-.15-1.75-.86-2.02-.96-.27-.1-.47-.15-.67.15-.2.3-.77.96-.94 1.16-.17.2-.35.22-.64.07-.3-.15-1.25-.46-2.38-1.47-.88-.79-1.47-1.76-1.64-2.05-.17-.3-.02-.46.13-.6.13-.14.3-.35.44-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.5h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.01-1.04 2.47s1.06 2.86 1.21 3.06c.15.2 2.09 3.2 5.07 4.48.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.08 1.75-.72 2-1.41.25-.69.25-1.28.17-1.41-.07-.12-.27-.2-.57-.35z"/></svg>';
  $alternates = ['en' => $siteUrl.'/', 'fr' => $siteUrl.'/fr', 'ar' => $siteUrl.'/ar', 'tr' => $siteUrl.'/tr', 'x-default' => $siteUrl.'/'];
  $schema = [
    '@context' => 'https://schema.org',
    '@graph' => [
      [
        '@type' => 'WebPage',
        '@id' => $siteUrl.'/'.$locale.'#page',
        'url' => $siteUrl.'/'.$locale,
        'name' => $t['title'],
        'description' => $t['description'],
        'inLanguage' => $locale,
        'about' => ['@id' => $siteUrl.'/#person'],
        'isPartOf' => ['@id' => $siteUrl.'/#website'],
      ],
      [
        '@type' => 'ProfessionalService',
        '@id' => $siteUrl.'/#service',
        'name' => 'AH Web Design',
        'alternateName' => 'Haythem Aljane, Web Design',
        'description' => 'Digital services for small businesses: web design and development, online shops, landing pages, UI/UX design, SEO, branding and social media content.',
        'url' => $siteUrl.'/',
        'image' => $siteUrl.'/images/og-cover.jpg',
        'founder' => ['@id' => $siteUrl.'/#person'],
        'areaServed' => 'Worldwide',
        'availableLanguage' => ['English', 'French', 'Arabic'],
        'knowsAbout' => ['Web design', 'Web development', 'E-commerce', 'Online shops', 'Landing pages', 'WordPress', 'Shopify', 'Laravel', 'UI/UX design', 'SEO', 'Branding', 'Social media content'],
        'hasOfferCatalog' => \App\Support\Pricing::offerCatalog($locale, $siteUrl),
      ],
    ],
  ];
@endphp
@extends('layouts.site', [
  'lang' => $locale,
  'title' => $t['title'],
  'description' => $t['description'],
  'canonical' => $siteUrl.'/'.$locale,
  'alternates' => $alternates,
  'ogLocale' => $t['og_locale'],
  'schema' => $schema,
])

@section('content')
<style>
.hero h1{margin-bottom:16px}
.proof{display:flex;flex-wrap:wrap;gap:8px;margin:0 0 18px}
.proof span{border:1px solid rgba(229,0,0,.45);background:rgba(229,0,0,.08);color:#fff;border-radius:999px;padding:5px 12px;font-size:.88rem;font-weight:600;white-space:nowrap}
.hero .lead{margin-bottom:20px}
.me{display:flex;align-items:center;gap:14px;max-width:620px}
.me img{width:80px;height:80px;border-radius:50%;object-fit:cover;border:2px solid var(--red);flex-shrink:0}
.me p{margin:0;display:grid;gap:3px;font-size:.95rem}
.me b{color:#fff;font-weight:600}
.me span{color:var(--muted);font-size:.88rem}
.btn-wa{background:#25d366;color:#08130c;border:0}
.btn-wa:hover{background:#1ebe5b;transform:translateY(-2px)}
.btn-wa svg{flex-shrink:0}
.hero-links{display:flex;flex-wrap:wrap;gap:4px 18px;margin:4px 0 0}
.other-title{margin:38px 0 6px;font-size:1.25rem}
.field{display:grid;gap:6px}
.field span{font-size:.85rem;font-weight:600;color:#e6e6e6}
.send-row{display:flex;flex-wrap:wrap;gap:12px;align-items:center}
.send-row button{font:inherit;font-weight:600;font-size:.95rem}
.form-note{margin:0;color:#e6e6e6;font-size:.9rem}
@media(max-width:640px){.me img{width:72px;height:72px}.proof span{font-size:.82rem}.btns .btn{flex:1 1 100%;justify-content:center}.send-row .btn{flex:1 1 auto;justify-content:center}}
@media(prefers-reduced-motion:reduce){.btn-wa:hover{transform:none}}
</style>
<div class="wrap">
  <section class="hero" id="intro">
    <h1>{!! $nb($t['h1'][0]) !!} <span>{!! $nb($t['h1'][1]) !!}</span></h1>
    {{-- Proof line: prices and delivery times from config/pricing.php. --}}
    <p class="proof">@foreach(\App\Support\Pricing::proof($locale, $t['proof_item'], $t['proof_days']) as $part)<span>{{ $part }}</span>@endforeach</p>
    <p class="lead">{{ $t['lead'] }}</p>
    <div class="me">
      <img src="/images/profile.webp" alt="Portrait of Haythem Aljane" width="80" height="80" decoding="async">
      <p><b>{{ $t['portrait'] }}</b><span>{{ $t['location'] }}</span></p>
    </div>
    <div class="btns">
      <a class="btn btn-wa" href="/whatsapp?lang={{ $locale }}" target="_blank" rel="noopener noreferrer nofollow">{!! $waIcon !!} {{ $t['btn_whatsapp'] }}</a>
      <a class="btn btn-ghost" href="#contact">{{ $t['btn_quote'] }}</a>
    </div>
    <p class="hero-links"><a class="cv-link" href="#projects">{{ $t['btn_work'] }}</a>@if(!empty($t['btn_cv']))<a class="cv-link" href="/cv" hreflang="en">{{ $t['btn_cv'] }}</a>@endif</p>
  </section>

  <section id="services">
    <span class="kicker">{{ $t['services_kicker'] }}</span>
    <h2>{{ $t['services_title'][0] }} <span>{{ $t['services_title'][1] }}</span></h2>
    <div class="grid">
      @foreach($t['services'] as [$name, $text])
        <div class="card"><h3>{{ $name }}</h3><p>{{ $text }}</p></div>
      @endforeach
    </div>
    @if(!empty($t['service_links']))
      <p class="hero-links" style="margin-top:18px">@foreach($t['service_links'] as [$href, $label])<a class="cv-link" href="{{ $href }}">{{ $label }}</a>@endforeach</p>
    @endif
  </section>

  @php $pricingText = \App\Support\Pricing::text($locale); @endphp
  <section id="pricing">
    <span class="kicker">{{ $pricingText['kicker'] }}</span>
    <h2>{{ $pricingText['title'][0] }} <span>{{ $pricingText['title'][1] }}</span></h2>
    @include('partials.pricing', ['pricingLang' => $locale])
  </section>

  <section id="projects">
    <span class="kicker">{{ $t['projects_kicker'] }}</span>
    <h2>{{ $t['projects_title'][0] }} <span>{{ $t['projects_title'][1] }}</span></h2>
    @include('partials.client-work', [
      'cwLang' => $locale,
      'cwItems' => config('client_work'),
      'cwId' => 'clientWork',
      'cwHeading' => config('work_labels.client.'.$locale),
    ])
    @include('partials.client-work', [
      'cwLang' => $locale,
      'cwItems' => config('concept_work'),
      'cwId' => 'conceptWork',
      'cwHeading' => config('work_labels.concept.'.$locale),
      'cwNote' => config('work_labels.concept_note.'.$locale),
    ])
    <h3 class="other-title">{{ $t['other_title'] }}</h3>
    <p>{{ $t['projects_intro'] }}</p>
    <div class="grid row-phone">
      @foreach($studies as $slug => $s)
        @php $loc = $s['i18n'][$locale] ?? ['title' => $s['title'], 'summary' => $s['tagline']]; @endphp
        <div class="card">
          <div class="thumb"><img src="{{ $s['image'] }}" alt="{{ $loc['title'] }}, {{ $t['screenshot'] }}" loading="lazy" decoding="async" width="1200" height="750"></div>
          <h3>{{ $loc['title'] }}</h3>
          <p>{{ $loc['summary'] }}</p>
          <div class="tags" dir="ltr">@foreach(array_slice($s['tools'], 0, 4) as $tool)<span>{{ $tool }}</span>@endforeach</div>
          <div class="card-links">
            <a class="more" href="{{ $s['demo'] }}" target="_blank" rel="noopener noreferrer">{{ $t['live_demo'] }}</a>
            <a class="more" href="/case-studies/{{ $slug }}" hreflang="en">{{ $t['case_study'] }}</a>
          </div>
        </div>
      @endforeach
    </div>
    <div class="btns"><a class="btn btn-ghost" href="/#projects" hreflang="en">{{ $t['all_projects'] }}</a></div>
  </section>

  <section id="process">
    <span class="kicker">{{ $t['process_kicker'] }}</span>
    <h2>{{ $t['process_title'][0] }} <span>{{ $t['process_title'][1] }}</span></h2>
    <div class="grid row-phone">
      @foreach($t['process'] as $i => [$name, $text])
        <div class="card step"><span class="step-num">{{ $i + 1 }}</span><h3>{{ $name }}</h3><p>{{ $text }}</p></div>
      @endforeach
    </div>
  </section>

  <section>
    <span class="kicker">{{ $t['why_kicker'] }}</span>
    <h2>{{ $t['why_title'][0] }} <span>{{ $t['why_title'][1] }}</span></h2>
    <ul class="list">@foreach($t['why'] as $item)<li>{{ $item }}</li>@endforeach</ul>
  </section>

  <section id="contact">
    <div class="cta" style="margin:0 0 60px">
      <span class="kicker">{{ $t['contact_kicker'] }}</span>
      <h2>{{ $t['contact_title'][0] }} <span>{{ $t['contact_title'][1] }}</span></h2>
      <p>{{ $t['contact_text'] }}</p>
      <form class="form" id="landingForm" action="{{ route('contact.send') }}" method="POST">
        @csrf
        <div class="row">
          <label class="field"><span>{{ $t['f_name'] }}</span><input type="text" name="name" required maxlength="120" autocomplete="name"></label>
          <label class="field"><span>{{ $t['f_email'] }}</span><input type="email" name="email" required maxlength="180" dir="ltr" autocomplete="email"></label>
        </div>
        <div class="row">
          <label class="field"><span>{{ $t['f_phone'] }}</span><input type="tel" name="phone" maxlength="40" dir="ltr" autocomplete="tel"></label>
          <label class="field"><span>{{ $t['f_subject'] }}</span><input type="text" name="subject" maxlength="200"></label>
        </div>
        <label class="field"><span>{{ $t['f_message'] }}</span><textarea name="message" rows="5" required maxlength="5000"></textarea></label>
        <div class="send-row">
          <button type="submit" class="btn btn-primary" id="landingSend" style="border:0;cursor:pointer">{{ $t['f_send'] }}</button>
          <a class="btn btn-wa" href="/whatsapp?lang={{ $locale }}" target="_blank" rel="noopener noreferrer nofollow">{!! $waIcon !!} WhatsApp</a>
        </div>
        <p class="form-note">{{ $t['f_note'] }}</p>
        <div id="landingMsg" role="status" style="display:none;font-size:.92rem"></div>
      </form>
    </div>
  </section>
</div>
@endsection

@push('scripts')
<script>
(function () {
  var text = {!! json_encode(['send' => $t['f_send'], 'sending' => $t['f_sending'], 'ok' => $t['f_success'], 'err' => $t['f_error']], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!};
  document.getElementById('landingForm').addEventListener('submit', async function (e) {
    e.preventDefault();
    var btn = document.getElementById('landingSend'), msg = document.getElementById('landingMsg');
    btn.disabled = true; btn.textContent = text.sending;
    try {
      var res = await fetch(this.action, { method: 'POST', headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, body: new FormData(this) });
      var data = await res.json().catch(function () { return {}; });
      if (!res.ok) throw new Error(data.message || 'error');
      msg.style.color = '#7ee787'; msg.textContent = text.ok; this.reset();
    } catch (err) {
      msg.style.color = '#ff7b72'; msg.textContent = text.err;
    } finally {
      msg.style.display = 'block'; btn.disabled = false; btn.textContent = text.send;
    }
  });
})();
</script>
@endpush
