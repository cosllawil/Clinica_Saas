'use strict';
(()=>{
 const root=document.getElementById('caja-cobros');if(!root)return;
 const $=id=>document.getElementById(id),search=$('caja-buscar'),pay=$('caja-pago'),code=search.elements.namedItem('codigo'),method=pay.elements.namedItem('metodo'),ref=pay.elements.namedItem('operacion'),btn=$('fp-sale');
 const cartSelection=window.PosCartSelection($('fp-cart'),$('fp-remove-selected'));
 let selected='',busy=false,generation=0,opened=false,pagable=false,items=[],page=1;
 const filter=$('caja-filtro'),payer=search.elements.namedItem('financiador'),client=search.elements.namedItem('paciente'),jq=window.jQuery,modal=$('fp-client-modal'),doc=$('fp-client-document'),docType=$('fp_client_type'),names=['fp_client_names','fp_client_father','fp_client_mother'].map(n=>modal.querySelector(`[name="${n}"]`));
 const received=pay.elements.namedItem('recibido'),change=pay.elements.namedItem('vuelto');
 const fiscal=window.PosReceptorFiscal,clientOpen=$('fp-client-open'),confirmClient=$('fp-client-confirm'),lookupButton=$('fp-client-lookup');
 let fiscalCommitted={tipo:'03'},identityLocked=false;
 const fiscalDue=()=>fiscal.available&&pagable&&dueCents>0;
 const modalOpen=()=>!modal.classList.contains('hidden');
 let dueCents=0;
 const cents=v=>/^\d{1,8}(?:\.\d{1,2})?$/.test(String(v).trim())?Math.round(Number(v)*100):null;
 function syncCash(){const cash=method.value==='EFECTIVO';method.closest('.fp-payment-grid').classList.toggle('fp-cash-payment',cash);$('fp-received-wrap').hidden=!cash;$('fp-change-wrap').hidden=!cash;received.disabled=method.disabled||!cash;if(!cash)received.value='';change.value=(cash?Math.max(0,(cents(received.value)??0)-dueCents)/100:0).toFixed(2);}
 let directKey='',patient=null,lookup=null,lookupGeneration=0,pickerGeneration=0;
 const pageSize=5,normalize=v=>String(v||'').normalize('NFD').replace(/[\u0300-\u036f]/g,'').replaceAll('_',' ').toLowerCase();
 const money=v=>'S/ '+Number(v||0).toFixed(2),show=(message,source)=>window.ClinicaValidation.show('Validación',message,source);
 async function api(action,data={}){const res=await fetch('/Clinica_Saas/api/caja-cobros',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-Token':root.dataset.csrf,'X-Requested-With':'XMLHttpRequest'},body:JSON.stringify({action,...data})});const r=await res.json();if(!res.ok||!r.success)throw Error(r.message||'No se pudo completar la operación.');return r.data;}
 function sync(){ if(!modalOpen())fiscal.sync(busy,0); $('fp-operation-wrap').hidden=method.value==='EFECTIVO';method.disabled=busy||!pagable||!opened||root.dataset.canCharge!=='1';ref.disabled=method.disabled;btn.disabled=method.disabled;code.disabled=busy||(!selected&&items.length>0);$('fp-load').disabled=code.disabled;clientOpen.disabled=busy||((!!selected||items.length>0)&&!fiscalDue());clientOpen.title=(selected||items.length>0)&&fiscalDue()?'Editar datos del comprobante':'Buscar Paciente / Cliente'; payer.disabled=true;filter.disabled=busy||!patient||!payer.value||!!selected;$('fp-reset').disabled=busy;$('fp-cancel-sale').disabled=busy;syncCash(); cartSelection.sync(); }
 async function status(){try{const r=await api('estado'),a=r.actual;opened=!!a;$('fp-state').textContent=opened?'Abierta':'Cerrada';$('fp-initial').textContent=money(a?.sesion.monto_apertura);$('fp-paid').textContent=money(a?.pagos.reduce((s,p)=>s+Number(p.importe),0));$('fp-expected').textContent=money(a?.esperado);}catch(e){opened=false;$('fp-state').textContent='No disponible';}finally{sync();}}
 function totals(t=0,f=0,d=0){const tipo=payer.selectedOptions[0]?.dataset.tipo;$('fp-insurance-row').hidden=!(tipo && tipo!=='PARTICULAR') && Number(f)===0;dueCents=Math.round(Number(d)*100);$('fp-total').textContent=money(t);$('fp-insurance').textContent=money(f);$('fp-due').textContent=money(d);syncCash();}
 function renderTable(){
 const body=$('fp-cart'),matches=items,total=matches.length,pages=Math.max(1,Math.ceil(total/pageSize));
 page=Math.min(Math.max(1,page),pages);const start=(page-1)*pageSize;cartSelection.clear();body.replaceChildren();
 for(const i of matches.slice(start,start+pageSize)){const tr=document.createElement('tr');tr.className='paciente-item';for(const value of [String(i.concepto||'').replaceAll('_',' '),...(root.dataset.showSunat==='1'?[i.codigo_sunat||'—',i.afectacion_label||'Sin clasificar']:[]),'1',money(i.precio_unitario),money(i.importe_financiador),money(i.importe_paciente)]){const td=document.createElement('td');td.className='table-cell';td.textContent=value;tr.append(td);}const td=document.createElement('td'),b=document.createElement('span');td.className='table-cell';b.className='badge '+({PAGADO:'cb-success',SIN_COBRO:'cb-neutral',ANULADO:'cb-danger',PENDIENTE:'cb-warning'}[i.estado]||'cb-neutral');b.textContent=String(i.estado||'').replaceAll('_',' ');td.append(b);tr.append(td);const cita=selected;
 const locked=cita?(!pagable||i.estado!=='PENDIENTE'||items.length!==1):!i.id;
 const blocked=()=>busy||locked||selected!==cita||!items.includes(i)||(cita&&(!pagable||items.length!==1));
 cartSelection.bind(tr,()=>{if(blocked())return;if(cita){generation++;reset(true);return;}items=items.filter(x=>x!==i);updateDirect();},blocked,String(i.concepto||'').replaceAll('_',' '));
 body.append(tr);}
 if(!total){const node=$('caja-empty-template').content.cloneNode(true);node.querySelector('.empty-state-text').textContent=items.length?'No se encontraron prestaciones.':'No se agregaron prestaciones.';body.append(node);}
 $('fp-cart-info').textContent=`Mostrando ${total?start+1:0} a ${Math.min(start+pageSize,total)} de ${total}`;$('fp-cart-page').textContent=String(page);$('fp-cart-prev').disabled=page<=1;$('fp-cart-next').disabled=page>=pages;
 }
 function setSelect(el,value){el.value=String(value??'');if(jq)jq(el).trigger('change.select2');}
 function clearPicker(){pickerGeneration++;if(jq?.fn.select2&&jq(filter).data('select2'))jq(filter).select2('close');filter.replaceChildren(new Option('',''));setSelect(filter,'');}
 function reset(clear=false,keepPatient=false){fiscalCommitted={tipo:'03'};fiscal.reset();selected='';directKey='';pagable=false;items=[];page=1;clearPicker();if(!keepPatient){patient=null;client.value='';setSelect(payer,root.dataset.particularId||'');}if(clear)code.value='';ref.value='';received.value='';renderTable();totals();sync();}
 function render(r){if(!patient||String(patient.id_paciente)!==String(r.paciente_id)||(selected&&selected!==r.codigo_cita)){fiscalCommitted={tipo:'03'};fiscal.reset();}selected=r.codigo_cita;pagable=!!r.pagable;patient={id_paciente:r.paciente_id,nombres:r.nombres,apellido_paterno:r.apellido_paterno,apellido_materno:r.apellido_materno,lookupType:r.tipo_documento,lookupDocument:r.numero_documento};client.value=r.paciente; if(!Array.from(payer.options).some(o=>o.value===String(r.financiador_id)))payer.add(new Option(r.financiador||'Sin financiador',r.financiador_id));setSelect(payer,r.financiador_id);if(payer.selectedOptions[0]&&r.financiador_tipo)payer.selectedOptions[0].dataset.tipo=r.financiador_tipo;code.value=r.codigo_cita;items=Array.isArray(r.items)?r.items:[];page=1;clearPicker();let due=0,subtotal=0,insurance=0;
 for(const i of items){if(i.estado==='PENDIENTE'&&r.pagable){due+=Number(i.importe_paciente);insurance+=Number(i.importe_financiador);subtotal+=Number(i.precio_unitario);}}
 renderTable();totals(subtotal,insurance,due);sync();}
 function clearLookup(){lookupGeneration++;lookup=null;names.forEach(n=>n.value='');$('fp-client-confirm').disabled=true;}
 function resetNewCharge(){generation++;clearLookup();identityLocked=false;doc.value='';setSelect(method,'EFECTIVO');reset(true);}
 function closeModal(){clearLookup();fiscal.sync(false,0);modal.classList.add('hidden');modal.classList.remove('flex');identityLocked=false;sync();clientOpen.focus();}
 clientOpen.addEventListener('click',()=>{
  if(busy||clientOpen.disabled)return;
  identityLocked=!!selected||items.length>0;
  clearLookup();doc.value='';modal.classList.remove('hidden');modal.classList.add('flex');
  $('fp-client-title').textContent=identityLocked?'Datos del comprobante':'Buscar Paciente / Cliente';
  confirmClient.lastChild.textContent=identityLocked?'Confirmar':'Seleccionar Cliente';
  if(jq?.fn.select2&&!jq(docType).data('select2'))jq(docType).select2({theme:'perfil-select',width:'100%',dropdownParent:jq(modal),allowClear:false});
  docType.disabled=identityLocked;doc.readOnly=identityLocked;lookupButton.disabled=identityLocked;
  setSelect(docType,patient?.lookupType||'DNI');if(!docType.value)docType.selectedIndex=0;
  if(patient){doc.value=patient.lookupDocument||'';names.forEach((n,i)=>n.value=patient[['nombres','apellido_paterno','apellido_materno'][i]]||'');lookup=patient;confirmClient.disabled=false;}
  fiscal.sync(false,(identityLocked?fiscalDue():fiscal.available)?1:0);fiscal.load(fiscalCommitted);
  if(identityLocked)confirmClient.focus();else doc.focus();
 });
 $('fp-client-x').onclick=closeModal;$('fp-client-cancel').onclick=closeModal;
 modal.addEventListener('keydown',e=>{if(e.key==='Escape'&&!jq?.(docType).data('select2')?.isOpen()){e.preventDefault();closeModal();}});
 doc.addEventListener('input',()=>{if(!identityLocked)clearLookup();});docType.addEventListener('change',()=>{if(!identityLocked)clearLookup();});if(jq)jq(docType).on('select2:select',()=>{if(!identityLocked)clearLookup();});
 doc.addEventListener('keydown',e=>{if(e.key==='Enter'){e.preventDefault();if(!identityLocked)lookupButton.click();}});
 lookupButton.onclick=async()=>{
  const button=lookupButton;if(button.disabled||identityLocked)return;
  clearLookup();const g=lookupGeneration;button.disabled=true;
  try{
   const p=await api('paciente',{tipo:docType.value,documento:doc.value.trim()});
   if(g!==lookupGeneration)return;
   names.forEach((n,i)=>n.value=p[['nombres','apellido_paterno','apellido_materno'][i]]||'');
   if(!p.id_paciente){show('El paciente no cuenta con historia clínica en esta sede. Debe registrarla en el módulo Pacientes.',doc);return;}
   if(patient&&String(patient.id_paciente)!==String(p.id_paciente))fiscal.load({tipo:'03'});lookup={...p,lookupType:docType.value,lookupDocument:doc.value.trim()};confirmClient.disabled=false;
  }catch(e){if(g===lookupGeneration)show(e.message,doc);}
  finally{button.disabled=identityLocked;}
  if(g===lookupGeneration&&lookup)confirmClient.focus();
 };
 confirmClient.onclick=()=>{
  if(!lookup||busy||!fiscal.validate())return;
  const draft=fiscal.data()||{tipo:'03'};
  if(identityLocked){if(!fiscalDue()||String(lookup.id_paciente)!==String(patient?.id_paciente))return;fiscalCommitted=draft;closeModal();return;}
  const p=lookup;generation++;reset(true);patient=p;fiscalCommitted=draft;client.value=[p.nombres,p.apellido_paterno,p.apellido_materno].filter(Boolean).join(' ');closeModal();sync();if(!payer.value)show('Configure un único financiador Particular activo para realizar cobros directos.');
 };
 function updateDirect(){let due=0,total=0,insurance=0;for(const i of items){due+=Number(i.importe_paciente);total+=Number(i.precio_unitario);insurance+=Number(i.importe_financiador);}pagable=due>0;renderTable();totals(total,insurance,due);sync();}
 if(jq?.fn.select2){const el=jq(filter);if(el.data('select2'))el.select2('destroy');el.select2({theme:'perfil-select',width:'100%',placeholder:'Buscar por código o nombre...',allowClear:false,minimumInputLength:0,ajax:{delay:250,transport:(params,success,failure)=>{const g=pickerGeneration;let cancelled=false;const term=normalize(params.data?.term||params.data?.q||'');const data={paciente:patient?.id_paciente||0,financiador:payer.value};Promise.all([api('prestaciones',data),api('catalogo',data)]).then(([pending,catalog])=>{if(cancelled||g!==pickerGeneration)return;const matches=r=>normalize(r.concepto+' '+(r.codigo||r.codigo_cita||'')+' '+(r.codigo_sunat||'')).includes(term);const results=[];const p=pending.filter(matches).map(r=>({id:'cita:'+r.codigo_cita,text:r.concepto+' · '+r.codigo_cita+' · '+money(r.importe_paciente)}));const c=catalog.filter(matches).filter(r=>!items.some(i=>i.id===r.id)).map(r=>({id:'tarifa:'+r.id,text:r.concepto+' · '+money(r.importe_paciente),tarifa:r}));if(p.length&&!items.length)results.push({text:'Citas pendientes',children:p});if(c.length)results.push({text:'Prestaciones tarifadas',children:c});success({results});}).catch(e=>{if(!cancelled&&g===pickerGeneration)failure(e);});return {abort(){cancelled=true;}};},data:p=>({term:p.term}),processResults:r=>r},language:{noResults:()=> 'No hay prestaciones disponibles para este financiador y sede.',searching:()=> 'Buscando prestaciones...',errorLoading:()=> 'No se pudieron cargar las prestaciones.'}});el.on('select2:select',async e=>{if(busy||selected)return;const option=e.params.data;clearPicker();if(option.tarifa){if(items.some(i=>i.id===option.tarifa.id))return;if(!directKey)directKey=Array.from(crypto.getRandomValues(new Uint8Array(16)),v=>v.toString(16).padStart(2,'0')).join('');items.push(option.tarifa);updateDirect();return;}if(items.length){show('Finalice o cancele el cobro directo antes de seleccionar una cita.',filter);return;}const g=++generation;try{const r=await api('buscar',{codigo:option.id.slice(5)});if(g===generation&&String(r.paciente_id)===String(patient?.id_paciente)&&String(r.financiador_id)===payer.value){render(r);await status();}}catch(err){if(g===generation)show(err.message,filter);}});}

 $('fp-cart-prev').addEventListener('click',()=>{page--;renderTable();});
 $('fp-cart-next').addEventListener('click',()=>{page++;renderTable();});
 code.addEventListener('input',()=>{generation++;reset();});
 search.addEventListener('submit',async e=>{e.preventDefault();if(busy)return;const value=code.value.trim(),g=++generation;reset();if(!value){show('Ingrese el código de cita.',code);return;}try{const r=await api('buscar',{codigo:value});if(g===generation){render(r);await status();}}catch(err){if(g===generation)show(err.message,code);}});
 received.addEventListener('input',syncCash);method.addEventListener('change',sync);if(window.jQuery)window.jQuery(method).on('change.cajaCobros',sync);
 for(const id of ['fp-reset','fp-cancel-sale'])$(id).addEventListener('click',()=>window.PosRemove.confirmReset(id==='fp-reset'?'new':'cancel',true,()=>{resetNewCharge();code.focus();},()=>busy));
 pay.addEventListener('submit',async e=>{e.preventDefault();if(busy||modalOpen()||(!selected&&!items.length)||!pagable||!opened||root.dataset.canCharge!=='1')return;if(method.value!=='EFECTIVO'&&!ref.value.trim()){show('Ingrese el número de operación.',ref);return;}if(method.value==='EFECTIVO'&&(cents(received.value)===null||cents(received.value)<dueCents)){show('El monto recibido debe ser igual o mayor al total a pagar.',received);return;}const payment={receptor:fiscalDue()?fiscalCommitted:null,metodo:method.value,operacion:ref.value.trim(),recibido:method.value==='EFECTIVO'?received.value:'0'};busy=true;sync();try{const r=selected?await api('cobrar',{codigo:selected,...payment}):await api('cobrar_directo',{paciente:patient.id_paciente,financiador:payer.value,lineas:items,clave:directKey,...payment});resetNewCharge();window.PosTicket.open('/Clinica_Saas/caja/ticket',r.token,'Ticket de Cobro');await status();}catch(err){show(err.message,btn);}finally{busy=false;sync();}});
 reset();status();
})();
