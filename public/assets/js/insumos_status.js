document.addEventListener('click', event => {
  const button = event.target.closest('#btn-desactivar-insumo');
  if (!button || button.disabled) return;
  const row = document.querySelector('#insumos-container .paciente-item.selected');
  if (!row?.dataset.uuid) return;
  const activate = row.dataset.estado === '0';
  const modal = document.getElementById('desactivar-insumo-modal');
  const content = document.getElementById('desactivar-insumo-modal-content');
  const confirm = document.getElementById('btn-confirm-desactivar-insumo');
  const cancel = document.getElementById('btn-cancel-desactivar-insumo');
  const desc = content.querySelectorAll('.service-status-description');
  content.querySelector('h3').textContent = activate ? '¿Activar Insumo?' : '¿Desactivar Insumo?';
  desc[0].textContent = `Estás a punto de ${activate ? 'activar' : 'desactivar'} este insumo.`;
  desc[1].textContent = activate ? 'Esta acción volverá a mostrar el insumo en los listados y permitirá utilizarlo nuevamente.' : 'Esta acción lo ocultará de los listados y no estará disponible para nuevos registros.';
  content.querySelector('.service-status-note p').textContent = activate ? 'Nota: Podrás desactivarlo nuevamente si lo necesitas.' : 'Nota: Podrás reactivarlo en cualquier momento.';
  const icon = content.querySelector('.service-status-icon');
  icon.classList.toggle('service-status-icon--success', activate);
  icon.classList.toggle('service-status-icon--danger', !activate);
  icon.innerHTML = `<i data-lucide="${activate ? 'check-circle' : 'ban'}" class="w-6 h-6"></i>`;
  confirm.style.backgroundColor = activate ? '#059669' : '#d1242f';
  confirm.innerHTML = `<i data-lucide="${activate ? 'check-circle' : 'ban'}" class="w-[18px] h-[18px]"></i>${activate ? 'Activar' : 'Desactivar'}`;
  modal.classList.remove('hidden', 'opacity-0'); modal.classList.add('flex');
  content.classList.remove('scale-95', 'opacity-0');
  window.lucide?.createIcons();
  cancel.onclick = () => { modal.classList.add('hidden'); modal.classList.remove('flex'); button.focus(); };
  cancel.focus();
  confirm.onclick = async () => {
    confirm.disabled = true; cancel.disabled = true;
    try {
      const body = new URLSearchParams({uuid: row.dataset.uuid, nuevo_estado: activate ? '1' : '0'});
      const csrf = document.querySelector('#form-importar-insumo [name="_csrf"]');
      if (csrf) body.set('_csrf', csrf.value);
      const response = await fetch('/Clinica_Saas/insumos/toggle-estado', {method:'POST', body});
      const data = await response.json();
      if (!response.ok || !data.success) throw new Error(data.error || 'No se pudo actualizar el insumo.');
      const root = document.getElementById('insumos-container');
      if (root?.dataset.catalogFilters) { modal.classList.add('hidden'); modal.classList.remove('flex'); root.dispatchEvent(new Event('catalog:refresh')); confirm.disabled = false; cancel.disabled = false; }
      else location.reload();
    } catch (error) { const validation = document.getElementById('validation-modal'); if (validation) { document.getElementById('validation-modal-title').textContent = 'Validación'; document.getElementById('validation-modal-message').textContent = error.message; validation.classList.add('is-visible'); document.getElementById('validation-modal-close').onclick = () => validation.classList.remove('is-visible'); } confirm.disabled = false; cancel.disabled = false; }
  };
});
