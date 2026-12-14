(()=>{'use strict';const root=document.getElementById('fi-root');if(!root||root.dataset.mode!=='vencimientos')return;const $=id=>document.getElementById(id);let page=1,pages=1,seq=0,timer,selected=null,busy=false,resetting=false,pending=null;const api='/Clinica_Saas/api/farmacia-inventario';
async function request(action,params={},body){const r=await fetch(api+'?'+new URLSearchParams({action,...params}),body===undefined?{credentials:'same-origin'}:{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json','X-CSRF-Token':root.dataset.csrf},body:JSON.stringify(body)});const j=await r.json();if(!r.ok||!j.success)throw Error(j.message||'No se pudo completar la operación.');return j.data;}
 function notify(message,type='success'){
  const modal=$('validation-modal'),close=$('validation-modal-close');
  const editor=null;
  if(!modal||!close){const notice=$('fi-error');if(editor?.open&&notice){notice.textContent=message;notice.hidden=false;}else $('fi-notice').textContent=message;return Promise.resolve();}
  const parent=modal.parentNode,next=modal.nextSibling,inside=Boolean(editor?.open);
  const previous=document.activeElement,oldHandler=close.onclick;
  const icon=modal.querySelector('.validation-modal__icon svg');
  if(icon&&!icon.dataset.original)icon.dataset.original=icon.innerHTML;
  const success=type==='success';
  if(inside)editor.append(modal);
  $('validation-modal-title').textContent=success?'Registro guardado':'Validación';
  $('validation-modal-message').textContent=message;
  modal.classList.toggle('validation-modal--success',success);
  if(icon)icon.innerHTML=success?'<path d="m5 12 4 4L19 6"/>':icon.dataset.original;
  modal.classList.add('is-visible');
  return new Promise(resolve=>{
   function finish(){modal.classList.remove('is-visible','validation-modal--success');if(icon)icon.innerHTML=icon.dataset.original;close.onclick=oldHandler;if(inside)parent.insertBefore(modal,next);document.removeEventListener('keydown',onKey,true);if(previous?.isConnected)previous.focus({preventScroll:true});resolve();}
   function onKey(event){if(event.key==='Escape'){event.preventDefault();event.stopImmediatePropagation();finish();}}
   close.onclick=finish;document.addEventListener('keydown',onKey,true);close.focus({preventScroll:true});
  });
 }
 function cell(tr,value){const td=document.createElement('td');td.className='table-cell';td.textContent=value??'—';tr.append(td);return td;}

const filters=()=>({q:$('fi-search').value,almacen:$('fv-warehouse').value==='__select__'?'':$('fv-warehouse').value,estado:$('fv-state').value==='__select__'?'':$('fv-state').value,page});const label=s=>({PROXIMO:'PRÓXIMO',CRITICO:'CRÍTICO'}[s]||s);const values=r=>[r.codigo,r.medicamento,r.almacen,r.numero_lote,r.vencimiento,r.dias,Number(r.stock).toLocaleString('es-PE',{maximumFractionDigits:2}),label(r.estado)];const headings=['Código','Medicamento','Almacén','Lote','Vencimiento','Días','Stock','Estado'];
function select(r=null,tr=null){selected=r;root.querySelectorAll('#fi-rows .paciente-item').forEach(x=>{x.classList.toggle('selected',x===tr);x.setAttribute('aria-selected',String(x===tr));});$('fv-detail').disabled=!r;const toggle=$('fv-toggle');if(toggle){toggle.disabled=!r||!Number(r.puede_cambiar)||busy;toggle.querySelector('span').textContent=r?.estado_lote==='BLOQUEADO'?'Desbloquear Lote':'Bloquear Lote';}}
let quickReady=false;
async function load(userSearch=false){if(userSearch)quickReady=false;const ticket=++seq;select();const closeLoading=userSearch?(window.ClinicaSearchLoading?.begin('Buscando vencimientos...')||(()=>{})):(()=>{});try{const r=await request('vencimientos',filters());if(ticket!==seq)return;if(userSearch)quickReady=Number(r.total)>0;page=r.page;pages=Math.max(1,Math.ceil(r.total/10));root.querySelectorAll('[data-stat]').forEach(x=>x.textContent=r.stats[x.dataset.stat]||0);const tbody=$('fi-rows');tbody.replaceChildren();for(const item of r.rows){const tr=document.createElement('tr');tr.className='paciente-item';tr.tabIndex=0;const vals=values(item);vals.slice(0,-2).forEach(v=>cell(tr,v));cell(tr,'').append(window.CatalogStock.create(item.stock,null,vals[vals.length-2]));const badge=document.createElement('span');badge.className='fi-badge '+({VIGENTE:'fi-active',PROXIMO:'fi-warning',CRITICO:'fi-inactive',VENCIDO:'fi-inactive'}[item.estado]||'fv-neutral');badge.textContent=label(item.estado);cell(tr,'').append(badge);tr.onclick=()=>{if(!busy)select(item,tr);};tr.onkeydown=e=>{if(e.key==='Enter'||e.key===' '){e.preventDefault();if(!busy)select(item,tr);}};tbody.append(tr);}if(!r.rows.length)tbody.append($('fi-empty-template').content.cloneNode(true));$('fi-count').textContent=`Mostrando ${r.total?(page-1)*10+1:0} a ${Math.min(page*10,r.total)} de ${r.total}`;$('fi-page').textContent=page;for(const [id,off] of [['fi-prev',page<=1],['fi-next',page>=pages]]){const el=$(id);el.disabled=off;el.classList.toggle('btn-page-disabled',off);el.classList.toggle('btn-page-link',!off);}if(userSearch&&Number(r.total)===0){closeLoading();window.ClinicaValidation?.show('Validación','No se encontraron vencimientos.',null,'error');}}catch(e){closeLoading();if(ticket===seq)notify(e.message,'error');}finally{closeLoading();}}
function filter(id){if(resetting)return;if(id==='fi-search'){if(!quickReady)return;page=1;seq++;select();clearTimeout(timer);timer=setTimeout(()=>load(false),250);return;}quickReady=false;resetting=true;for(const other of ['fv-warehouse','fv-state','fi-search'])if(other!==id){$(other).value=other==='fi-search'?'':'__select__';if(other!=='fi-search'&&window.jQuery)jQuery($(other)).trigger('change.select2');}resetting=false;page=1;seq++;select();clearTimeout(timer);timer=setTimeout(()=>load(true),0);}
for(const id of ['fv-warehouse','fv-state']){if(window.jQuery&&jQuery.fn.select2){const el=jQuery($(id));if(el.hasClass('select2-hidden-accessible'))el.select2('destroy');el.select2({theme:'perfil-select',width:'100%',allowClear:false});el.on('change.fv',()=>filter(id));}else $(id).addEventListener('change',()=>filter(id));}$('fi-search').oninput=()=>filter('fi-search');$('fi-prev').onclick=()=>{if(page>1){page--;load();}};$('fi-next').onclick=()=>{if(page<pages){page++;load();}};
const detail=$('fv-detail-dialog'),confirmation=$('fv-confirm-dialog');
let detailRow=null;
const normalizeDetail=value=>String(value??'').normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLocaleLowerCase('es');
const renderDetail=()=>{
    const tbody=$('fv-detail-rows');
    tbody.replaceChildren();
    const cost=detailRow?.precio_compra;
    const vals=detailRow?[detailRow.codigo,detailRow.almacen,detailRow.numero_lote,detailRow.medicamento,detailRow.vencimiento,detailRow.dias,Number(detailRow.stock).toLocaleString('es-PE',{maximumFractionDigits:2}),label(detailRow.estado),cost==null||cost===''||!Number.isFinite(Number(cost))?'—':Number(cost).toFixed(2)]:[];
    const query=normalizeDetail($('fv-detail-search').value.trim());
    const match=detailRow&&normalizeDetail(vals.join(' ')).includes(query);
    if(match){const tr=document.createElement('tr');tr.className='paciente-item';vals.forEach((value,i)=>{if(i===6)cell(tr,'').append(window.CatalogStock.create(detailRow.stock,null,value));else cell(tr,value);});tbody.append(tr);}
    else {const empty=$('fi-empty-template').content.cloneNode(true);empty.querySelector('td').colSpan=9;tbody.append(empty);}
    $('fv-detail-count').textContent=match?'Mostrando 1 a 1 de 1':'Mostrando 0 a 0 de 0';
};
$('fv-detail').onclick=()=>{
    if(!selected)return;
    detailRow=selected;
    $('fv-detail-search').value='';
    renderDetail();
    detail.showModal();
    detail.querySelector('.table-container').scrollLeft=0;
    $('fv-detail-title').focus({preventScroll:true});
};
$('fv-detail-search').addEventListener('input',renderDetail);
detail.addEventListener('close',()=>{detailRow=null;$('fv-detail-search').value='';$('fv-detail-rows').replaceChildren();});
$('fv-close').onclick=$('fv-close-bottom').onclick=()=>detail.close();
$('fv-toggle')?.addEventListener('click',()=>{if(!selected||busy||!Number(selected.puede_cambiar))return;pending=selected;const unlock=pending.estado_lote==='BLOQUEADO',verb=unlock?'Desbloquear':'Bloquear';$('fv-confirm-title').textContent='¿'+verb+' lote?';$('fv-confirm-message').textContent=verb+' el lote '+pending.numero_lote+' de '+pending.medicamento+'.';$('fv-confirm-help').textContent=unlock?'El lote vigente podrá volver a utilizarse en el POS.':'El lote dejará de estar disponible en el POS. Se conservarán sus existencias e historial.';$('fv-confirm-ok').querySelector('span').textContent=verb+' lote';confirmation.showModal();$('fv-confirm-cancel').focus();});$('fv-confirm-cancel').onclick=()=>{if(!busy)confirmation.close();};confirmation.addEventListener('cancel',e=>{if(busy)e.preventDefault();});confirmation.addEventListener('close',()=>pending=null);$('fv-confirm-ok').onclick=async()=>{if(!pending||busy)return;const row=pending;busy=true;$('fv-confirm-ok').disabled=$('fv-confirm-cancel').disabled=true;try{await request('bloquear_lote',{}, {id:row.id_lote,estado:row.estado_lote==='BLOQUEADO'?'ACTIVO':'BLOQUEADO'});confirmation.close();await load();await notify('Estado del lote actualizado correctamente.');}catch(e){confirmation.close();await notify(e.message,'error');}finally{busy=false;$('fv-confirm-ok').disabled=$('fv-confirm-cancel').disabled=false;}};
$('fv-export').onclick=async()=>{const btn=$('fv-export');if(btn.disabled)return;btn.disabled=true;try{const r=await request('vencimientos_export',filters());const now=new Date(),timestamp=new Intl.DateTimeFormat('es-PE',{timeZone:'America/Lima',day:'2-digit',month:'2-digit',year:'numeric',hour:'2-digit',minute:'2-digit',second:'2-digit',hourCycle:'h23'}).format(now).replace(',', '');ReporteExcel.download({clinic:root.dataset.reportClinic,branch:root.dataset.reportBranch,user:root.dataset.reportUser,title:'REPORTE DE VENCIMIENTOS DE MEDICAMENTOS',timestamp,columns:headings.map((label,i)=>({label:label.toUpperCase(),width:[13,54,32,28,17,10,12,18][i],type:({4:'date',5:'number',6:'number',7:'status'})[i]})),rows:r.rows.map(x=>[x.codigo,x.medicamento,x.almacen,x.numero_lote,x.vencimiento,x.dias,x.stock,label(x.estado)]),totalColumn:6},'vencimientos_'+now.toISOString().slice(0,10)+'.xlsx');}catch(e){notify(e.message,'error');}finally{btn.disabled=false;}};
document.addEventListener('click',e=>{if(!busy&&!detail.open&&!confirmation.open&&!e.target.closest('#fi-rows,.ft-toolbar,#validation-modal,dialog'))select();});const initialState=new URLSearchParams(location.search).get('estado');if(["VENCIDO", "CRITICO", "PROXIMO", "BLOQUEADO"].includes(initialState)){$('fv-state').value=initialState;if(window.jQuery)jQuery($('fv-state')).trigger('change.select2');}$('fi-rows').replaceChildren($('fi-empty-template').content.cloneNode(true));})();
