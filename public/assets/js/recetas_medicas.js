document.addEventListener('DOMContentLoaded', () => {
  const root = document.getElementById('recetas-container');
  const modal = document.getElementById('ticket-modal');
  if (!root || !modal) return;
  const button = document.getElementById('btn-ver-receta');
  const form = document.getElementById('search-recetas-medicas-form');
  const input = document.getElementById('search-recetas-medicas-input');
  const filters = document.getElementById('filter-recetas-form');
  const clear = document.getElementById('btn-limpiar-recetas');
  if (!button || !form || !input || !filters || !clear) return;
  let applied = new URLSearchParams(new FormData(filters));
  const hasCriteria = () => [...applied.values()].some(v => v.trim() !== '');
  let selected = null, timer = null, request = null;
  const icons = () => window.lucide?.createIcons();
  const validation = (message, field = null) => window.ClinicaValidation.show('Validación', message, field, 'error');
  const select = row => {
    root.querySelectorAll('#recetas-list .paciente-item').forEach(item => {
      item.classList.toggle('selected', item === row);
      item.setAttribute('aria-selected', String(item === row));
    });
    selected = row?.dataset.id || null;
    button.disabled = !selected;
  };
  const open = () => { if(selected && !request && !timer) window.PosTicket.open('/Clinica_Saas/recetas-medicas/ticket',selected,'Receta médica','id'); };
  const refresh = async (url, notifyEmpty = false) => {
    request?.abort(); request = new AbortController();
    const current = request;
    select(null);
    const panel = root.querySelector('.paciente-panel');
    panel.setAttribute('aria-busy','true');
    const closeLoading = notifyEmpty ? window.ClinicaSearchLoading?.begin('Buscando recetas médicas...', current.signal) || (() => {}) : () => {};
    try {
      const response = await fetch(url, {signal:current.signal, cache:'no-store', credentials:'same-origin'});
      if (!response.ok) throw Error('HTTP');
      const doc = new DOMParser().parseFromString(await response.text(),'text/html');
      const list = doc.getElementById('recetas-list');
      const footer = doc.querySelector('#recetas-container .table-footer-pagination');
      if (request !== current) return;
      if (!list || !footer) throw Error('Respuesta inválida');
      const found = !!list.querySelector('tr.paciente-item[data-id]');
      root.querySelector('#recetas-list').replaceChildren(...list.childNodes);
      root.querySelector('.table-footer-pagination').replaceWith(footer);
      select(null); icons(); closeLoading();
      if (notifyEmpty && !found) validation('No se encontraron recetas médicas.', filters.querySelector('input'));
    } catch (err) {
      closeLoading();
      if (err.name !== 'AbortError' && request === current) validation('No se pudo realizar la búsqueda de recetas médicas.', filters.querySelector('input'));
    } finally {
      closeLoading();
      if (request === current) { request = null; panel.removeAttribute('aria-busy'); }
    }
  };
  const searchUrl = () => {
    const url = new URL(form.action, location.href);
    url.search = applied.toString();
    if (hasCriteria() && input.value.trim()) url.searchParams.set('search', input.value.trim());
    return url.href;
  };
  const normalize = field => {
    field.value = field.name === 'dni' ? field.value.replace(/\D/g,'').slice(0,8) : field.value.replace(/[^\p{L}\p{M}\s']/gu,'').toUpperCase();
  };
  filters.addEventListener('input', e => { if (e.target instanceof HTMLInputElement && !e.isComposing) normalize(e.target); });
  filters.addEventListener('compositionend', e => { if (e.target instanceof HTMLInputElement) normalize(e.target); });
  filters.addEventListener('keydown', e => {
    if (e.key !== 'Enter' || e.isComposing || !(e.target instanceof HTMLInputElement)) return;
    e.preventDefault(); if (e.repeat) return;
    const fields = [...filters.querySelectorAll('input:not(:disabled)')];
    (fields[fields.indexOf(e.target)+1] || filters.querySelector('button[type="submit"]'))?.focus();
  });
  filters.addEventListener('submit', e => {
    e.preventDefault();
    filters.querySelectorAll('input').forEach(normalize);
    const next = new URLSearchParams(new FormData(filters));
    if (![...next.values()].some(v => v.trim() !== '')) { validation('Por favor, ingresa al menos un criterio de búsqueda.', filters.querySelector('input')); return; }
    clearTimeout(timer); timer=null; applied=next; input.value=''; 
    refresh(searchUrl(), true);
  });
  clear.addEventListener('click', () => {
    clearTimeout(timer); timer=null; filters.querySelectorAll('input').forEach(f => f.value='');
    applied=new URLSearchParams(); input.value=''; 
    refresh(searchUrl()); filters.querySelector('input')?.focus();
  });
  root.addEventListener('click', event => {
    const row = event.target.closest('#recetas-list .paciente-item');
    if (row && !request && !timer) select(row);
    const page = event.target.closest('.table-footer-pagination .btn-page-link');
    if (page) { event.preventDefault(); if(timer){clearTimeout(timer);timer=null;refresh(searchUrl());}else refresh(page.href); }
  });
  root.addEventListener('keydown', event => {
    const row = event.target.closest('#recetas-list .paciente-item');
    if (row && ['Enter',' '].includes(event.key)) { event.preventDefault(); if(!request && !timer) select(row); }
  });
  button.addEventListener('click',open);
  form.addEventListener('submit',event=>event.preventDefault());
  input.addEventListener('input',()=>{if(!hasCriteria())return;clearTimeout(timer);request?.abort();select(null);timer=setTimeout(()=>{timer=null;refresh(searchUrl());},250);});
  icons();
});
