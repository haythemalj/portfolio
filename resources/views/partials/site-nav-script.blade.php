<script>
// Shared by the homepage and the CV page: active link on scroll, reveal animations, navbar.
window.addEventListener('scroll',()=>{
  document.querySelectorAll('section[id]').forEach(s=>{
    const t=s.offsetTop-120,b=t+s.offsetHeight;
    if(window.scrollY>=t&&window.scrollY<b){
      document.querySelectorAll('.nav-link').forEach(a=>{
        a.classList.toggle('active',a.dataset.section===s.id);
      });
    }
  });
});
const revealObs=new IntersectionObserver(e=>{e.forEach(x=>{if(x.isIntersecting)x.target.classList.add('visible')})},{threshold:.12});
document.querySelectorAll('.reveal').forEach(e=>revealObs.observe(e));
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
