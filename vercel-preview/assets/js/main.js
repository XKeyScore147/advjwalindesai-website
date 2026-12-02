/**
 * Core interactions — Adv. Jwalin J. Desai
 * Header state, navigation (dropdowns + mobile menu), disclaimer modal,
 * back-to-top and copyright year. No dependencies.
 */
(function () {
  'use strict';

  var doc = document.documentElement;
  var body = document.body;
  var mqDesktop = window.matchMedia('(min-width: 1024px)');

  /* ------------------------------------------------------------------
   * Safety net: if GSAP has not initialised shortly after load, fall back
   * to CSS reveals so content is never left hidden.
   * ------------------------------------------------------------------ */
  window.addEventListener('load', function () {
    setTimeout(function () {
      if (!doc.classList.contains('anim-ready')) doc.classList.add('no-anim');
    }, 400);
  });

  /* ------------------------------------------------------------------
   * Sticky header
   * ------------------------------------------------------------------ */
  var header = document.getElementById('site-header');
  var backToTop = document.querySelector('[data-back-to-top]');
  var ticking = false;

  function onScroll() {
    var y = window.scrollY || window.pageYOffset;
    if (header) header.classList.toggle('is-scrolled', y > 24);
    if (backToTop) {
      var show = y > window.innerHeight * 0.9;
      if (show && backToTop.hidden) {
        backToTop.hidden = false;
        requestAnimationFrame(function () { backToTop.classList.add('is-visible'); });
      } else if (!show && !backToTop.hidden && backToTop.classList.contains('is-visible')) {
        backToTop.classList.remove('is-visible');
      }
    }
    ticking = false;
  }
  window.addEventListener('scroll', function () {
    if (!ticking) { requestAnimationFrame(onScroll); ticking = true; }
  }, { passive: true });
  onScroll();

  if (backToTop) {
    backToTop.addEventListener('click', function () {
      var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });
      var main = document.getElementById('main');
      if (main) main.focus({ preventScroll: true });
    });
    backToTop.addEventListener('transitionend', function () {
      if (!backToTop.classList.contains('is-visible')) backToTop.hidden = true;
    });
  }

  /* ------------------------------------------------------------------
   * Dropdowns
   * ------------------------------------------------------------------ */
  var dropdowns = Array.prototype.slice.call(document.querySelectorAll('[data-dropdown]'));

  function setDropdown(item, open) {
    var btn = item.querySelector('[data-dropdown-toggle]');
    item.classList.toggle('is-open', open);
    if (btn) btn.setAttribute('aria-expanded', open ? 'true' : 'false');
  }
  function closeAllDropdowns(except) {
    dropdowns.forEach(function (d) { if (d !== except) setDropdown(d, false); });
  }

  dropdowns.forEach(function (item) {
    var btn = item.querySelector('[data-dropdown-toggle]');
    if (!btn) return;
    btn.addEventListener('click', function (e) {
      e.stopPropagation();
      var open = !item.classList.contains('is-open');
      closeAllDropdowns(item);
      setDropdown(item, open);
      if (open && mqDesktop.matches) {
        var first = item.querySelector('.dropdown a');
        if (first && e.detail === 0) first.focus(); // keyboard activation
      }
    });
    // Desktop hover keeps aria-expanded in sync
    item.addEventListener('mouseenter', function () { if (mqDesktop.matches) btn.setAttribute('aria-expanded', 'true'); });
    item.addEventListener('mouseleave', function () {
      if (mqDesktop.matches && !item.classList.contains('is-open')) btn.setAttribute('aria-expanded', 'false');
    });
    // Close when focus leaves the item (desktop)
    item.addEventListener('focusout', function (e) {
      if (mqDesktop.matches && !item.contains(e.relatedTarget)) setDropdown(item, false);
    });
  });

  document.addEventListener('click', function (e) {
    if (mqDesktop.matches && !e.target.closest('[data-dropdown]')) closeAllDropdowns();
  });

  /* ------------------------------------------------------------------
   * Mobile menu
   * ------------------------------------------------------------------ */
  var menuBtn = document.querySelector('[data-menu-toggle]');
  var nav = document.querySelector('[data-nav]');

  function menuFocusables() {
    return Array.prototype.slice.call(nav.querySelectorAll('a[href], button:not([disabled])'))
      .filter(function (el) { return el.offsetParent !== null; });
  }
  function setMenu(open) {
    if (!menuBtn || !nav) return;
    menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    menuBtn.querySelector('.sr-only').textContent = open ? 'Close menu' : 'Menu';
    nav.classList.toggle('is-open', open);
    doc.classList.toggle('menu-open', open);
    if (open) {
      var links = menuFocusables();
      if (links[0]) setTimeout(function () { links[0].focus(); }, 50);
    } else {
      closeAllDropdowns();
    }
  }
  if (menuBtn && nav) {
    menuBtn.addEventListener('click', function () {
      setMenu(menuBtn.getAttribute('aria-expanded') !== 'true');
    });
    nav.addEventListener('click', function (e) {
      if (e.target.closest('a[href]') && !mqDesktop.matches) setMenu(false);
    });
    // Trap focus within open mobile menu (menu button included)
    document.addEventListener('keydown', function (e) {
      if (e.key !== 'Tab' || !nav.classList.contains('is-open')) return;
      var items = [menuBtn].concat(menuFocusables());
      var first = items[0], last = items[items.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    });
    mqDesktop.addEventListener('change', function (e) { if (e.matches) setMenu(false); });
  }

  /* Escape: close dropdowns / menu */
  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') return;
    if (modal && !modal.hidden) return; // the modal requires an explicit choice
    var openItem = dropdowns.filter(function (d) { return d.classList.contains('is-open'); })[0];
    if (openItem) {
      setDropdown(openItem, false);
      var t = openItem.querySelector('[data-dropdown-toggle]');
      if (t) t.focus();
      return;
    }
    if (nav && nav.classList.contains('is-open')) { setMenu(false); menuBtn.focus(); }
  });

  /* ------------------------------------------------------------------
   * Disclaimer modal (localStorage acknowledgement)
   * ------------------------------------------------------------------ */
  var modal = document.querySelector('[data-disclaimer]');
  var STORAGE_KEY = 'jjd_disclaimer_ack';

  function storageGet() {
    try { return JSON.parse(window.localStorage.getItem(STORAGE_KEY) || 'null'); } catch (err) { return null; }
  }
  function storageSet(value) {
    try { window.localStorage.setItem(STORAGE_KEY, JSON.stringify(value)); } catch (err) { /* private mode */ }
  }

  if (modal) {
    var days = parseFloat(body.getAttribute('data-disclaimer-days')) || 30;
    var version = body.getAttribute('data-disclaimer-version') || '1';
    var declineUrl = body.getAttribute('data-disclaimer-decline') || 'about:blank';
    var dialog = modal.querySelector('[role="dialog"]');
    var acceptBtn = modal.querySelector('[data-disclaimer-accept]');
    var declineBtn = modal.querySelector('[data-disclaimer-decline]');
    var lastFocus = null;
    var stored = storageGet();
    var valid = stored && stored.v === version && (Date.now() - stored.t) < days * 864e5;
    var isDisclaimerPage = /\/disclaimer\/?$/.test(window.location.pathname);
    var inert = [document.querySelector('.skip-link'), header, document.getElementById('main'), document.querySelector('.site-footer'), backToTop];

    var setInert = function (on) {
      inert.forEach(function (el) {
        if (!el) return;
        if (on) { el.setAttribute('inert', ''); el.setAttribute('aria-hidden', 'true'); }
        else { el.removeAttribute('inert'); el.removeAttribute('aria-hidden'); }
      });
    };
    var focusables = function () {
      return Array.prototype.slice.call(dialog.querySelectorAll('a[href], button:not([disabled])'));
    };
    var openModal = function () {
      lastFocus = document.activeElement;
      modal.hidden = false;
      doc.classList.add('has-modal');
      setInert(true);
      setTimeout(function () { dialog.focus(); }, 30);
    };
    var closeModal = function () {
      modal.hidden = true;
      doc.classList.remove('has-modal');
      setInert(false);
      if (lastFocus && lastFocus.focus) lastFocus.focus();
    };

    if (!valid && !isDisclaimerPage) openModal();

    acceptBtn.addEventListener('click', function () {
      storageSet({ v: version, t: Date.now() });
      closeModal();
    });
    declineBtn.addEventListener('click', function () {
      try { window.localStorage.removeItem(STORAGE_KEY); } catch (err) { /* ignore */ }
      window.location.href = declineUrl;
    });
    modal.addEventListener('keydown', function (e) {
      if (e.key !== 'Tab') return;
      var items = focusables();
      var first = items[0], last = items[items.length - 1];
      if (e.shiftKey && (document.activeElement === first || document.activeElement === dialog)) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    });
  }

  /* ------------------------------------------------------------------
   * Mobile jump navigation (detail pages)
   * ------------------------------------------------------------------ */
  Array.prototype.forEach.call(document.querySelectorAll('[data-jump]'), function (select) {
    select.addEventListener('change', function () { if (select.value) window.location.href = select.value; });
  });

  /* ------------------------------------------------------------------
   * Copyright year
   * ------------------------------------------------------------------ */
  Array.prototype.forEach.call(document.querySelectorAll('[data-year]'), function (el) {
    el.textContent = String(new Date().getFullYear());
  });
})();
