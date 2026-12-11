@php $siteUrl = rtrim(config('app.url'), '/'); @endphp
@extends('layouts.site', [
  'title' => 'Free Guide: 7 Quick Wins to Get More Customers From Your Website | AH Web Design',
  'description' => 'Get Found: Quick Start, a free short guide for small business owners with seven quick wins to get more customers from your website.',
  'canonical' => $siteUrl.'/free-guide',
  'ogImage' => '/images/products/found-website-guide/cover.jpg',
])

@section('content')
<style>
.fg{display:grid;grid-template-columns:1.05fr 1fr;gap:44px;align-items:center}
.fg-cover{border:1px solid var(--border);border-radius:16px;overflow:hidden;box-shadow:0 24px 60px rgba(0,0,0,.45)}
.fg-cover img{display:block;width:100%;height:auto}
.fg-form{background:var(--card);border:1px solid var(--border);border-radius:16px;padding:24px;margin-top:22px}
.fg-form label{display:block;font-size:.85rem;color:#fff;margin:0 0 6px;font-weight:600}
.fg-form .consent{display:flex;gap:10px;align-items:flex-start;font-size:.86rem;color:var(--text);font-weight:400}
.fg-form .consent input{width:18px;height:18px;margin-top:2px;accent-color:var(--red);flex:none}
.fg-form .err{color:#ff6b6b;font-size:.85rem;margin:4px 0 0}
.fg-form .hp{position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden}
.fg-small{font-size:.8rem;color:var(--muted);margin:12px 0 0!important}
@media(max-width:860px){.fg{grid-template-columns:1fr;gap:26px}}
</style>
<div class="wrap">
  <section class="hero fg">
    <div>
      <nav class="crumbs" aria-label="Breadcrumb"><a href="/">Home</a> / <span aria-current="page">Free guide</span></nav>
      <span class="kicker">Free download</span>
      <h1>Seven quick wins <span>for your website</span></h1>
      <p class="lead" style="margin-top:18px">Found: Quick Start is a free short guide for small business owners. It shows why most websites don't bring customers and seven fixes you can make this week, without a designer.</p>
      <ul class="list" style="margin-top:14px">
        <li>The five reasons a website doesn't bring in work</li>
        <li>Seven quick wins, each in an hour or less</li>
        <li>A checklist to test your own site</li>
      </ul>

      <form class="form fg-form" method="POST" action="{{ route('free-guide.store') }}" novalidate>
        @csrf
        <div class="hp" aria-hidden="true"><label for="fg-website">Website</label><input id="fg-website" type="text" name="website" tabindex="-1" autocomplete="off"></div>
        <div>
          <label for="fg-name">First name (optional)</label>
          <input id="fg-name" type="text" name="name" maxlength="120" autocomplete="given-name" value="{{ old('name') }}">
        </div>
        <div>
          <label for="fg-email">Email</label>
          <input id="fg-email" type="email" name="email" maxlength="180" autocomplete="email" required value="{{ old('email') }}" @error('email') aria-invalid="true" aria-describedby="fg-email-err" @enderror>
          @error('email')<p class="err" id="fg-email-err">{{ $message }}</p>@enderror
        </div>
        <div>
          <label class="consent"><input type="checkbox" name="consent" value="1" required {{ old('consent') ? 'checked' : '' }}> <span>Yes, send me the free guide. AH Web Design may email me now and then with website tips. I can ask to be removed at any time.</span></label>
          @error('consent')<p class="err">{{ $message }}</p>@enderror
        </div>
        <button class="btn btn-primary" type="submit" style="justify-content:center">Get the free guide</button>
        <p class="fg-small">Your email is only used by AH Web Design for this guide and occasional tips. It is never sold or shared. To be removed, write to haythem@haythemdev.site.</p>
      </form>
    </div>
    <figure class="fg-cover"><img src="/images/products/found-website-guide/cover.jpg" width="1600" height="900" alt="Found, a guide by AH Web Design on getting a website that brings you customers"></figure>
  </section>
</div>
@endsection
