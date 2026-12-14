document.addEventListener('DOMContentLoaded', () => {
  const button = document.getElementById('btn-importar-procedimientos');
  const file = document.getElementById('archivo-procedimientos');
  const form = document.getElementById('form-importar-procedimientos');
  const result = document.querySelector('.procedimientos-import-result');
  const modal = document.getElementById('validation-modal');
  const title = document.getElementById('validation-modal-title');
  const message = document.getElementById('validation-modal-message');
  const close = document.getElementById('validation-modal-close');
  const actionRow = document.querySelector('.mb-6.flex.items-center.gap-3');
  if (actionRow && button) {
    const originalWrapper = button.parentElement;
    actionRow.appendChild(button);
    button.style.cssText += ';display:inline-flex!important;visibility:visible!important;opacity:1!important;';
    if (form) actionRow.appendChild(form);
    originalWrapper?.remove();
  }
  if (result && modal && title && message && close) { result.style.display = 'none'; title.textContent = 'Importación'; message.textContent = result.textContent.trim(); modal.classList.add('is-visible'); close.onclick = () => modal.classList.remove('is-visible'); }
  button?.addEventListener('click', () => file?.click());
  file?.addEventListener('change', () => {
    if (!file.files?.length) return;
    window.CatalogConfirm.importFile({file, button, form, loading: 'procedimientos-import-loading', noun: 'procedimientos'});
  });
});
