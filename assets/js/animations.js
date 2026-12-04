// Smooth scroll reveal & progressive-enhancement animations controller
(function () {
  'use strict';

  const prefersReduced =
    typeof window.matchMedia === 'function' &&
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  const markDone = (el) => {
    el.classList.add('reveal-active', 'reveal-done');
    if (el.style.transitionDelay) {
      el.style.transitionDelay = '';
    }
  };

  const setupScrollReveal = () => {
    const targets = Array.from(document.querySelectorAll('.reveal, .reveal-stagger'));
    if (targets.length === 0) return;

    if (prefersReduced || !('IntersectionObserver' in window)) {
      targets.forEach(markDone);
      return;
    }

    const revealElement = (el, immediate) => {
      if (el.classList.contains('reveal-done')) return;

      if (immediate) {
        markDone(el);
        return;
      }

      if (el.classList.contains('reveal-active')) return;
      el.classList.add('reveal-active');

      const isStagger = el.classList.contains('reveal-stagger');
      const delayStr = el.style.transitionDelay || '0';
      const inlineDelayMs = parseFloat(delayStr) * (delayStr.includes('ms') ? 1 : 1000) || 0;
      const maxWaitMs = (isStagger ? 900 : 650) + inlineDelayMs;

      let settled = false;
      const finish = () => {
        if (settled) return;
        settled = true;
        el.removeEventListener('transitionend', onTransitionEnd);
        markDone(el);
      };

      const onTransitionEnd = (event) => {
        if (!isStagger && event.target === el && event.propertyName === 'transform') {
          finish();
        }
      };

      if (!isStagger) {
        el.addEventListener('transitionend', onTransitionEnd);
      }
      window.setTimeout(finish, maxWaitMs);
    };

    // Reveal elements already in or above the viewport BEFORE enabling hidden state,
    // preventing any initial-load flash or blank sections on anchor jumps.
    const vh = window.innerHeight || document.documentElement.clientHeight;
    const pending = [];

    targets.forEach((el) => {
      const rect = el.getBoundingClientRect();
      if (rect.top < vh * 0.94) {
        revealElement(el, true);
      } else {
        pending.push(el);
      }
    });

    document.documentElement.classList.add('gh-anim-ready');

    if (pending.length === 0) return;

    let rafQueue = [];
    let rafId = 0;

    const flushReveals = () => {
      rafId = 0;
      const batch = rafQueue;
      rafQueue = [];
      for (let i = 0; i < batch.length; i++) {
        revealElement(batch[i], false);
      }
    };

    const observer = new IntersectionObserver(
      (entries, self) => {
        for (let i = 0; i < entries.length; i++) {
          const entry = entries[i];
          if (entry.isIntersecting) {
            self.unobserve(entry.target);
            rafQueue.push(entry.target);
          }
        }
        if (rafQueue.length > 0 && !rafId) {
          rafId = window.requestAnimationFrame(flushReveals);
        }
      },
      {
        root: null,
        rootMargin: '0px 0px -32px 0px',
        threshold: 0.01
      }
    );

    pending.forEach((el) => observer.observe(el));

    // Catch elements skipped during fast scrollbar drags or programmatic hash jumps
    const revealPassedElements = () => {
      const currentVh = window.innerHeight || document.documentElement.clientHeight;
      for (let i = 0; i < pending.length; i++) {
        const el = pending[i];
        if (el.classList.contains('reveal-active') || el.classList.contains('reveal-done')) continue;
        const rect = el.getBoundingClientRect();
        if (rect.top < currentVh * 0.94) {
          observer.unobserve(el);
          revealElement(el, rect.bottom < 0);
        }
      }
    };

    window.addEventListener('hashchange', () => {
      window.requestAnimationFrame(revealPassedElements);
    });
    if ('onscrollend' in window) {
      window.addEventListener('scrollend', revealPassedElements, { passive: true });
    }
  };

  // Progressive-enhancement fallback for FAQ <details> animation in browsers
  // that do not yet support CSS `interpolate-size: allow-keywords` (e.g. Firefox/Safari).
  const setupFaqAccordionFallback = () => {
    if (prefersReduced) return;
    if (typeof CSS !== 'undefined' && CSS.supports && CSS.supports('interpolate-size', 'allow-keywords')) {
      return;
    }

    const items = document.querySelectorAll('.faq details');
    if (items.length === 0) return;

    items.forEach((details) => {
      const summary = details.querySelector(':scope > summary');
      if (!summary || typeof details.animate !== 'function') return;

      let activeAnim = null;

      summary.addEventListener('click', (event) => {
        if (event.target.closest('a')) return;
        event.preventDefault();

        if (activeAnim) {
          activeAnim.cancel();
          activeAnim = null;
        }

        const style = getComputedStyle(details);
        const verticalPad = parseFloat(style.paddingTop) + parseFloat(style.paddingBottom);
        const closedHeight = summary.getBoundingClientRect().height + verticalPad;
        const isClosing = details.open;

        if (isClosing) {
          const startHeight = details.offsetHeight;
          details.style.overflow = 'hidden';
          activeAnim = details.animate(
            [{ height: `${startHeight}px` }, { height: `${closedHeight}px` }],
            { duration: 280, easing: 'cubic-bezier(0.22, 1, 0.36, 1)' }
          );
          activeAnim.onfinish = () => {
            details.open = false;
            details.style.height = '';
            details.style.overflow = '';
            activeAnim = null;
          };
          activeAnim.oncancel = () => {
            details.style.height = '';
            details.style.overflow = '';
            activeAnim = null;
          };
        } else {
          const startHeight = details.offsetHeight;
          details.style.height = `${startHeight}px`;
          details.style.overflow = 'hidden';
          details.open = true;

          window.requestAnimationFrame(() => {
            const endHeight = details.scrollHeight;
            activeAnim = details.animate(
              [{ height: `${startHeight}px` }, { height: `${endHeight}px` }],
              { duration: 320, easing: 'cubic-bezier(0.22, 1, 0.36, 1)' }
            );
            activeAnim.onfinish = () => {
              details.style.height = '';
              details.style.overflow = '';
              activeAnim = null;
            };
            activeAnim.oncancel = () => {
              details.style.height = '';
              details.style.overflow = '';
              activeAnim = null;
            };
          });
        }
      });
    });
  };

  const init = () => {
    setupScrollReveal();
    setupFaqAccordionFallback();
  };

  if (document.readyState === 'loading') {
    window.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
