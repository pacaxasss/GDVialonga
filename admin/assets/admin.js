document.addEventListener('change', function (event) {
  const status = event.target.closest('[data-toggle-score]');
  if (!status) return;

  const visible = status.value === 'finished';
  for (const id of ['score-group', 'scorers-group']) {
    const group = document.getElementById(id);
    if (group) group.style.display = visible ? '' : 'none';
  }
});

document.addEventListener('change', function (event) {
  const input = event.target.closest('[data-image-preview-input]');
  const preview = document.querySelector('[data-image-preview]');
  const file = input?.files?.[0];
  if (!preview || !file) return;

  if (preview.dataset.objectUrl) URL.revokeObjectURL(preview.dataset.objectUrl);
  preview.dataset.objectUrl = URL.createObjectURL(file);
  preview.src = preview.dataset.objectUrl;
});

const newsEditor = document.querySelector('[data-news-editor]');
const newsPreviewDialog = document.querySelector('[data-news-preview-dialog]');
if (newsEditor && newsPreviewDialog && !newsEditor.dataset.previewInitialized) {
  newsEditor.dataset.previewInitialized = 'true';
  const previewContent = newsPreviewDialog.querySelector('[data-news-preview-content]');

  newsEditor.querySelector('[data-news-preview-open]')?.addEventListener('click', function () {
    const title = newsEditor.querySelector('#title').value.trim();
    const category = newsEditor.querySelector('#category');
    const date = newsEditor.querySelector('#published_at').value;
    const author = newsEditor.querySelector('#author').value.trim();
    const summary = newsEditor.querySelector('#summary').value.trim();
    const content = newsEditor.querySelector('#content').value;
    const imagePreview = document.querySelector('[data-image-preview]');

    newsPreviewDialog.querySelector('[data-news-preview-title]').textContent = title || 'Sem título';
    newsPreviewDialog.querySelector('[data-news-preview-category]').textContent =
      category.options[category.selectedIndex]?.textContent || '';
    newsPreviewDialog.querySelector('[data-news-preview-meta]').textContent =
      [date, author].filter(Boolean).join(' · ');
    newsPreviewDialog.querySelector('[data-news-preview-summary]').textContent = summary;
    const cover = newsPreviewDialog.querySelector('[data-news-preview-cover]');
    cover.src = imagePreview?.src || '';
    cover.alt = title;

    previewContent.replaceChildren();
    const normalizedContent = content.trim().replace(/\r\n?/g, '\n');
    if (!normalizedContent) {
      previewContent.textContent = 'Sem conteúdo.';
    } else {
      normalizedContent.split(/\n[ \t]*\n+/).forEach(paragraphText => {
        const paragraph = document.createElement('p');
        paragraphText.split('\n').forEach((line, index) => {
          if (index > 0) paragraph.appendChild(document.createElement('br'));
          paragraph.appendChild(document.createTextNode(line));
        });
        previewContent.appendChild(paragraph);
      });
    }

    if (!newsPreviewDialog.open) newsPreviewDialog.showModal();
  });

  newsPreviewDialog.querySelector('[data-news-preview-close]')?.addEventListener('click', function () {
    if (newsPreviewDialog.open) newsPreviewDialog.close();
  });
}

document.addEventListener('click', function (event) {
  const button = event.target.closest('[data-delete-id]');
  if (!button) return;

  const deleteField = button.form?.elements.namedItem('delete_id');
  if (deleteField) deleteField.value = button.dataset.deleteId;
  if (button.dataset.confirm && !window.confirm(button.dataset.confirm)) {
    event.preventDefault();
  }
});

document.addEventListener('submit', function (event) {
  const form = event.target.closest('form[data-confirm]');
  if (form && !window.confirm(form.dataset.confirm)) event.preventDefault();
});