(() => {
  const header = document.querySelector('[data-site-header]');
  const navToggle = document.querySelector('[data-nav-toggle]');
  const nav = document.querySelector('[data-primary-nav]');
  const video = document.querySelector('[data-hero-video]');
  const videoToggle = document.querySelector('[data-video-toggle]');

  if (video && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    video.pause();
    video.removeAttribute('autoplay');
    videoToggle?.classList.add('is-paused');
    videoToggle?.setAttribute('aria-label', 'Play background video');
  }

  const updateHeader = () => header?.classList.toggle('is-scrolled', window.scrollY > 24);
  updateHeader();
  window.addEventListener('scroll', updateHeader, { passive: true });

  navToggle?.addEventListener('click', () => {
    const open = navToggle.getAttribute('aria-expanded') === 'true';
    navToggle.setAttribute('aria-expanded', String(!open));
    nav?.classList.toggle('is-open', !open);
    document.body.classList.toggle('nav-open', !open);
  });

  nav?.addEventListener('click', (event) => {
    if (event.target.closest('a')) {
      navToggle?.setAttribute('aria-expanded', 'false');
      nav.classList.remove('is-open');
      document.body.classList.remove('nav-open');
    }
  });

  videoToggle?.addEventListener('click', () => {
    if (!video) return;
    if (video.paused) {
      video.play();
      videoToggle.classList.remove('is-paused');
      videoToggle.setAttribute('aria-label', 'Pause background video');
    } else {
      video.pause();
      videoToggle.classList.add('is-paused');
      videoToggle.setAttribute('aria-label', 'Play background video');
    }
  });

  if (!('IntersectionObserver' in window)) return;
  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible');
        observer.unobserve(entry.target);
      }
    });
  }, { rootMargin: '0px 0px -8% 0px', threshold: 0.12 });
  document.querySelectorAll('[data-reveal]').forEach((element) => observer.observe(element));
})();
