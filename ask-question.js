document.querySelectorAll('.faq-q').forEach(function (q) {
    q.addEventListener('click', function () {
      const a = q.nextElementSibling;
      if (!a) return;
      a.style.display = (a.style.display === 'block') ? 'none' : 'block';
    });
  });
