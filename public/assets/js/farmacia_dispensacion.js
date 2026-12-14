document.addEventListener('DOMContentLoaded', () => {
  const root = document.getElementById('recetas-container');
  const modal = document.getElementById('ticket-modal');
  if (!root || !modal) return;
  const attend = document.getElementById('fd-print');
  const button = document.getElementById('btn-ver-receta');
  const form = document.getElementById('fd-form');
  const input = document.getElementById('fd-search');
  let selected = null, timer, request;
  const annul=document.getElementById('fd-annul');
  const icons = () => window.lucide?.createIcons();
  const select = row => {
    root.querySelectorAll('.paciente-item').forEach(item => {
      item.classList.toggle('selected', item === row);
      item.setAttribute('aria-selected', String(item === row));
    });
    selected = row?.dataset.token || null;
    button.disabled = !selected;
    if(attend) attend.disabled = !selected;
    if(annul) annul.disabled=!selected||row?.dataset.state==='ANULADA';
  };
  if(annul) annul.onclick=()=>{if(selected)window.FarmaciaAnulacion?.open('dispensacion',selected,'',()=>location.reload());};
  const openTicket = () => { if(selected) window.PosTicket.open('/Clinica_Saas/farmacia/dispensacion/ticket',selected,'Constancia de Dispensación'); };
  const detail = document.getElementById('fd-detail-dialog');
  const detailStatus = document.getElementById('fd-detail-status');
  const detailContent = document.getElementById('fd-detail-content');
  let detailRequest;
  const qty = value => Number(value || 0).toLocaleString('en-US',{useGrouping:false,maximumFractionDigits:2});
  const detailSearch = document.getElementById('fd-detail-search');
  const normalizeSearch = value => String(value ?? '').normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLocaleLowerCase('es').trim();
  const makeTable = key => {
    const by = suffix => document.getElementById(`fd-${key}-${suffix}`);
    const tbody=by('rows'), prev=by('prev'), next=by('next');
    let rows=[],page=1;const size=10;
    const filtered=()=>{const q=normalizeSearch(detailSearch.value);return q?rows.filter(row=>row.slice(0,3).some(value=>normalizeSearch(value).includes(q))):rows;};
    const render=()=>{
      const visible=filtered(),total=visible.length;
      page=Math.max(1,Math.min(page,Math.ceil(total/size)));
      const start=(page-1)*size,end=Math.min(start+size,total);
      tbody.replaceChildren();
      for(const row of visible.slice(start,end)){
        const tr=document.createElement('tr');tr.className='paciente-item';
        for(const value of row){const td=document.createElement('td');td.className='table-cell';td.textContent=value??'—';tr.append(td);}tbody.append(tr);
      }
      if(!total)tbody.append(document.getElementById('fd-detail-empty').content.cloneNode(true));
      by('count').textContent=`Mostrando ${total?start+1:0} a ${end} de ${total}`;
      by('page').textContent=page;
      prev.disabled=page===1;next.disabled=end>=total;
      for(const btn of [prev,next]){btn.classList.toggle('btn-page-disabled',btn.disabled);btn.classList.toggle('btn-page-link',!btn.disabled);}
      tbody.closest('.table-container').scrollTop=0;
    };
    detailSearch.addEventListener('input',()=>{page=1;render();});
    prev.addEventListener('click',()=>{if(page>1){page--;render();}});
    next.addEventListener('click',()=>{if(page*size<filtered().length){page++;render();}});
    return data=>{rows=data;page=1;detailSearch.value='';render();tbody.closest('.table-container').scrollLeft=0;};
  };
  const renderItems=makeTable('items');
  const openDetail=async()=>{
    if(!selected||detail.open)return;
    detailRequest?.abort();const current=new AbortController();detailRequest=current;
    detailStatus.hidden=false;detailStatus.textContent='Cargando dispensación...';detailContent.hidden=true;
    detail.showModal();icons();
    try{
      const response=await fetch('/Clinica_Saas/farmacia/dispensacion/detalle?token='+encodeURIComponent(selected),{signal:current.signal,headers:{Accept:'application/json'},cache:'no-store'});
      if(!response.ok)throw Error('HTTP');const d=await response.json();
      if(detailRequest!==current||!detail.open)return;
      renderItems(d.items.map(i=>[i.medicamento,i.numero_lote,i.almacen,qty(i.cantidad)]));
      detailStatus.hidden=true;detailContent.hidden=false;
    }catch(err){if(err.name!=='AbortError'&&detailRequest===current&&detail.open)detailStatus.textContent='No se pudo cargar la dispensación. Cierre el detalle y actualice el listado.';}
  };
  detail.querySelectorAll('.fd-close-detail').forEach(btn=>btn.addEventListener('click',()=>detail.close()));
  detail.addEventListener('click',event=>{if(event.target===detail){const r=detail.getBoundingClientRect();if(event.clientX<r.left||event.clientX>r.right||event.clientY<r.top||event.clientY>r.bottom)detail.close();}});
  detail.addEventListener('close',()=>{detailRequest?.abort();detailContent.hidden=true;renderItems([]);button.focus();});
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
    const closeLoading=userSearch?(window.ClinicaSearchLoading?.begin('Buscando dispensaciones...',current.signal)||(()=>{})):(()=>{});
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
      if(userSearch&&!hasRows)window.ClinicaValidation?.show('Validación','No se encontraron dispensaciones.',null,'error');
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
  button.addEventListener('click',openDetail);
  attend?.addEventListener('click',openTicket);
  document.addEventListener('click',event=>{if(!event.target.closest('#recetas-list .paciente-item, .procedimientos-action-row, #ticket-modal, #receta-format-modal, #fd-detail-dialog, #farm-annul-dialog')) select(null);});
  const fields = ['fecha','estado','financiador','almacen','search'];
  const defaults = {fecha:'',estado:'__select__',financiador:'__select__',almacen:'__select__',search:''};
  const search = (main=true) => {const p=new URLSearchParams(new FormData(form));for(const [k,v] of Object.entries({estado:'TODAS',financiador:'0',almacen:'0'}))if(!p.has(k)||p.get(k)==='__select__')p.set(k,v);return refresh(form.action+'?'+p,main);};
  const changed = source => {
    if(source==='search'){if(!quickReady)return;clearTimeout(timer);request?.abort();timer=setTimeout(()=>search(false),250);return;}
    quickReady=false;
    clearTimeout(timer); request?.abort(); select(null);
    fields.filter(k=>k!==source).forEach(k=>{const el=form.elements[k];el.value=defaults[k];if(window.jQuery?.fn?.select2 && window.jQuery(el).data('select2')) window.jQuery(el).trigger('change.select2');});
    search();
  };
  for(const key of ['estado','financiador','almacen']){const el=form.elements[key];if(window.jQuery?.fn?.select2){const $el=window.jQuery(el);if($el.data('select2'))$el.select2('destroy');$el.select2({theme:'perfil-select',width:'100%',minimumResultsForSearch:0});$el.on('change.fd',()=>changed(key));}else el.addEventListener('change',()=>changed(key));}
  form.elements.fecha.addEventListener('change',()=>changed('fecha'));
  input.addEventListener('input',()=>changed('search'));
  form.addEventListener('submit',e=>{e.preventDefault();if(quickReady){clearTimeout(timer);search(false);}});icons();
});
