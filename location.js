const questionPopup = document.getElementById('questionPopup');
  questionPopup.addEventListener('click', () => {
    window.location.href = 'ask-question.php';
  });

  document.addEventListener('DOMContentLoaded', function () {
    const map = document.getElementById('mapPlaceholder');
    if (!map) return;
    map.addEventListener('click', function () {
      window.open(
        map.dataset.mapUrl,
        '_blank'
      );
    });
  });
