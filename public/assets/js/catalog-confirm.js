window.CatalogConfirm = {
  importFile({file, button, form, loading, noun}) {
    if (!file?.files?.length || !form || document.getElementById('catalog-import-confirm')) return;
    const source = document.querySelector('.catalog-overlay');
    if (!source) return;
    const modal = source.cloneNode(true);
    modal.id = 'catalog-import-confirm';
    modal.querySelectorAll('[id]').forEach(el => el.removeAttribute('id'));
    modal.classList.remove('hidden', 'opacity-0'); modal.classList.add('flex');
    modal.setAttribute('role', 'dialog'); modal.setAttribute('aria-modal', 'true'); modal.setAttribute('aria-label', 'Confirmar importación');
    const content = modal.querySelector('.catalog-dialog');
    content.classList.remove('scale-95', 'opacity-0');
    content.querySelector('h3').textContent = 'Confirmar importación';
    const descriptions = content.querySelectorAll('.service-status-description');
    descriptions[0].textContent = `Se importarán los ${noun} nuevos y se actualizarán los códigos existentes.`;
    descriptions[1].textContent = '¿Deseas continuar?';
    const icon = content.querySelector('.service-status-icon');
    icon.classList.remove('service-status-icon--success'); icon.classList.add('service-status-icon--danger');
    icon.innerHTML = '<i data-lucide="alert-triangle" class="w-6 h-6"></i>';
    content.querySelector('.service-status-note p').textContent = 'Nota: Los códigos existentes serán actualizados.';
    const [cancel, accept] = content.querySelectorAll('button');
    cancel.className = 'catalog-cancel'; accept.className = 'catalog-continue';
    cancel.type = accept.type = 'button';
    cancel.innerHTML = '<i data-lucide="x"></i>Cancelar';
    accept.innerHTML = '<i data-lucide="check"></i>Continuar';
    const dismiss = () => { modal.remove(); file.value = ''; button?.focus(); };
    cancel.onclick = dismiss;
    modal.addEventListener('keydown', e => { if (e.key === 'Escape') dismiss(); if (e.key === 'Tab') { e.preventDefault(); (document.activeElement === cancel ? accept : cancel).focus(); } });
    accept.onclick = () => { accept.disabled = true; if (button) button.disabled = true; modal.remove(); document.getElementById(loading)?.classList.add('is-visible'); form.submit(); };
    document.body.appendChild(modal); window.lucide?.createIcons(); cancel.focus();
  }
};
