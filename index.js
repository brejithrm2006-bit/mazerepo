const sections = Array.from(document.querySelectorAll('.section'));
  const bgLayer = document.getElementById('bgLayer');
  const slantLines = document.getElementById('slantLines');

  // Background configurations
  function applyBackgroundByIndex(idx) {
    bgLayer.dataset.depth = String(idx % 3);
    slantLines.dataset.shift = String(idx % 2);
  }

  let currentIndex = 0;
  function setActiveSection(idx) {
    currentIndex = idx;
    applyBackgroundByIndex(idx);
  }

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const idx = parseInt(entry.target.getAttribute('data-index'), 10);
        setActiveSection(idx);
      }
    });
  }, { threshold: 0.5 });

  sections.forEach(sec => observer.observe(sec));
  applyBackgroundByIndex(0);

  // Cookie banner logic
  const cookieBanner = document.getElementById('cookieBanner');
  const cookieKey = 'muadh_cookie_choice';
  function checkCookieChoice() {
    const choice = (function () { try { return localStorage.getItem(cookieKey); } catch (_) { return null; } })();
    if (!choice) {
      cookieBanner.style.display = 'block';
    }
  }
  document.getElementById('cookieAccept').addEventListener('click', function () {
    try { localStorage.setItem(cookieKey, 'accept'); } catch (_) {}
    cookieBanner.style.display = 'none';
  });
  document.getElementById('cookieReject').addEventListener('click', function () {
    try { localStorage.setItem(cookieKey, 'reject'); } catch (_) {}
    cookieBanner.style.display = 'none';
  });
  checkCookieChoice();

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

  // Question popup -> Ask a Question page
  const questionPopup = document.getElementById('questionPopup');
  questionPopup.addEventListener('click', () => {
    window.location.href = 'ask-question.php';
  });
