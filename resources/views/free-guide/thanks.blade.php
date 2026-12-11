@php $siteUrl = rtrim(config('app.url'), '/'); @endphp
@extends('layouts.site', [
  'title' => 'Your Free Guide Is Ready | AH Web Design',
  'description' => 'Download Found: Quick Start, the free short guide by AH Web Design.',
  'canonical' => $siteUrl.'/free-guide',
  'robots' => 'noindex, nofollow',
])

@section('content')
<div class="wrap">
  <section class="hero">
    <span class="kicker">Thank you</span>
    <h1>Your guide <span>is ready</span></h1>
    <p class="lead" style="margin-top:18px">Download Found: Quick Start below. The link works for 7 days, so save the PDF to your phone or computer.</p>
    <div class="btns">
      <a class="btn btn-primary" href="{{ $downloadUrl }}" rel="nofollow">Download the free guide (PDF)</a>
      <a class="btn btn-ghost" href="/demos/found-website-guide/">See the full guide</a>
    </div>
  </section>
  <section>
    <div class="card">
      <h3>Want help with your website?</h3>
      <p>I design and build websites, online shops and digital content for small businesses.</p>
      <a class="more" href="/services">See services and prices</a>
    </div>
  </section>
</div>
@endsection
