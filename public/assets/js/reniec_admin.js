(() => {
  'use strict';
  const root = document.getElementById('reniec-admin');
  if (!root) return;
  const get = id => document.getElementById(id);
  const form = get('reniec-admin-form');
  const clinic = get('reniec_clinica'), sede = get('sede_id'), provider = get('proveedor');
  const save = get('reniec-admin-save'), clear = get('reniec-admin-clear');
  const search = get('reniec-admin-search'), period = get('mes');
  const prev = get('reniec-admin-prev'), next = get('reniec-admin-next');
  const rows = Array.from(root.querySelectorAll('tr[data-clinica]'));
  const pageSize = 10;
  let page = 1, busy = false;
  let loadedMonth = period.value, periodRequest = null;
  const refresh = el => window.jQuery?.(el).trigger('change.select2');
  function selected() { return rows.find(row => row.dataset.sede === sede.value && row.dataset.clinica === clinic.value); }
  function sync() {
    const row = selected();
    provider.disabled = busy || !row;
    save.disabled = busy;
    refresh(provider);
  }
  function loadSedes(value = '') {
    sede.replaceChildren(new Option('Seleccione sede...', ''));
    rows.filter(r => r.dataset.clinica === clinic.value && Number(r.dataset.sede) > 0).forEach(r => sede.add(new Option(r.cells[1].textContent.trim(), r.dataset.sede)));
    sede.value = value;
    sede.disabled = busy || !clinic.value;
    refresh(sede);
    provider.value = selected()?.dataset.provider || 'NINGUNO';
    sync();
  }
  function render() {
    const term = search.value.trim().toLocaleLowerCase();
    const matches = rows.filter(r => r.textContent.toLocaleLowerCase().includes(term));
    const pages = Math.max(1, Math.ceil(matches.length / pageSize));
    page = Math.min(page, pages);
    const start = (page - 1) * pageSize;
    const visible = new Set(matches.slice(start, start + pageSize));
    rows.forEach(r => r.hidden = !visible.has(r));
    get('reniec-admin-empty').hidden = matches.length !== 0;
    get('reniec-admin-count').textContent = `Mostrando ${matches.length ? start + 1 : 0} a ${Math.min(start + pageSize, matches.length)} de ${matches.length}`;
    get('reniec-admin-page').textContent = page;
    [[prev, page === 1], [next, page === pages]].forEach(([b, disabled]) => { b.disabled = disabled; b.classList.toggle('btn-page-disabled', disabled); b.classList.toggle('btn-page-link', !disabled); });
  }
  function changed(el, fn) { if (window.jQuery) window.jQuery(el).on('change.reniecAdmin', fn); else el.addEventListener('change', fn); }
  async function loadConsumption() {
    periodRequest?.abort();
    const request = new AbortController();
    periodRequest = request;
    const month = period.value;
    const url = new URL(form.action, window.location.href);
    url.search = new URLSearchParams({consulta:'consumo', mes:month});
    const list = get('reniec-admin-list');
    list.setAttribute('aria-busy', 'true');
    try {
      const response = await fetch(url, {signal:request.signal, credentials:'same-origin', cache:'no-store', headers:{'X-Requested-With':'XMLHttpRequest','Accept':'application/json'}});
      const result = await response.json();
      if (periodRequest !== request) return;
      if (!response.ok || !result.success || result.month !== month || !result.consumption || typeof result.consumption !== 'object') throw new Error('consumo');
      rows.forEach(row => {
        const counts = result.consumption[row.dataset.sede] || {};
        let total = 0;
        ['MASITAPREX','BASICA','VESALIO'].forEach(code => {
          const count = Number(counts[code] || 0);
          row.querySelector(`[data-consumption="${code}"]`).textContent = count;
          total += count;
        });
        row.querySelector('[data-consumption="TOTAL"]').textContent = total;
      });
      loadedMonth = month;
      render();
    } catch (error) {
      if (periodRequest !== request || error.name === 'AbortError') return;
      period.value = loadedMonth;
      refresh(period);
      window.ClinicaValidation.show('Error', 'No se pudo consultar el consumo mensual. Inténtalo nuevamente.');
    } finally {
      if (periodRequest === request) {
        periodRequest = null;
        list.removeAttribute('aria-busy');
      }
    }
  }
  changed(period, loadConsumption);
  changed(clinic, () => loadSedes());
  changed(sede, () => { provider.value = selected()?.dataset.provider || 'NINGUNO'; sync(); });
  changed(provider, sync);
  search.addEventListener('input', () => { page = 1; render(); });
  prev.addEventListener('click', () => { page--; render(); });
  next.addEventListener('click', () => { page++; render(); });
  clear.addEventListener('click', () => { clinic.value = ''; refresh(clinic); loadSedes(); });
  form.addEventListener('submit', async event => {
    event.preventDefault();
    const row = selected();
    if (busy) return;
    const validation = !clinic.value ? 'Por favor, selecciona el campo Clínica.'
      : !sede.value || !row ? 'Por favor, selecciona el campo Sucursal.'
      : !provider.value || provider.selectedOptions[0]?.disabled ? 'Por favor, selecciona un proveedor API disponible.' : '';
    if (validation) {
      window.ClinicaValidation.show('Validación', validation);
      return;
    }
    const value = provider.value, label = provider.selectedOptions[0].textContent;
    const body = new URLSearchParams(new FormData(form));
    busy = true; clinic.disabled = sede.disabled = clear.disabled = true; sync();
    try {
      const response = await fetch(form.action, {method:'POST', body, headers:{'X-Requested-With':'XMLHttpRequest'}});
      const result = await response.json();
      if (!response.ok || !result.success) {
        provider.value = row.dataset.provider;
        window.ClinicaValidation.show(response.status === 422 ? 'Validación' : 'Error', result.message || 'No se pudo guardar la configuración.');
        return;
      }
      row.dataset.provider = value;
      row.cells[2].textContent = label;
      const active = value !== 'NINGUNO' && row.dataset.enabled === '1';
      const badge = row.cells[3].querySelector('.badge');
      badge.textContent = active ? 'ACTIVO' : 'INACTIVO';
      badge.classList.toggle('badge-masculino', active); badge.classList.toggle('badge-na', !active);
      render(); window.ClinicaValidation.show('Registro actualizado', 'La configuración se guardó correctamente.', null, 'success');
    } catch (error) { provider.value = row.dataset.provider; window.ClinicaValidation.show('Error', 'No se pudo completar la solicitud. Verifica la conexión e inténtalo nuevamente.'); }
    finally { busy = false; clinic.disabled = clear.disabled = false; sede.disabled = !clinic.value; sync(); }
  });
  loadSedes(); render();
})();
