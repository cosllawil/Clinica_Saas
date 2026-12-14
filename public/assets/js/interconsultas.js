document.addEventListener('DOMContentLoaded',()=>{
 const root=document.getElementById('interconsultas-container');if(!root)return;
 let row=null,timer,request,quickReady=false;
 const ownerPreview=root.dataset.previewOwner==='1';
 const allowed=(r,a)=>!!r&&!!({ver:true,imprimir:true,tomar:r.puede_tomar,responder:r.puede_responder,anular:r.puede_anular}[a]);
 const alertMsg=(msg,field=null)=>window.ClinicaValidation.show('Validación',msg,field,'error');
 const select=el=>{root.querySelectorAll('.paciente-item').forEach(x=>{x.classList.toggle('selected',x===el);x.setAttribute('aria-selected',String(x===el));});row=el?JSON.parse(el.dataset.row):null;root.querySelectorAll('[data-action]').forEach(b=>{b.disabled=!row||((!ownerPreview||b.dataset.action==='tomar')&&!allowed(row,b.dataset.action));});};
 const ticket=document.getElementById('ticket-modal'),content=document.getElementById('ticket-content-container'),loading=document.getElementById('ticket-loading'),print=document.getElementById('btn-print-ticket');
 // El visor PDF nativo no permite estilizar su barra interna desde la página.
 // Medir la barra clásica del navegador y reservar ese espacio fuera del área visible.
 ticket.classList.add('inter-ticket-pdf');
 const measureScrollbar=()=>{
  const probe=document.createElement('div');
  probe.style.cssText='position:absolute;visibility:hidden;width:100px;height:100px;overflow:scroll;pointer-events:none';
  document.body.appendChild(probe);
  const size=probe.offsetHeight-probe.clientHeight;
  probe.remove();
  ticket.style.setProperty('--inter-pdf-scrollbar',`${size}px`);
 };
 let previousFocus=null;
 const closeTicket=()=>{window.RecipePdfViewer.clear(content);ticket.classList.remove('flex','opacity-100');ticket.classList.add('hidden','opacity-0');content.replaceChildren();print.disabled=true;previousFocus?.focus();};
 ticket.querySelectorAll('.btn-close-ticket').forEach(b=>b.addEventListener('click',closeTicket));
 ticket.addEventListener('click',e=>{if(e.target===ticket)closeTicket();});
 document.addEventListener('keydown',e=>{if(e.key==='Escape'&&!ticket.classList.contains('hidden'))closeTicket();});
 print.addEventListener('click',()=>{if(!print.disabled)window.RecipePdfViewer.print(content);});
 const open=action=>{if(!row?.token)return;if(action==='imprimir'){
 measureScrollbar();previousFocus=document.activeElement;ticket.classList.remove('hidden','opacity-0');ticket.classList.add('flex','opacity-100');loading.classList.remove('hidden');print.disabled=true;
 window.RecipePdfViewer.open(content,loading,print,'/Clinica_Saas/interconsultas/ticket?'+new URLSearchParams({token:row.token,pdf:'1'}),'Ticket de Interconsulta','ticket');ticket.querySelector('.btn-close-ticket')?.focus();return;
 }location.assign('/Clinica_Saas/interconsultas?'+new URLSearchParams({vista:action,token:row.token}));};
 const refresh=async (url,notifyEmpty=false)=>{
  request?.abort();request=new AbortController();const current=request;select(null);
  const close=notifyEmpty?(window.ClinicaSearchLoading?.begin('Buscando interconsultas...',current.signal)||(()=>{})):(()=>{});
  try{const r=await fetch(url,{signal:current.signal,cache:'no-store',credentials:'same-origin',headers:{'X-Requested-With':'XMLHttpRequest'}});if(!r.ok)throw Error();
   const doc=new DOMParser().parseFromString(await r.text(),'text/html');if(current!==request)return;
   const list=doc.getElementById('inter-list'),footer=doc.querySelector('#interconsultas-container .table-footer-pagination');if(!list||!footer)throw Error();
   const found=!!list.querySelector('tr.paciente-item[data-row]');if(notifyEmpty)quickReady=found;
   root.querySelector('#inter-list').replaceChildren(...list.childNodes);root.querySelector('.table-footer-pagination').replaceWith(footer);select(null);
   const cards=doc.querySelector('.interconsulta-cards');if(cards)root.querySelector('.interconsulta-cards').replaceWith(cards);
   root.dataset.tab=new URL(url,location.href).searchParams.get('tab')||root.dataset.tab;root.dataset.filtered='1';window.lucide?.createIcons();close();
   if(notifyEmpty&&!found)alertMsg('No se encontraron interconsultas.');
  }catch(e){close();if(e.name!=='AbortError'&&current===request)alertMsg('No se pudo actualizar el listado. Intente nuevamente.');}
  finally{close();if(current===request)request=null;}
 };
 root.addEventListener('click',e=>{const el=e.target.closest('.paciente-item');if(el&&!request)select(el);const b=e.target.closest('[data-action]');if(b&&!b.disabled)open(b.dataset.action);const page=e.target.closest('.btn-page-link');if(page){e.preventDefault();clearTimeout(timer);refresh(page.href);}});root.addEventListener('keydown',e=>{const el=e.target.closest('.paciente-item');if(el&&!request&&['Enter',' '].includes(e.key)){e.preventDefault();select(el);}});
 const form=document.getElementById('inter-search'),input=form.elements.search;
 const search=(notify=true)=>{clearTimeout(timer);refresh(form.action+'?'+new URLSearchParams(new FormData(form)),notify);};
 const filterChanged=()=>{quickReady=false;input.value='';search();};
 for(const filter of [form.elements.periodo,form.elements.tab]){
  if(window.jQuery?.fn?.select2){
   const $filter=window.jQuery(filter);
   if($filter.data('select2'))$filter.select2('destroy');
   $filter.select2({theme:'perfil-select',width:'100%',language:'es'});
   const instance=$filter.data('select2');
   let repeated=false,changed=false;
   // Select2 no emite change cuando se vuelve a elegir la opción activa.
   const selectedResult=el=>!!el?.closest('.select2-results__option--selected, .select2-results__option[aria-selected="true"]');
   const mouseSelection=e=>{repeated=selectedResult(e.target);};
   const keyboardSelection=e=>{
    if(e.key==='Enter'||e.key==='Tab')repeated=selectedResult(instance.$dropdown[0].querySelector('.select2-results__option--highlighted'));
   };
   $filter.on('select2:open.interconsultas',()=>{
    repeated=false;changed=false;
    instance.$dropdown[0].addEventListener('mouseup',mouseSelection,true);
    instance.$dropdown[0].addEventListener('keydown',keyboardSelection,true);
   });
   $filter.on('change.interconsultas',()=>{changed=true;filterChanged();});
   $filter.on('select2:close.interconsultas',()=>{
    instance.$dropdown[0].removeEventListener('mouseup',mouseSelection,true);
    instance.$dropdown[0].removeEventListener('keydown',keyboardSelection,true);
    if(repeated&&!changed)filterChanged();
    repeated=false;
   });
  }else filter.addEventListener('change',filterChanged);
 }
 form.addEventListener('submit',e=>{e.preventDefault();});
 input.addEventListener('keydown',e=>{if(e.key==='Enter'&&!e.isComposing)e.preventDefault();});
 input.addEventListener('input',()=>{if(!quickReady)return;clearTimeout(timer);timer=setTimeout(()=>search(false),250);});
});
