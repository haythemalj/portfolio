{{-- Featured project cards. Client work is config/client_work.php. Concept
     projects are config/concept_work.php. Each card ends with a WhatsApp
     button that names the project in the pre-filled message.
     Usage: @include('partials.client-work', ['cwLang' => 'fr', 'cwItems' => config('client_work'), 'cwId' => 'clientWork', 'cwHeading' => 'Travail client']) --}}
@php
  $cwl = $cwLang ?? 'en';
  $cwItems = $cwItems ?? config('client_work');
  $cwId = $cwId ?? 'clientWork';
  $cwText = [
    'en' => ['view' => 'View the site', 'cta' => 'I want a site like this', 'result' => 'Result'],
    'fr' => ['view' => 'Voir le site', 'cta' => 'Je veux un site comme celui-ci', 'result' => 'Résultat'],
    'ar' => ['view' => 'شاهد الموقع', 'cta' => 'أريد موقعًا مثل هذا', 'result' => 'النتيجة'],
    'tr' => ['view' => 'Siteyi gör', 'cta' => 'Bunun gibi bir site istiyorum', 'result' => 'Sonuç'],
  ][$cwl] ?? null;
  $cwWa = '<svg width="16" height="16" viewBox="0 0 32 32" aria-hidden="true"><path fill="currentColor" d="M16.04 3C9.4 3 4 8.33 4 14.9c0 2.3.66 4.45 1.82 6.28L4 29l8.05-1.78a12.2 12.2 0 0 0 3.99.67C22.68 27.9 28 22.56 28 16S22.68 3 16.04 3zm5.4 15.3c-.3-.15-1.75-.86-2.02-.96-.27-.1-.47-.15-.67.15-.2.3-.77.96-.94 1.16-.17.2-.35.22-.64.07-.3-.15-1.25-.46-2.38-1.47-.88-.79-1.47-1.76-1.64-2.05-.17-.3-.02-.46.13-.6.13-.14.3-.35.44-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.5h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.01-1.04 2.47s1.06 2.86 1.21 3.06c.15.2 2.09 3.2 5.07 4.48.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.08 1.75-.72 2-1.41.25-.69.25-1.28.17-1.41-.07-.12-.27-.2-.57-.35z"/></svg>';
@endphp
@if(!empty($cwItems))
@if(!empty($cwHeading))
  <h3 class="cw-heading" id="{{ $cwId }}Label">{{ $cwHeading }}</h3>
@endif
@if(!empty($cwNote))
  <p class="cw-note">{{ $cwNote }}</p>
@endif
<div class="cw-grid{{ count($cwItems) === 1 ? ' cw-single' : '' }}" id="{{ $cwId }}">
  @foreach($cwItems as $cwKey => $cw)
    <article class="cw-card">
      <a class="cw-thumb" href="{{ $cw['url'] }}" target="_blank" rel="noopener noreferrer">
        <img src="{{ $cw['image'] }}" alt="Screenshot of the {{ $cw['title'] }} website" loading="lazy" decoding="async" width="1200" height="750">
        <span class="cw-type" aria-hidden="true">{{ $cw['type'][$cwl] ?? $cw['type']['en'] }}</span>
      </a>
      <div class="cw-body">
        <span class="cw-type-text">{{ $cw['type'][$cwl] ?? $cw['type']['en'] }}</span>
        @if(!empty($cw['badge']))
          <span class="cw-badge">{{ $cw['badge'][$cwl] ?? $cw['badge']['en'] }}</span>
        @endif
        <h3 class="cw-title" dir="ltr">{{ $cw['title'] }}</h3>
        <p class="cw-desc">{{ $cw['summary'][$cwl] ?? $cw['summary']['en'] }}</p>
        @if(!empty($cw['result'][$cwl]))
          <p class="cw-result"><b>{{ $cwText['result'] }}:</b> {{ $cw['result'][$cwl] }}</p>
        @endif
        @if(!empty($cw['before_after']['before']) && !empty($cw['before_after']['after']))
          <div class="cw-ba">
            <img src="{{ $cw['before_after']['before'] }}" alt="{{ $cw['title'] }}, before" loading="lazy" decoding="async">
            <img src="{{ $cw['before_after']['after'] }}" alt="{{ $cw['title'] }}, after" loading="lazy" decoding="async">
          </div>
        @endif
        <div class="cw-actions">
          <a class="cw-cta" href="/whatsapp?lang={{ $cwl }}&amp;project={{ $cwKey }}" target="_blank" rel="noopener noreferrer nofollow">{!! $cwWa !!} {{ $cwText['cta'] }}</a>
          <a class="cw-view" href="{{ $cw['url'] }}" target="_blank" rel="noopener noreferrer">{{ $cwText['view'] }} ↗</a>
        </div>
      </div>
    </article>
  @endforeach
</div>

@once
<style>
.cw-heading{font-family:'Bebas Neue',sans-serif;font-size:1.6rem;letter-spacing:.04em;color:#fff;font-weight:400;margin:36px 0 12px}
h3.cw-heading:first-of-type{margin-top:4px}
.cw-note{color:var(--muted,#a3a3a3);font-size:.95rem;line-height:1.6;max-width:44rem;margin:0 0 16px}
@media(max-width:960px){.cw-note{padding-inline-end:76px}}
.cw-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:22px;margin:6px 0 10px}
.cw-grid.cw-single{grid-template-columns:minmax(0,420px)}
.cw-card{position:relative;display:flex;flex-direction:column;background:var(--card,#161616);border:1px solid rgba(229,0,0,.22);border-radius:16px;overflow:hidden;transition:border-color .25s,transform .25s,box-shadow .25s}
.cw-card:hover{border-color:rgba(229,0,0,.55);transform:translateY(-4px);box-shadow:0 18px 40px rgba(0,0,0,.35)}
.cw-thumb{position:relative;display:block;aspect-ratio:16/10;background:#0e0e0e;overflow:hidden}
.cw-thumb img{width:100%;height:100%;object-fit:cover;transition:transform .6s ease}
.cw-card:hover .cw-thumb img{transform:scale(1.05)}
.cw-type{position:absolute;top:12px;inset-inline-start:12px;background:rgba(8,8,8,.85);color:#fff;border:1px solid rgba(229,0,0,.5);border-radius:999px;padding:4px 11px;font-size:.72rem;font-weight:600;letter-spacing:.06em}
.cw-badge{display:inline-flex;align-self:flex-start;margin:0 0 8px;background:#ff4d4d;color:#1a0505;border-radius:999px;padding:4px 10px;font-size:.72rem;font-weight:700;letter-spacing:.02em;line-height:1.3}
.cw-type-text{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap}
.cw-body{display:flex;flex-direction:column;flex:1;padding:18px 20px 20px}
.cw-title{color:#fff;font-size:1.12rem;font-weight:600;margin:0 0 6px;text-align:start}
[dir="rtl"] .cw-title{direction:ltr;text-align:right}
.cw-desc{color:var(--muted,#a3a3a3);font-size:.9rem;line-height:1.6;margin:0 0 14px;flex:1}
.cw-result{color:#e6e6e6;font-size:.88rem;margin:0 0 14px}
.cw-ba{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin:0 0 14px}
.cw-ba img{border-radius:8px;aspect-ratio:16/10;object-fit:cover;width:100%}
.cw-actions{display:flex;flex-wrap:wrap;align-items:center;gap:10px 16px}
.cw-cta{display:inline-flex;align-items:center;justify-content:center;gap:7px;min-height:44px;background:#25d366;color:#08130c;font-weight:700;font-size:.86rem;padding:10px 14px;border-radius:10px;text-decoration:none;transition:background .2s,transform .2s}
.cw-cta:hover{background:#1ebe5b;transform:translateY(-2px)}
.cw-view{display:inline-flex;align-items:center;justify-content:center;min-height:44px;padding:0 14px;border:1px solid rgba(255,255,255,.28);border-radius:10px;color:#fff;font-size:.86rem;font-weight:600;text-decoration:none}
.cw-view:hover{border-color:var(--red,#e50000);color:#fff}
@media(max-width:980px){.cw-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:640px){
  .cw-grid{display:flex;gap:14px;overflow-x:auto;scroll-snap-type:x mandatory;overscroll-behavior-x:contain;scrollbar-width:none;padding:6px 2px 18px;margin:0 -2px}
  .cw-grid::-webkit-scrollbar{display:none}
  .cw-grid>.cw-card{flex:0 0 86%;scroll-snap-align:start}
}
@media(prefers-reduced-motion:reduce){.cw-card,.cw-thumb img,.cw-cta{transition:none}.cw-card:hover,.cw-card:hover .cw-thumb img,.cw-cta:hover{transform:none}}
</style>
@endonce
@endif
