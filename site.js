(() => {
  'use strict';

  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
  const phone = window.matchMedia('(max-width: 767px)');
  const loader = document.getElementById('loaderOverlay');
  function animatePageContent() {
    if (reduced.matches) return;
    const content = document.querySelectorAll(
      'main > :is(section, article, div):not(.section-ladder), .page-wrap > .policy-card > *, footer > .footer-inner'
    );
    const enter = element => element.classList.add('jello-content');
    if (!('IntersectionObserver' in window)) {
      content.forEach(enter);
      return;
    }
    const entrance = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          enter(entry.target);
          entrance.unobserve(entry.target);
        }
      });
    }, { threshold: .01 });
    content.forEach(element => entrance.observe(element));
  }

  if (loader) {
    // Reveal the content after the existing branded splash and its fade.
    window.setTimeout(() => {
      loader.classList.add('hidden');
      window.setTimeout(animatePageContent, 280);
    }, reduced.matches ? 120 : 800);
  } else {
    requestAnimationFrame(animatePageContent);
  }
  const body = document.body;
  const root = document.documentElement;
  const header = document.querySelector('.single-menu-header');
  const toggle = document.getElementById('hamburger');
  const overlay = document.getElementById('menuOverlay');

  // Add visual fills to text itself, leaving card, button, and header backgrounds intact.
  const effectSelector = '.fx-spotlight, .fx-topographic, .fx-dotmatrix';
  const headingSelector = 'h1, h2, h3, h4, h5, h6, [role="heading"], .logo-title, .media-modal-title, .contact-popup-title, .faq-q, .owner-popup-name';
  const textExclusions = 'script, style, noscript, svg, input, textarea, select, option, code, pre, .menu-item-icon, .powered-by-arrow, .arrow, .hoist-icon, .loader-logo';
  const textVisibility = 'IntersectionObserver' in window
    ? new IntersectionObserver(entries => {
        entries.forEach(entry => entry.target.classList.toggle('fx-visible', entry.isIntersecting));
      }, { rootMargin: phone.matches ? '0px' : '64px' })
    : null;

  function prepareTextEffect(node) {
    const parent = node.parentElement;
    if (!parent || !/[\p{L}\p{N}]/u.test(node.nodeValue)
        || parent.closest(effectSelector) || parent.closest(textExclusions)) {
      return null;
    }
    const effect = parent.closest('#sec-hero #heroTitle')
      ? 'fx-dotmatrix'
      : parent.closest(headingSelector)
        ? 'fx-topographic'
        : 'fx-spotlight';
    const span = document.createElement('span');
    span.className = effect;
    span.style.setProperty('--fx-text-ink', getComputedStyle(parent).color);
    return { node, span };
  }

  function applyTextEffect(prepared) {
    if (!prepared) return;
    const { node, span } = prepared;
    node.replaceWith(span);
    span.appendChild(node);
    if (textVisibility) textVisibility.observe(span);
    else span.classList.add('fx-visible');
  }

  function addTextEffect(node) {
    applyTextEffect(prepareTextEffect(node));
  }

  function decorateText(container) {
    if (container.nodeType === Node.TEXT_NODE) {
      addTextEffect(container);
      return;
    }
    if (container.nodeType !== Node.ELEMENT_NODE) return;
    if (container.closest(effectSelector) || container.closest(textExclusions)) return;
    const walker = document.createTreeWalker(container, NodeFilter.SHOW_TEXT);
    const textNodes = [];
    while (walker.nextNode()) textNodes.push(walker.currentNode);
    // Batch colour reads before inserting text spans, avoiding repeated style/layout flushes.
    textNodes.map(prepareTextEffect).forEach(applyTextEffect);
  }

  decorateText(body);
  // Existing dynamic text, such as counters and modal headings, keeps the same effect.
  new MutationObserver(records => {
    records.forEach(record => {
      if (record.type === 'characterData') {
        addTextEffect(record.target);
      } else {
        if (textVisibility) {
          record.removedNodes.forEach(node => {
            if (node.nodeType !== Node.ELEMENT_NODE || node.isConnected) return;
            if (node.matches(effectSelector)) textVisibility.unobserve(node);
            node.querySelectorAll(effectSelector).forEach(span => textVisibility.unobserve(span));
          });
        }
        record.addedNodes.forEach(decorateText);
      }
    });
  }).observe(body, { subtree: true, childList: true, characterData: true });

  document.querySelectorAll('[role="link"][tabindex="0"]').forEach(link => {
    link.addEventListener('keydown', event => {
      if (event.target === link && (event.key === 'Enter' || event.key === ' ')) {
        event.preventDefault();
        link.click();
      }
    });
  });

  if (header && toggle && overlay) {
    const menuInner = overlay.querySelector('.menu-inner');
    const brand = header.querySelector('.brand-quote-link');
    const measureHeader = () => {
      root.style.setProperty('--site-header-height', header.getBoundingClientRect().height + 'px');
    };
    measureHeader();
    if ('ResizeObserver' in window) new ResizeObserver(measureHeader).observe(header);
    window.addEventListener('resize', measureHeader, { passive: true });

    function setMenu(open, restoreFocus = true) {
      if (open) measureHeader();
      toggle.classList.toggle('active', open);
      toggle.setAttribute('aria-expanded', String(open));
      toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
      brand.inert = open;
      body.classList.toggle('menu-locked', open);
      overlay.classList.toggle('open', open);
      overlay.inert = !open;
      overlay.setAttribute('aria-hidden', String(!open));
      if (open) {
        // Keep the very same mechanism visible while the panel slides into place.
        requestAnimationFrame(() => {
          if (overlay.classList.contains('open')) {
            const first = overlay.querySelector('.menu-list a');
            if (first) first.focus({ preventScroll: true });
          }
        });
      } else if (restoreFocus) {
        toggle.focus({ preventScroll: true });
      }
    }

    toggle.addEventListener('click', () => setMenu(!overlay.classList.contains('open')));
    overlay.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => setMenu(false, false));
    });
    overlay.addEventListener('click', event => {
      if (!menuInner.contains(event.target)) setMenu(false);
    });
    document.addEventListener('keydown', event => {
      if (!overlay.classList.contains('open')) return;
      if (event.key === 'Escape') {
        event.preventDefault();
        setMenu(false);
      }
      if (event.key === 'Tab') {
        const links = Array.from(overlay.querySelectorAll('a[href]'));
        const last = links[links.length - 1];
        if (event.shiftKey && document.activeElement === toggle) {
          event.preventDefault();
          last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
          event.preventDefault();
          toggle.focus();
        }
      }
    });
  }

  const pageUp = document.getElementById('pageUp');
  const pageDown = document.getElementById('pageDown');
  function scrollPage(direction) {
    window.scrollBy({
      top: direction * Math.max(240, window.innerHeight * .82),
      behavior: reduced.matches ? 'auto' : 'smooth'
    });
  }
  if (pageUp && pageDown) {
    pageUp.addEventListener('click', () => scrollPage(-1));
    pageDown.addEventListener('click', () => scrollPage(1));
  }

  const ladderLinks = Array.from(document.querySelectorAll('.section-ladder a[href^="#"], #menuOverlay .menu-list a[href^="#"]'));
  const ladderTargets = ladderLinks.map(link => ({ link, target: document.getElementById(link.hash.slice(1)) })).filter(item => item.target);
  const lines = document.getElementById('slantLines');
  const ocean = document.getElementById('bgLayer');
  let scheduled = false;
  let settleTimer;
  let lastLadderUpdate = -Infinity;
  let lastActiveTarget = null;
  function updateViewport() {
    scheduled = false;
    const scrollY = window.scrollY;
    const scrollRange = Math.max(0, root.scrollHeight - window.innerHeight);
    const progress = Math.max(0, Math.min(1, scrollY / Math.max(1, scrollRange)));

    // Read the current anchor before writing visual styles. Phones need fewer active-state updates.
    const now = performance.now();
    let activeTarget = null;
    if (ladderTargets.length && (!phone.matches || now - lastLadderUpdate >= 100)) {
      lastLadderUpdate = now;
      activeTarget = ladderTargets.reduce((closest, item) => {
        const distance = Math.abs(item.target.getBoundingClientRect().top - window.innerHeight * .25);
        return distance < closest.distance ? { target: item.target, distance } : closest;
      }, { target: null, distance: Infinity }).target;
    }

    if (pageUp && pageDown) {
      const upDisabled = scrollY <= 2;
      const downDisabled = scrollY >= scrollRange - 2;
      if (pageUp.disabled !== upDisabled) pageUp.disabled = upDisabled;
      if (pageDown.disabled !== downDisabled) pageDown.disabled = downDisabled;
    }
    if (lines && !reduced.matches) {
      // Both desktop and phone patterns tile continuously. Mobile moves just one layer.
      lines.style.setProperty('--slant-primary', (scrollY * .46 % 104) + 'px');
      if (!phone.matches) {
        lines.style.setProperty('--slant-secondary', (scrollY * .24 % 156) + 'px');
        lines.style.setProperty('--blueprint-shift', Math.round(progress * 36) + 'px');
      }
    }
    if (ocean && !reduced.matches && !phone.matches) {
      ocean.style.setProperty('--ocean-shift', Math.round(progress * 26) + 'px');
    }
    if (activeTarget && activeTarget !== lastActiveTarget) {
      lastActiveTarget = activeTarget;
      ladderTargets.forEach(({link,target}) => {
        if (target === activeTarget) link.setAttribute('aria-current', 'location');
        else link.removeAttribute('aria-current');
      });
    }
  }
  function onScroll() {
    if (!scheduled) {
      requestAnimationFrame(updateViewport);
      scheduled = true;
    }
    if (!reduced.matches) {
      if (!body.classList.contains('is-scrolling')) body.classList.add('is-scrolling');
      clearTimeout(settleTimer);
      settleTimer = setTimeout(() => {
        body.classList.remove('is-scrolling');
        // Settle the mobile active section immediately after the user's scroll.
        lastLadderUpdate = -Infinity;
        if (!scheduled) {
          requestAnimationFrame(updateViewport);
          scheduled = true;
        }
      }, 180);
    }
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  window.addEventListener('resize', onScroll, { passive: true });
  window.addEventListener('load', updateViewport);
  if ('ResizeObserver' in window) new ResizeObserver(updateViewport).observe(body);
  updateViewport();

  if ('IntersectionObserver' in window && !reduced.matches) {
    const reveal = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('reveal-observed');
          reveal.unobserve(entry.target);
        }
      });
    }, { threshold: .12 });
    document.querySelectorAll('main .reveal-on-load, main .section, .service-section, .contract-section').forEach(element => {
      if (element.getBoundingClientRect().top > window.innerHeight) reveal.observe(element);
    });
  }
})();
