//delete

document.addEventListener('click', (e) => {
  const btn = e.target.closest('[data-confirm]');
  if (!btn) return;
  const msg = btn.getAttribute('data-confirm') || 'Are you sure?';
  if (!confirm(msg)) e.preventDefault();
});


//Image preview

document.addEventListener('change', (e) => {
  const input = e.target.closest('[data-preview-input]');
  if (!input) return;

  const target = document.querySelector(input.dataset.previewTarget);
  if (!target || !input.files[0]) return;

  target.src = URL.createObjectURL(input.files[0]);
});


