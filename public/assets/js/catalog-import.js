document.addEventListener('DOMContentLoaded', () => {
  const root = document.querySelector('[data-catalog]');
  if (!root) return;
  const plural = root.dataset.catalog;
  const button = document.getElementById(`btn-importar-${plural}`);
  const file = document.getElementById(`archivo-${plural}`);
  const form = document.getElementById(`form-importar-${plural}`);
  const result = document.querySelector(`.${plural}-import-result`);
  const modal = document.getElementById('validation-modal');
  const title = document.getElementById('validation-modal-title');
  const message = document.getElementById('validation-modal-message');
  const close = document.getElementById('validation-modal-close');
  if (result && modal && title && message && close) { result.classList.add('hidden'); title.textContent = 'Importación'; message.textContent = result.textContent.trim(); modal.classList.add('is-visible'); close.onclick = () => modal.classList.remove('is-visible'); }
  button?.addEventListener('click', () => file?.click());
  file?.addEventListener('change', () => {
    if (!file.files?.length) return;
    window.CatalogConfirm.importFile({file, button, form, loading: `${plural}-import-loading`, noun: `${plural}`});
  });
});
