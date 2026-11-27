/**
 * Indonesia Neuroscience Institute (INI) — Travel Ease Editorial Motion & Interactions
 * Stack: GSAP 3.12.7 + ScrollTrigger + Swiper 11
 */
(function () {
  'use strict';

  var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var hasGSAP = typeof window.gsap !== 'undefined';
  var hasScrollTrigger = hasGSAP && typeof window.ScrollTrigger !== 'undefined';

  if (hasScrollTrigger) {
    window.gsap.registerPlugin(window.ScrollTrigger);
  }

  /**
   * 1. Section 2: Interactive 2x2 Features Highlighting 3-Photo Stack
   */
  function initOfferStackInteraction() {
    var grid = document.getElementById('iniOfferGrid');
    if (!grid) return;

    var features = Array.prototype.slice.call(grid.querySelectorAll('.ini-te-feature-item[data-stack-target]'));
    var cards = Array.prototype.slice.call(grid.querySelectorAll('.ini-te-stack-card'));
    if (!features.length || !cards.length) return;

    function highlightPair(featureEl) {
      var targetIdx = parseInt(featureEl.getAttribute('data-stack-target') || '0', 10);
      features.forEach(function (f) { f.classList.toggle('is-active', f === featureEl); });
      cards.forEach(function (c, i) { c.classList.toggle('is-highlighted', i === targetIdx); });
    }

    features.forEach(function (feat) {
      feat.addEventListener('mouseenter', function () { highlightPair(feat); });
      feat.addEventListener('focus', function () { highlightPair(feat); });
    });
  }

  /**
   * 3. Section 3: Filterable 3-Column Showcase Tabs
   */
  function initFilterableShowcase() {
    var tabWrap = document.getElementById('iniFilterTabs');
    var grid = document.getElementById('iniShowcaseGrid');
    if (!tabWrap || !grid) return;

    var filterBtns = Array.prototype.slice.call(tabWrap.querySelectorAll('.ini-te-filter-btn[data-filter]'));
    var cards = Array.prototype.slice.call(grid.querySelectorAll('.ini-te-showcase-card[data-groups]'));

    function applyFilter(filterKey) {
      filterBtns.forEach(function (btn) {
        var active = btn.getAttribute('data-filter') === filterKey;
        btn.classList.toggle('is-active', active);
        btn.setAttribute('aria-selected', active ? 'true' : 'false');
      });

      var shown = [];
      cards.forEach(function (card) {
        var groups = (card.getAttribute('data-groups') || '').split(/\s+/);
        var match = groups.indexOf(filterKey) !== -1;
        card.classList.toggle('is-hidden-by-filter', !match);
        if (match) shown.push(card);
      });

      if (hasGSAP && !prefersReduced && shown.length) {
        window.gsap.fromTo(
          shown,
          { y: 18, opacity: 0, scale: 0.985 },
          { y: 0, opacity: 1, scale: 1, duration: 0.46, stagger: 0.06, ease: 'power3.out', clearProps: 'transform,opacity' }
        );
      }

      if (hasScrollTrigger) {
        window.ScrollTrigger.refresh();
      }
    }

    filterBtns.forEach(function (btn, idx) {
      btn.addEventListener('click', function () {
        applyFilter(btn.getAttribute('data-filter'));
      });
      btn.addEventListener('keydown', function (e) {
        if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') {
          e.preventDefault();
          var dir = e.key === 'ArrowRight' ? 1 : -1;
          var nextBtn = filterBtns[(idx + dir + filterBtns.length) % filterBtns.length];
          applyFilter(nextBtn.getAttribute('data-filter'));
          nextBtn.focus();
        }
      });
    });

    applyFilter('featured');
  }

  /**
   * 4. Section 4: Frosted Glass Timeline Slider (Upcoming Events / Stroke FAST Protocol)
   */
  function initGlassTimelineBand() {
    var band = document.getElementById('iniGlassBand');
    var dataNode = document.getElementById('iniGlassSlidesData');
    if (!band || !dataNode) return;

    var slidesMeta = [];
    try {
      slidesMeta = JSON.parse(dataNode.textContent || '[]');
    } catch (e) {
      slidesMeta = [];
    }
    if (!slidesMeta.length) return;

    var panels = Array.prototype.slice.call(band.querySelectorAll('.ini-te-glass-panel[data-glass-panel]'));
    var dots = Array.prototype.slice.call(band.querySelectorAll('#iniGlassDots .ini-te-dot'));
    var prevBtn = document.getElementById('iniGlassPrev');
    var nextBtn = document.getElementById('iniGlassNext');

    var kickerEl = document.getElementById('iniGlassKicker');
    var titleEl = document.getElementById('iniGlassTitle');
    var subEl = document.getElementById('iniGlassLocation');
    var descEl = document.getElementById('iniGlassDesc');
    var ctaEl = document.getElementById('iniGlassCta');
    var bgImgEl = document.getElementById('iniGlassBgImg');

    var current = 0;

    function goToSlide(idx) {
      var target = ((idx % slidesMeta.length) + slidesMeta.length) % slidesMeta.length;
      current = target;
      var meta = slidesMeta[target];

      dots.forEach(function (dot, i) {
        var active = i === target;
        dot.classList.toggle('is-active', active);
        dot.setAttribute('aria-pressed', active ? 'true' : 'false');
      });

      var activePanel = null;
      panels.forEach(function (panel, i) {
        var active = i === target;
        panel.classList.toggle('is-active', active);
        if (active) activePanel = panel;
      });

      if (meta) {
        if (kickerEl) kickerEl.textContent = meta.kicker || '';
        if (titleEl) titleEl.innerHTML = meta.title_html || '';
        if (subEl) subEl.textContent = meta.subtitle || '';
        if (descEl) descEl.textContent = meta.desc || '';
        if (ctaEl) {
          ctaEl.href = meta.cta_url || '#';
          var labelSpan = ctaEl.querySelector('span:first-child');
          if (labelSpan) labelSpan.textContent = meta.cta_label || 'Explore';
        }
        if (bgImgEl && meta.bg_image && bgImgEl.src.indexOf(meta.bg_image) === -1) {
          bgImgEl.src = meta.bg_image;
        }
      }

      if (hasGSAP && !prefersReduced) {
        if (activePanel) {
          var rows = activePanel.querySelectorAll('.ini-te-timeline-row');
          window.gsap.fromTo(
            rows,
            { x: 16, opacity: 0 },
            { x: 0, opacity: 1, duration: 0.44, stagger: 0.07, ease: 'power3.out', clearProps: 'transform,opacity' }
          );
        }
        var copyEls = [kickerEl, titleEl, subEl, descEl].filter(Boolean);
        window.gsap.fromTo(
          copyEls,
          { y: 10, opacity: 0.3 },
          { y: 0, opacity: 1, duration: 0.36, stagger: 0.04, ease: 'power2.out', clearProps: 'transform,opacity' }
        );
      }
    }

    if (prevBtn) prevBtn.addEventListener('click', function () { goToSlide(current - 1); });
    if (nextBtn) nextBtn.addEventListener('click', function () { goToSlide(current + 1); });
    dots.forEach(function (dot, i) {
      dot.addEventListener('click', function () { goToSlide(i); });
    });
  }

  /**
   * 5. SplitText Mask Helpers + GSAP & ScrollTrigger Choreography
   */
  function splitIntoLines(el) {
    if (!el || el.dataset.iniSplitted === '1') {
      return el ? el.querySelectorAll('.ini-split-line') : [];
    }
    var rawHtml = el.innerHTML.trim();
    var parts = rawHtml.split(/<br\s*\/?>/i);
    if (parts.length <= 1) parts = [rawHtml];

    var out = '';
    parts.forEach(function (part) {
      var trimmed = part.trim();
      if (!trimmed) return;
      out += '<span class="ini-split-line-mask"><span class="ini-split-line">' + trimmed + '</span></span>';
    });
    if (out) el.innerHTML = out;
    el.dataset.iniSplitted = '1';
    return el.querySelectorAll('.ini-split-line');
  }

  function initGSAPChoreography() {
    document.documentElement.classList.add('ini-anim-ready');

    if (!hasGSAP || prefersReduced) {
      document.querySelectorAll('[data-ini-count]').forEach(function (el) {
        var target = parseInt(el.getAttribute('data-target') || '0', 10);
        var suffix = el.getAttribute('data-suffix') || '';
        var comma = el.getAttribute('data-comma') === '1';
        el.textContent = (comma ? target.toLocaleString('en-US') : String(target)) + suffix;
      });
      return;
    }

    var gsap = window.gsap;

    // A) Above-the-fold Hero or Subhero Kinetic Entrance
    var heroSection = document.querySelector('.ini-te-hero, .ini-te-subhero');
    if (heroSection) {
      var heroImg = heroSection.querySelector('.ini-te-hero-media img');
      var heroCrumb = heroSection.querySelector('.ini-te-breadcrumbs');
      var heroKicker = heroSection.querySelector('.ini-te-kicker');
      var heroH1 = heroSection.querySelector('.ini-te-hero-h1, .ini-te-subhero-h1');
      var heroSub = heroSection.querySelector('.ini-te-hero-sub, .ini-te-bordered-copy');
      var heroActions = heroSection.querySelector('.ini-te-hero-actions');

      var tl = gsap.timeline({ defaults: { ease: 'power4.out' } });

      if (heroImg) {
        tl.fromTo(heroImg, { scale: 1.07 }, { scale: 1, duration: 1.5, ease: 'power2.out', clearProps: 'transform' }, 0);
      }
      if (heroCrumb) {
        tl.from(heroCrumb, { y: 10, opacity: 0, duration: 0.45, clearProps: 'transform,opacity' }, 0.03);
      }
      if (heroKicker) {
        tl.from(heroKicker, { y: 12, opacity: 0, duration: 0.5, clearProps: 'transform,opacity' }, 0.05);
      }
      if (heroH1) {
        var lines = splitIntoLines(heroH1);
        if (lines.length) {
          tl.from(lines, { yPercent: 108, duration: 0.85, stagger: 0.1, clearProps: 'transform' }, 0.12);
        }
      }
      if (heroSub) {
        tl.from(heroSub, { y: 16, opacity: 0, duration: 0.55, ease: 'power3.out', clearProps: 'transform,opacity' }, 0.3);
      }
      if (heroActions) {
        tl.from(heroActions.children, { y: 16, opacity: 0, duration: 0.5, stagger: 0.08, ease: 'power3.out', clearProps: 'transform,opacity' }, 0.4);
      }
    }

    if (!hasScrollTrigger) return;
    var ScrollTrigger = window.ScrollTrigger;

    // B) Masked SplitText Headings on Scroll
    document.querySelectorAll('[data-ini-split="lines"]').forEach(function (el) {
      if (el.closest('.ini-te-hero')) return;
      var lines = splitIntoLines(el);
      if (!lines.length) return;
      gsap.from(lines, {
        yPercent: 106,
        duration: 0.82,
        stagger: 0.08,
        ease: 'power3.out',
        clearProps: 'transform',
        scrollTrigger: {
          trigger: el,
          start: 'top 90%',
          once: true,
        },
      });
    });

    // C) Generic Section Reveals
    document.querySelectorAll('[data-ini-reveal]').forEach(function (el) {
      gsap.from(el, {
        y: 26,
        opacity: 0,
        duration: 0.72,
        ease: 'power3.out',
        clearProps: 'transform,opacity',
        scrollTrigger: {
          trigger: el,
          start: 'top 89%',
          once: true,
        },
      });
    });

    // D) Staggered Card Grids
    document.querySelectorAll('[data-ini-stagger]').forEach(function (group) {
      var items = group.querySelectorAll('[data-ini-stagger-item]');
      if (!items.length) return;
      gsap.from(items, {
        y: 22,
        opacity: 0,
        duration: 0.65,
        stagger: 0.08,
        ease: 'power3.out',
        clearProps: 'transform,opacity',
        scrollTrigger: {
          trigger: group,
          start: 'top 88%',
          once: true,
        },
      });
    });

    // E) Hero, Subhero & Glass Band Subtle Scrub Depth
    document.querySelectorAll('.ini-te-hero-media, .ini-te-glass-bg img').forEach(function (target) {
      var triggerEl = target.closest('.ini-te-hero, .ini-te-subhero, .ini-te-glass-band');
      if (!triggerEl) return;
      gsap.fromTo(
        target,
        { yPercent: -2 },
        {
          yPercent: 4,
          ease: 'none',
          scrollTrigger: {
            trigger: triggerEl,
            start: 'top bottom',
            end: 'bottom top',
            scrub: true,
          },
        }
      );
    });

    // F) Differential Parallax Depth on Section 2 Stacked Photo Cards (Desktop)
    if (window.innerWidth >= 992) {
      document.querySelectorAll('.ini-te-stack-card').forEach(function (card, idx) {
        gsap.fromTo(
          card,
          { y: (idx + 1) * 10 },
          {
            y: (idx + 1) * -10,
            ease: 'none',
            scrollTrigger: {
              trigger: '#iniOfferGrid',
              start: 'top bottom',
              end: 'bottom top',
              scrub: true,
            },
          }
        );
      });

      // Pointer parallax on giant quote watermark in Section 5
      var quoteSection = document.getElementById('leadership-voices');
      var bigQuote = quoteSection ? quoteSection.querySelector('.ini-te-big-quote') : null;
      if (quoteSection && bigQuote) {
        var qx = gsap.quickTo(bigQuote, 'x', { duration: 0.65, ease: 'power3.out' });
        var qy = gsap.quickTo(bigQuote, 'y', { duration: 0.65, ease: 'power3.out' });
        quoteSection.addEventListener('mousemove', function (e) {
          var rect = quoteSection.getBoundingClientRect();
          qx(((e.clientX - rect.left) / rect.width - 0.5) * 20);
          qy(((e.clientY - rect.top) / rect.height - 0.5) * 16);
        });
        quoteSection.addEventListener('mouseleave', function () {
          qx(0);
          qy(0);
        });
      }
    }

    // G) KPI Count-Up
    document.querySelectorAll('[data-ini-count]').forEach(function (el) {
      var target = parseInt(el.getAttribute('data-target') || '0', 10);
      var suffix = el.getAttribute('data-suffix') || '';
      var useComma = el.getAttribute('data-comma') === '1';
      var proxy = { val: 0 };

      gsap.to(proxy, {
        val: target,
        duration: 1.5,
        ease: 'power2.out',
        scrollTrigger: {
          trigger: el,
          start: 'top 92%',
          once: true,
        },
        onUpdate: function () {
          var current = Math.round(proxy.val);
          el.textContent = (useComma ? current.toLocaleString('en-US') : String(current)) + suffix;
        },
      });
    });

    ScrollTrigger.refresh();
  }

  /**
   * 6. Peeking Voices & Membership Privileges Carousel (#iniPeekSwiper)
   */
  function initPeekingCarousel() {
    var el = document.querySelector('.ini-te-peek-swiper');
    if (!el || typeof window.Swiper === 'undefined') return;

    var prevBtn = document.getElementById('iniPeekPrev');
    var nextBtn = document.getElementById('iniPeekNext');

    var peekSwiper = new window.Swiper(el, {
      slidesPerView: 'auto',
      spaceBetween: 20,
      grabCursor: true,
      speed: 550,
      navigation: {
        prevEl: prevBtn,
        nextEl: nextBtn,
      },
    });

    if (prevBtn) prevBtn.addEventListener('click', function () { peekSwiper.slidePrev(); });
    if (nextBtn) nextBtn.addEventListener('click', function () { peekSwiper.slideNext(); });
  }

  /**
   * 7. FAQ Accordion
   */
  function initFaqAccordion() {
    var items = Array.prototype.slice.call(document.querySelectorAll('.ini-faq-item'));
    if (!items.length) return;

    items.forEach(function (item) {
      var btn = item.querySelector('.ini-faq-toggle');
      var plus = item.querySelector('.ini-faq-plus');
      if (!btn) return;

      btn.addEventListener('click', function () {
        var willOpen = !item.classList.contains('is-open');
        items.forEach(function (other) {
          other.classList.remove('is-open');
          var ob = other.querySelector('.ini-faq-toggle');
          var op = other.querySelector('.ini-faq-plus');
          if (ob) ob.setAttribute('aria-expanded', 'false');
          if (op) op.textContent = '+';
        });
        if (willOpen) {
          item.classList.add('is-open');
          btn.setAttribute('aria-expanded', 'true');
          if (plus) plus.textContent = '−';
        }
      });
    });
  }

  /**
   * 8. President Scientific Vision Modal
   */
  function initVisionModal() {
    var openBtn = document.getElementById('iniOpenVisionModal');
    var modal = document.getElementById('iniVisionModal');
    var closeBtn = document.getElementById('iniCloseVisionModal');
    if (!openBtn || !modal) return;

    var dialog = modal.querySelector('.ini-vision-dialog');
    var lastFocused = null;

    function openModal() {
      lastFocused = document.activeElement;
      modal.classList.add('is-open');
      modal.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';

      if (hasGSAP && !prefersReduced && dialog) {
        window.gsap.fromTo(dialog, { y: 20, opacity: 0, scale: 0.98 }, { y: 0, opacity: 1, scale: 1, duration: 0.34, ease: 'power3.out', clearProps: 'transform,opacity' });
      }
      if (closeBtn) closeBtn.focus();
    }

    function closeModal() {
      if (!modal.classList.contains('is-open')) return;
      modal.classList.remove('is-open');
      modal.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
      if (lastFocused && typeof lastFocused.focus === 'function') lastFocused.focus();
      else openBtn.focus();
    }

    openBtn.addEventListener('click', openModal);
    if (closeBtn) closeBtn.addEventListener('click', closeModal);
    modal.addEventListener('click', function (e) { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && modal.classList.contains('is-open')) closeModal(); });
  }

  /**
   * 9. Global Partners Swiper Carousel + Progress Sync
   */
  function initPartnerSwiper() {
    var swiperEl = document.querySelector('.ini-partner-swiper');
    if (!swiperEl || typeof window.Swiper === 'undefined') return;

    var progressFill = document.getElementById('iniPartnerProgress');
    var prevBtn = document.getElementById('iniPartnerPrev');
    var nextBtn = document.getElementById('iniPartnerNext');

    function syncProgress(swiper) {
      if (!progressFill || !swiper) return;
      var ratio = typeof swiper.progress === 'number' ? swiper.progress : 0;
      var width = Math.min(100, Math.max(18, 20 + ratio * 80));
      progressFill.style.width = width.toFixed(1) + '%';
    }

    var partnerSwiper = new window.Swiper(swiperEl, {
      slidesPerView: 'auto',
      spaceBetween: 24,
      freeMode: { enabled: true, momentumBounce: false },
      grabCursor: true,
      loop: false,
      speed: 550,
      autoplay: prefersReduced
        ? false
        : { delay: 2800, disableOnInteraction: false, pauseOnMouseEnter: true },
      navigation: { prevEl: prevBtn, nextEl: nextBtn },
      on: {
        init: syncProgress,
        progress: syncProgress,
        slideChange: syncProgress,
      },
    });

    if (prevBtn) prevBtn.addEventListener('click', function () { partnerSwiper.slidePrev(); });
    if (nextBtn) nextBtn.addEventListener('click', function () { partnerSwiper.slideNext(); });
  }

  /**
   * 10. Weekly Digest Inline Feedback
   */
  function initDigestForm() {
    var form = document.getElementById('iniDigestForm');
    var input = document.getElementById('iniDigestEmail');
    var feedback = document.getElementById('iniDigestFeedback');
    if (!form || !input || !feedback) return;

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var val = (input.value || '').trim();
      if (!val || val.indexOf('@') === -1) {
        input.focus();
        return;
      }
      var msg = form.getAttribute('data-success-msg') || 'Thank you! Subscribed to INI Digest.';
      feedback.textContent = msg + ' (' + val + ')';
      input.value = '';
    });
  }

  /**
   * 11. Subpage Enhancements (Inline Newsletter, Escape Close on Custom Modals, Subnav Active Highlight)
   */
  function initSubpageEnhancements() {
    document.querySelectorAll('.ini-subpage-newsletter-form').forEach(function (form) {
      form.addEventListener('submit', function (e) {
        e.preventDefault();
        var input = form.querySelector('input[type="email"]');
        var feedback = form.parentElement ? form.parentElement.querySelector('.ini-newsletter-feedback') : null;
        var val = input ? (input.value || '').trim() : '';
        if (!val || val.indexOf('@') === -1) {
          if (input) input.focus();
          return;
        }
        if (feedback) {
          var msg = form.getAttribute('data-success-msg') || 'Subscribed!';
          feedback.textContent = msg + ' (' + val + ')';
        }
        if (input) input.value = '';
      });
    });

    document.addEventListener('keydown', function (e) {
      if (e.key !== 'Escape') return;
      ['leaderModal', 'eventModal', 'resourceReaderModal', 'newsReaderModal'].forEach(function (id) {
        var modal = document.getElementById(id);
        if (modal && modal.style.display === 'flex') {
          modal.style.display = 'none';
        }
      });
    });
  }

  function boot() {
    initOfferStackInteraction();
    initFilterableShowcase();
    initGlassTimelineBand();
    initGSAPChoreography();
    initPeekingCarousel();
    initFaqAccordion();
    initVisionModal();
    initPartnerSwiper();
    initDigestForm();
    initSubpageEnhancements();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();
