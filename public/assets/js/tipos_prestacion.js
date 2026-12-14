document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('form-tipo-prestacion');
  if (!form) {
    const list = document.getElementById('tipos-list');
    if (!list) return;
    const rows = Array.from(list.querySelectorAll('.paciente-item'));
    const input = document.getElementById('search-tipos-input');
    const edit = document.getElementById('btn-editar-tipo-prestacion');
    const state = document.getElementById('btn-desactivar-tarifa');
    const modal = document.getElementById('tipo-estado-modal');
    const cancel = modal.querySelector('.catalog-cancel'), confirm = modal.querySelector('.catalog-continue');
    let pending = false;
    const prev = document.getElementById('tipos-prev'), next = document.getElementById('tipos-next');
    let page = 1, selected = null;
    const normalize = v => v.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();
    const select = row => {
      selected = row;
      rows.forEach(r => {r.classList.toggle('selected', r === row); r.setAttribute('aria-selected', String(r === row));});
      edit.disabled = !row || row.dataset.editable !== '1';
      const activar = row?.dataset.estado === '0';
      state.disabled = !row || row.dataset.base !== '0';
      state.id = activar ? 'btn-activar-tarifa' : 'btn-desactivar-tarifa';
      state.innerHTML = `<i data-lucide="${activar ? 'check-circle' : 'ban'}" class="w-[18px] h-[18px]"></i>${activar ? 'Activar' : 'Desactivar'} Presentación`;
      window.lucide?.createIcons();
    };
    const render = () => {
      const matches = rows.filter(r => normalize(r.textContent).includes(normalize(input.value)));
      const pages = Math.max(1, Math.ceil(matches.length / 10));
      page = Math.max(1, Math.min(page, pages));
      const visible = new Set(matches.slice((page - 1) * 10, page * 10));
      rows.forEach(r => {r.hidden = !visible.has(r);});
      select(null);
      document.getElementById('tipos-empty').hidden = matches.length !== 0;
      document.getElementById('tipos-info').textContent = `Mostrando ${matches.length ? (page - 1) * 10 + 1 : 0} a ${Math.min(page * 10, matches.length)} de ${matches.length}`;
      document.getElementById('tipos-page').textContent = page;
      prev.disabled = page === 1; next.disabled = page === pages;
      [prev,next].forEach(b => b.classList.toggle('btn-page-disabled', b.disabled));
    };
    rows.forEach(r => {
      r.addEventListener('click', () => select(r));
      r.addEventListener('keydown', e => {if (e.key === 'Enter' || e.key === ' ') {e.preventDefault(); select(r);}});
    });
    input.addEventListener('input', () => {page = 1; render();});
    prev.addEventListener('click', () => {page--; render();});
    next.addEventListener('click', () => {page++; render();});
    edit.addEventListener('click', () => {if (selected?.dataset.editable === '1') location.href = '/Clinica_Saas/tipos-prestacion?token=' + encodeURIComponent(selected.dataset.token);});
    const close = () => { if (pending) return; modal.classList.add('hidden'); modal.classList.remove('flex'); state.focus(); };
    cancel.addEventListener('click', close);
    modal.addEventListener('keydown', e => { if(e.key === 'Escape') close(); if(e.key === 'Tab'){ e.preventDefault(); (document.activeElement === cancel ? confirm : cancel).focus(); } });
    state.addEventListener('click', () => {
      if (!selected || state.disabled || pending) return;
      const row = selected, activar = row.dataset.estado === '0', action = activar ? 'Activar' : 'Desactivar';
      modal.querySelector('h3').textContent = `¿${action} Presentación?`;
      modal.querySelector('.service-status-description').textContent = activar ? 'El tipo volverá a estar disponible para registrar tarifas.' : 'El tipo dejará de estar disponible para nuevos registros; sus prestaciones volverán a su tipo base.';
      const icon = modal.querySelector('.service-status-icon');
      icon.classList.toggle('service-status-icon--success', activar); icon.classList.toggle('service-status-icon--danger', !activar);
      icon.innerHTML = `<i data-lucide="${activar ? 'check-circle' : 'ban'}" class="w-6 h-6"></i>`;
      confirm.classList.toggle('catalog-state-confirm--active', activar); confirm.classList.toggle('catalog-state-confirm--inactive', !activar);
      confirm.innerHTML = `<i data-lucide="${activar ? 'check-circle' : 'ban'}"></i>${action}`;
      modal.classList.remove('hidden'); modal.classList.add('flex'); window.lucide?.createIcons(); cancel.focus();
      confirm.onclick = async () => {
        if(pending) return;
        pending = true; confirm.disabled = cancel.disabled = true;
        try {
          const body = new URLSearchParams({_csrf:state.dataset.csrf, token:row.dataset.token, accion:'estado', nuevo_estado:activar?'1':'0'});
          const res = await fetch('/Clinica_Saas/api/guardar-tipo-prestacion',{method:'POST',body,headers:{'X-Requested-With':'XMLHttpRequest'}});
          const data = await res.json();
          if(!res.ok || !data.success) throw new Error(data.message || 'No se pudo actualizar el estado.');
          location.reload();
        } catch (err) {
          pending = false; confirm.disabled = cancel.disabled = false; close();
          window.ClinicaValidation.show('Validación', err.message || 'No se pudo completar la solicitud.');
        }
      };
    });
    render();
    return;
  }
  const origin = form.elements.origen_catalogo, items = document.getElementById('tipo-items');
  const jq = window.jQuery;
  const populate = () => {
    const template = document.getElementById('tipo-items-' + origin.value);
    items.replaceChildren(...(template ? [template.content.cloneNode(true)] : []));
    if (jq?.fn.select2 && jq(items).hasClass('select2-hidden-accessible')) jq(items).trigger('change.select2');
  };
  if (items) populate();
  if (items && jq?.fn.select2) {
    if (!jq(items).hasClass('select2-hidden-accessible')) jq(items).select2({theme:'perfil-select',width:'100%'});
    jq(origin).on('change', populate);
  } else if (items) origin.addEventListener('change', populate);
  const btn = form.querySelector('button[type=submit]');
  const show = (message, source = null) => window.ClinicaValidation.show('Validación', message, source);
  const nombre = form.elements.nombre;
  nombre?.focus();
  // Same word capitalization convention as the specialty form.
  const capitalizarPalabras = value => value.toLowerCase().replace(/(^|\s)(\S)/g, match => match.toUpperCase());
  const normalizarNombre = () => {
    const value = nombre.value;
    const formatted = capitalizarPalabras(value);
    if (value === formatted) return;
    const start = nombre.selectionStart, end = nombre.selectionEnd;
    nombre.value = formatted;
    if (start !== null && end !== null) nombre.setSelectionRange(start, end);
  };
  nombre.addEventListener('input', event => { if (!event.isComposing) normalizarNombre(); });
  nombre.addEventListener('compositionend', normalizarNombre);
  const estado = form.elements.estado;
  const editing = Number(form.elements.id_tipo_prestacion.value) > 0;
  let saved = false;
  form.addEventListener('submit', async e => {
    e.preventDefault();
    if (btn.disabled || saved) return;
    normalizarNombre();
    if (!nombre.value.trim()) { show('Por favor, ingresa el nombre del tipo de prestación.', nombre); return; }
    if (nombre.value.trim().length > 150) { show('El nombre no debe superar los 150 caracteres.', nombre); return; }
    if (!origin.value || !Array.from(origin.options).some(option => option.value === origin.value)) { show('Selecciona un catálogo asociado válido.', origin); return; }
    if (!Array.from(estado.options).some(option => option.value === estado.value)) { show('Selecciona un estado válido.', estado); return; }
    const invalid = Array.from(form.elements).find(field => field.willValidate && !field.validity.valid);
    if (invalid) { show('Revisa los datos del formulario antes de continuar.', invalid); return; }
    btn.disabled = true;
    try {
      const body = new FormData(form);
      body.delete('tipo-items');
      body.set('origen_catalogo', origin.value);
      body.set('estado', estado.value);
      if (items) body.set('items_json', JSON.stringify(Array.from(items.selectedOptions, option => option.value)));
      const res = await fetch(form.action, {method:'POST',body,headers:{'X-Requested-With':'XMLHttpRequest'}});
      const data = await res.json();
      if (!res.ok || !data.success) { show(data.message || 'No se pudo guardar.'); return; }
      saved = true;
      window.confirmarRegistroFormulario('/Clinica_Saas/tipos-prestacion','Tipo de prestación','id_tipo_prestacion',form,editing);
    } catch (_) { show('No se pudo completar la solicitud.'); }
    finally { btn.disabled = saved; }
  });
});
