@php
  $siteUrl = rtrim(config('app.url'), '/');
  $zipRel = 'downloads/claude-agent-desk-kit.zip';
  $pdfRel = 'downloads/Agent-Desk-Setup-Guide.pdf';
  $humanSize = function (string $relative): string {
      $path = public_path($relative);
      $bytes = is_file($path) ? filesize($path) : 0;
      if ($bytes >= 1048576) {
          return number_format($bytes / 1048576, 1).' MB';
      }
      return number_format(max($bytes, 0) / 1024, 0).' KB';
  };
  $zipSize = $humanSize($zipRel);
  $pdfSize = $humanSize($pdfRel);
  $agents = [
      ['Chief of Staff', 'Writes a prioritized daily briefing, prepares briefs for the other agents and lists decisions waiting for you.'],
      ['Inbox Manager', 'Searches and reads Gmail, sorts email by urgency, suggests or applies labels, and drafts replies. Never sends or deletes email.'],
      ['Content Writer', 'Drafts website copy, case studies, social posts and SEO metadata. Never publishes.'],
      ['Finance Lead', 'Summarizes income, expenses, cash and overdue invoices from QuickBooks or accounting exports, and writes suggested follow-ups. Read-only.'],
      ['Website Builder', 'Builds and fixes pages or features on your website, following your existing stack and brand. Works on a separate Git branch and does not deploy.'],
      ['QA Reviewer', 'Reviews changes, checks security and mobile layout, and runs tests.'],
  ];
@endphp
@extends('layouts.site', [
  'title' => 'Claude Agent Desk Kit – Free Download | AH Web Design',
  'description' => 'Download the free Claude Agent Desk Kit: six Claude Code agents, copy-paste prompts for free Claude, the Agent Control Desk dashboard and a nine-page setup guide for freelancers and small businesses.',
  'canonical' => $siteUrl.'/agent-desk-kit',
  'ogImage' => '/images/agent-desk-kit/dashboard-desktop.webp',
  'robots' => 'noindex',
])

@section('content')
<style>
.adk-hero{display:grid;grid-template-columns:1.05fr .95fr;gap:36px;align-items:center}
.adk-hero .shot img,.adk-visual img{width:100%;height:auto}
.adk-size{font-weight:500;opacity:.9}
.adk-visuals{display:grid;grid-template-columns:1.35fr .65fr;gap:20px;align-items:start;margin-top:22px}
.adk-visual{margin:0}
.adk-visual figcaption{font-size:.85rem;color:var(--muted);margin-top:10px}
.adk-guide{display:grid;grid-template-columns:.7fr 1.3fr;gap:28px;align-items:center}
.adk-dl{display:grid;gap:14px}
.adk-dl .card{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:14px}
.adk-dl p{margin:0;color:var(--muted)}
.crumbs a{display:inline-block;min-height:44px;line-height:44px;padding:0 2px;margin:-12px 0}
.adk-legal{font-size:.85rem;color:var(--muted);margin:14px 0 0}
@media(max-width:860px){
  .adk-hero,.adk-visuals,.adk-guide{grid-template-columns:1fr;gap:22px}
}
</style>
<div class="wrap">
  <section class="hero adk-hero">
    <div>
      <nav class="crumbs" aria-label="Breadcrumb"><a href="/">Home</a> / <span aria-current="page">Claude Agent Desk Kit</span></nav>
      <span class="kicker">Free download</span>
      <h1>Claude Agent Desk Kit – <span>free</span></h1>
      <p class="lead" style="margin-top:18px">A ready team of AI assistants for freelancers and small businesses, built for Claude Code.</p>
      <div class="btns">
        <a class="btn btn-primary" href="/downloads/claude-agent-desk-kit.zip" download="claude-agent-desk-kit.zip">Download the kit <span class="adk-size">(ZIP, {{ $zipSize }})</span></a>
        <a class="btn btn-ghost" href="/downloads/Agent-Desk-Setup-Guide.pdf" download="Agent-Desk-Setup-Guide.pdf">Download the setup guide <span class="adk-size">(PDF, {{ $pdfSize }})</span></a>
      </div>
    </div>
    <figure class="shot"><img src="/images/agent-desk-kit/dashboard-desktop.webp" width="1200" height="834" alt="Agent Control Desk dashboard in offline preview, with requests, agent roles and an approval rule"></figure>
  </section>

  <section>
    <h2>What's <span>inside</span></h2>
    <p class="lead">Six Claude Code agents, copy-paste versions of those 6 agents for free Claude, the Agent Control Desk dashboard, and a nine-page PDF setup guide. The kit also includes a README and the MIT license.</p>
    <div class="grid" style="margin-top:22px">
      @foreach($agents as [$name, $text])
        <div class="card">
          <h3>{{ $name }}</h3>
          <p>{{ $text }}</p>
        </div>
      @endforeach
    </div>
    <div class="adk-visuals">
      <figure class="shot adk-visual">
        <img src="/images/agent-desk-kit/dashboard-desktop.webp" width="1200" height="834" alt="Agent Control Desk on a wide screen" loading="lazy" decoding="async">
        <figcaption>Agent Control Desk: a dashboard for organizing requests, chatting with agent roles and reviewing results. Shown here in offline preview.</figcaption>
      </figure>
      <figure class="shot adk-visual">
        <img src="/images/agent-desk-kit/dashboard-mobile.webp" width="430" height="931" alt="Agent Control Desk on a phone screen" loading="lazy" decoding="async">
        <figcaption>The same dashboard on a phone.</figcaption>
      </figure>
    </div>
    <div class="adk-guide" style="margin-top:28px">
      <figure class="shot adk-visual">
        <img src="/images/agent-desk-kit/guide-page-1.webp" width="700" height="991" alt="First page of the Agent Desk setup guide" loading="lazy" decoding="async">
        <figcaption>Page one of the nine-page setup guide.</figcaption>
      </figure>
      <div>
        <h3>Setup guide</h3>
        <p>The PDF walks through Free vs Pro, the six agents, opening the dashboard, installing the Claude Code agent files, connecting apps such as Gmail and Calendar, first requests, and staying in control.</p>
        <p>The dashboard lists 27 roles. The six agents above are included as copy-and-paste prompts and as Claude Code files. Other roles are ideas you can chat with in the dashboard or turn into additional agent files.</p>
      </div>
    </div>
  </section>

  <section>
    <h2>Kit <span>requirements</span></h2>
    <ul class="list">
      <li>The Agent Control Desk dashboard and the copy-paste agents work with a free Claude account.</li>
      <li>A Claude Pro plan (or higher) unlocks Claude Code, which runs the agents automatically, including with Gmail.</li>
      <li>For that automatic mode, connect your own apps, such as email and calendar.</li>
    </ul>
    <p class="note" style="margin-top:18px">This kit contains instructions and an HTML dashboard. It does not include accounts, credentials or automatic background tasks. Each person connects their own apps.</p>
  </section>

  <section>
    <h2>Safety and <span>approvals</span></h2>
    <ul class="list">
      <li>The agents draft only. The inbox agent writes replies for you to review. You send them yourself.</li>
      <li>You approve anything before it is sent. Nothing goes out without your approval, including sending email, publishing or scheduling content, deploying, deleting data, moving money and sharing information.</li>
      <li>Review sensitive emails yourself, keep Claude Code permission prompts enabled, and check facts before using generated content.</li>
    </ul>
    <p class="adk-legal">Not affiliated with Anthropic. Claude and Claude Code are trademarks of Anthropic.</p>
  </section>

  <section>
    <h2>Download the <span>files</span></h2>
    <p>Save both files, then follow the setup guide. The ZIP includes the six Claude Code agent files, copy-paste prompts for free Claude, the dashboard, the README, the license and the PDF.</p>
    <div class="adk-dl">
      <div class="card">
        <div>
          <h3>Claude Agent Desk Kit</h3>
          <p>ZIP archive · {{ $zipSize }}</p>
        </div>
        <a class="btn btn-primary" href="/downloads/claude-agent-desk-kit.zip" download="claude-agent-desk-kit.zip">Download ZIP ({{ $zipSize }})</a>
      </div>
      <div class="card">
        <div>
          <h3>Agent Desk Setup Guide</h3>
          <p>PDF, nine pages · {{ $pdfSize }}</p>
        </div>
        <a class="btn btn-ghost" href="/downloads/Agent-Desk-Setup-Guide.pdf" download="Agent-Desk-Setup-Guide.pdf">Download PDF ({{ $pdfSize }})</a>
      </div>
    </div>
  </section>

  <section>
    <h2>Live <span>demo</span></h2>
    <p>The live visual demo uses sample data only. It shows the dashboard design, not your own accounts.</p>
    <div class="btns">
      <a class="btn btn-ghost" href="/demos/ai-operations-desk/">Open the live demo</a>
    </div>
  </section>

  <section>
    <div class="cta">
      <h2>Need a custom agent <span>or website?</span></h2>
      <p>I design websites and build AI workflows for freelancers and small businesses. Tell me what you would like to make.</p>
      <div class="btns">
        <a class="btn btn-primary" href="/#contact">Contact</a>
        <a class="btn btn-ghost" href="https://www.instagram.com/ah_web_design/" target="_blank" rel="noopener noreferrer">Instagram @ah_web_design</a>
      </div>
    </div>
  </section>
</div>
@endsection
