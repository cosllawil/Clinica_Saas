document.addEventListener('DOMContentLoaded', () => {
  const root = document.getElementById('recetas-container');
  const modal = document.getElementById('ticket-modal');
  if (!root || !modal) return;
  const attend = document.getElementById('fr-attend');
  const button = document.getElementById('btn-ver-receta');
  const form = document.getElementById('search-recetas-medicas-form');
  const input = document.getElementById('search-recetas-medicas-input');
  let selected = null, timer, request;
  const icons = () => window.lucide?.createIcons();
  const select = row => {
    root.querySelectorAll('.paciente-item').forEach(item => {
      item.classList.toggle('selected', item === row);
      item.setAttribute('aria-selected', String(item === row));
    });
    selected = row?.dataset.id || null;
    button.disabled = !selected;
    if(attend) attend.disabled = !selected || !['PENDIENTE','PARCIAL'].includes(row?.dataset.state);
  };
  const open = () => { if(selected) window.PosTicket.open('/Clinica_Saas/farmacia/recetas/ticket',selected,'Receta médica', 'id'); };
  const errorNotice = document.createElement('p');
  errorNotice.setAttribute('role','alert');
  errorNotice.className = 'text-sm text-red-600 dark:text-red-400';
  errorNotice.textContent = 'No se pudo actualizar el listado. Vuelva a intentar la búsqueda.';
  errorNotice.hidden = true;
  form.parentElement.insertAdjacentElement('afterend', errorNotice);
  if (location.search) history.replaceState(history.state, '', location.pathname + location.hash);
  let quickReady=false;
  const refresh = async (url, userSearch=false) => {
    if(userSearch)quickReady=false;
    request?.abort(); request = new AbortController();
    select(null); errorNotice.hidden = true;
    const current = request;
    const closeLoading=userSearch?(window.ClinicaSearchLoading?.begin('Buscando recetas...',current.signal)||(()=>{})):(()=>{});
    try {
      const target=new URL(url,location.origin);target.searchParams.set("filtrar","1");
      const response = await fetch(target, {signal:current.signal});
      if (!response.ok) throw Error('HTTP');
      const doc = new DOMParser().parseFromString(await response.text(),'text/html');
      const list = doc.getElementById('recetas-list');
      const footer = doc.querySelector('#recetas-container .table-footer-pagination');
      if (request !== current) return;
      if (!list || !footer) throw Error('Respuesta inválida');
      const stats=doc.getElementById('fr-stats');if(stats) root.querySelector('#fr-stats').replaceWith(stats);
      const hasRows=!!list.querySelector('.paciente-item');
      if(userSearch)quickReady=hasRows;
      root.querySelector('#recetas-list').replaceChildren(...list.childNodes);
      root.querySelector('.table-footer-pagination').replaceWith(footer);
      select(null); errorNotice.hidden = true; icons();
      closeLoading();
      if(userSearch&&!hasRows)window.ClinicaValidation?.show('Validación','No se encontraron recetas.',null,'error');
    } catch (err) { if (err.name !== 'AbortError' && request === current) { errorNotice.hidden = false; select(null); } } finally {closeLoading();}
  };
  root.addEventListener('click', event => {
    const row = event.target.closest('#recetas-list .paciente-item');
    if (row) select(row);
    const page = event.target.closest('.btn-page-link');
    if (page) { event.preventDefault(); clearTimeout(timer); refresh(page.href); }
  });
  root.addEventListener('keydown', event => {
    const row = event.target.closest('#recetas-list .paciente-item');
    if (row && ['Enter',' '].includes(event.key)) { event.preventDefault(); select(row); }
  });
  button.addEventListener('click',open);
  attend?.addEventListener('click',()=>{if(!attend.disabled&&selected) location.assign('/Clinica_Saas/farmacia/ventas?'+new URLSearchParams({receta:selected}));});
  document.addEventListener('click',event=>{if(!event.target.closest('#recetas-list .paciente-item, .procedimientos-action-row, #ticket-modal, #receta-format-modal')) select(null);});
  const dateFilter = form.elements.fecha;
  const stateFilter = form.elements.estado;
  const search = (main=true) => {const p=new URLSearchParams(new FormData(form));if(!p.has('estado')||p.get('estado')==='__select__')p.set('estado','TODAS');return refresh(form.action+'?'+p,main);};
  const resetState = () => {
    stateFilter.value = '__select__';
    if (window.jQuery?.fn?.select2 && window.jQuery(stateFilter).data('select2')) {
      window.jQuery(stateFilter).trigger('change.select2');
    }
  };
  // Cada filtro inicia una consulta independiente desde la primera página.
  const filterChanged = source => {
    if(source==='search'){if(!quickReady)return;clearTimeout(timer);request?.abort();timer=setTimeout(()=>search(false),250);return;}
    quickReady=false;
    clearTimeout(timer);
    if (source !== 'fecha') dateFilter.value = '';
    if (source !== 'estado') resetState();
    if (source !== 'search') input.value = '';
    select(null);
    request?.abort();
    search();
  };
  dateFilter.addEventListener('change', () => filterChanged('fecha'));
  if (window.jQuery?.fn?.select2) {
    const $state = window.jQuery(stateFilter);
    if ($state.data('select2')) $state.select2('destroy');
    $state.select2({theme:'perfil-select',width:'100%',minimumResultsForSearch:0});
    $state.on('change.frFilter', () => filterChanged('estado'));
  } else stateFilter.addEventListener('change', () => filterChanged('estado'));
  form.addEventListener('submit', event => {
    event.preventDefault(); if(quickReady){clearTimeout(timer);search(false);}
  });
  input.addEventListener('input', () => filterChanged('search'));
  icons();
});
