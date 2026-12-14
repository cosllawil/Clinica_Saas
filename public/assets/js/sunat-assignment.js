document.addEventListener('DOMContentLoaded', () => {
  const $ = id => document.getElementById(id);
  const root = $('sunat-assignment-page');
  if (!root) return;
  let rows = [], page = 1, busy = false, selected = new Map(), manual = new Map();
  const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
  const search = $('sunat-search');
  const loading = $('sunat-assignment-loading');
  const setLoading = visible => {
    loading.classList.toggle('is-visible', visible);
    loading.setAttribute('aria-hidden', String(!visible));
    root.setAttribute('aria-busy', String(visible));
  };
  const normalize = v => String(v ?? '').normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase().trim();
  const apply = $('sunat-apply'), all = $('sunat-select-all'), pending = $('sunat-only-pending');
  const show = (title, message, tone='error', callback=null) => window.ClinicaValidation.show(title,message,apply,tone,callback);
  const request = async (action, extra={}) => {
    const body = new URLSearchParams({_csrf:token,navigation_token:root.dataset.navigationToken,sunat_assignment:action,...extra});
    const response = await fetch(root.dataset.endpoint,{method:'POST',body,headers:{'X-Requested-With':'XMLHttpRequest'}});
    const data = await response.json(); if (!response.ok || !data.success) throw new Error(data.message || 'No se pudo completar la operación.'); return data;
  };
  const sync = () => {
    const matches = rows.filter(r=>r.code).length;
    all.checked = matches>0 && selected.size===matches;
    all.indeterminate = selected.size>0 && selected.size<matches;
    apply.disabled = busy || selected.size+manual.size===0;
    all.disabled = pending.disabled = search.disabled = busy;
    $('sunat-cancel').setAttribute('aria-disabled', String(busy));
  };
  const render = () => {
    const query = normalize(search.value);
    const visible = rows.filter(r=>(!pending.checked || !r.code) && (!query || normalize([r.internal,r.name,r.strength,r.code,r.description,manual.get(r.record_key)?.text].join(' ')).includes(query))); 
    const pages = Math.max(1,Math.ceil(visible.length/10)); page=Math.min(page,pages);
    const body = $('sunat-assignment-rows');
    const jq = window.jQuery;
    if (jq?.fn.select2) body.querySelectorAll('select[data-sunat-product]').forEach(el=>{if(jq(el).data('select2')) jq(el).select2('destroy');});
    body.replaceChildren();
    for(const r of visible.slice((page-1)*10,page*10)) {
      const tr=document.createElement('tr'); tr.className='paciente-item';
      const cell=()=>{const td=document.createElement('td');td.className='table-cell';tr.append(td);return td;};
      const first=cell(); if(r.code){const check=document.createElement('input');check.type='checkbox';check.className='catalog-confirm-checkbox';check.checked=selected.has(r.record_key);check.disabled=busy;check.setAttribute('aria-label',`Seleccionar ${r.name}`);check.onchange=()=>{if(check.checked)selected.set(r.record_key,r.code);else selected.delete(r.record_key);sync();};first.append(check);} else first.textContent='—';
      cell().textContent=r.internal || '—';
      cell().textContent=[r.name,r.strength].filter(Boolean).join(' · ');
      const codeCell=cell();
      const badge=document.createElement('span');badge.className=`badge ${r.code?'cb-success':'cb-danger'}`;badge.textContent=r.code?'Coincidencia':'Pendiente';cell().append(badge);
      if(r.code) codeCell.textContent=`${r.code} — ${r.description}`;
      else {
        const picker=document.createElement('select');picker.id=`sunat-manual-${r.record_key.replace(':','-')}`;picker.dataset.sunatProduct='1';picker.className='sunat-manual-select';picker.disabled=busy;picker.setAttribute('aria-label',`Código SUNAT de ${r.name}`);
        picker.append(new Option('', ''));
        const previous=manual.get(r.record_key);
        if(previous) picker.append(new Option(previous.text,previous.code,true,true));
        const check=document.createElement('input');check.type='checkbox';check.className='catalog-confirm-checkbox';check.checked=!!previous;check.disabled=busy||!previous;check.setAttribute('aria-label',`Confirmar código manual de ${r.name}`);first.replaceChildren(check);
        const refresh=()=>{const picked=manual.has(r.record_key);check.checked=picked;check.disabled=busy||!picked;badge.className=`badge ${picked?'cb-stock':'cb-danger'}`;badge.textContent=picked?'Por confirmar':'Pendiente';sync();};
        check.addEventListener('change',()=>{if(!check.checked){manual.delete(r.record_key);picker.value='';if(jq?.fn.select2)jq(picker).trigger('change.select2');refresh();}});
        const field=document.createElement('div');
        field.className='sunat-manual-field flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20';
        field.setAttribute('data-select2-field','');
        field.append(picker);codeCell.append(field);body.append(tr);
        if(window.ClinicaSunatProduct && jq?.fn.select2){window.ClinicaSunatProduct.init(picker);jq(picker).on('change.sunatAssignment',()=>{if(busy)return;const opt=picker.selectedOptions[0];if(opt?.value)manual.set(r.record_key,{code:opt.value,text:opt.text});else manual.delete(r.record_key);refresh();});}
        else {picker.disabled=true;codeCell.append(document.createTextNode(' Buscador no disponible.'));}
        refresh();continue;
      }
      body.append(tr);
    }
    if(!visible.length){const tr=document.createElement('tr'),td=document.createElement('td');td.colSpan=5;td.className='empty-state-cell';if(busy){td.textContent='Analizando catálogo…';}else{td.append($('sunat-empty-state').content.cloneNode(true));}tr.append(td);body.append(tr);}
    $('sunat-page-info').textContent=`Mostrando ${visible.length?(page-1)*10+1:0} a ${Math.min(page*10,visible.length)} de ${visible.length}`;
    $('sunat-page-current').textContent=page;
    for(const [id,disabled] of [['sunat-prev',busy||page===1],['sunat-next',busy||page===pages]]) {const btn=$(id);btn.disabled=disabled;btn.classList.toggle('btn-page-disabled',disabled);btn.classList.toggle('btn-page-link',!disabled);}
    sync();
  };
  const summary = $('sunat-summary');
  const statKeys = ['total','assigned','matches','pending'];
  const numberFormat = new Intl.NumberFormat('en-US');
  const updateStats = (data = null) => {
    for (const key of statKeys) {
      const value = data?.[key];
      $('sunat-count-'+key).textContent = value == null ? '—' : numberFormat.format(Number(value));
    }
  };
  const load=async()=>{
    rows=[];selected.clear();manual.clear();page=1;pending.checked=false;search.value='';busy=true;
    updateStats();summary.textContent='Analizando catálogo…';summary.hidden=false;render();
    try {
      const data=await request('preview');
      if(!Array.isArray(data.rows) || data.rows.some(r=>typeof r.record_key!=='string' || !/^id:[1-9][0-9]{0,19}$/.test(r.record_key)) || new Set(data.rows.map(r=>r.record_key)).size!==data.rows.length) throw new Error('No se pudieron identificar los registros. Actualiza la página.');
      rows=data.rows;updateStats(data);
      summary.textContent='';summary.hidden=true;
    } catch(e) {
      summary.textContent=e.message;summary.hidden=false;
    } finally {busy=false;render();}
  };
  all.onchange=()=>{selected.clear();if(all.checked)for(const r of rows)if(r.code)selected.set(r.record_key,r.code);render();};
  search.addEventListener('input',()=>{page=1;render();});
  pending.onchange=()=>{page=1;render();}; $('sunat-prev').onclick=()=>{if(!busy&&page>1){page--;render();}}; $('sunat-next').onclick=()=>{if(!busy){page++;render();}};
  root.querySelectorAll('a[href]').forEach(link=>link.addEventListener('click',e=>{if(busy)e.preventDefault();}));
  apply.onclick=async()=>{
    if(busy||!(selected.size+manual.size))return;
    if(selected.size+manual.size>20000){show('Validación',`Selecciona como máximo 20 000 ${root.dataset.plural} por operación.`);return;}
    busy=true;render();setLoading(true);
    let data, failure;
    try {
      data=await request('apply',{selected:JSON.stringify(Object.fromEntries(selected)),manual:JSON.stringify(Object.fromEntries([...manual].map(([id,value])=>[id,value.code])))});
    } catch(e) {
      failure=e;
    } finally {
      setLoading(false);
      busy=false;
      if (!failure) {selected.clear();manual.clear();}
      render();
    }
    if(failure){show('Validación',failure.message);return;}
    busy=true;render();
    show('Registro actualizado',`${data.updated} ${root.dataset.plural} actualizados correctamente.`, 'success',()=>location.reload());
  };
  load();
});
