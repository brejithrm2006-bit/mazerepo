const servicesData   = JSON.parse(document.getElementById('pageData').textContent);

  const modeInput        = document.getElementById('mode');
  const editIdInput      = document.getElementById('edit_id');
  const slugInput        = document.getElementById('slug');
  const sortInput        = document.getElementById('sort_order');
  const titleInput       = document.getElementById('en_title');
  const descInput        = document.getElementById('en_description');
  const fileImageInput   = document.getElementById('image');
  const fileVideoInput   = document.getElementById('video');
  const formTitle        = document.getElementById('form-title');
  const formHelper       = document.getElementById('form-helper');
  const submitBtn        = document.getElementById('submitBtn');
  const cancelEditBtn    = document.getElementById('cancelEditBtn');
  const existingMediaJsonInput = document.getElementById('existing_media_json');
  const existingMediaWrapper   = document.getElementById('existingMediaWrapper');
  const existingMediaList      = document.getElementById('existingMediaList');

  function resetFormToAdd() {
    modeInput.value        = 'add';
    editIdInput.value      = '';
    slugInput.value        = '';
    sortInput.value        = '0';
    titleInput.value       = '';
    descInput.value        = '';
    fileImageInput.value   = '';
    fileVideoInput.value   = '';
    existingMediaJsonInput.value = '[]';
    existingMediaWrapper.style.display = 'none';
    existingMediaList.innerHTML = '';

    formTitle.textContent  = 'Add New Service';
    formHelper.textContent = 'Enter the service details in English. You can upload multiple images and videos; they will auto‑slide on the Services page.';
    submitBtn.textContent  = 'Add Service';
    cancelEditBtn.style.display = 'none';
  }

  function renderExistingMediaList(media) {
    existingMediaList.innerHTML = '';
    if (!media || !media.length) {
      existingMediaWrapper.style.display = 'none';
      return;
    }
    existingMediaWrapper.style.display = 'block';

    media.forEach((item, idx) => {
      const row = document.createElement('div');
      row.className = 'media-existing-item';

      const checkbox = document.createElement('input');
      checkbox.type  = 'checkbox';
      checkbox.name  = 'keep_media[]';
      checkbox.value = idx;
      checkbox.checked = true;
      checkbox.dataset.index = idx;

      // hidden field that actually marks delete when unchecked
      checkbox.addEventListener('change', () => {
        // we only send delete_media[] for unchecked items
        const name = 'delete_media[]';
        let hidden = row.querySelector('input[type="hidden"]');
        if (!checkbox.checked) {
          if (!hidden) {
            hidden = document.createElement('input');
            hidden.type  = 'hidden';
            hidden.name  = name;
            hidden.value = idx;
            row.appendChild(hidden);
          }
        } else if (hidden) {
          hidden.remove();
        }
      });

      const label = document.createElement('label');
      const typeSpan = document.createElement('span');
      typeSpan.className = 'badge-type';
      typeSpan.textContent = (item.type === 'video' ? 'Video' : 'Image');

      const textSpan = document.createElement('span');
      textSpan.textContent = ' ' + (item.src || '');

      label.appendChild(typeSpan);
      label.appendChild(textSpan);

      row.appendChild(checkbox);
      row.appendChild(label);
      existingMediaList.appendChild(row);
    });
  }

  function startEdit(id) {
    const s = servicesData[id];
    if (!s) return;

    modeInput.value        = 'edit';
    editIdInput.value      = s.id;
    slugInput.value        = s.slug;
    sortInput.value        = String(s.sort_order);
    titleInput.value       = s.en_title;
    descInput.value        = s.en_description;
    fileImageInput.value   = '';
    fileVideoInput.value   = '';

    // existing media for this service
    const media = s.media || [];
    existingMediaJsonInput.value = JSON.stringify(media);
    renderExistingMediaList(media);

    formTitle.textContent  = 'Edit Service #' + s.id;
    formHelper.textContent = 'Update the fields below. Existing media is listed; uncheck items to remove them. New uploads will be added.';
    submitBtn.textContent  = 'Update Service';
    cancelEditBtn.style.display = 'inline-block';

    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  cancelEditBtn.addEventListener('click', function () {
    resetFormToAdd();
  });

  document.querySelectorAll('[data-edit-id]').forEach(button => {
    button.addEventListener('click', () => startEdit(Number(button.dataset.editId)));
  });

  document.querySelectorAll('[data-confirm]').forEach(form => {
    form.addEventListener('submit', event => { if (!confirm(form.dataset.confirm)) event.preventDefault(); });
  });
