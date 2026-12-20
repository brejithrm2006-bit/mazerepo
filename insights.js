// Category filter
  document.addEventListener('DOMContentLoaded', function () {
    const pills = document.querySelectorAll('.cat-pill');
    const items = document.querySelectorAll('.article-item');

    pills.forEach(function (pill) {
      pill.addEventListener('click', function () {
        const filter = pill.getAttribute('data-filter');
        pills.forEach(p => p.classList.remove('active'));
        pill.classList.add('active');

        items.forEach(function (item) {
          if (filter === 'all') {
            item.style.display = '';
          } else {
            const cat = item.getAttribute('data-cat');
            item.style.display = (cat === filter) ? '' : 'none';
          }
        });
      });
    });
  });


  // Diagonal image hover swap (if any images)
  document.querySelectorAll('.insights-diagonal-inner img').forEach(img => {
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

   // Ask Question popup
  const questionPopup = document.getElementById('questionPopup');
  questionPopup.addEventListener('click', () => {
    window.location.href = 'ask-question.php';
  });
