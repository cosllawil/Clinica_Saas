document.addEventListener('DOMContentLoaded', () => {
  const root = document.querySelector('[data-catalog-filters]');
  if (!root) return;
  const module = root.dataset.catalogFilters;
  const form = document.getElementById(`filter-${module}-form`);
  const quick = document.getElementById(`search-${module}-input`);
  const quickForm = document.getElementById(`search-${module}-form`);
  const rows = document.getElementById(`${module}-list`);
  const footer = root.querySelector('.table-footer-pagination');
  if (!form || !quick || !quickForm || !rows || !footer) return;
  const fields = ['codigo', 'descripcion'].map(key => form.querySelector(`[name="${key}"]`));
  if (fields.some(field => !field)) return;
  const searchButton = form.querySelector('button[type="submit"]');
  let applied = new URLSearchParams(new FormData(form));
  let currentPage = Number(footer.querySelector('.page-current')?.textContent) || 1;
  let timer, pending;
  const hasCriteria = () => fields.some(field => (applied.get(field.name) || '').trim());
  const validate = (message, focus) => window.ClinicaValidation.show('Validación', message, focus, 'error');
  const reset = () => root.dispatchEvent(new Event('catalog:reset'));
  // Preserve original empty state markup and keep the browser URL unchanged.
  async function load(page = 1, focus = null, notifyEmpty = false) {
    clearTimeout(timer); pending?.abort();
    const request = new AbortController(); pending = request;
    reset(); rows.setAttribute('aria-busy', 'true'); rows.style.pointerEvents = 'none';
    const url = new URL(form.action, location.href);
    if (hasCriteria()) {
      for (const field of fields) if (applied.get(field.name)) url.searchParams.set(field.name, applied.get(field.name));
      if (quick.value.trim()) url.searchParams.set('search', quick.value.trim());
      if (page > 1) url.searchParams.set('page', String(page));
    }
    const closeLoading = notifyEmpty ? window.ClinicaSearchLoading.begin(`Buscando ${module}...`, request.signal) : () => {};
    try {
      const response = await fetch(url, {signal: request.signal, cache: 'no-store', headers: {'X-Requested-With': 'XMLHttpRequest'}});
      if (!response.ok) throw new Error('Listado no disponible');
      const doc = new DOMParser().parseFromString(await response.text(), 'text/html');
      const nextRows = doc.getElementById(`${module}-list`);
      const nextFooter = doc.querySelector(`#${module}-container .table-footer-pagination`);
      if (!nextRows || !nextFooter) throw new Error('Listado no disponible');
      if (pending !== request || request.signal.aborted) return;
      rows.innerHTML = nextRows.innerHTML; footer.innerHTML = nextFooter.innerHTML;
      currentPage = Number(footer.querySelector('.page-current')?.textContent) || 1;
      reset(); window.lucide?.createIcons(); focus?.focus();
      closeLoading();
      if (notifyEmpty && hasCriteria() && !nextRows.querySelector('.paciente-item')) {
        const messages = {procedimientos: 'No se encontraron procedimientos.', insumos: 'No se encontraron insumos.', medicamentos: 'No se encontraron medicamentos.'};
        validate(messages[module] || 'No se encontraron registros.', fields[0]);
      }
    } catch (error) {
      closeLoading();
      if (error.name !== 'AbortError' && pending === request) {
        rows.replaceChildren(); footer.replaceChildren(); 
        validate('No se pudo cargar el listado. Vuelve a presionar Buscar.', fields[0]);
      }
    } finally {
      closeLoading();
      if (pending === request) { pending = null; rows.style.pointerEvents = ''; rows.removeAttribute('aria-busy'); }
    }
  }
  form.addEventListener('keydown', event => {
    if (event.key !== 'Enter' || event.isComposing || !fields.includes(event.target)) return;
    event.preventDefault();
    if (!event.repeat) (fields[fields.indexOf(event.target) + 1] || searchButton).focus();
  });
  form.addEventListener('submit', event => {
    event.preventDefault(); fields.forEach(field => field.value = field.value.trim());
    if (!fields.some(field => field.value)) { validate('Por favor, ingresa al menos un criterio de búsqueda.', fields[0]); return; }
    applied = new URLSearchParams(new FormData(form)); quick.value = ''; load(1, null, true);
  });
  document.getElementById(`btn-limpiar-${module}`)?.addEventListener('click', () => {
    fields.forEach(field => field.value = ''); applied = new URLSearchParams(); quick.value = ''; load(1, fields[0]);
  });
  footer.addEventListener('click', event => {
    const link = event.target.closest('a.btn-page-link'); if (!link) return;
    event.preventDefault(); if (hasCriteria()) load(Number(new URL(link.href).searchParams.get('page')) || 1);
  });
  quickForm.addEventListener('submit', event => { event.preventDefault(); searchButton.focus(); });
  quick.addEventListener('input', () => { if (!hasCriteria()) return; clearTimeout(timer); pending?.abort(); reset(); rows.style.pointerEvents = 'none'; timer = setTimeout(() => load(), 250); });
  root.addEventListener('catalog:refresh', () => load(currentPage));
});
