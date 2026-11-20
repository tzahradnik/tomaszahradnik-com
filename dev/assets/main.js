// Nav scroll
const nav = document.getElementById('tz-nav');
if (nav) window.addEventListener('scroll', () => nav.classList.toggle('scrolled', scrollY > 50), { passive: true });

// Reveal on scroll
const obs = new IntersectionObserver(entries => {
  entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('tz-in'); obs.unobserve(e.target); } });
}, { threshold: 0.06, rootMargin: '0px 0px -40px 0px' });
document.querySelectorAll('.tz-reveal').forEach(el => obs.observe(el));
