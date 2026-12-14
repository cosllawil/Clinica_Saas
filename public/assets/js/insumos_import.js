document.addEventListener('DOMContentLoaded', () => {
  const button = document.getElementById('btn-importar-insumo');
  const file = document.getElementById('archivo-insumo');
  const form = document.getElementById('form-importar-insumo');
  const result = document.querySelector('.insumos-import-result');
  if (result) {
    const modal = document.getElementById('validation-modal');
    const title = document.getElementById('validation-modal-title');
    const message = document.getElementById('validation-modal-message');
    const close = document.getElementById('validation-modal-close');
    if (modal && title && message && close) {
      title.textContent = 'Importación'; message.textContent = result.textContent.trim();
      modal.classList.add('is-visible'); close.onclick = () => modal.classList.remove('is-visible');
    } else result.style.display = 'block';
  }
  button?.addEventListener('click', () => file?.click());
  file?.addEventListener('change', () => {
    if (file.files?.length) window.CatalogConfirm.importFile({file, button, form, loading: 'insumos-import-loading', noun: 'insumos'});
  });
});
