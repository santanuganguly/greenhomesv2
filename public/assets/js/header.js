// Header: mobile menu toggle + rAF-throttled scroll state.
(function () {
  'use strict';
  const header = document.getElementById('ghHeader');
  const toggle = document.querySelector('.gh-nav__toggle');
  const nav = document.getElementById('ghNav');

  if (toggle && nav) {
    const closeNav = () => {
      if (!nav.classList.contains('is-open')) return;
      nav.classList.remove('is-open');
      toggle.setAttribute('aria-expanded', 'false');
    };

    toggle.addEventListener('click', () => {
      const open = nav.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });

    nav.addEventListener('click', (e) => {
      if (e.target.tagName === 'A') {
        closeNav();
      }
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') closeNav();
    });
  }

  if (header) {
    let isScrolled = false;
    let ticking = false;

    const updateHeader = () => {
      ticking = false;
      const scrollY = window.scrollY;
      if (!isScrolled && scrollY > 40) {
        isScrolled = true;
        header.classList.add('is-scrolled');
      } else if (isScrolled && scrollY < 12) {
        isScrolled = false;
        header.classList.remove('is-scrolled');
      }
    };

    const onScroll = () => {
      if (!ticking) {
        ticking = true;
        window.requestAnimationFrame(updateHeader);
      }
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    updateHeader();
  }
})();
