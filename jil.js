// Highlight card when navigated with hash (e.g., contracts.php#fixed-price)
  document.addEventListener('DOMContentLoaded', function () {
    if (!window.location.hash) return;
    const id = window.location.hash.substring(1);
    const el = document.getElementById(id);
    if (!el) return;
    el.style.boxShadow = "0 0 0 2px #0066cc";
    el.scrollIntoView({ behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth', block: 'start' });
    setTimeout(function () {
      el.style.boxShadow = "0 1px 3px rgba(0,0,0,0.06)";
    }, 2000);
  });
