{{-- Short FAQ beside the contact form. Copy comes from App\Support\Faq. --}}
@php
  $faqLang = $faqLang ?? 'en';
  $faq = \App\Support\Faq::text($faqLang);
@endphp
<div class="faq-block" id="faq">
  <p class="faq-kicker" id="faq-label">{{ $faq['kicker'] }}</p>
  <h3 class="faq-title" id="faq-title">{{ $faq['title'] }}</h3>
  <div class="faq-list">
    @foreach($faq['items'] as $item)
      <details class="faq-item" name="contact-faq" @if($loop->first) open @endif>
        <summary>{{ $item['q'] }}</summary>
        <div class="faq-a">
          <p>{{ $item['a'] }}</p>
          @if(!empty($item['wa']))
            <a class="faq-wa" href="/whatsapp?lang={{ $faqLang }}" target="_blank" rel="noopener noreferrer nofollow">{{ $faq['wa_label'] }}</a>
          @endif
        </div>
      </details>
    @endforeach
  </div>
</div>
@if($faq['schema'])
<script type="application/ld+json">{!! json_encode([
  '@context' => 'https://schema.org',
  '@type' => 'FAQPage',
  'inLanguage' => $faqLang,
  'mainEntity' => array_map(function ($item) {
      return [
          '@type' => 'Question',
          'name' => $item['q'],
          'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['a']],
      ];
  }, $faq['items']),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endif
@once
<style>
.contact-grid.contact-with-faq{grid-template-columns:minmax(0,1fr) minmax(0,1.08fr);grid-template-areas:"aside aside" "faq form";gap:28px 36px;align-items:start}
.contact-with-faq .contact-aside{grid-area:aside}
.contact-with-faq .faq-slot{grid-area:faq;min-width:0}
.contact-with-faq .form-slot{grid-area:form;min-width:0}
@media(min-width:1201px){
  .contact-with-faq .contact-aside{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px 18px;align-items:stretch}
  .contact-with-faq .contact-intro,.contact-with-faq .contact-socials{grid-column:1/-1}
  .contact-with-faq .contact-intro{margin-bottom:0}
  .contact-with-faq .contact-item{margin-bottom:0;height:100%}
  .contact-with-faq .contact-socials{margin-top:0}
}
@media(max-width:899px){
  .contact-grid.contact-with-faq{grid-template-columns:minmax(0,1fr);grid-template-areas:"aside" "faq" "form";gap:22px}
}
.contact-pair{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.05fr);gap:28px 32px;align-items:start}
.contact-pair .form{max-width:none;width:100%}
@media(max-width:899px){.contact-pair{grid-template-columns:minmax(0,1fr)}}
.faq-block{background:var(--card,#161616);border:1px solid rgba(229,0,0,.18);border-radius:16px;padding:18px 16px 8px;min-width:0}
.faq-kicker{margin:0 0 6px;color:#ff4d4d;font-size:.72rem;font-weight:700;letter-spacing:.18em;text-transform:uppercase}
[dir="rtl"] .faq-kicker{letter-spacing:.04em}
.faq-title{margin:0 0 12px;color:#fff;font-family:Outfit,Cairo,sans-serif;font-size:1.25rem;font-weight:600;letter-spacing:0;line-height:1.3}
.faq-item{border-top:1px solid rgba(255,255,255,.08)}
.faq-item:first-child{border-top:0}
.faq-item summary{display:flex;align-items:center;gap:12px;min-height:44px;padding:12px 14px;color:#fff;font-size:1rem;font-weight:600;line-height:1.35;cursor:pointer;list-style:none;border-radius:8px}
.faq-item summary::-webkit-details-marker{display:none}
.faq-item summary::after{content:"";width:8px;height:8px;margin-inline-start:auto;flex:0 0 auto;border-right:2px solid #ff4d4d;border-bottom:2px solid #ff4d4d;transform:rotate(45deg) translateY(-2px)}
.faq-item[open] summary::after{transform:rotate(-135deg) translateY(-1px)}
.faq-item summary:focus{outline:none}
.faq-item summary:focus-visible,.faq-wa:focus-visible{outline:2px solid #ff4d4d;outline-offset:3px}
.faq-a{padding:0 14px 14px;color:var(--muted,#a3a3a3);font-size:.95rem;line-height:1.65}
.faq-a p{margin:0 0 12px}
.faq-wa{display:inline-flex;align-items:center;justify-content:center;min-height:44px;padding:0 16px;border-radius:12px;background:#25d366;color:#08130c;font-weight:700;text-decoration:none}
.faq-wa:hover{background:#1ebe5b}
@media(prefers-reduced-motion:reduce){.faq-wa:hover{background:#25d366}}
</style>
@endonce
