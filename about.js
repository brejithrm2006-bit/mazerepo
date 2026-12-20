const statNumbers = document.querySelectorAll('.stat-number[data-target]');
  let statsStarted = false;

  function startStatsCount() {
    if (statsStarted) return;
    statsStarted = true;

    statNumbers.forEach(el => {
      const target = parseInt(el.getAttribute('data-target'), 10);
      const suffix = el.getAttribute('data-suffix') || '';
      if (!target || isNaN(target)) return;

      let current = 0;
      const duration = 1200;
      const stepTime = 30;
      const steps = Math.ceil(duration / stepTime);
      const increment = target / steps;

      const timer = setInterval(() => {
        current += increment;
        if (current >= target) {
          current = target;
          clearInterval(timer);
        }
        el.textContent = Math.round(current) + suffix;
      }, stepTime);
    });
  }

  window.addEventListener('load', () => {
    setTimeout(() => {
      startStatsCount();
    }, 900);
  });


  document.querySelectorAll('.about-diagonal-item-inner img').forEach(img => {
    const hover = img.dataset.hover;
    const original = img.dataset.original;
    if (!hover) return;

    img.addEventListener('mouseenter', () => {
      img.style.opacity = '0';
      setTimeout(() => {
        img.src = hover;
        img.style.opacity = '1';
      }, 120);
    });

    img.addEventListener('mouseleave', () => {
      img.style.opacity = '0';
      setTimeout(() => {
        img.src = original;
        img.style.opacity = '1';
      }, 120);
    });
  });

  // Owner popup JS
  (function () {
    const launcher = document.getElementById('ownerLauncher');
    const overlay  = document.getElementById('ownerOverlay');
    const closeBtn = document.getElementById('ownerClose');

    if (!launcher || !overlay || !closeBtn) return;

    function openOwnerPopup() {
      overlay.classList.add('open');
      overlay.setAttribute('aria-hidden', 'false');
    }

    function closeOwnerPopup() {
      overlay.classList.remove('open');
      overlay.setAttribute('aria-hidden', 'true');
    }

    launcher.addEventListener('click', openOwnerPopup);
    closeBtn.addEventListener('click', closeOwnerPopup);

    overlay.addEventListener('click', (e) => {
      if (e.target === overlay) {
        closeOwnerPopup();
      }
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        closeOwnerPopup();
      }
    });
  })();

 // Question popup -> Ask a Question page
  const questionPopup = document.getElementById('questionPopup');
  questionPopup.addEventListener('click', () => {
    window.location.href = 'ask-question.php';
  });
