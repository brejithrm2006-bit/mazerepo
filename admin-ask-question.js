function confirmDeleteOne() {
    return confirm('Delete this question? This cannot be undone.');
  }
  function confirmDeleteAll(form) {
    if (!confirm('Delete ALL questions? This cannot be undone.')) {
      return false;
    }
    return true;
  }
  document.querySelectorAll('[data-delete-all]').forEach(form => form.addEventListener('submit', event => { if (!confirmDeleteAll(form)) event.preventDefault(); }));
  document.querySelectorAll('[data-delete-one]').forEach(form => form.addEventListener('submit', event => { if (!confirmDeleteOne()) event.preventDefault(); }));
