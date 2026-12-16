<style>
.sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}
:root{--red:#e50000;--red-dark:#b30000;--red-label:#ff4d4d;--black:#080808;--dark:#111;--card:#161616;--card2:#1c1c1c;--border:rgba(229,0,0,0.18);--text:#ddd;--muted:#a3a3a3;--white:#fff;--nav-w:80px;--nav-w-exp:260px}
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth}
img,svg{max-width:100%;display:block}
body{font-family:'Outfit',sans-serif;background:radial-gradient(circle at top,rgba(229,0,0,.07),transparent 28%),var(--black);color:var(--text);overflow-x:hidden;padding-top:70px}
::-webkit-scrollbar{width:3px}::-webkit-scrollbar-track{background:var(--black)}::-webkit-scrollbar-thumb{background:var(--red)}
a{text-decoration:none;color:inherit}
::selection{background:rgba(229,0,0,.35);color:#fff}

/* ===== TOP NAVBAR (MODERN) ===== */
.leftnav{
  position:fixed;top:0;left:0;right:0;
  height:70px;background:rgba(17,17,17,.88);border-bottom:1px solid var(--border);
  z-index:500;display:flex;align-items:center;justify-content:space-between;
  padding:0 70px;transition:all .3s ease;backdrop-filter:blur(16px);
  box-shadow:0 0 0 rgba(0,0,0,0); animation:navReveal .7s ease both;
}
.leftnav.scrolled{background:rgba(17,17,17,.96);box-shadow:0 8px 30px rgba(0,0,0,.18);border-bottom-color:rgba(229,0,0,.16)}
@keyframes navReveal { from { opacity:0; transform:translateY(-12px);} to { opacity:1; transform:translateY(0);} }

/* Logo area */
.nav-logo-wrap{
  display:flex;align-items:center;justify-content:flex-start;
  flex-shrink:0;position:relative;padding:0;border:0;background:none;
  line-height:0;transition:transform .3s ease;
}
.nav-logo-wrap:hover{transform:translateY(-1px)}
.nav-logo-img{width:76px;height:40px;object-fit:contain;flex-shrink:0;transition:all .3s;filter:drop-shadow(0 0 14px rgba(229,0,0,.2))}
.nav-logo-text{
  font-family:'Bebas Neue',sans-serif;font-size:.9rem;letter-spacing:.15em;
  color:var(--red);opacity:1;transition:opacity .3s;white-space:nowrap;margin-left:12px;
}

/* Nav links - horizontal */
.nav-links{flex:1;display:flex;gap:8px;justify-content:center;align-items:center;padding:0 24px}
.nav-link{
  display:flex;align-items:center;justify-content:center;gap:6px;
  padding:9px 16px;border-radius:14px;
  color:var(--muted);transition:all .25s ease;
  position:relative;overflow:hidden;cursor:pointer;
  white-space:nowrap;font-size:.8rem;letter-spacing:.05em;
  border:1px solid rgba(255,255,255,.04);
  background:rgba(255,255,255,.02);
  }
.nav-link i{font-size:.85rem;flex-shrink:0;transition:transform .25s ease,color .25s ease}
.nav-label{
  font-size:.8rem;letter-spacing:.05em;text-transform:uppercase;font-weight:600;
  opacity:1;transform:translateX(0);transition:all .3s;
}
.nav-link:hover,.nav-link.active{
  color:var(--white);
  background:linear-gradient(180deg,rgba(229,0,0,.18),rgba(229,0,0,.05));
  border-color:rgba(229,0,0,.22);
  transform:translateY(-1px);
  box-shadow:0 12px 26px rgba(229,0,0,.12), inset 0 1px 0 rgba(255,255,255,.08);
}
.nav-link:hover i,.nav-link.active i{color:var(--red);transform:translateY(-1px) scale(1.12)}
.nav-link::before{
  content:'';position:absolute;bottom:0;left:10%;right:10%;
  height:2px;background:var(--red);border-radius:999px;
  transform:scaleX(0);transition:transform .3s;transform-origin:center;
}
.nav-link:hover::before,.nav-link.active::before{transform:scaleX(1)}

/* Bottom socials - moved to right side */
.nav-bottom{
  display:flex;gap:10px;
  border-left:1px solid rgba(255,255,255,.05);
  padding-left:18px;
  margin-left:auto;
}
.nav-social{
  display:flex;align-items:center;gap:6px;
  padding:7px 12px;border-radius:12px;
  color:var(--white);transition:all .25s ease;cursor:pointer;
  white-space:nowrap;font-size:.75rem;border:1px solid rgba(255,255,255,.04);
  background:rgba(255,255,255,.02);
}
.nav-social i,.nav-social svg{font-size:.95rem;flex-shrink:0;color:var(--red-label);transition:transform .25s ease,color .25s ease}
.nav-social-label{
  font-size:.65rem;letter-spacing:.05em;text-transform:uppercase;
  opacity:1;transition:all .3s;
}
.nav-social:hover{
  color:var(--red);background:rgba(229,0,0,.08);border-color:rgba(229,0,0,.15);
  transform:translateY(-1px);box-shadow:0 10px 20px rgba(229,0,0,.08);
}
.nav-social:hover i{transform:translateY(-1px)}

/* Mobile menu button */
.nav-mob-toggle{
  display:none;position:relative;
  width:42px;height:42px;border-radius:10px;
  background:rgba(255,255,255,.02);border:1px solid rgba(255,255,255,.08);cursor:pointer;
  flex-direction:column;align-items:center;justify-content:center;gap:5px;
  color:var(--white);margin-left:auto;
}
.nav-mob-toggle span{width:20px;height:1.5px;background:currentColor;display:block;transition:.3s;border-radius:99px}
.nav-mob-toggle.active span:first-child{transform:translateY(6px) rotate(45deg)}
.nav-mob-toggle.active span:nth-child(2){opacity:0}
.nav-mob-toggle.active span:last-child{transform:translateY(-6px) rotate(-45deg)}

/* Responsive layout for all screen sizes */
@media(max-width:1440px){
  .leftnav{padding:0 54px}
  .hero{padding:100px 60px 80px}
  .hero-inner{gap:52px}
  .hero h1{font-size:clamp(4.2rem,6vw,7.4rem)}
}

@media(max-width:1200px){
  .leftnav{padding:0 14px}
  .nav-links{gap:2px;padding:0 8px;min-width:0}
  .nav-link{flex:0 0 42px;width:42px;padding:8px 6px;font-size:.75rem}
  .nav-label,.nav-social-label{display:none}
  .nav-bottom{gap:4px;padding-left:8px}
  .nav-social{padding:7px 8px}
  .hero{padding:100px 40px 80px}
  .hero-inner{gap:36px}
  .hero h1{font-size:clamp(3.7rem,6vw,6.5rem)}
  .about-grid,.contact-grid,.exp-grid{grid-template-columns:1fr;gap:48px}
  .projects-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
  .services-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
  .stats-grid{grid-template-columns:repeat(3,minmax(0,1fr))}
}

@media(max-width:1024px){
  .leftnav{padding:0 14px}
  .nav-links{gap:2px;padding:0 8px;min-width:0}
  .nav-link{flex:0 0 42px;width:42px;padding:8px 6px}
  .nav-label,.nav-social-label{display:none}
  .nav-bottom{gap:4px;padding-left:8px}
  .nav-social{padding:7px 8px}
  .hero{padding:96px 36px 70px}
  .hero-inner{gap:20px}
  .hero h1{font-size:clamp(3.4rem,7vw,5.8rem)}
  .hero-desc{max-width:480px}
  .hero-btns{gap:12px}
  .about-grid,.contact-grid,.exp-grid{grid-template-columns:1fr;gap:44px}
  .projects-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
  .services-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
  .stats-grid{grid-template-columns:repeat(3,minmax(0,1fr))}
}

@media(max-width:768px){
  body{padding-top:70px;padding-bottom:72px}
  .leftnav{padding:0 20px;justify-content:space-between}
  .nav-logo-wrap{display:none}
  .nav-links{display:none;position:absolute;top:70px;left:0;right:0;flex-direction:column;background:var(--dark);border-bottom:1px solid var(--border);gap:0;padding:10px 0;z-index:499}
  .nav-links.active{display:flex}
  .nav-link{padding:12px 20px;width:100%;border-radius:0}
  .nav-bottom{display:none;position:absolute;top:70px;left:0;right:0;border:none;padding:10px 20px 20px;border-bottom:1px solid var(--border);background:var(--dark);flex-direction:column;gap:8px;margin:0}
  .nav-bottom.active{display:flex}
  .nav-mob-toggle{display:flex!important;margin-left:auto}
  .nav-label,.nav-social-label{display:none}
  .nav-link,.nav-social{padding:10px 8px;min-width:52px}
  .nav-link i,.nav-social i{font-size:1.15rem}
  .nav-link::before{display:none}
  section{padding:80px 24px 70px}
  .hero{padding:80px 24px 70px}
  .hero-inner{flex-direction:column-reverse;gap:32px}
  .hero-content{text-align:center;display:flex;flex-direction:column;align-items:center}
  .hero-desc{max-width:100%}
  .hero-img-wrap{display:none}
  .about-grid,.exp-grid,.contact-grid{grid-template-columns:1fr}
  .projects-grid,.services-grid,.stats-grid,.leadership-grid,.certs-grid{grid-template-columns:1fr}
  .form-row{grid-template-columns:1fr}
  footer{flex-direction:column;text-align:center;padding:30px 24px}
  .footer-links{justify-content:center}
}

@media(max-width:560px){
  .leftnav{height:68px;padding:8px 6px}
  .nav-links,.nav-bottom{gap:4px}
  .nav-link,.nav-social{min-width:42px;padding:7px 4px;border-radius:9px}
  .nav-link i,.nav-social i{font-size:.88rem}
  .hero-tag{letter-spacing:.12em;padding:6px 10px}
  .hero h1{font-size:3rem}
  .hero-btns{width:100%}
  .hero-btns .btn{flex:1;justify-content:center;padding:12px 16px}
  .hero-stat h3,.hero-stat p.hero-stat-value{font-size:2.1rem}
  .section-title{font-size:2.3rem}
  .hero-stats{grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}
}

@media(max-width:420px){
  section{padding:70px 18px 60px}
  .hero{padding:72px 18px 60px}
  .hero h1{font-size:2.7rem}
  .hero-typed-wrap{font-size:1rem}
  .btn{padding:12px 14px;font-size:.78rem;letter-spacing:.06em}
  .hero-stat h3,.hero-stat p.hero-stat-value{font-size:1.9rem}
  .hero-stat p{font-size:.68rem;letter-spacing:.08em}
}

@media(max-width:320px){
  .leftnav{height:64px}
  .nav-link,.nav-social{min-width:38px;padding:6px 3px}
  .nav-link i,.nav-social i{font-size:.8rem}
  .hero h1{font-size:2.35rem}
  .hero-btns{flex-direction:column}
  .hero-btns .btn{width:100%}
}

@media(min-width:1201px){
  .leftnav{padding:0 28px;height:74px}
  .leftnav .nav-links{gap:6px;padding:0 8px}
  .nav-link{padding:10px 12px;border-radius:12px}
  .nav-social{padding:8px 10px}
  .nav-bottom{gap:8px;padding-left:12px}
  .hero{padding:110px 120px 90px}
  .hero-inner{gap:90px}
  .hero h1{font-size:clamp(5rem,6vw,8rem)}
  .hero-desc{max-width:680px}
  .hero-img-wrap{display:block}
  section{padding:70px 90px}
  .about-grid,.exp-grid,.contact-grid{gap:48px}
  .projects-grid{grid-template-columns:repeat(3,minmax(0,1fr))}
  .services-grid{grid-template-columns:repeat(3,minmax(0,1fr))}
  .stats-grid{grid-template-columns:repeat(4,minmax(0,1fr))}
  .project-card,.service-card,.lead-card{border-radius:18px}
  .project-card:hover{box-shadow:0 34px 70px rgba(0,0,0,.45),0 12px 40px rgba(229,0,0,.12);transform:translateY(-8px)}
  .nav-links{justify-content:center}
}
/* Social labels are the widest items. Icons only until the row has room. */
@media(min-width:1201px) and (max-width:1500px){
  .nav-logo-wrap{min-height:44px}
  .nav-social-label{display:none}
  .nav-social{padding:0 10px;justify-content:center}
  .nav-bottom{gap:4px;padding-left:10px}
}

/* ===== SECTIONS ===== */
section{padding:100px 70px;position:relative}
.portfolio-main{display:flex;flex-direction:column}
#pricing>.section-title{margin-bottom:22px}
.portfolio-main>section>.section-label,
.portfolio-main>section>.section-title,
.portfolio-main>section>.about-grid,
.portfolio-main>section>.exp-grid,
.portfolio-main>section>.projects-filter,
.portfolio-main>section>.projects-grid,
.portfolio-main>section>.services-grid,
.portfolio-main>section>.stats-grid,
.portfolio-main>section>.certs-grid,
.portfolio-main>section>.leadership-grid,
.portfolio-main>section>.contact-grid,
.portfolio-main>section>.cw-grid,
.portfolio-main>section>.other-work-title,
.portfolio-main>section>.case-links{max-width:1180px;margin-left:auto;margin-right:auto}
.portfolio-main>section>.section-title{margin-bottom:60px}
.section-label{font-size:.7rem;letter-spacing:.25em;text-transform:uppercase;color:var(--red-label);margin-bottom:12px;display:flex;align-items:center;gap:10px}
.section-label::before{content:'';width:30px;height:1px;background:var(--red)}
h2.section-title{font-family:'Bebas Neue',sans-serif;font-size:clamp(2.5rem,5vw,4.5rem);color:var(--white);line-height:1;margin-bottom:60px}
h2.section-title span{color:var(--red)}

/* ===== HERO ===== */
.hero{min-height:100vh;display:flex;align-items:center;padding:100px 70px 80px;overflow:hidden}
.hero-bg{position:absolute;inset:0;background:radial-gradient(ellipse at 70% 45%,rgba(229,0,0,.09) 0%,transparent 60%);pointer-events:none}
.hero-grid{position:absolute;inset:0;background-image:linear-gradient(rgba(229,0,0,.03) 1px,transparent 1px),linear-gradient(90deg,rgba(229,0,0,.03) 1px,transparent 1px);background-size:55px 55px;mask-image:radial-gradient(ellipse at center,black 20%,transparent 75%);pointer-events:none}
.hero-inner{position:relative;z-index:2;width:100%;display:flex;align-items:center;justify-content:space-between;gap:60px}
.hero-content{max-width:680px}
.hero-tag{display:inline-flex;align-items:center;gap:8px;font-size:.72rem;letter-spacing:.2em;text-transform:uppercase;color:var(--red-label);border:1px solid var(--border);padding:6px 16px;border-radius:2px;margin-bottom:28px;animation:fadeUp .7s ease both}
.hero-dot{width:7px;height:7px;background:var(--red);border-radius:50%;animation:pulse 1.5s infinite}
@keyframes pulse{0%,100%{opacity:1;transform:scale(1)}50%{opacity:.4;transform:scale(1.5)}}
.hero h1{font-family:'Bebas Neue',sans-serif;font-size:clamp(4.5rem,9vw,8.5rem);line-height:.92;color:var(--white);animation:fadeUp .7s .1s ease both}
.hero h1 .red{color:var(--red)}
.hero-typed-wrap{font-size:1.15rem;color:var(--muted);margin:22px 0 14px;animation:fadeUp .7s .15s ease both;min-height:1.8rem}
.hero-typed-wrap span{color:var(--white);font-weight:600}
.cursor-blink{color:var(--red);animation:blink .7s infinite}
@keyframes blink{0%,100%{opacity:1}50%{opacity:0}}
.hero-desc{font-size:1rem;color:var(--muted);line-height:1.8;max-width:500px;margin-bottom:42px;animation:fadeUp .7s .2s ease both}
.hero-btns{display:flex;gap:16px;flex-wrap:wrap;animation:fadeUp .7s .25s ease both}
.btn{display:inline-flex;align-items:center;gap:10px;min-height:44px;padding:14px 32px;font-size:.85rem;letter-spacing:.08em;font-weight:600;border-radius:12px;transition:.3s;cursor:pointer;border:none;font-family:'Outfit',sans-serif}
.btn-primary{background:linear-gradient(135deg,var(--red),#ff2d2d);color:var(--white);box-shadow:0 18px 28px rgba(229,0,0,.25)}
.btn-primary:hover{background:linear-gradient(135deg,#ff2d2d,#d10000);transform:translateY(-2px);box-shadow:0 22px 36px rgba(229,0,0,.33)}
#sendBtn.btn-primary,#sendBtn.btn-primary:hover{background:#e50000;box-shadow:none}
.btn-outline{background:rgba(255,255,255,.02);color:var(--white);border:1px solid rgba(255,255,255,.18)}
.btn-outline:hover{border-color:var(--red);color:var(--red);transform:translateY(-2px)}
.hero-stats{display:flex;gap:40px;margin-top:50px;animation:fadeUp .7s .3s ease both;flex-wrap:wrap}
.hero-stat h3,.hero-stat p.hero-stat-value{font-family:'Bebas Neue',sans-serif;font-size:2.8rem;color:var(--red);line-height:1;margin:0;text-transform:none;letter-spacing:.02em}
.hero-stat p{font-size:.75rem;color:var(--muted);text-transform:uppercase;letter-spacing:.1em;margin-top:4px}
.hero-img-wrap{flex-shrink:0;animation:fadeUp .7s .35s ease both}
.hero-img-ring{width:320px;height:320px;border-radius:50%;border:2px solid var(--border);display:flex;align-items:center;justify-content:center;position:relative;animation:spin 20s linear infinite}
@keyframes spin{to{transform:rotate(360deg)}}
.hero-img-ring::before{content:'AH';position:absolute;top:-1px;right:60px;font-family:'Bebas Neue',sans-serif;font-size:.85rem;color:var(--red);letter-spacing:.1em;background:var(--black);padding:0 6px}
/* The ring (border and AH mark) spins. The portrait counter-rotates so it stays upright. */
.hero-avatar{width:268px;height:268px;border-radius:50%;object-fit:cover;border:3px solid rgba(229,0,0,.25);box-shadow:0 0 60px rgba(229,0,0,.12);display:block;animation:spin 20s linear infinite reverse}
.hero-scroll{position:absolute;bottom:36px;left:50%;transform:translateX(-50%);display:flex;flex-direction:column;align-items:center;gap:8px;color:var(--muted);font-size:.65rem;letter-spacing:.15em;text-transform:uppercase}
.hero-scroll-line{width:1px;height:44px;background:linear-gradient(to bottom,var(--red),transparent);animation:scrollLine 1.5s ease infinite}
@keyframes scrollLine{0%{transform:scaleY(0);transform-origin:top}50%{transform:scaleY(1);transform-origin:top}51%{transform:scaleY(1);transform-origin:bottom}100%{transform:scaleY(0);transform-origin:bottom}}

/* ===== ABOUT ===== */
.about{background:var(--dark)}
.about-grid{display:grid;grid-template-columns:1fr 1fr;gap:80px;align-items:start}
.about-text p{font-size:1rem;color:var(--muted);line-height:1.9;margin-bottom:20px}
.about-text p strong{color:var(--text)}
.about-info-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-top:32px}
.about-info-item{padding:16px 20px;background:var(--card);border:1px solid rgba(255,255,255,.05);border-radius:4px}
.about-info-item .label{font-size:.65rem;letter-spacing:.15em;text-transform:uppercase;color:var(--red);margin-bottom:4px}
.about-info-item .value{font-size:.88rem;color:var(--white);font-weight:500}
.skills-title{font-size:.75rem;letter-spacing:.15em;text-transform:uppercase;color:var(--muted);margin-bottom:28px}
.skill-groups{display:grid;gap:12px}
.skill-group{padding:15px 18px;background:var(--card);border:1px solid rgba(255,255,255,.05);border-radius:4px}
.skill-group h3{font-size:.86rem;color:var(--white);font-weight:600;margin-bottom:5px}
.skill-group p{font-size:.77rem;line-height:1.6;color:var(--muted);margin:0}
.skill-bar-wrap{margin-bottom:22px}
.skill-bar-top{display:flex;justify-content:space-between;margin-bottom:8px}
.skill-name{font-size:.85rem;font-weight:500;color:var(--text)}
.skill-pct{font-size:.8rem;color:var(--red);font-weight:600}
.skill-track{height:3px;background:rgba(255,255,255,.07);border-radius:2px;overflow:hidden}
.skill-fill{height:100%;background:var(--red);border-radius:2px;width:0;transition:width 1.2s cubic-bezier(.4,0,.2,1)}
.tech-tags{display:flex;flex-wrap:wrap;gap:8px;margin-top:32px}
.tech-tag{font-size:.7rem;letter-spacing:.06em;text-transform:uppercase;color:var(--muted);border:1px solid rgba(255,255,255,.08);padding:5px 12px;border-radius:2px;transition:.3s}
.tech-tag:hover{border-color:var(--red);color:var(--red)}

/* ===== EXPERIENCE ===== */
.experience{background:var(--black)}
.exp-grid{display:grid;grid-template-columns:1fr 1fr;gap:60px}
.exp-col-title{font-size:.7rem;letter-spacing:.2em;text-transform:uppercase;color:var(--red);display:flex;align-items:center;gap:10px;margin-bottom:36px}
.exp-col-title::before{content:'';width:20px;height:1px;background:var(--red)}
.timeline{position:relative;padding-left:28px}
.timeline::before{content:'';position:absolute;left:0;top:8px;bottom:0;width:1px;background:linear-gradient(to bottom,var(--red),rgba(229,0,0,.05))}
.timeline-item{position:relative;margin-bottom:34px}
.timeline-item::before{content:'';position:absolute;left:-32px;top:6px;width:9px;height:9px;background:var(--red);border-radius:50%;box-shadow:0 0 0 3px rgba(229,0,0,.15)}
.tl-date{font-size:.68rem;color:var(--red);letter-spacing:.1em;text-transform:uppercase;margin-bottom:5px}
.tl-title{font-size:.95rem;font-weight:600;color:var(--white);margin-bottom:4px}
.tl-org{font-size:.8rem;color:var(--muted);margin-bottom:8px}
.tl-desc{font-size:.82rem;color:var(--muted);line-height:1.7}

/* ===== PROJECTS ===== */
.projects{background:var(--dark)}
.projects-filter{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:48px}
.filter-btn{min-height:44px;padding:8px 20px;font-size:.73rem;letter-spacing:.08em;text-transform:uppercase;border:1px solid rgba(255,255,255,.1);border-radius:2px;cursor:pointer;transition:.3s;background:transparent;color:var(--muted);font-family:'Outfit',sans-serif}
.filter-btn.active,.filter-btn:hover{border-color:var(--red-label);color:var(--red-label)}
.projects-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:22px}
.project-card{background:linear-gradient(180deg,rgba(22,22,22,.98),rgba(17,17,17,.96));border:1px solid rgba(255,255,255,.06);border-radius:18px;overflow:hidden;transition:.4s;box-shadow:0 18px 40px rgba(0,0,0,.14)}
.project-card:hover{transform:translateY(-6px);border-color:rgba(229,0,0,.45);box-shadow:0 24px 60px rgba(0,0,0,.35),0 10px 36px rgba(229,0,0,.12)}
.project-card.hidden{display:none}
.project-thumb{height:170px;background:linear-gradient(135deg,#191919 0%,#222 100%);display:flex;align-items:center;justify-content:center;position:relative;overflow:hidden}
.project-thumb img{transition:transform .6s ease}
.project-card:hover .project-thumb img{transform:scale(1.06)}
/* Projects in one sideways row: native scroll-snap, swipe on phones, arrows on desktop. */
.proj-row-bar{max-width:1180px;margin:-28px auto 14px;display:flex;align-items:center;justify-content:flex-end;gap:14px}
.proj-row-count{font-size:.75rem;letter-spacing:.1em;color:var(--muted);font-variant-numeric:tabular-nums;white-space:nowrap}
.proj-row-track{position:relative;flex:0 1 160px;height:2px;background:rgba(255,255,255,.08);border-radius:2px;overflow:hidden}
.proj-row-thumb{position:absolute;top:0;bottom:0;inset-inline-start:0;width:30%;background:var(--red);border-radius:2px;transition:inset-inline-start .15s linear,width .2s}
.row-arrow{width:44px;height:44px;border-radius:50%;border:1px solid rgba(255,255,255,.14);background:rgba(255,255,255,.03);color:var(--white);cursor:pointer;display:inline-flex;align-items:center;justify-content:center;transition:border-color .25s,background .25s,color .25s,opacity .25s,transform .25s}
.row-arrow:hover:not(:disabled){border-color:var(--red);background:rgba(229,0,0,.12);color:var(--red);transform:scale(1.06)}
.row-arrow:disabled{opacity:.3;cursor:default}
.row-arrow:focus-visible,.projects-row:focus-visible{outline:2px solid #fff;outline-offset:3px}
/* The edge fade sits on the wrapper: changing a class on the scrolling row itself
   makes Chrome re-snap and cancels arrow-button scrolling. No custom properties here
   either: the row would inherit them and re-snap too. */
.proj-row-wrap{max-width:1180px;margin:-12px auto -30px;
  -webkit-mask-image:linear-gradient(to right,transparent 0,#000 56px,#000 calc(100% - 56px),transparent 100%);
  mask-image:linear-gradient(to right,transparent 0,#000 56px,#000 calc(100% - 56px),transparent 100%)}
.proj-row-wrap.at-start{-webkit-mask-image:linear-gradient(to right,#000 calc(100% - 56px),transparent 100%);mask-image:linear-gradient(to right,#000 calc(100% - 56px),transparent 100%)}
.proj-row-wrap.at-end{-webkit-mask-image:linear-gradient(to right,transparent 0,#000 56px);mask-image:linear-gradient(to right,transparent 0,#000 56px)}
.proj-row-wrap.at-start.at-end{-webkit-mask-image:none;mask-image:none}
.projects-row{display:flex;gap:22px;overflow-x:auto;overscroll-behavior-x:contain;scroll-snap-type:x mandatory;scrollbar-width:none;padding:12px 2px 30px;margin:0 -2px}
.projects-row::-webkit-scrollbar{display:none}
.projects-row>.project-card{flex:0 0 calc((100% - 66px) / 3.35);min-width:0;scroll-snap-align:start}
.projects-row img{-webkit-user-drag:none;user-select:none}
.projects-row.dragging{scroll-snap-type:none;cursor:grabbing;user-select:none}
.projects-row.dragging .project-card{pointer-events:none}
@media(max-width:1200px){.projects-row>.project-card{flex-basis:calc((100% - 44px) / 2.3)}}
@media(max-width:768px){
  .proj-row-bar{margin:-30px 0 12px;justify-content:space-between}
  .proj-row-track{flex:1 1 auto}
  .row-arrow{display:none}
  .projects-row{gap:14px}
  .projects-row>.project-card{flex-basis:82%}
}
.project-visual{position:absolute;inset:0;overflow:hidden;display:flex;align-items:flex-end;padding:22px;background:linear-gradient(135deg,#241010,#101010 58%,#351010)}
.project-visual::before,.project-visual::after{content:'';position:absolute;border:1px solid rgba(255,255,255,.12);transform:rotate(-18deg);border-radius:14px}
.project-visual::before{width:180px;height:120px;right:-35px;top:-28px;background:rgba(229,0,0,.14);box-shadow:-28px 28px 0 rgba(255,255,255,.04)}
.project-visual::after{width:120px;height:80px;left:-34px;bottom:-28px;background:rgba(255,255,255,.04)}
.project-visual-label{position:relative;z-index:1;max-width:72%;font-size:.72rem;line-height:1.3;letter-spacing:.13em;text-transform:uppercase;color:rgba(255,255,255,.86);font-weight:600}
.project-visual.ai{background:linear-gradient(135deg,#17112d,#101018 58%,#241044)}
.project-visual.design{background:linear-gradient(135deg,#2b1515,#111 58%,#51200f)}
.project-visual.wordpress{background:linear-gradient(135deg,#101e2b,#101010 58%,#123d4a)}
.project-thumb-icon{font-size:2.5rem;color:rgba(229,0,0,.28)}
.project-thumb-label{position:absolute;top:12px;right:12px;font-size:.6rem;letter-spacing:.12em;text-transform:uppercase;padding:4px 10px;border-radius:999px;background:rgba(229,0,0,.12);color:var(--red);border:1px solid rgba(229,0,0,.25)}
.project-body{padding:24px}
.project-title{font-size:1rem;font-weight:600;color:var(--white);margin-bottom:8px}
.project-desc{font-size:.82rem;color:var(--muted);line-height:1.7;margin-bottom:16px}
.project-tech{display:flex;flex-wrap:wrap;gap:6px;margin-bottom:14px}
.project-tech span{font-size:.62rem;padding:3px 8px;border-radius:999px;background:rgba(229,0,0,.07);color:var(--red);border:1px solid rgba(229,0,0,.15);letter-spacing:.05em;text-transform:uppercase}
.project-links{display:flex;flex-wrap:wrap;gap:10px}
.project-link{font-size:.75rem;color:var(--red-label);letter-spacing:.08em;text-transform:uppercase;display:inline-flex;align-items:center;min-height:44px;gap:6px;transition:gap .3s}
.project-link:hover{gap:10px}
.resume-card{display:flex;align-items:center;justify-content:space-between;gap:28px;padding:28px 32px;background:linear-gradient(120deg,rgba(229,0,0,.12),rgba(255,255,255,.03));border:1px solid rgba(229,0,0,.2);border-radius:18px}
.resume-card h3{font-size:1.35rem;color:var(--white);margin-bottom:8px}
.resume-card p{color:var(--muted);font-size:.88rem;line-height:1.6}
@media(max-width:640px){.resume-card{align-items:flex-start;flex-direction:column;padding:24px}}

/* ===== CERTIFICATES ===== */
.certs{background:var(--black)}
.cert-intro{max-width:620px;color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:30px}
.cert-gallery{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;margin-top:10px}
.cert-gallery-card{background:var(--card);border:1px solid rgba(255,255,255,.07);border-radius:12px;overflow:hidden;transition:.3s}
.cert-gallery-card:hover{border-color:rgba(229,0,0,.45);transform:translateY(-3px)}
.cert-gallery-card img{width:100%;height:180px;object-fit:cover;background:#f4f4f4}
.cert-gallery-card.document{min-height:180px;display:flex;align-items:flex-end;background:linear-gradient(145deg,#1d1111,#161616)}
.cert-gallery-card.document .cert-gallery-body{width:100%}
.cert-gallery-body{padding:17px}
.cert-gallery-title{font-size:.84rem;font-weight:600;color:var(--white);margin-bottom:8px}
.cert-gallery-link{font-size:.68rem;color:var(--red);letter-spacing:.1em;text-transform:uppercase}
@media(max-width:900px){.cert-gallery{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:560px){.cert-gallery{grid-template-columns:1fr}}

/* ===== LEADERSHIP ===== */
.leadership{background:var(--dark)}
.leadership-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:18px}
.lead-card{padding:26px;background:var(--card);border:1px solid rgba(255,255,255,.05);border-radius:4px;transition:.3s;position:relative;overflow:hidden}
.lead-card::before{content:'';position:absolute;top:0;left:0;width:3px;height:0;background:var(--red);transition:height .4s}
.lead-card:hover::before{height:100%}
.lead-card:hover{border-color:var(--border);transform:translateY(-4px)}
.lead-org{font-size:.68rem;letter-spacing:.15em;text-transform:uppercase;color:var(--red);margin-bottom:10px}
.lead-role{font-size:.97rem;font-weight:600;color:var(--white);margin-bottom:10px;line-height:1.4}
.lead-desc{font-size:.81rem;color:var(--muted);line-height:1.7}

/* ===== CONTACT ===== */
.hire{margin:26px 0 30px;padding:22px;background:var(--card);border:1px solid var(--border);border-radius:10px}
.hire-head{display:flex;align-items:center;gap:10px;margin-bottom:6px;font-family:'Bebas Neue',sans-serif;font-size:1.5rem;letter-spacing:.04em}
.hire-head .dot{width:9px;height:9px;border-radius:50%;background:#2ecc71;box-shadow:0 0 0 4px rgba(46,204,113,.18)}
.hire p{color:var(--muted);font-size:.86rem;margin-bottom:16px}
.hire-links{display:flex;flex-wrap:wrap;gap:10px}
.hire-link{display:inline-flex;align-items:center;gap:9px;padding:10px 16px;border-radius:6px;background:var(--card2);border:1px solid rgba(255,255,255,.08);color:var(--white);font-size:.84rem;font-weight:500;transition:.25s}
.hire-link i{color:var(--red);font-size:1rem}
.hire-link:hover{border-color:var(--red);transform:translateY(-2px);box-shadow:0 10px 24px rgba(229,0,0,.18)}
.hire-link.primary{background:linear-gradient(135deg,var(--red),#ff2d2d);border-color:transparent}
.hire-link.primary i{color:var(--white)}
.contact{background:var(--black)}
.contact-grid{display:grid;grid-template-columns:1fr 1.4fr;gap:80px}
.contact-intro{font-size:1rem;color:var(--muted);line-height:1.8;margin-bottom:36px}
.contact-item{display:flex;align-items:center;gap:16px;margin-bottom:18px;padding:16px 22px;background:var(--card);border:1px solid rgba(255,255,255,.05);border-radius:4px;transition:.3s}
.contact-item:hover{border-color:var(--border)}
.contact-item-icon{width:44px;height:44px;background:rgba(229,0,0,.1);border-radius:4px;display:flex;align-items:center;justify-content:center;color:var(--red-label);flex-shrink:0}
.contact-item-label{font-size:.65rem;letter-spacing:.15em;text-transform:uppercase;color:var(--muted);margin-bottom:3px}
.contact-item-value{font-size:.88rem;color:var(--white);font-weight:500}
.contact-item-value a{display:inline-flex;align-items:center;min-height:44px;padding:8px 0}
.contact-socials{display:flex;gap:10px;margin-top:28px}
.social-link{width:44px;height:44px;background:var(--card);border:1px solid rgba(255,255,255,.07);border-radius:4px;display:flex;align-items:center;justify-content:center;color:var(--muted);transition:.3s;font-size:.88rem}
.social-link:hover{background:var(--red);color:var(--white);border-color:var(--red);transform:translateY(-3px)}
.contact-form{display:flex;flex-direction:column;gap:16px}
.form-group{display:flex;flex-direction:column;gap:7px}
.form-label{font-size:.68rem;letter-spacing:.12em;text-transform:uppercase;color:var(--muted)}
.form-input,.form-textarea{background:var(--card);border:1px solid rgba(255,255,255,.07);border-radius:4px;padding:13px 16px;color:var(--white);font-family:'Outfit',sans-serif;font-size:.9rem;transition:.3s;outline:none}
.form-input:focus,.form-textarea:focus{border-color:var(--red);box-shadow:0 0 0 3px rgba(229,0,0,.09)}
.form-input:focus-visible,.form-textarea:focus-visible{outline:2px solid #ff4d4d;outline-offset:3px}
.form-textarea{resize:vertical;min-height:130px}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px}

/* ===== SERVICES ===== */
.services{background:var(--black)}
.services-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:22px}
.service-card{padding:32px;background:var(--card);border:1px solid rgba(255,255,255,.05);border-radius:4px;transition:.3s}
.service-card:hover{border-color:var(--border);transform:translateY(-4px)}
.service-card i,.service-card>svg{font-size:2rem;width:32px;height:32px;color:var(--red);margin-bottom:16px}
.service-card h3{color:var(--white);font-size:1.05rem;margin-bottom:10px}
.service-card p{color:var(--muted);font-size:.85rem;line-height:1.7}
.step-num{display:inline-flex;align-items:center;justify-content:center;width:40px;height:40px;border-radius:50%;background:rgba(229,0,0,.12);color:var(--red);font-weight:700;font-size:1.1rem;margin-bottom:16px}
.why-cv{margin-top:28px;color:var(--muted);font-size:.92rem}
.why-cv a{display:inline-flex;align-items:center;min-height:44px;padding:0 2px;color:var(--red-label);font-weight:600;text-decoration:none}
.why-cv a:hover{text-decoration:underline}

/* ===== STATS ===== */
.stats-section{background:rgba(229,0,0,.03);padding:80px 70px}
.stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:40px;text-align:center}
.stat-item h3{font-family:'Bebas Neue',sans-serif;font-size:3rem;color:var(--red);line-height:1}
.stat-item p{color:var(--muted);font-size:.8rem;text-transform:uppercase;letter-spacing:.1em;margin-top:8px}

/* ===== MODAL ===== */
.modal{position:fixed;inset:0;background:rgba(0,0,0,.85);z-index:2000;display:flex;align-items:center;justify-content:center;padding:24px;opacity:0;pointer-events:none;transition:opacity .3s}
.modal.open{opacity:1;pointer-events:all}
.modal-box{background:var(--card);border:1px solid var(--border);border-radius:6px;max-width:560px;width:100%;padding:36px;position:relative;max-height:90vh;overflow-y:auto}
.modal-close{position:absolute;top:16px;right:16px;background:none;border:1px solid rgba(255,255,255,.15);color:var(--muted);width:44px;height:44px;border-radius:4px;cursor:pointer;font-size:1rem;display:flex;align-items:center;justify-content:center}
.modal-close:hover{color:var(--red);border-color:var(--red)}
.modal-box h3{font-family:'Bebas Neue',sans-serif;font-size:2rem;color:var(--white);margin-bottom:12px}
.modal-box p{color:var(--muted);line-height:1.8;margin-bottom:16px;font-size:.9rem}
.modal-tech{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:20px}
.modal-tech span{font-size:.65rem;padding:4px 10px;background:rgba(229,0,0,.08);color:var(--red);border:1px solid var(--border);text-transform:uppercase}
.modal-links{display:flex;gap:12px;flex-wrap:wrap}

/* ===== FOOTER ===== */
footer{background:var(--dark);border-top:1px solid var(--border);padding:36px 70px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:18px}
.footer-logo img{height:36px;opacity:.75}
.footer-copy{font-size:.76rem;color:var(--muted);text-align:center}
.footer-copy span{color:var(--red)}
.footer-links{display:flex;gap:22px}
.case-links{display:flex;flex-wrap:wrap;align-items:center;gap:8px 10px;margin:-6px 0 22px;font-size:.85rem;color:var(--muted)}
.case-links a{display:inline-flex;align-items:center;min-height:44px;border:1px solid var(--border);border-radius:999px;padding:0 14px;color:#ddd;transition:border-color .2s,color .2s}
.case-links a:hover{border-color:var(--red);color:#fff}
.case-links a.all{border-color:var(--red);color:#fff}
.footer-links a{display:inline-flex;align-items:center;justify-content:center;min-width:44px;min-height:44px;padding:0 8px;font-size:.68rem;letter-spacing:.12em;text-transform:uppercase;color:var(--muted);transition:color .3s}
.footer-links a:hover{color:var(--red)}
/* Keep the footer and contact column inside small phone screens */
.footer-links{flex-wrap:wrap;justify-content:center;gap:10px 22px}
.footer-copy,.footer-links{max-width:100%}
.contact-grid>*,.contact-item>*{min-width:0}
.contact-item-value{overflow-wrap:anywhere}
.contact-socials{flex-wrap:wrap}

/* ===== ANIMATIONS ===== */
@keyframes fadeUp{from{opacity:0;transform:translateY(28px)}to{opacity:1;transform:translateY(0)}}
.reveal{opacity:0;transform:translateY(36px);transition:opacity .7s ease,transform .7s ease}
.reveal.visible{opacity:1;transform:translateY(0)}
/* Cards inside a grid slide in one after another (--i is set by site-nav-script). */
.reveal-stagger>*{opacity:0;transform:translateY(28px);transition:opacity .6s ease,transform .6s ease,border-color .3s,box-shadow .3s;transition-delay:calc(var(--i,0) * 90ms)}
.reveal-stagger.visible>*{opacity:1;transform:translateY(0)}
.reveal-stagger.done>*{transition-delay:0s}
.reveal-stagger.done>.service-card:hover{transform:translateY(-4px)}
.service-card:hover{border-color:rgba(229,0,0,.4);box-shadow:0 18px 40px rgba(0,0,0,.3)}
.service-card i,.service-card>svg,.service-card .step-num{transition:transform .3s ease}
.service-card:hover i,.service-card:hover>svg,.service-card:hover .step-num{transform:scale(1.12)}
/* Red line under each section title draws in when the title scrolls into view. */
h2.section-title::after{content:'';display:block;width:64px;height:3px;margin-top:16px;background:var(--red);border-radius:2px;transform:scaleX(0);transform-origin:left;transition:transform .8s cubic-bezier(.2,.7,.2,1) .15s}
h2.section-title.inview::after{transform:scaleX(1)}
/* Light sweep across buttons on hover. */
.btn{position:relative;overflow:hidden}
.btn::after{content:'';position:absolute;top:0;left:-75%;width:50%;height:100%;background:linear-gradient(100deg,transparent,rgba(255,255,255,.22),transparent);transform:skewX(-20deg);pointer-events:none;transition:left .6s ease}
.btn:hover::after{left:130%}
/* Reading progress bar at the top of the page. */
.scroll-progress{position:fixed;top:0;left:0;right:0;height:3px;z-index:1001;background:linear-gradient(90deg,var(--red-dark),var(--red),#ff4d4d);transform:scaleX(0);transform-origin:left;pointer-events:none;box-shadow:0 0 12px rgba(229,0,0,.5)}
.swipe-hint{display:none;align-items:center;gap:8px;margin:-36px 0 16px;font-size:.7rem;letter-spacing:.14em;text-transform:uppercase;color:var(--muted)}
.swipe-hint i,.swipe-hint svg{color:var(--red-label);font-size:.8rem;width:14px;height:14px;animation:nudge 1.6s ease-in-out infinite}
@media(max-width:768px){
  /* Phones: "How it works" and "Why work with me" become swipe rows instead of tall stacks. */
  .services-grid.phone-swipe{display:flex;gap:14px;overflow-x:auto;scroll-snap-type:x mandatory;overscroll-behavior-x:contain;scrollbar-width:none;padding:6px 2px 18px;margin:-6px -2px -18px;
    -webkit-mask-image:linear-gradient(to right,#000 calc(100% - 22px),transparent);mask-image:linear-gradient(to right,#000 calc(100% - 22px),transparent)}
  .services-grid.phone-swipe::-webkit-scrollbar{display:none}
  .services-grid.phone-swipe>*{flex:0 0 80%;scroll-snap-align:start;padding:26px}
  .swipe-hint{display:flex}
}
@keyframes nudge{0%,100%{transform:translateX(0)}50%{transform:translateX(5px)}}
/* Conversion: price proof line in the hero, WhatsApp as the main action, form note. */
.hero-proof{display:flex;flex-wrap:wrap;gap:8px;margin:0 0 18px;animation:fadeUp .7s .18s ease both}
.hero-proof span{border:1px solid rgba(229,0,0,.45);background:rgba(229,0,0,.08);color:#fff;border-radius:999px;padding:5px 12px;font-size:.85rem;font-weight:600;white-space:nowrap}
.hero-desc{margin-bottom:32px}
.btn-wa{background:#25d366;color:#08130c;box-shadow:0 14px 26px rgba(37,211,102,.18)}
.btn-wa:hover{background:#1ebe5b;transform:translateY(-2px)}
.other-work-title{font-family:'Bebas Neue',sans-serif;font-size:1.6rem;letter-spacing:.04em;color:var(--white);font-weight:400;margin:46px 0 10px}
.send-row{display:flex;flex-wrap:wrap;gap:12px;align-items:center}
.form-note{color:#e6e6e6;font-size:.88rem;margin:0}
@media(max-width:768px){.hero-proof{justify-content:center}.send-row .btn{flex:1 1 auto;justify-content:center}}
@media(max-width:560px){.hero-btns{flex-direction:column}.hero-btns .btn{width:100%;justify-content:center}.hero-stats{padding:0 40px}}
@media(prefers-reduced-motion:reduce){
  html{scroll-behavior:auto}
  *,*::before,*::after{animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important;transition-delay:0s!important}
  .reveal,.reveal-stagger>*{opacity:1!important;transform:none!important}
  h2.section-title::after{transform:none}
  .btn::after,.scroll-progress{display:none}
  .hero-img-ring,.hero-avatar{animation:none}
}

/* ===== MOBILE ===== */
@media(max-width:960px){
  body{padding-left:0;padding-bottom:70px}
  .leftnav{
    position:fixed;left:0;right:0;bottom:0;top:auto;width:100%;height:72px;
    flex-direction:row;justify-content:space-between;align-items:center;
    padding:8px 4px; border-right:none; border-top:1px solid var(--border); border-bottom:none;
    background:rgba(17,17,17,.96);overflow:hidden;transition:all .3s ease;box-shadow:0 -8px 26px rgba(0,0,0,.18);
  }
  .leftnav:hover{width:100%}
  .nav-logo-wrap{display:none}
  .leftnav .nav-links { margin-left: auto; margin-right: auto; }
  .nav-links{
    display:flex!important;flex:1;flex-direction:row;align-items:center;justify-content:space-between;
    gap:0;position:static;width:100%;min-width:0;padding:0 2px;background:transparent;border:none;
    overflow-x:auto;scrollbar-width:none;
  }
  .nav-links::-webkit-scrollbar{display:none}
  .nav-label,.nav-social-label{display:none}
  .nav-link{
    display:flex;align-items:center;justify-content:center;
    flex:0 0 42px;padding:8px 6px;border-radius:14px;width:42px;line-height:1;
    border:1px solid rgba(255,255,255,.04);
    background:rgba(255,255,255,.02);
  }
  .nav-link i,.nav-social i{font-size:1.2rem;transition:transform .25s ease,color .25s ease}
  .nav-link:hover i,.nav-social:hover i{transform:scale(1.15);color:var(--red)}
  .nav-link::before{display:none}
  .nav-bottom{display:none!important}
  .nav-mob-toggle{display:none!important}

  section{padding:80px 24px 70px}
  .hero{padding:80px 24px 70px}
  .hero-inner{flex-direction:column-reverse;gap:32px}
  .hero-content{text-align:center;display:flex;flex-direction:column;align-items:center}
  .hero-desc{max-width:100%}
  .hero-stats{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px 20px;justify-items:center;width:100%}
  .hero-stat{min-width:0}
  .hero-img-wrap{display:none}
  .about-grid,.exp-grid,.contact-grid,.about-info-grid{grid-template-columns:1fr}
  .services-grid,.projects-grid,.stats-grid,.leadership-grid,.certs-grid{grid-template-columns:1fr}
  .form-row{grid-template-columns:1fr}
  footer{flex-direction:column;text-align:center;padding:30px 24px}
  .footer-links{justify-content:center}
}

@media(max-width:480px){
  .leftnav{height:68px;padding:8px 6px}
  .nav-links{gap:0}
  .nav-link{flex-basis:42px;width:42px;padding:7px 4px;border-radius:9px}
  .nav-link i,.nav-social i{font-size:.88rem}
  .nav-label,.nav-social-label{font-size:.5rem}
  .hero-tag{letter-spacing:.12em;padding:6px 10px}
  .hero h1{font-size:3.2rem}
  .hero-btns{width:100%}
  .hero-btns .btn{flex:1;justify-content:center;padding:12px 16px}
  .hero-stat h3,.hero-stat p.hero-stat-value{font-size:2.1rem}
  .section-title{font-size:2.3rem}
  .hero-stats{grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}
  .project-card,.service-card,.lead-card,.contact-item{width:100%}
}

/* Homepage punch list: tap targets, focus, small-label contrast, phone chrome. */
.skip-link{position:absolute;left:16px;top:0;transform:translateY(-140%);z-index:10000;background:#fff;color:#080808;font-weight:700;padding:10px 16px;border-radius:0 0 10px 10px;text-decoration:none}
.skip-link:focus,.skip-link:focus-visible{transform:none}
a:focus-visible{outline:2px solid #fff;outline-offset:3px}
input:focus-visible,textarea:focus-visible,select:focus-visible,button:focus-visible{outline:2px solid #ff4d4d;outline-offset:3px}
.form-input,.form-textarea,.btn,button{transition-property:background,background-color,color,border-color,box-shadow,transform,opacity}
.ico-spin{animation:spin .8s linear infinite}
.nav-link,.nav-social{min-width:44px;min-height:44px}
.nav-link svg,.btn svg,.social-link svg,.swipe-hint svg{display:block;flex-shrink:0}
.nav-link svg{width:18px;height:18px}
.step-num,.about-info-item .label,.exp-col-title,.tl-date,.lead-org,.nav-logo-text,.footer-copy span{color:var(--red-label)}
.nav-link:hover svg,.nav-link.active svg{color:var(--red-label)}
.page-home .hero{overflow:visible}
.page-home .hero-name{font-family:'Bebas Neue',sans-serif;font-size:clamp(1.5rem,2.4vw,2rem);letter-spacing:.12em;color:#fff;line-height:1;margin:0 0 10px}
.page-home .hero-name span{color:var(--red)}
.page-home .hero h1{font-size:clamp(2.55rem,6vw,4.6rem);line-height:.95;max-width:11em}
@media(min-width:961px){
  .page-home .hero-tools{height:0;overflow:visible}
  .page-home .lsw{position:fixed;top:86px;right:20px;bottom:auto;left:auto}
  .page-home .lsw-btn{min-width:44px;min-height:44px;height:44px}
  .page-home .lsw-menu{top:calc(100% + 8px);bottom:auto}
}
@media(max-width:960px){
  html{scroll-padding-top:16px;scroll-padding-bottom:104px}
  body{padding-top:0;padding-bottom:152px}
  .page-home{padding-bottom:104px}
  .page-home #contact,.page-home #faq,.page-home .faq-item,.page-home .form-textarea,.page-home footer{scroll-margin-bottom:104px}
  .page-home .faq-a{padding-bottom:20px}
  body.contact-clear .wa-float,
  body.contact-clear .chatbot-toggle:not([aria-expanded="true"]){opacity:0;visibility:hidden;pointer-events:none}
  .hero{align-items:flex-start;min-height:0;padding-top:28px}
  .hero-scroll{display:none}
  .hero-stats{margin-top:18px}
  .page-home .hero{padding:24px 18px 8px}
  .page-home .hero-tag{margin-bottom:10px}
  .page-home .hero-name{margin-bottom:6px}
  .page-home .hero h1{margin-bottom:10px}
  .page-home .hero-desc{margin-bottom:14px;line-height:1.55}
  .page-home .hero-proof{margin-bottom:10px}
  .page-home .hero-btns{gap:10px}
  .page-home .hero-stats{margin-top:16px;padding:0}
  .page-home .hero-tools{display:flex;justify-content:flex-end;align-self:stretch;position:relative;z-index:6;margin:0 0 4px;height:auto;overflow:visible}
  .page-home .lsw-btn{min-width:44px;min-height:44px;flex-shrink:0}
  /* Keep carousels out of the fixed chat and WhatsApp column (48px + 16px). */
  .page-home .projects>.cw-grid,.page-home .proj-row-wrap{margin-inline-end:64px}
  .page-home .lsw{position:relative;top:auto;right:auto;bottom:auto;left:auto}
  .page-home .lsw-menu{top:calc(100% + 8px);bottom:auto}
  .page-home .leftnav{height:72px;padding:4px 0;overflow:hidden}
  .page-home .leftnav .nav-links{display:flex!important;flex:1 1 auto;width:100%;justify-content:stretch;align-items:stretch;gap:0;overflow:hidden;padding:0;margin:0}
  .page-home .nav-link{flex:1 1 0;width:auto;min-width:0;max-width:none;min-height:44px;height:auto;flex-direction:column;gap:2px;padding:6px 1px;border:0;background:transparent;border-radius:8px;box-shadow:none;transform:none;line-height:1}
  .page-home .nav-label{display:block!important;opacity:1;font-size:.62rem;letter-spacing:0;line-height:1.05;text-transform:none;font-weight:600;white-space:nowrap}
  .page-home .nav-link svg{width:18px;height:18px}
  .page-home .nav-link.active,.page-home .nav-link:hover{background:transparent;box-shadow:none;transform:none;color:#fff}
  .page-home .nav-link.active .nav-label,.page-home .nav-link.active svg{color:var(--red-label)}
  .page-home .nav-link::before{display:none}
}

/* 360–390px phones: the 48px floats sit 16px from the right and cover the
   hero stats (EN / English only). Inset only that row. The contact section
   hides the floats while the form or FAQ is on screen, and the other
   sections keep their normal width so swipe cards still peek. */
@media(max-width:480px){
  .page-home .hero-stats{padding-inline-end:80px}
}
.services-more{margin-top:26px;text-align:center;color:var(--muted)}
.services-more a{color:var(--white);text-decoration:underline;text-underline-offset:3px}
.services-more a:hover{color:var(--red)}
</style>
