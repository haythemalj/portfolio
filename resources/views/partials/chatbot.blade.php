<!-- ===== CHATBOT ===== -->
<style>
/* Stacked above the WhatsApp button on the right, so it never sits on page text. */
.chatbot-toggle{position:fixed;right:16px;bottom:148px;z-index:900;width:48px;height:48px;border-radius:50%;border:none;cursor:pointer;background:var(--red);color:#fff;box-shadow:0 12px 30px rgba(229,0,0,.35);display:flex;align-items:center;justify-content:center;transition:transform .25s ease,background .25s ease}
.chatbot-toggle:hover{transform:translateY(-2px);background:var(--red-dark)}
.chatbot-toggle:focus-visible{outline:2px solid #fff;outline-offset:3px}
.chatbot-panel{position:fixed;right:16px;bottom:208px;z-index:900;width:370px;max-width:calc(100vw - 32px);height:520px;max-height:calc(100vh - 230px);background:var(--card);border:1px solid var(--border);border-radius:16px;box-shadow:0 24px 60px rgba(0,0,0,.55);display:flex;flex-direction:column;overflow:hidden;opacity:0;transform:translateY(12px) scale(.98);pointer-events:none;transition:opacity .22s ease,transform .22s ease}
.chatbot-panel.open{opacity:1;transform:none;pointer-events:auto}
.chatbot-head{display:flex;align-items:center;gap:12px;padding:14px 16px;border-bottom:1px solid var(--border);background:var(--card2)}
.chatbot-head img{width:36px;height:36px;border-radius:50%;object-fit:cover;border:2px solid var(--red)}
.chatbot-head-title{font-weight:600;color:#fff;font-size:.95rem}
.chatbot-head-sub{font-size:.72rem;color:#9a9a9a}
.chatbot-close{margin-left:auto;background:none;border:none;color:#aaa;cursor:pointer;width:44px;height:44px;min-width:44px;min-height:44px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.chatbot-close:hover{color:#fff}
.chatbot-log{flex:1;overflow-y:auto;padding:16px;display:flex;flex-direction:column;gap:10px}
.chatbot-msg{max-width:85%;padding:10px 13px;border-radius:14px;font-size:.86rem;line-height:1.5;white-space:pre-wrap;word-wrap:break-word}
.chatbot-msg.bot{background:var(--card2);color:var(--text);border:1px solid rgba(255,255,255,.05);border-bottom-left-radius:4px;align-self:flex-start}
.chatbot-msg.user{background:var(--red);color:#fff;border-bottom-right-radius:4px;align-self:flex-end}
.chatbot-msg a{color:#ff6b6b;text-decoration:underline}
.chatbot-typing{display:inline-flex;gap:4px}
.chatbot-typing span{width:6px;height:6px;border-radius:50%;background:#888;animation:chatbotDot 1.2s infinite ease-in-out}
.chatbot-typing span:nth-child(2){animation-delay:.15s}.chatbot-typing span:nth-child(3){animation-delay:.3s}
@keyframes chatbotDot{0%,80%,100%{opacity:.3;transform:translateY(0)}40%{opacity:1;transform:translateY(-3px)}}
.chatbot-suggestions{display:flex;flex-wrap:wrap;gap:6px;padding:0 16px 10px}
.chatbot-suggestions button{background:transparent;border:1px solid var(--border);color:var(--text);border-radius:999px;padding:6px 11px;font-size:.75rem;cursor:pointer;font-family:inherit}
.chatbot-suggestions button:hover{border-color:var(--red);color:#fff}
.chatbot-form{display:flex;gap:8px;padding:12px;border-top:1px solid var(--border)}
.chatbot-input{flex:1;background:var(--dark);border:1px solid rgba(255,255,255,.08);border-radius:10px;color:#fff;padding:12px;font-family:inherit;font-size:.86rem;line-height:1.3;resize:none;min-height:44px;max-height:90px}
.chatbot-input:focus{border-color:var(--red)}
.chatbot-input:focus-visible{outline:2px solid #ff4d4d;outline-offset:3px}
.chatbot-send{background:var(--red);border:none;color:#fff;border-radius:10px;width:44px;height:44px;min-width:44px;min-height:44px;cursor:pointer;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.chatbot-send:disabled{opacity:.5;cursor:not-allowed}
/* Bottom-left keeps clear of the WhatsApp button and language switcher on the right. Below 768px the site nav sits at the bottom (70px), so lift the chat above it. */
.chatbot-toggle .chat-ico-close{display:none}
.chatbot-toggle[aria-expanded="true"] .chat-ico-open{display:none}
.chatbot-toggle[aria-expanded="true"] .chat-ico-close{display:flex}
@media (max-width:960px){.chatbot-toggle{right:16px;bottom:148px;width:48px;height:48px;transition:opacity .25s ease,transform .25s ease}.chat-at-top .chatbot-toggle:not([aria-expanded="true"]){opacity:0;pointer-events:none;transform:scale(.8)}.chatbot-panel{right:16px;left:16px;width:auto;bottom:208px;height:calc(100vh - 280px);max-height:none}}
@media (prefers-reduced-motion:reduce){.chatbot-panel,.chatbot-toggle{transition:none}.chatbot-typing span{animation:none}}
</style>

<button class="chatbot-toggle" id="chatbotToggle" aria-label="Chat with Haythem's assistant" aria-expanded="false" aria-controls="chatbotPanel">
  <span class="chat-ico-open">{!! \App\Support\Icons::html('message', 22) !!}</span>
  <span class="chat-ico-close">{!! \App\Support\Icons::html('x', 22) !!}</span>
</button>

<div class="chatbot-panel" id="chatbotPanel" role="dialog" aria-label="Portfolio assistant" aria-hidden="true">
  <div class="chatbot-head">
    {{-- Loaded on open so a closed chat does not fetch the portrait on phones. --}}
    <img data-src="{{ asset('images/profile.webp') }}" alt="Portrait of Haythem Aljane" width="72" height="72">
    <div>
      <div class="chatbot-head-title">Ask about Haythem</div>
      <div class="chatbot-head-sub">AI assistant · prices, services and work</div>
    </div>
    <button class="chatbot-close" id="chatbotClose" aria-label="Close chat">{!! \App\Support\Icons::html('x', 18) !!}</button>
  </div>
  <div class="chatbot-log" id="chatbotLog" aria-live="polite">
    <div class="chatbot-msg bot">Hi! I can answer questions about Haythem's website packages and prices, his past work, or how to start a project. What would you like to know?</div>
  </div>
  <div class="chatbot-suggestions" id="chatbotSuggestions">
    <button type="button">How much does a website cost?</button>
    <button type="button">Show me his recent work</button>
    <button type="button">How do I start a project?</button>
  </div>
  <form class="chatbot-form" id="chatbotForm">
    <textarea class="chatbot-input" id="chatbotInput" rows="1" maxlength="{{ config('chatbot.max_message_length') }}" placeholder="Type your question…" aria-label="Your question"></textarea>
    <button class="chatbot-send" id="chatbotSend" type="submit" aria-label="Send">{!! \App\Support\Icons::html('send', 18) !!}</button>
  </form>
</div>

<script>
(() => {
  const toggle = document.getElementById('chatbotToggle');
  const panel = document.getElementById('chatbotPanel');
  const closeBtn = document.getElementById('chatbotClose');
  const log = document.getElementById('chatbotLog');
  // Phones: keep the bubble off the first screen (hero prices and stats), show it once the visitor scrolls.
  const atTop = () => document.body.classList.toggle('chat-at-top', scrollY < 320);
  atTop();
  addEventListener('scroll', atTop, { passive: true });
  const form = document.getElementById('chatbotForm');
  const input = document.getElementById('chatbotInput');
  const send = document.getElementById('chatbotSend');
  const suggestions = document.getElementById('chatbotSuggestions');
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
  const historyLimit = {{ (int) config('chatbot.history_limit') }};
  const history = [];
  let busy = false;

  function setOpen(open) {
    panel.classList.toggle('open', open);
    panel.setAttribute('aria-hidden', String(!open));
    toggle.setAttribute('aria-expanded', String(open));
    if (open) {
      const portrait = panel.querySelector('img[data-src]');
      if (portrait && !portrait.getAttribute('src')) portrait.src = portrait.dataset.src;
      setTimeout(() => input.focus(), 150);
    }
  }

  // Escape text, then turn URLs, emails, site paths and #sections into clickable links.
  // Trailing punctuation (". , ! ?") stays outside the link.
  function linkify(text) {
    const escaped = text.replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    return escaped
      .replace(/\bhttps?:\/\/[^\s<)]*[^\s<).,!?;:]/g, url => `<a href="${url}" target="_blank" rel="noopener noreferrer">${url}</a>`)
      .replace(/(^|[\s(])([\w.+-]+@[\w-]+(?:\.[\w-]+)+)/g, (m, pre, mail) => `${pre}<a href="mailto:${mail}">${mail}</a>`)
      .replace(/(^|[\s(])(\/(?:whatsapp|fiverr|cv|case-studies(?:\/[\w-]+)?|CV_Haythem_Aljane\.pdf|demos\/[\w\/-]*[\w\/]))(?![\w\/])/g, (m, pre, path) => {
        const external = path === '/whatsapp' || path === '/fiverr' || path.endsWith('.pdf');
        return `${pre}<a href="${path}"${external ? ' target="_blank" rel="noopener noreferrer"' : ''}>${path}</a>`;
      })
      .replace(/(^|[\s(])(#(?:contact|projects|pricing|services|process|why))\b/g, (m, pre, hash) => `${pre}<a href="${hash}">${hash}</a>`);
  }

  function addMessage(role, text) {
    const el = document.createElement('div');
    el.className = `chatbot-msg ${role === 'user' ? 'user' : 'bot'}`;
    el.innerHTML = linkify(text);
    log.appendChild(el);
    log.scrollTop = log.scrollHeight;
    return el;
  }

  async function ask(question) {
    question = question.trim();
    if (!question || busy) return;
    busy = true;
    send.disabled = true;
    suggestions.style.display = 'none';
    addMessage('user', question);
    input.value = '';
    input.style.height = '';

    const typing = document.createElement('div');
    typing.className = 'chatbot-msg bot';
    typing.innerHTML = '<span class="chatbot-typing"><span></span><span></span><span></span></span>';
    log.appendChild(typing);
    log.scrollTop = log.scrollHeight;

    let reply;
    try {
      const res = await fetch('{{ route('chat.reply') }}', {
        method: 'POST',
        headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf},
        body: JSON.stringify({message: question, history: history.slice(-historyLimit)}),
      });
      const data = await res.json().catch(() => ({}));
      reply = data.reply || data.message || 'Something went wrong. Please try again.';
      if (res.ok && !data.offline) {
        history.push({role: 'user', content: question}, {role: 'assistant', content: reply});
      }
    } catch (e) {
      reply = 'I could not connect. Please check your connection and try again.';
    }

    typing.remove();
    addMessage('bot', reply);
    busy = false;
    send.disabled = false;
    input.focus();
  }

  toggle.addEventListener('click', () => setOpen(!panel.classList.contains('open')));
  closeBtn.addEventListener('click', () => setOpen(false));
  document.addEventListener('keydown', e => { if (e.key === 'Escape' && panel.classList.contains('open')) setOpen(false); });
  form.addEventListener('submit', e => { e.preventDefault(); ask(input.value); });
  input.addEventListener('keydown', e => { if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); ask(input.value); } });
  input.addEventListener('input', () => { input.style.height = ''; input.style.height = Math.min(input.scrollHeight, 90) + 'px'; });
  suggestions.querySelectorAll('button').forEach(b => b.addEventListener('click', () => ask(b.textContent)));
  log.addEventListener('click', e => { if (e.target.matches('a[href^="#"]')) setOpen(false); });
})();
</script>
