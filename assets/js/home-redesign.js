/**
 * INI Editorial Interaction Layer (Dribbble #26261396 Adapted to INI)
 * Pure UI behavior: hero reveal, filter tabs + single-active card cycle,
 * FAQ accordion, grayscale-to-color leadership switcher, inline forms & modals.
 */
(function () {
  'use strict';

  var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function ready(fn) {
    if (document.readyState !== 'loading') {
      fn();
    } else {
      document.addEventListener('DOMContentLoaded', fn);
    }
  }

  ready(function () {
    document.documentElement.classList.add('ini-anim-ready');

    initGsapReveal();
    initShowcaseFilterAndFocus();
    initFaqAccordion();
    initLeadershipSwitcher();
    initNewsletterForms();
    initModalEscape();
  });

  function initGsapReveal() {
    if (prefersReduced || typeof window.gsap === 'undefined') {
      document.querySelectorAll('[data-ini-reveal]').forEach(function (el) {
        el.style.opacity = '1';
        el.style.transform = 'none';
      });
      return;
    }

    var gsap = window.gsap;
    if (typeof window.ScrollTrigger !== 'undefined') {
      gsap.registerPlugin(window.ScrollTrigger);
    }

    var heroTargets = document.querySelectorAll('.ini-tr-hero .ini-te-hero-h1, .ini-tr-hero .ini-te-hero-sub, .ini-tr-hero .ini-te-hero-actions, .ini-te-subhero .ini-te-breadcrumbs, .ini-te-subhero .ini-te-subhero-h1, .ini-te-subhero .ini-te-bordered-copy');
    if (heroTargets.length) {
      gsap.from(heroTargets, {
        y: 18,
        opacity: 0,
        duration: 0.65,
        stagger: 0.08,
        ease: 'power2.out',
        clearProps: 'transform,opacity'
      });
    }

    document.querySelectorAll('[data-ini-reveal]').forEach(function (el) {
      if (typeof window.ScrollTrigger === 'undefined') {
        el.style.opacity = '1';
        el.style.transform = 'none';
        return;
      }
      gsap.fromTo(
        el,
        { opacity: 0, y: 18 },
        {
          opacity: 1,
          y: 0,
          duration: 0.6,
          ease: 'power2.out',
          clearProps: 'transform,opacity',
          scrollTrigger: {
            trigger: el,
            start: 'top 88%',
            once: true
          }
        }
      );
    });
  }

  function initShowcaseFilterAndFocus() {
    var grid = document.getElementById('iniShowcaseGrid');
    var tabsWrap = document.getElementById('iniFilterTabs');
    if (!grid) return;

    var allCards = Array.prototype.slice.call(grid.querySelectorAll('.ini-tr-photo-card'));
    var prevBtn = document.getElementById('iniShowcasePrev');
    var nextBtn = document.getElementById('iniShowcaseNext');
    var activeFilter = 'featured';

    function getVisibleCards() {
      return allCards.filter(function (c) {
        return !c.classList.contains('is-hidden-by-filter');
      });
    }

    function setActiveCard(targetCard) {
      allCards.forEach(function (c) {
        c.classList.remove('is-active');
      });
      if (targetCard) {
        targetCard.classList.add('is-active');
      }
    }

    function applyFilter(filterName) {
      activeFilter = filterName || 'featured';
      allCards.forEach(function (card) {
        var groups = (card.getAttribute('data-groups') || '').split(/\s+/);
        var match = groups.indexOf(activeFilter) !== -1;
        card.classList.toggle('is-hidden-by-filter', !match);
      });
      var vis = getVisibleCards();
      setActiveCard(vis[0] || null);
    }

    allCards.forEach(function (card) {
      card.addEventListener('mouseenter', function () {
        setActiveCard(card);
      });
      card.addEventListener('focusin', function () {
        setActiveCard(card);
      });
    });

    if (tabsWrap) {
      var btns = tabsWrap.querySelectorAll('.ini-te-filter-btn');
      btns.forEach(function (btn) {
        btn.addEventListener('click', function () {
          btns.forEach(function (b) {
            b.classList.remove('is-active');
            b.setAttribute('aria-selected', 'false');
          });
          btn.classList.add('is-active');
          btn.setAttribute('aria-selected', 'true');
          applyFilter(btn.getAttribute('data-filter'));
        });
      });
    }

    function cycleActive(delta) {
      var vis = getVisibleCards();
      if (!vis.length) return;
      var curIdx = vis.findIndex(function (c) {
        return c.classList.contains('is-active');
      });
      if (curIdx === -1) curIdx = 0;
      var nextIdx = (curIdx + delta + vis.length) % vis.length;
      setActiveCard(vis[nextIdx]);
      if (prevBtn && nextBtn) {
        prevBtn.classList.toggle('is-primary', delta < 0);
        nextBtn.classList.toggle('is-primary', delta > 0);
      }
    }

    if (prevBtn) {
      prevBtn.addEventListener('click', function () {
        cycleActive(-1);
      });
    }
    if (nextBtn) {
      nextBtn.addEventListener('click', function () {
        cycleActive(1);
      });
    }
  }

  function initFaqAccordion() {
    var accordions = document.querySelectorAll('.ini-tr-accordion');
    accordions.forEach(function (wrap) {
      var items = wrap.querySelectorAll('.ini-tr-acc-item');
      items.forEach(function (item) {
        var btn = item.querySelector('.ini-tr-acc-btn');
        var sym = item.querySelector('.ini-tr-acc-symbol');
        if (!btn) return;

        btn.addEventListener('click', function () {
          var willOpen = !item.classList.contains('is-open');
          items.forEach(function (other) {
            other.classList.remove('is-open');
            var ob = other.querySelector('.ini-tr-acc-btn');
            var os = other.querySelector('.ini-tr-acc-symbol');
            if (ob) ob.setAttribute('aria-expanded', 'false');
            if (os) os.textContent = '+';
          });
          if (willOpen) {
            item.classList.add('is-open');
            btn.setAttribute('aria-expanded', 'true');
            if (sym) sym.textContent = '−';
          }
        });
      });
    });

    // Subpage membership FAQ toggles
    var subFaqItems = document.querySelectorAll('.ini-faq-item');
    subFaqItems.forEach(function (item) {
      var btn = item.querySelector('.ini-faq-toggle');
      var sym = item.querySelector('.ini-faq-plus');
      if (!btn) return;

      btn.addEventListener('click', function () {
        var willOpen = !item.classList.contains('is-open');
        subFaqItems.forEach(function (other) {
          other.classList.remove('is-open');
          var ob = other.querySelector('.ini-faq-toggle');
          var os = other.querySelector('.ini-faq-plus');
          if (ob) ob.setAttribute('aria-expanded', 'false');
          if (os) os.textContent = '+';
        });
        if (willOpen) {
          item.classList.add('is-open');
          btn.setAttribute('aria-expanded', 'true');
          if (sym) sym.textContent = '−';
        }
      });
    });

    // Subpage KPI count-up animation
    var counters = document.querySelectorAll('[data-ini-count]');
    if (counters.length && !prefersReduced && 'IntersectionObserver' in window) {
      var obs = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) return;
          var el = entry.target;
          obs.unobserve(el);
          var target = parseInt(el.getAttribute('data-target') || '0', 10);
          var useComma = el.getAttribute('data-comma') === '1';
          var suffix = el.getAttribute('data-suffix') || '';
          if (!target) return;
          var start = performance.now();
          var dur = 900;
          function tick(now) {
            var p = Math.min(1, (now - start) / dur);
            var val = Math.round(target * (1 - Math.pow(1 - p, 3)));
            el.textContent = (useComma ? val.toLocaleString('en-US') : String(val)) + suffix;
            if (p < 1) requestAnimationFrame(tick);
          }
          requestAnimationFrame(tick);
        });
      }, { threshold: 0.25 });
      counters.forEach(function (c) { obs.observe(c); });
    }
  }

  function initLeadershipSwitcher() {
    var btns = document.querySelectorAll('.ini-tr-portrait-btn');
    var qMain = document.getElementById('iniQuoteMain');
    var qMuted = document.getElementById('iniQuoteMuted');
    var qAuthor = document.getElementById('iniQuoteAuthor');
    var qRole = document.getElementById('iniQuoteRole');

    if (!btns.length || !qMain || !qAuthor) return;

    btns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        btns.forEach(function (b) {
          b.classList.remove('is-active');
          b.setAttribute('aria-pressed', 'false');
        });
        btn.classList.add('is-active');
        btn.setAttribute('aria-pressed', 'true');

        qMain.textContent = btn.getAttribute('data-quote-main') || '';
        if (qMuted) qMuted.textContent = btn.getAttribute('data-quote-muted') || '';
        qAuthor.textContent = btn.getAttribute('data-author') || '';
        if (qRole) qRole.textContent = btn.getAttribute('data-role') || '';
      });
    });
  }

  function initNewsletterForms() {
    var forms = document.querySelectorAll('#iniDigestForm, .ini-subpage-newsletter-form');
    forms.forEach(function (form) {
      form.addEventListener('submit', function (e) {
        e.preventDefault();
        var input = form.querySelector('input[type="email"]');
        if (!input || !input.value.trim()) return;
        var emailVal = input.value.trim();

        var existing = form.nextElementSibling;
        if (existing && existing.classList.contains('ini-newsletter-status')) {
          existing.textContent = form.getAttribute('data-success-msg')
            ? form.getAttribute('data-success-msg') + ' (' + emailVal + ')'
            : 'Registered for INI scientific updates (' + emailVal + ').';
          existing.style.display = 'block';
        } else {
          var note = document.createElement('p');
          note.className = 'ini-newsletter-status mt-3 mb-0 small fw-semibold';
          note.style.color = form.closest('.ini-tr-cta-banner') ? '#FFFFFF' : '#1565C0';
          note.textContent = (form.getAttribute('data-success-msg') || 'Subscribed to INI scientific dispatch') + ' (' + emailVal + ')';
          form.insertAdjacentElement('afterend', note);
        }
        input.value = '';
      });
    });
  }

  function initModalEscape() {
    document.addEventListener('keydown', function (e) {
      if (e.key !== 'Escape') return;
      if (typeof window.closeLeaderModal === 'function') window.closeLeaderModal();
      if (typeof window.closeEventModal === 'function') window.closeEventModal();
      if (typeof window.closeResourceModal === 'function') window.closeResourceModal();
      if (typeof window.closeNewsModal === 'function') window.closeNewsModal();
    });
  }
})();
