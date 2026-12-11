<script>
// Shared by the homepage and the CV page: active link on scroll, reveal animations, navbar.
// The active tab is the section under the top of the viewport, just below the
// header. On phones the bar is at the bottom, so the probe stays near the top
// and a section with no tab (such as "why") does not hand the highlight to the next one.
function syncSectionNav(){
  const phone=window.matchMedia('(max-width:960px)').matches;
  const nav=document.querySelector('.leftnav');
  let line=24;
  if(!phone&&nav){
    const bottom=nav.getBoundingClientRect().bottom;
    if(bottom>0&&bottom<innerHeight*0.45)line=bottom+8;
  }
  const linked=new Set([...document.querySelectorAll('.nav-link[data-section]')].map(a=>a.dataset.section));
  let current=null;
  document.querySelectorAll('section[id]').forEach(s=>{
    if(s.getBoundingClientRect().top<=line&&linked.has(s.id))current=s.id;
  });
  if(!current)return;
  document.querySelectorAll('.nav-link[data-section]').forEach(a=>{
    a.classList.toggle('active',a.dataset.section===current);
  });
}
// On phones, the chat and WhatsApp floats cover the contact form and FAQ.
// Hide them while that section is on screen or a field in it is focused.
function syncContactChrome(){
  const contact=document.getElementById('contact');
  const phone=window.matchMedia('(max-width:960px)').matches;
  if(!contact||!phone){document.body.classList.remove('contact-clear');return;}
  const r=contact.getBoundingClientRect();
  const overlaps=r.top<innerHeight-72&&r.bottom>48;
  const focused=contact.contains(document.activeElement);
  document.body.classList.toggle('contact-clear',overlaps||focused);
}
function syncChrome(){syncSectionNav();syncContactChrome();}
addEventListener('scroll',syncChrome,{passive:true});
addEventListener('resize',syncChrome);
addEventListener('focusin',syncContactChrome);
addEventListener('focusout',()=>setTimeout(syncContactChrome,0));
syncChrome();
// Reveal on scroll. Elements that come into view together appear one after another;
// once shown, the reveal classes are removed so hover effects run without delay.
const revealObs=new IntersectionObserver(entries=>{
  entries.filter(x=>x.isIntersecting).forEach((x,i)=>{
    const el=x.target;
    revealObs.unobserve(el);
    if(el.classList.contains('reveal-stagger')){
      el.classList.add('visible');
      setTimeout(()=>el.classList.add('done'),700+el.children.length*90);
      return;
    }
    const delay=Math.min(i,6)*90;
    el.style.transitionDelay=delay+'ms';
    el.classList.add('visible');
    setTimeout(()=>{el.style.transitionDelay='';el.classList.remove('reveal','visible')},750+delay);
  });
},{threshold:.12});
document.querySelectorAll('.reveal-stagger').forEach(g=>[...g.children].forEach((c,i)=>c.style.setProperty('--i',Math.min(i,6))));
document.querySelectorAll('.reveal,.reveal-stagger').forEach(e=>revealObs.observe(e));
// Red underline under section titles.
const titleObs=new IntersectionObserver(entries=>{entries.forEach(x=>{if(x.isIntersecting){x.target.classList.add('inview');titleObs.unobserve(x.target)}})},{threshold:.6});
document.querySelectorAll('h2.section-title').forEach(t=>titleObs.observe(t));
// Reading progress bar.
(function(){
  if(window.matchMedia('(prefers-reduced-motion: reduce)').matches)return;
  const bar=document.createElement('div');
  bar.className='scroll-progress';bar.setAttribute('aria-hidden','true');
  document.body.appendChild(bar);
  let ticking=false;
  const paint=()=>{const max=document.documentElement.scrollHeight-innerHeight;bar.style.transform='scaleX('+(max>0?Math.min(1,scrollY/max):0)+')';ticking=false};
  addEventListener('scroll',()=>{if(!ticking){ticking=true;requestAnimationFrame(paint)}},{passive:true});
  addEventListener('resize',paint);paint();
})();
// MODERN NAVBAR FUNCTIONALITY
const navbar = document.querySelector('.leftnav');
const toggleBtn = document.querySelector('.nav-mob-toggle');
const navLinks = document.querySelector('.nav-links');
const navBottom = document.querySelector('.nav-bottom');

// Scroll effect
window.addEventListener('scroll', () => {
  if (window.scrollY > 50) {
    navbar.classList.add('scrolled');
  } else {
    navbar.classList.remove('scrolled');
  }
});

// Mobile menu toggle
if (toggleBtn) {
  toggleBtn.addEventListener('click', () => {
    toggleBtn.classList.toggle('active');
    navLinks.classList.toggle('active');
    if (navBottom) navBottom.classList.toggle('active');
  });

  // Close menu when clicking on a link
  document.querySelectorAll('.nav-link, .nav-social').forEach(link => {
    link.addEventListener('click', () => {
      toggleBtn.classList.remove('active');
      navLinks.classList.remove('active');
      if (navBottom) navBottom.classList.remove('active');
    });
  });
}

// Active link highlighting
document.querySelectorAll('.nav-link').forEach(link => {
  link.addEventListener('click', e => {
    const target = link.getAttribute('href');
    if (!target || !target.startsWith('#')) return; // links to other pages work normally
    e.preventDefault();
    document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
    link.classList.add('active');
    document.querySelector(target)?.scrollIntoView({ behavior: 'smooth' });
  });
});
</script>
