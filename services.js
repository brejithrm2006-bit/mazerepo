const bgLayer = document.getElementById('bgLayer');
  const slantLines = document.getElementById('slantLines');
  const sections = Array.from(document.querySelectorAll('.section-scroll'));

  function applyBackgroundByIndex(idx) {
    bgLayer.dataset.depth = String(idx % 3);
    slantLines.dataset.shift = String(idx % 2);
  }

  let currentIndex = 0;

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const idx = parseInt(entry.target.getAttribute('data-index'), 10);
        currentIndex = idx;
        applyBackgroundByIndex(idx);
      }
    });
  }, { threshold: 0.5 });

  sections.forEach((sec, i) => {
    sec.setAttribute('data-index', i.toString());
    observer.observe(sec);
  });

  applyBackgroundByIndex(0);


  // Modal
  const mediaModal      = document.getElementById('mediaModal');
  const mediaModalBody  = document.getElementById('mediaModalBody');
  const mediaModalTitle = document.getElementById('mediaModalTitle');
  const mediaModalClose = document.getElementById('mediaModalClose');

  function openMediaModal(sourceEl, title) {
    Array.from(mediaModalBody.children).forEach((child) => {
      if (!child.classList.contains('media-watermark')) {
        mediaModalBody.removeChild(child);
      }
    });

    let clone;
    if (sourceEl.tagName.toLowerCase() === 'video') {
      clone = document.createElement('video');
      clone.src = sourceEl.currentSrc || sourceEl.src;
      clone.controls = true;
      clone.autoplay = true;
      clone.playsInline = true;
    } else {
      clone = document.createElement('img');
      clone.src = sourceEl.src;
      clone.alt = '';
    }
    mediaModalBody.insertBefore(clone, mediaModalBody.firstChild);

    mediaModalTitle.textContent = title || 'Service';
    mediaModal.classList.add('open');
  }

  function closeMediaModal() {
    mediaModal.classList.remove('open');
    const v = mediaModalBody.querySelector('video');
    if (v) v.pause();
  }

  mediaModalClose.addEventListener('click', closeMediaModal);
  mediaModal.addEventListener('click', (e) => {
    if (e.target === mediaModal) {
      closeMediaModal();
    }
  });

  // Carousels: auto-slide + longer on video + 2s pause window after arrow clicks
  const carousels = document.querySelectorAll('.service-carousel');
  const mobileMedia = window.matchMedia('(max-width: 767px)');

  carousels.forEach((carousel) => {
    const items = Array.from(carousel.querySelectorAll('.service-carousel-item'));
    if (!items.length) return;

    let active = 0;
    const baseIntervalMs = 2000;
    const videoExtraMs   = 4000;
    let autoTimer = null;
    let userPauseTimeout = null;
    let autoEnabled = true;
    const observesVisibility = 'IntersectionObserver' in window;
    let carouselVisible = !observesVisibility;
    const canRun = () => !mobileMedia.matches || carouselVisible;

    const prevBtn = carousel.querySelector('.carousel-prev');
    const nextBtn = carousel.querySelector('.carousel-next');

    function updateClasses() {
      items.forEach((item) => {
        item.classList.remove('active', 'peek-left', 'peek-right');
      });

      const leftIndex  = (active - 1 + items.length) % items.length;
      const rightIndex = (active + 1) % items.length;

      items[active].classList.add('active');
      if (items.length > 1) {
        items[leftIndex].classList.add('peek-left');
        items[rightIndex].classList.add('peek-right');
      }
    }

    function resetVideoHandlersAndPlayback() {
      items.forEach(item => {
        const v = item.querySelector('video');
        if (v) {
          v.onended = null;
          v.pause();
          v.currentTime = 0;
        }
      });
    }

    function isActiveVideo() {
      const currentItem = items[active];
      return currentItem.dataset.type === 'video';
    }

    function setupVideoForActive() {
      const currentItem = items[active];
      const videoEl = currentItem.querySelector('video');
      if (!videoEl || !canRun()) return;

      videoEl.muted = true;
      videoEl.playsInline = true;
      videoEl.play().catch(() => {});
      videoEl.onended = () => {
        if (!autoEnabled || !canRun()) return;
        nextSlide();
      };
    }

    function showSlide(index) {
      active = (index + items.length) % items.length;
      resetVideoHandlersAndPlayback();
      updateClasses();
      if (isActiveVideo()) {
        setupVideoForActive();
      }
    }

    function nextSlide() {
      showSlide(active + 1);
    }

    function prevSlide() {
      showSlide(active - 1);
    }

    function clearAuto() {
      if (autoTimer) {
        clearTimeout(autoTimer);
        autoTimer = null;
      }
    }

    function scheduleNextAuto() {
      clearAuto();
      if (!autoEnabled || !canRun()) return;

      let delay = baseIntervalMs;
      if (isActiveVideo()) {
        delay += videoExtraMs;
      }

      autoTimer = setTimeout(() => {
        if (isActiveVideo()) {
          const currentItem = items[active];
          const v = currentItem.querySelector('video');
          if (v && !v.paused && !v.ended) {
            scheduleNextAuto();
            return;
          }
        }
        nextSlide();
        scheduleNextAuto();
      }, delay);
    }

    function restartAutoAfterUserPause() {
      autoEnabled = false;
      clearAuto();

      if (userPauseTimeout) {
        clearTimeout(userPauseTimeout);
      }
      userPauseTimeout = setTimeout(() => {
        autoEnabled = true;
        scheduleNextAuto();
      }, 2000);
    }

    function syncPlayback() {
      if (!canRun()) {
        clearAuto();
        const video = items[active].querySelector('video');
        if (video) video.pause();
        return;
      }
      if (isActiveVideo()) setupVideoForActive();
      if (items.length > 1 || isActiveVideo()) scheduleNextAuto();
    }

    // On phones, only the visible carousel runs a timer or decodes video.
    updateClasses();
    if (mobileMedia.matches && observesVisibility) {
      items.forEach(item => {
        const video = item.querySelector('video');
        if (video) video.preload = 'none';
      });
    }
    if (observesVisibility) {
      const visibility = new IntersectionObserver(([entry]) => {
        if (carouselVisible === entry.isIntersecting) return;
        carouselVisible = entry.isIntersecting;
        if (mobileMedia.matches) syncPlayback();
      }, { threshold: .1 });
      visibility.observe(carousel);
      mobileMedia.addEventListener('change', syncPlayback);
    }
    if (mobileMedia.matches) {
      syncPlayback();
    } else {
      if (isActiveVideo()) setupVideoForActive();
      scheduleNextAuto();
    }

    prevBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      prevSlide();
      restartAutoAfterUserPause();
    });

    nextBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      nextSlide();
      restartAutoAfterUserPause();
    });

    items.forEach((item) => {
      const media = item.querySelector('img, video');
      if (!media) return;
      media.addEventListener('click', () => {
        openMediaModal(
          media,
          carousel.getAttribute('data-service-title') || ''
        );
      });
    });
  });

  // Hash navigation highlight
  if (window.location.hash) {
    const id = window.location.hash.substring(1);
    const el = document.getElementById(id);
    if (el) {
      el.style.boxShadow = "0 0 0 3px rgba(255,213,79,0.6)";
      el.scrollIntoView({ behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth', block: 'center' });
      setTimeout(() => {
        el.style.boxShadow = "";
      }, 2000);
    }
  }


  // FIXED CONTACT POPUP BEHAVIOUR
  const contactPopup = document.getElementById('contactPopup');
  const contactPopupClose = document.getElementById('contactPopupClose');

  contactPopup.addEventListener('click', (e) => {
    if (e.target === contactPopupClose) return;
    window.location.href = 'contact.php';
  });

  contactPopupClose.addEventListener('click', (e) => {
    e.stopPropagation();
    contactPopup.classList.add('hidden');
  });

  // PER-SERVICE EASY CONTACT: build WhatsApp message per service
  const waBaseNumber = '96895789594'; // international format without +
  const waLinks = document.querySelectorAll('.service-contact-row .service-wa-link');

  waLinks.forEach(link => {
    const row = link.closest('.service-contact-row');
    if (!row) return;
    const title = row.getAttribute('data-service-title') || '';
    const desc  = row.getAttribute('data-service-desc') || '';

    const msg = `Hello, I am interested in your service: ${title}. ${desc ? 'Details: ' + desc : ''}`;
    const encoded = encodeURIComponent(msg);
    // Format wa.me link with text parameter.[web:524][web:528]
    const href = `https://wa.me/${waBaseNumber}?text=${encoded}`;
    link.setAttribute('href', href);
  });

  const questionPopup = document.getElementById('questionPopup');
  questionPopup.addEventListener('click', () => {
    window.location.href = 'ask-question.php';
  });
