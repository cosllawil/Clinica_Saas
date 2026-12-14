(()=>{'use strict';const $=id=>document.getElementById(id);const base='/Clinica_Saas/caja/';const notice=(m,el)=>window.ClinicaValidation?.show('Validación',m,el);
function selection(root,selector,callback){let selected=null;const choose=row=>{selected=selected===row?null:row;root.querySelectorAll(selector).forEach(r=>{r.classList.toggle('selected',r===selected);r.setAttribute('aria-selected',String(r===selected));});callback(selected);};root.addEventListener('click',e=>{const row=e.target.closest(selector);if(row)choose(row);});root.addEventListener('keydown',e=>{const row=e.target.closest(selector);if(row&&['Enter',' '].includes(e.key)){e.preventDefault();choose(row);}});return ()=>{selected=null;root.querySelectorAll(selector).forEach(r=>{r.classList.remove('selected');r.setAttribute('aria-selected','false');});callback(null);};}
const flash=$('fe-flash');
if(flash){const showFlash=()=>{const tone=flash.dataset.tone;window.ClinicaValidation?.show(tone==='success'?'Operación completada':'Validación',flash.dataset.message,null,tone);};if(document.readyState==='complete')showFlash();else window.addEventListener('load',showFlash,{once:true});}
const config=$('fe-config');
if(config){
 const modes=[...config.querySelectorAll('[data-fe-mode]')], forms=[...config.querySelectorAll('[data-fe-form]')];
 const activate=mode=>{modes.forEach(b=>{const on=b.dataset.feMode===mode;b.setAttribute('aria-selected',String(on));b.tabIndex=on?0:-1;});config.querySelectorAll('[data-fe-form],[data-fe-panel]').forEach(f=>{const on=(f.dataset.feForm||f.dataset.fePanel)===mode;f.hidden=!on;f.classList.toggle('hidden',!on);});};
 modes.forEach((b,i)=>{b.addEventListener('click',()=>activate(b.dataset.feMode));b.addEventListener('keydown',e=>{let next;if(e.key==='ArrowRight')next=(i+1)%modes.length;else if(e.key==='ArrowLeft')next=(i+modes.length-1)%modes.length;else if(e.key==='Home')next=0;else if(e.key==='End')next=modes.length-1;else return;e.preventDefault();activate(modes[next].dataset.feMode);modes[next].focus();});});activate(config.dataset.mode);
 // Reutiliza el endpoint de RUC del registro de clínicas; no guarda datos.
 forms.forEach(f=>{
  const input=f.elements.ruc, button=f.querySelector('[data-fe-ruc-search]'), label=button.querySelector('span');
  let request=null;
  const clean=v=>String(v??'').trim();
  const join=(values,separator)=>values.map(clean).filter(v=>v&&v!=='-').join(separator);
  input.addEventListener('input',()=>{input.value=input.value.replace(/\D/g,'').slice(0,11);request?.abort();});
  async function lookup(){
   if(button.disabled)return;
   const ruc=input.value.trim();
   if(!/^\d{11}$/.test(ruc)){notice('Ingrese un RUC de 11 dígitos.',input);return;}
   request=new AbortController();const timer=setTimeout(()=>request.abort(),15000);
   button.disabled=true;label.textContent='Consultando...';
   try{
    const response=await fetch('/Clinica_Saas/api/consulta-ruc',{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json'},body:JSON.stringify({ruc}),signal:request.signal});
    if(!response.ok)throw Error('No se pudo consultar el RUC.');
    const result=await response.json(),d=result.data;
    if(!result.success||!d||!clean(d.ddp_nombre))throw Error(result.message||'No se encontraron datos para el RUC.');
    if(input.value!==ruc)return;
    if(d.ddp_numruc&&clean(d.ddp_numruc)!==ruc)throw Error('La respuesta no corresponde al RUC consultado.');
    const address=join([join([d.desc_tipvia,d.ddp_nomvia,d.ddp_numer1],' '),join([d.desc_tipzon,d.ddp_nomzon],' '),d.desc_dist,d.desc_prov,d.desc_dep],', ');
    const ubigeo=[d.ddp_ubigeo,d.ddp_ubig,d.ubigeo,d.ddp_ubige].map(clean).find(v=>/^\d{6}$/.test(v));
    const set=(name,value)=>{const field=f.elements[name];if(field&&value){field.value=value;field.dispatchEvent(new Event('input',{bubbles:true}));}};
    set('razon_social',clean(d.ddp_nombre));set('direccion_fiscal',address);set('ubigeo',ubigeo);set('nombre_comercial',clean(d.ddp_nomcom));
    if(!ubigeo)notice('La consulta no devolvió un código de ubigeo válido. Verifique y complete ese campo manualmente.',f.elements.ubigeo);
   }catch(error){if(input.value===ruc)notice(error.name==='AbortError'?'La consulta fue interrumpida o superó el tiempo de espera.':error.message,input);}
   finally{clearTimeout(timer);button.disabled=false;label.textContent='Buscar';request=null;}
  }
  button.addEventListener('click',lookup);input.addEventListener('keydown',e=>{if(e.key==='Enter'){e.preventDefault();lookup();}});
 });
 forms.forEach(f=>{const file=f.querySelector('[data-fe-file]'), filename=f.querySelector('[data-fe-filename]'), button=f.querySelector('.historia-actions button[type=submit]');f.querySelector('[data-fe-file-button]').addEventListener('click',()=>file.click());file.addEventListener('change',()=>{filename.textContent=file.files[0]?.name||'Ningún archivo seleccionado';filename.title=filename.textContent;});f.addEventListener('submit',e=>{if(e.submitter?.name==='probe_beta'){e.preventDefault();const probe=e.submitter;probe.disabled=true;const data=new URLSearchParams({_csrf:f.elements._csrf.value,modo:'BETA',action:'save',probe_beta:'1'});fetch(f.getAttribute('action'),{method:'POST',body:data,headers:{'X-Requested-With':'XMLHttpRequest','Accept':'application/json'}}).then(async r=>{if(!r.ok)throw Error('La solicitud local de Clínica SaaS respondió HTTP '+r.status+'.');let j;try{j=await r.json();}catch{throw Error('El servidor no devolvió una respuesta JSON válida. Revise el registro de Apache/PHP.');}window.ClinicaValidation?.show(j.success?'Operación completada':'Validación',j.message,null,j.success?'success':'error');}).catch(error=>notice(error.message,probe)).finally(()=>{probe.disabled=false;});return;}if(e.submitter?.name==='generate_cert'&&file.files.length){e.preventDefault();notice('Retire el archivo seleccionado antes de generar un certificado.',f.querySelector('[data-fe-file-button]'));return;}for(const field of f.querySelectorAll('input[required]')){if(!field.value.trim()||!field.checkValidity()){e.preventDefault();notice('Revise el campo '+field.getAttribute('aria-label')+'.',field);return;}}if(file.files.length&&!/\.(pfx|p12)$/i.test(file.files[0].name)){e.preventDefault();notice('Seleccione un certificado .pfx o .p12.',f.querySelector('[data-fe-file-button]'));return;}if(f.dataset.feForm==='PRODUCCION'&&Boolean(f.elements.sol_user.value.trim())!==Boolean(f.elements.sol_password.value)){e.preventDefault();notice('Ingrese ambos datos SOL o deje ambos vacíos.',f.elements.sol_user);return;}if(!e.submitter?.name)button.disabled=true;});});
}
const summaryPanel=$('fe-summary-panel');
if(summaryPanel){
 const toolbar=$('fe-summary-toolbar'), status=$('fe-summary-status'), statusForm=$('fe-summary-status-form');
 let currentSummary=null;
 const clearSummary=selection(summaryPanel,'[data-summary]',row=>{
  currentSummary=row;
  statusForm.elements.id.value=row?.dataset.summary||'';
  status.disabled=!(row&&status.dataset.active==='1'&&row.dataset.state==='PENDIENTE'&&row.dataset.ticket==='1');
  for(const kind of ['xml','cdr'])$('fe-summary-'+kind).disabled=row?.dataset[kind]!=='1';
 });
 for(const kind of ['xml','cdr'])$('fe-summary-'+kind).addEventListener('click',()=>{
  if(currentSummary&&currentSummary.dataset[kind]==='1')location.assign('/Clinica_Saas/configuracion/facturacion/archivo?'+new URLSearchParams({kind:'summary_'+kind,id:currentSummary.dataset.summary}));
 });
 document.addEventListener('click',e=>{if(!toolbar.contains(e.target)&&!summaryPanel.contains(e.target.closest('[data-summary]')))clearSummary();});
 $('fe-summary-search').addEventListener('input',clearSummary);
 summaryPanel.querySelectorAll('[data-hc-prev],[data-hc-next]').forEach(button=>button.addEventListener('click',clearSummary));
 config?.querySelectorAll('[data-fe-mode]').forEach(tab=>{tab.addEventListener('click',clearSummary);tab.addEventListener('keydown',e=>{if(['ArrowRight','ArrowLeft','Home','End'].includes(e.key))clearSummary();});});
 statusForm.addEventListener('submit',e=>{if(!currentSummary||status.disabled||statusForm.elements.id.value!==currentSummary.dataset.summary)e.preventDefault();});
}
document.querySelectorAll('[data-fe-summary-form]').forEach(f=>f.addEventListener('submit',e=>{const b=f.querySelector('button[type=submit]');if(e.defaultPrevented||b.disabled){e.preventDefault();return;}b.disabled=true;b.setAttribute('aria-busy','true');}));
const tests=$('fe-test-list');let clearTests=()=>{};if(tests){let current=null;
 clearTests=selection(tests,'[data-test]',row=>{current=row;$('fe-xml').disabled=row?.dataset.xml!=='1';$('fe-cdr').disabled=row?.dataset.cdr!=='1';$('fe-test-detail').disabled=!row;$('fe-mail').disabled=!(row&&['ACEPTADO','OBSERVADO'].includes(row.dataset.state)&&row.dataset.xml==='1'&&row.dataset.cdr==='1');$('fe-test-print').disabled=row?.dataset.xml!=='1';$('fe-retry').disabled=!(row?.dataset.state==='ERROR'&&row.dataset.xml==='1'&&row.dataset.cdr!=='1'&&$('fe-retry').dataset.active==='1');});
 const path='/Clinica_Saas/configuracion/facturacion/archivo';for(const k of ['xml','cdr'])$('fe-'+k).onclick=()=>{if(current&&current.dataset[k]==='1')location.assign(path+'?'+new URLSearchParams({kind:k,id:current.dataset.test}));};
 $('fe-test-print').onclick=()=>{if(current)window.PosTicket.open(path,current.dataset.test,current.dataset.tipo || 'Comprobante de prueba','id',current.dataset.tipo==='Boleta electrónica'?'a5':'a4');};
 const modal=$('fe-action-modal'),form=$('fe-action-form'),submit=$('fe-action-submit');let previous,processing=false;
 // El navegador gestiona el desplazamiento; Select2 no debe restaurar
 // la posición del cuerpo del modal mientras su desplegable está abierto.
 const scrollBody=form.querySelector('.fe-form-body');
 if(window.jQuery?.fn.select2){
  const jq=window.jQuery, $body=jq(scrollBody);
  const namespace=instance=>'scroll.select2.'+String(instance.id).replace(/[^\w-]/g,'');
  jq(form).on('select2:open.feBillingScroll','select',function(){
   const instance=jq(this).data('select2');
   if(!instance||!instance.dropdown||!scrollBody.contains(this))return;
   const eventName=namespace(instance);
   // Select2 4.2 registra un manejador que restaura scrollTop en sus ancestros.
   // Sustituir solo el del cuerpo de este modal por el reposicionamiento normal.
   $body.off(eventName).on(eventName,()=>{
    if(!instance.isOpen())return;
    instance.dropdown._positionDropdown();
    instance.dropdown._resizeDropdown();
   });
  }).on('select2:close.feBillingScroll','select',function(){
   const instance=jq(this).data('select2');
   if(instance)$body.off(namespace(instance));
  });
 }

 let noteSeq=0,notePreview=null,noteAbort=null;
 const nf=form.elements;
 function isNote(){return nf.action.value==='test'&&['07','08'].includes(nf.tipo.value);}
 function noteControls(enabled){for(const name of ['nota_motivo','nota_sustento','nota_importe']){nf[name].disabled=!enabled;nf[name].required=enabled;}}
 function lineAmount(){let total=0;for(const f of $('fe-note-line-list').querySelectorAll('input')){if(f.value!==''&&Number.isFinite(f.valueAsNumber))total+=Math.round(f.valueAsNumber*100);}nf.nota_importe.value=total?(total/100).toFixed(2):'';}
 function syncReason(){if(!notePreview)return;const annul=nf.tipo.value==='07'&&nf.nota_motivo.value==='01';const selected=!notePreview.bloqueado&&!annul&&!!nf.nota_motivo.value&&notePreview.partidas?.length>0;const wrap=$('fe-note-lines'),list=$('fe-note-line-list');wrap.hidden=!selected;list.replaceChildren();nf.nota_importe.readOnly=annul||selected;if(annul)nf.nota_importe.value=notePreview.total;else nf.nota_importe.value='';if(nf.tipo.value==='07')nf.nota_importe.max=notePreview.saldo;else nf.nota_importe.removeAttribute('max');
 if(selected)for(const p of notePreview.partidas){const row=$('fe-note-line-template').content.firstElementChild.cloneNode(true);const label=row.querySelector('label');const field=row.querySelector('input');const inputLabel=field.closest('div').parentElement.querySelector('label');field.id='fe-partida-'+p.id;inputLabel.htmlFor=field.id;label.htmlFor=field.id;label.textContent=p.concepto+' · '+({'10':'Gravado','20':'Exonerado','30':'Inafecto'}[p.afectacion]||p.afectacion)+' · Saldo S/ '+p.saldo;field.name='nota_partidas['+p.id+']';if(nf.tipo.value==='07'){field.max=p.saldo;field.disabled=Number(p.saldo)<=0;}field.addEventListener('input',lineAmount);list.append(row);}if(selected)window.lucide?.createIcons();}

 async function refreshNote(on){
  const seq=++noteSeq;noteAbort?.abort();notePreview=null;noteControls(false);$('fe-note-fields').hidden=!on;
  $('fe-note-status').textContent='';$('fe-note-history').replaceChildren();$('fe-note-lines').hidden=true;$('fe-note-line-list').replaceChildren();
  for(const name of ['nota_original','nota_saldo','nota_serie','nota_sustento','nota_importe'])nf[name].value='';
  nf.nota_motivo.replaceChildren(new Option('Seleccione motivo',''));if(window.jQuery)window.jQuery(nf.nota_motivo).trigger('change.select2');
  submit.disabled=on;if(!on||!nf.referencia.value)return;
  $('fe-note-status').textContent='Consultando comprobante...';noteAbort=new AbortController();
  try{const body=new URLSearchParams({_csrf:nf._csrf.value,action:'note_preview',tipo:nf.tipo.value,referencia:nf.referencia.value});
   const response=await fetch(form.getAttribute('action'),{method:'POST',body,signal:noteAbort.signal,headers:{'X-Requested-With':'XMLHttpRequest','Accept':'application/json'}});if(!response.ok)throw Error('No se pudo consultar la referencia (HTTP '+response.status+').');const j=await response.json();if(seq!==noteSeq)return;if(!j.success)throw Error(j.message||'Referencia no disponible.');const p=j.preview;notePreview=p;
   nf.nota_original.value=p.total;nf.nota_saldo.value=p.saldo;nf.nota_serie.value=p.serie;
   const history=$('fe-note-history');const h=document.createElement('p');h.textContent='Notas y reservas que afectan la validación: '+p.historial.length;history.append(h);
   for(const row of p.historial){const r=document.createElement('p');r.textContent=(row.documento||'Borrador '+row.id)+' · '+(row.tipo==='07'?'Crédito':'Débito')+' · S/ '+row.importe+' · '+row.estado;history.append(r);}
   for(const [code,label] of Object.entries(p.motivos))nf.nota_motivo.add(new Option(code+' - '+label,code));
   $('fe-note-status').textContent=p.aviso||'Seleccione el motivo e ingrese el importe y sustento.';
   noteControls(!p.bloqueado);submit.disabled=p.bloqueado;if(window.jQuery)window.jQuery(nf.nota_motivo).trigger('change.select2');syncReason();
  }catch(e){if(seq===noteSeq&&e.name!=='AbortError')$('fe-note-status').textContent=e.message;}
 }
 function bindChange(field,handler){if(window.jQuery)window.jQuery(field).on('change',handler);else field.addEventListener('change',handler);}
 function close(){if(processing)return;++noteSeq;noteAbort?.abort();modal.classList.add('hidden');modal.classList.remove('flex');previous?.focus();}function refChange(){const on=form.elements.action.value==='test'&&['07','08'].includes(form.elements.tipo.value);$('fe-reference-field').hidden=!on;$('fe-document-row').classList.toggle('historia-grid',on);$('fe-document-row').classList.toggle('two',on);form.elements.referencia.required=on;form.elements.referencia.disabled=!on;const product=$('fe-product-field');if(product)product.hidden=on;const scenario=$('fe-scenario-field');if(scenario)scenario.hidden=on;form.elements.escenario.disabled=on||form.elements.action.value!=='test';if(form.elements.codigo_sunat)form.elements.codigo_sunat.disabled=on;refreshNote(on);}
 bindChange(nf.tipo,refChange);bindChange(nf.referencia,()=>refreshNote(isNote()));bindChange(nf.nota_motivo,syncReason);
 function open(mode){$('fe-action-section').textContent=mode==='retry'?'Confirmación del reenvío':'Información del comprobante';previous=document.activeElement;form.reset();if(window.jQuery)window.jQuery([nf.tipo,nf.referencia]).trigger('change.select2');form.elements.action.value=mode;form.elements.id.value=current?.dataset.test||'';$('fe-new-fields').hidden=mode!=='test';$('fe-retry-fields').hidden=mode!=='retry';$('fe-detail-fields').hidden=mode!=='detail';$('fe-mail-fields').hidden=mode!=='mail_test';$('fe-action-submit-label').textContent=mode==='mail_test'?'Enviar correo':'Procesar';form.elements.correo_destino.disabled=mode!=='mail_test';if(mode==='mail_test'){modal.querySelectorAll('[data-fe-file]').forEach(a=>{a.href='/Clinica_Saas/configuracion/facturacion/archivo?'+new URLSearchParams({id:current.dataset.test,kind:a.dataset.feFile});});const number=current.cells[1].textContent.trim();form.elements.correo_comprobante.value=number;form.elements.correo_tipo.value=current.dataset.tipo||'Comprobante electrónico';}form.elements.tipo.disabled=mode!=='test';form.elements.referencia.disabled=mode!=='test';form.elements.confirm_retry.required=mode==='retry';$('fe-action-submit-wrap').hidden=mode==='detail';submit.disabled=false;$('fe-action-title').textContent=mode==='mail_test'?'Enviar comprobante por correo':mode==='test'?'Nueva prueba':mode==='retry'?'¿Reintentar envío?':'Detalle de prueba';$('fe-action-close-label').textContent=mode==='detail'?'Cerrar':'Cancelar';$('fe-action-description').hidden=mode!=='retry';$('fe-action-description').textContent=mode==='retry'?'Se enviará el mismo XML. Verifique previamente que SUNAT no haya aceptado el documento.':'';if(mode==='detail'&&current){['detalle_fecha','detalle_comprobante','detalle_estado','detalle_codigo','detalle_respuesta'].forEach((name,i)=>{form.elements[name].value=current.cells[i]?.textContent.trim()||'—';});}refChange();modal.classList.remove('hidden');modal.classList.add('flex');scrollBody.scrollTop=0;$('fe-action-close').focus({preventScroll:true});}
 $('fe-mail').onclick=()=>{if(current)open('mail_test');};$('fe-new').onclick=()=>open('test');$('fe-test-detail').onclick=()=>{if(current)open('detail');};$('fe-retry').onclick=()=>{if(current)open('retry');};$('fe-action-close').onclick=close;$('fe-action-x').onclick=close;modal.addEventListener('click',e=>{if(e.target===modal)close();});modal.addEventListener('keydown',e=>{if(e.key==='Escape'){e.preventDefault();close();}});form.addEventListener('submit',e=>{
  if(processing||form.elements.action.value==='detail'){e.preventDefault();return;}
  if(form.elements.action.value==='mail_test'){const field=form.elements.correo_destino;field.value=field.value.trim();if(!field.value||!field.checkValidity()){e.preventDefault();notice(field.value?'Ingrese un correo electrónico válido.':'Por favor, ingrese el correo electrónico del destinatario.',field);return;}}
  const mode=form.elements.action.value;
  if(mode==='retry'&&!form.elements.confirm_retry.checked){e.preventDefault();notice('Confirme el reenvío del comprobante.',form.elements.confirm_retry);return;}
  if(mode==='test'&&form.elements.referencia.required&&!form.elements.referencia.value){e.preventDefault();notice('Seleccione el comprobante de referencia.',form.elements.referencia);return;}
  if(isNote()){
   const reject=(message,field)=>{e.preventDefault();notice(message,field);};
   if(!notePreview||notePreview.bloqueado){reject('Seleccione una referencia disponible para emitir la nota.',nf.referencia);return;}
   if(!nf.nota_motivo.value){reject('Seleccione el motivo SUNAT.',nf.nota_motivo);return;}
   const lineFields=[...$('fe-note-line-list').querySelectorAll('input:not(:disabled)')];
   for(const f of lineFields){if(f.validity.badInput||(f.value!==''&&(!Number.isFinite(f.valueAsNumber)||f.valueAsNumber<=0||!f.checkValidity()))){reject('Ingrese un importe válido dentro del saldo de la partida.',f);return;}}
   if(lineFields.length&&!lineFields.some(f=>f.value!=='')){reject('Ingrese el importe de al menos una partida.',lineFields[0]);return;}
   const field=nf.nota_importe, amount=field.valueAsNumber;
   if(!Number.isFinite(amount)||amount<=0){reject('Ingrese un importe mayor que cero.',field);return;}
   if(nf.tipo.value==='07'&&amount>Number(notePreview.saldo)){reject('El importe de la nota de crédito supera el saldo disponible de S/ '+Number(notePreview.saldo).toFixed(2)+'.',field);return;}
   if(field.validity.stepMismatch||!field.checkValidity()){reject('Ingrese un importe válido con un máximo de dos decimales.',field);return;}
   const support=nf.nota_sustento.value.trim();
   if(support.length<5||support.length>250){reject('Ingrese un sustento de 5 a 250 caracteres.',nf.nota_sustento);return;}
  }
  const types={'01':'factura electrónica','03':'boleta electrónica','07':'nota de crédito','08':'nota de débito'};
  const tipo=mode==='test'?(types[form.elements.tipo.value]||'comprobante electrónico'):(mode==='retry'?(current?.dataset.tipo||'comprobante electrónico'):form.elements.correo_tipo.value).toLowerCase();
  const title=$('fe-mail-loading-title'), description=$('fe-mail-loading-description');
  title.textContent=(mode==='mail_test'?'Enviando ':mode==='retry'?'Reintentando envío de ':'Procesando ')+tipo+'...';
  description.textContent=mode==='mail_test'?'Estamos preparando los archivos y enviando el correo.':mode==='retry'?'Estamos reenviando el mismo XML y esperando la respuesta del servicio.':'Estamos preparando el comprobante y esperando la respuesta de SUNAT BETA.';
  e.preventDefault();
  processing=true;submit.disabled=true;$('fe-action-close').disabled=true;$('fe-action-x').disabled=true;
  modal.setAttribute('aria-busy','true');modal.inert=true;
  $('fe-mail-loading').hidden=false;
  // Permitir que el navegador pinte el indicador antes de navegar mediante POST.
  requestAnimationFrame(()=>requestAnimationFrame(()=>HTMLFormElement.prototype.submit.call(form)));

 });
 window.addEventListener('pageshow',e=>{if(!e.persisted||!processing)return;processing=false;modal.removeAttribute('aria-busy');modal.inert=false;$('fe-mail-loading').hidden=true;submit.disabled=false;$('fe-action-close').disabled=false;$('fe-action-x').disabled=false;close();});
}
const testSearch=$('fe-test-search');if(tests&&testSearch){testSearch.addEventListener('input',clearTests);tests.querySelectorAll('[data-hc-prev],[data-hc-next]').forEach(button=>button.addEventListener('click',clearTests));}const docs=$('fe-docs');if(!docs)return;const results=$('fe-results'),form=$('fe-filters'),search=$('fe-search');let current=null,seq=0,abort,debounce;const reset=selection(results,'[data-doc]',row=>{current=row;$('fe-detail').disabled=!row;$('fe-print').disabled=row?.dataset.print!=='1';});$('fe-detail').onclick=()=>{if(current)location.assign(base+'comprobantes/detalle?'+new URLSearchParams({token:current.dataset.doc}));};$('fe-print').onclick=()=>{if(current)window.PosTicket.open(base+'comprobantes/ticket',current.dataset.doc,'Comprobante de pago');};
async function load(page=1){clearTimeout(debounce);const n=++seq;abort?.abort();abort=new AbortController();reset();const data=new URLSearchParams(new FormData(form));data.set('q',search.value);data.set('page',String(page));if(data.get('desde')&&data.get('hasta')&&data.get('desde')>data.get('hasta')){notice('La fecha inicial no puede superar la final.',search);return;}try{const r=await fetch(base+'comprobantes',{method:'POST',body:data,signal:abort.signal,headers:{'X-CSRF-Token':docs.dataset.csrf,'X-Requested-With':'XMLHttpRequest'}});if(!r.ok)throw Error('No se pudo consultar.');const j=await r.json();if(n===seq){results.innerHTML=j.html;window.lucide?.createIcons();}}catch(e){if(n===seq&&e.name!=='AbortError')notice(e.message,search);}}
form.addEventListener('submit',e=>{e.preventDefault();load();});form.querySelectorAll('input').forEach(el=>el.addEventListener('change',()=>load()));if(window.jQuery)window.jQuery(form).on('change','select',()=>load());else form.querySelectorAll('select').forEach(el=>el.addEventListener('change',()=>load()));search.addEventListener('input',()=>{clearTimeout(debounce);++seq;abort?.abort();reset();debounce=setTimeout(()=>load(),250);});results.addEventListener('click',e=>{const b=e.target.closest('button[data-page]');if(b&&!b.disabled)load(Number(b.dataset.page));});})();
