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
  const mediaModal = document.getElementById('mediaModal');
  const mediaModalBody = document.getElementById('mediaModalBody');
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

    mediaModalTitle.textContent = title || 'Contract';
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

  // Slider logic (per contract section) – autoplay + dots + click opens modal
  const SLIDE_INTERVAL = 3500; // ms
  const mobileMedia = window.matchMedia('(max-width: 767px)');

  document.querySelectorAll('[data-slider]').forEach((sliderEl) => {
    const track = sliderEl.querySelector('[data-slider-track]');
    const slides = Array.from(sliderEl.querySelectorAll('[data-slide]'));
    const dotsContainer = sliderEl.querySelector('[data-slider-dots]');
    const dots = dotsContainer ? Array.from(dotsContainer.querySelectorAll('[data-slider-dot]')) : [];
    let current = 0;
    let timer = null;
    const observesVisibility = 'IntersectionObserver' in window;
    let sliderVisible = !observesVisibility;
    const canRun = () => !mobileMedia.matches || sliderVisible;

    if (!slides.length) return;

    function goTo(index) {
      current = index;
      const offset = -index * 100;
      track.style.transform = 'translateX(' + offset + '%)';

      dots.forEach((dot, i) => {
        dot.classList.toggle('active', i === index);
      });

      slides.forEach((slide, i) => {
        const v = slide.querySelector('video');
        if (v) {
          if (i === index && canRun()) {
            v.play().catch(() => {});
          } else {
            v.pause();
            if (i !== index) v.currentTime = 0;
          }
        }
      });
    }

    function next() {
      const nextIndex = (current + 1) % slides.length;
      goTo(nextIndex);
    }

    function stopAuto() {
      if (timer) clearInterval(timer);
      timer = null;
    }

    function startAuto() {
      stopAuto();
      if (canRun() && slides.length > 1) {
        timer = setInterval(next, SLIDE_INTERVAL);
      }
    }

    function syncPlayback() {
      const video = slides[current].querySelector('video');
      if (!canRun()) {
        stopAuto();
        if (video) video.pause();
        return;
      }
      if (video) video.play().catch(() => {});
      startAuto();
    }

    dots.forEach((dot) => {
      dot.addEventListener('click', () => {
        const idx = parseInt(dot.getAttribute('data-index'), 10) || 0;
        goTo(idx);
        startAuto();
      });
    });

    slides.forEach((slide) => {
      slide.addEventListener('click', () => {
        const section = slide.closest('.contract-section');
        const title = section ? section.querySelector('h2').textContent : 'Contract';
        const innerMedia = slide.querySelector('img, video');
        if (innerMedia) {
          openMediaModal(innerMedia, title);
        }
      });
    });

    if (mobileMedia.matches && observesVisibility) {
      slides.forEach(slide => {
        const video = slide.querySelector('video');
        if (video) video.preload = 'none';
      });
    }
    if (observesVisibility) {
      const visibility = new IntersectionObserver(([entry]) => {
        if (sliderVisible === entry.isIntersecting) return;
        sliderVisible = entry.isIntersecting;
        if (mobileMedia.matches) syncPlayback();
      }, { threshold: .1 });
      visibility.observe(sliderEl);
      mobileMedia.addEventListener('change', syncPlayback);
    }
    goTo(0);
    if (slides.length > 1) startAuto();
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



 // CONTACT POPUP BEHAVIOUR
  const contactPopup = document.getElementById('contactPopup');
  const contactPopupClose = document.getElementById('contactPopupClose');

  // Click on body of popup (except close button) -> go to contact.php
  contactPopup.addEventListener('click', (e) => {
    if (e.target === contactPopupClose) return;
    window.location.href = 'contact.php';
  });

  // Close button just hides until next refresh
  contactPopupClose.addEventListener('click', (e) => {
    e.stopPropagation();
    contactPopup.classList.add('hidden');
  });


 const questionPopup = document.getElementById('questionPopup');
  questionPopup.addEventListener('click', () => {
    window.location.href = 'ask-question.php';
  });
