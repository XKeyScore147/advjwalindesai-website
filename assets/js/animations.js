/**
 * Scroll and entrance animations (GSAP + ScrollTrigger).
 * Respects prefers-reduced-motion. If GSAP is unavailable, main.js falls
 * back to CSS-only reveals.
 */
(function () {
  'use strict';

  var doc = document.documentElement;
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  if (reduce) { doc.classList.add('anim-ready'); return; }
  if (typeof window.gsap === 'undefined') return;

  var gsap = window.gsap;
  var ST = window.ScrollTrigger;
  if (ST) gsap.registerPlugin(ST);
  doc.classList.add('anim-ready');

  var EASE = 'expo.out';

  /* Split headings into line-masked words, then reveal line by line. */
  function splitLines(el) {
    var text = el.textContent.trim().replace(/\s+/g, ' ');
    var words = text.split(' ');
    el.setAttribute('aria-label', text);
    el.innerHTML = words.map(function (w) {
      return '<span class="split-word" aria-hidden="true" style="display:inline-block">' + w.replace(/</g, '&lt;') + '</span>';
    }).join(' ');
    // group by offsetTop into lines
    var spans = el.querySelectorAll('.split-word');
    var lines = [], top = null, line;
    Array.prototype.forEach.call(spans, function (s) {
      if (s.offsetTop !== top) { top = s.offsetTop; line = []; lines.push(line); }
      line.push(s.textContent);
    });
    el.innerHTML = lines.map(function (l) {
      return '<span class="split-line" aria-hidden="true"><span>' + l.join(' ').replace(/</g, '&lt;') + '</span></span>';
    }).join('');
    return el.querySelectorAll('.split-line > span');
  }

  /* ---------------- Hero (home) ---------------- */
  var hero = document.querySelector('.hero');
  if (hero) {
    var tl = gsap.timeline({ defaults: { ease: EASE } });
    var heroImg = hero.querySelector('.hero__media img');
    if (heroImg) tl.fromTo(heroImg, { scale: 1.12 }, { scale: 1, duration: 2.4, ease: 'power3.out' }, 0);
    tl.fromTo(hero.querySelectorAll('.hero__title .line > span'), { yPercent: 105 }, { yPercent: 0, duration: 1.4, stagger: 0.12 }, 0.15);
    tl.fromTo(hero.querySelectorAll('[data-hero]'), { autoAlpha: 0, y: 24 }, { autoAlpha: 1, y: 0, duration: 1.2, stagger: 0.1 }, 0.55);
    var frame = hero.querySelector('.hero__frame');
    if (frame) tl.fromTo(frame, { scaleY: 0, transformOrigin: 'top' }, { scaleY: 1, duration: 1.6, ease: 'power2.inOut' }, 0.1);

    if (ST && heroImg) {
      gsap.to(hero.querySelector('.hero__media'), {
        yPercent: 12, ease: 'none',
        scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: true }
      });
      gsap.to(hero.querySelector('.hero__inner'), {
        y: -60, autoAlpha: 0.2, ease: 'none',
        scrollTrigger: { trigger: hero, start: 'center center', end: 'bottom top', scrub: true }
      });
    }
  }

  /* ---------------- Split headings ---------------- */
  var splitEls = document.querySelectorAll('[data-split]');
  var runSplits = function () {
    Array.prototype.forEach.call(splitEls, function (el) {
      var parts = splitLines(el);
      gsap.set(el, { visibility: 'visible' });
      var inHero = el.closest('.page-hero');
      gsap.fromTo(parts, { yPercent: 110 }, {
        yPercent: 0, duration: 1.2, ease: EASE, stagger: 0.1, delay: inHero ? 0.1 : 0,
        scrollTrigger: !inHero && ST ? { trigger: el, start: 'top 88%' } : undefined
      });
    });
  };
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(runSplits); else runSplits();

  /* ---------------- Page hero text (transform only: never hidden) ---- */
  var rise = document.querySelectorAll('[data-hero-rise]');
  if (rise.length) gsap.from(rise, { y: 36, duration: 1.3, ease: EASE, stagger: 0.09, clearProps: 'transform' });

  /* ---------------- Page hero image ---------------- */
  var pageHeroImg = document.querySelector('.page-hero__img');
  if (pageHeroImg) {
    gsap.fromTo(pageHeroImg, { scale: 1.08 }, { scale: 1, duration: 2, ease: 'power3.out' });
    if (ST) gsap.to(pageHeroImg, { yPercent: 10, ease: 'none', scrollTrigger: { trigger: '.page-hero', start: 'top top', end: 'bottom top', scrub: true } });
  }

  if (!ST) {
    gsap.to('[data-reveal], [data-stagger] > *', { autoAlpha: 1, y: 0, duration: 0.8 });
    gsap.set('[data-image-reveal]', { clipPath: 'inset(0 0 0% 0)' });
    return;
  }

  /* ---------------- Reveals ---------------- */
  gsap.utils.toArray('[data-reveal]').forEach(function (el) {
    var inHero = el.closest('.page-hero');
    gsap.fromTo(el, { autoAlpha: 0, y: 28 }, {
      autoAlpha: 1, y: 0, duration: 1.1, ease: EASE, delay: inHero ? 0.35 : 0,
      scrollTrigger: inHero ? undefined : { trigger: el, start: 'top 90%' }
    });
  });

  gsap.utils.toArray('[data-stagger]').forEach(function (group) {
    gsap.fromTo(group.children, { autoAlpha: 0, y: 32 }, {
      autoAlpha: 1, y: 0, duration: 1, ease: EASE, stagger: 0.08,
      scrollTrigger: { trigger: group, start: 'top 88%' }
    });
  });

  gsap.utils.toArray('[data-image-reveal]').forEach(function (wrap) {
    var img = wrap.querySelector('img');
    var tl2 = gsap.timeline({ scrollTrigger: { trigger: wrap, start: 'top 85%' } });
    tl2.fromTo(wrap, { clipPath: 'inset(0 0 100% 0)' }, { clipPath: 'inset(0 0 0% 0)', duration: 1.4, ease: 'power4.inOut' });
    if (img) tl2.fromTo(img, { scale: 1.25 }, { scale: 1, duration: 1.8, ease: 'power3.out' }, 0);
  });

  /* ---------------- Subtle parallax ---------------- */
  gsap.utils.toArray('[data-parallax]').forEach(function (el) {
    var amt = parseFloat(el.getAttribute('data-parallax')) || 8;
    gsap.fromTo(el, { yPercent: -amt / 2 }, {
      yPercent: amt / 2, ease: 'none',
      scrollTrigger: { trigger: el.parentElement, start: 'top bottom', end: 'bottom top', scrub: true }
    });
  });

  window.addEventListener('load', function () { ST.refresh(); });
})();
