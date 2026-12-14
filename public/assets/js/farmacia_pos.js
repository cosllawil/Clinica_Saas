'use strict';
(()=>{
const root=document.getElementById('farmacia-pos');
if(root){
const $=id=>document.getElementById(id),field=n=>root.querySelector(`[name="${n}"]`),url=root.dataset.general==='1'?'/Clinica_Saas/api/caja-general':'/Clinica_Saas/api/farmacia-pos',money=n=>'S/ '+Number(n||0).toFixed(2);let cart=new Map(),recipe=null,opened=false,cartPage=1,requestToken='',busy=false;
const cartSelection=root.dataset.mode==='cash'?null:window.PosCartSelection($('fp-cart'),$('fp-remove-selected'));
const token=()=>Array.from(crypto.getRandomValues(new Uint8Array(16)),x=>x.toString(16).padStart(2,'0')).join('');requestToken=token();
function alertMsg(msg,ok=false){const m=$('validation-modal');if(!m){window.alert(msg);return;} $('validation-modal-title').textContent=ok?'Registro guardado':'Validación';$('validation-modal-message').textContent=msg;m.classList.toggle('validation-modal--success',ok);const icon=m.querySelector('.validation-modal__icon svg');if(icon){if(!icon.dataset.original)icon.dataset.original=icon.innerHTML;icon.innerHTML=ok?'<path d="m5 12 4 4L19 6"/>':icon.dataset.original;}m.classList.add('is-visible');$('validation-modal-close').onclick=()=>{m.classList.remove('is-visible','validation-modal--success');if(icon)icon.innerHTML=icon.dataset.original;};}
async function api(action,data={},post=false){const res=await fetch(url+'?'+new URLSearchParams({action,...(post?{}:data)}),{method:post?'POST':'GET',headers:{'X-Requested-With':'XMLHttpRequest',...(post?{'Content-Type':'application/json','X-CSRF-Token':root.dataset.csrf}:{})},...(post?{body:JSON.stringify(data)}:{})});const r=await res.json();if(!res.ok||!r.success)throw Error(r.message||'No se pudo realizar la operación.');return r.data;}
const safe=fn=>async(...args)=>{try{await fn(...args);}catch(e){alertMsg(e.message||'Error de conexión.');}};
function insuredSale(){return !!recipe && field('payer').selectedOptions[0]?.dataset.particular==='0';}
function coverageFor(p){return insuredSale()?(/^\d{1,3}(?:\.\d{1,2})?$/.test(String(p.cobertura))&&Number(p.cobertura)<=100?Math.round(Number(p.cobertura)*100):null):0;}
function saleAmounts(){let total=0,insurance=0,valid=true,hasItems=false;for(const p of cart.values()){if(!p.qty)continue;hasItems=true;const price=cents(p.precio),cov=coverageFor(p),qty=Number(p.qty);if(price===null||price<=0||cov===null||!Number.isSafeInteger(qty)||qty<1||qty>Math.floor((99999999999-total)/price)){valid=false;continue;}const line=price*qty;total+=line;insurance+=Math.floor((line*cov+5000)/10000);}return {total,insurance,due:total-insurance,valid,hasItems};}
function noPatientPayment(a=saleAmounts()){return a.valid&&a.hasItems&&a.total>0&&a.due===0;}
function cents(v){return /^\d{1,9}(?:\.\d{1,2})?$/.test(String(v))?Math.round(Number(v)*100):null;}
function syncPaymentFields(){
 if(!$('fp-payment'))return;
 const amounts=saleAmounts(),noPayment=noPatientPayment(amounts),method=field('metodo').value,cash=!noPayment&&method==='EFECTIVO',electronic=!noPayment&&['YAPE','PLIN','TARJETA','TRANSFERENCIA'].includes(method);
 syncClientButton(amounts);
 $('fp-payment').hidden=noPayment;$('fp-payment').classList.toggle('fp-cash-payment',cash);
 $('fp-operation-wrap').hidden=!electronic;field('operacion').disabled=!electronic;field('operacion').required=electronic;if(!electronic)field('operacion').value='';
 $('fp-received-wrap').hidden=!cash;$('fp-change-wrap').hidden=!cash;field('recibido').disabled=!cash;if(!cash)field('recibido').value='';
 const due=amounts.due, received=cents(field('recibido').value);
 field('vuelto').value=(cash?Math.max(0,(received??0)-due)/100:0).toFixed(2);
 $('fp-reset').disabled=busy;$('fp-cancel-sale').disabled=busy;cartSelection?.sync();
 $('fp-sale').disabled=busy||(!recipe&&!selectedClient)||!amounts.valid||!amounts.hasItems||amounts.total<=0||(due>0&&!opened)||(cash&&(received===null||received<due))||(electronic&&!field('operacion').value.trim());
}


function row(body,values){const tr=document.createElement('tr');tr.className='paciente-item';for(const value of values){const td=document.createElement('td');td.className='table-cell';if(value instanceof Node)td.append(value);else td.textContent=value??'—';tr.append(td);}body.append(tr);return tr;}
function empty(body,cols,msg){const tr=document.createElement('tr'),td=document.createElement('td');td.colSpan=cols;td.className='empty-state-cell';const div=document.createElement('div');div.className='empty-state-container';div.innerHTML='<svg width="68" height="68" viewBox="0 0 24 24" class="empty-state-icon"><ellipse cx="12" cy="22" rx="9" ry="1.5" fill="#f1f5f9"/><path d="M4 7C4 5.34 5.34 4 7 4H9.5L13.3 7.4H17C18.7 7.4 20 8.76 20 10.4V17C20 18.7 18.7 20 17 20H7C5.34 20 4 18.7 4 17Z" fill="#e2e8f0"/><path d="M2.5 12.5Q2.5 11 4 11H20Q22 11 21.5 13L20.4 17.8Q20 20.5 17.2 20.5H6.8Q4 20.5 3.6 17.8Z" fill="#cbd5e1" stroke="#fff"/></svg>';const span=document.createElement('span');span.className='empty-state-text';span.textContent=msg;div.append(span);td.append(div);tr.append(td);body.append(tr);}
function setSelect(el,value){el.value=String(value);if(window.jQuery)window.jQuery(el).trigger('change.select2');}
function cards(actual){opened=!!actual;$('fp-state').textContent=opened?'Abierta':'Cerrada';$('fp-initial').textContent=money(actual?.sesion.monto_apertura);$('fp-paid').textContent=money(actual?.pagos.reduce((s,p)=>s+Number(p.importe),0));$('fp-expected').textContent=money(actual?.esperado);if($('fp-sale'))syncPaymentFields();}
let cashHistory=[],cashPage=1;
const cashPageSize=5;
function formatCashDate(value){
 if(!value)return '—';
 const match=String(value).match(/^(\d{4})-(\d{2})-(\d{2})[ T](\d{2}:\d{2}:\d{2})/);
 return match?`${match[3]}/${match[2]}/${match[1]} ${match[4]}`:String(value);
}
function cashBadge(state){const badge=document.createElement('span');badge.className='badge fp-cash-badge '+(state==='ABIERTA'?'fp-cash-open':state==='CERRADA'?'fp-cash-closed':'fp-cash-unknown');badge.textContent=state??'—';return badge;}
function cashHistoryValues(c){return [c.nombre,formatCashDate(c.fecha_apertura),formatCashDate(c.fecha_cierre),money(c.monto_apertura),c.monto_cierre===null?'—':money(c.monto_cierre),c.estado??'—'];}
function filteredCashHistory(){
 const normalize=v=>String(v??'').normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase();
 const query=normalize($('fp-cash-search').value).trim();
 return query?cashHistory.filter(c=>normalize(cashHistoryValues(c).join(' ')).includes(query)):cashHistory;
}
function renderCashHistory(){
 const filtered=filteredCashHistory();
 const body=$('fp-cash-rows'),total=filtered.length,pages=Math.max(1,Math.ceil(total/cashPageSize));
 cashPage=Math.min(Math.max(1,cashPage),pages);
 const start=(cashPage-1)*cashPageSize;
 body.replaceChildren();
 filtered.slice(start,start+cashPageSize).forEach(c=>row(body,[...cashHistoryValues(c).slice(0,-1),cashBadge(c.estado)]));
 if(!total)empty(body,6,'No se encontraron aperturas.');
 $('fp-cash-info').textContent=`Mostrando ${total?start+1:0} a ${Math.min(start+cashPageSize,total)} de ${total}`;
 $('fp-cash-page').textContent=String(cashPage);
 $('fp-cash-prev').disabled=cashPage<=1;
 $('fp-cash-next').disabled=cashPage>=pages;
}
async function cash(){const r=await api('cash');cards(r.actual);$('fp-open').hidden=opened;$('fp-close').hidden=!opened;if($('fp-adjust'))$('fp-adjust').hidden=!opened;const sel=field('caja'),prev=sel.value;sel.replaceChildren(new Option(r.cajas.length?'Seleccione caja asignada...':'No tiene cajas asignadas disponibles',''));r.cajas.forEach(c=>sel.add(new Option(c.nombre,c.id_caja)));setSelect(sel,prev);cashHistory=r.historial;renderCashHistory();}
function bindForm(id,action,extra=()=>({})){const f=$(id);if(!f)return;f.addEventListener('submit',safe(async e=>{e.preventDefault();const b=f.querySelector('button');if(b.disabled)return;b.disabled=true;try{const result=await api(action,{...Object.fromEntries(new FormData(f)),...extra()},true);f.reset();await cash();alertMsg(action==='close'?'Caja cerrada. Diferencia: '+money(result.diferencia):'Registro guardado correctamente.',true);}finally{b.disabled=false;}}));}
if(root.dataset.mode==='cash'){$('fp-cash-search').addEventListener('input',()=>{cashPage=1;renderCashHistory();});$('fp-cash-prev').addEventListener('click',()=>{if(cashPage>1){cashPage--;renderCashHistory();}});$('fp-cash-next').addEventListener('click',()=>{if(cashPage<Math.ceil(filteredCashHistory().length/cashPageSize)){cashPage++;renderCashHistory();}});bindForm('fp-open','open');bindForm('fp-adjust','adjust');bindForm('fp-close','close');safe(cash)();return;}
// Identificación del cliente; nunca reemplaza al paciente de una receta.
const cm=$('fp-client-modal'), ct=$('fp_client_type'), cd=$('fp-client-document'), cb=$('fp-client-lookup');
const cn=['fp_client_names','fp_client_father','fp_client_mother'].map(n=>cm.querySelector(`[name="${n}"]`));
let clientGeneration=0, clientBusy=false, selectedClient=null,lookupPatient=null;
const fiscal=window.PosReceptorFiscal, clientOpen=$('fp-client-open'), clientConfirm=$('fp-client-confirm');
let fiscalCommitted={tipo:'03'}, fiscalOnly=false, clientReturn=null;
const identitySections=cm.querySelectorAll('[data-client-identity]');
function fiscalDue(a=saleAmounts()){return fiscal.available&&a.valid&&a.hasItems&&a.due>0;}
function syncClientButton(a=saleAmounts()){
 clientOpen.disabled=busy||!!(recipe&&!fiscalDue(a));
}
function resetFiscal(){fiscalCommitted={tipo:'03'};fiscal.reset();}
function openFiscalDraft(allowed,value){fiscal.sync(false,allowed?1:0);fiscal.load(value);}
function validateFiscalDraft(){return fiscal.validate();}

function clearLookup(){lookupPatient=null;$('fp-client-confirm').disabled=true;cn.forEach(x=>x.value='');}
function syncClientType(){if(fiscalOnly)return;clientGeneration++;cd.maxLength=ct.value==='DNI'?8:20;cd.inputMode=ct.value==='DNI'?'numeric':'text';cb.hidden=false;cd.value='';clearLookup();}
function closeClient(){clientGeneration++;clearLookup();fiscal.sync(false,0);cm.classList.add('hidden');cm.classList.remove('flex');(clientReturn||$('fp-client-open')).focus();}
$('fp-client-open').onclick=safe(()=>{if(busy)return;if(recipe){if(fiscalDue())openFiscalOnly();return;}fiscalOnly=false;ct.disabled=false;cd.readOnly=false;cb.disabled=clientBusy;$('fp-client-title').textContent='Buscar Paciente / Cliente';clientReturn=$('fp-client-open');identitySections.forEach(x=>x.hidden=false);$('fp-client-current').hidden=true;clientConfirm.lastChild.textContent='Seleccionar Cliente';cm.classList.remove('hidden');cm.classList.add('flex');openFiscalDraft(fiscal.available,selectedClient?fiscalCommitted:{tipo:'03'});if(window.jQuery?.fn.select2&&!window.jQuery(ct).data('select2')){window.jQuery(ct).select2({theme:'perfil-select',width:'100%',dropdownParent:window.jQuery(cm),allowClear:false});window.jQuery(ct).on('change',syncClientType);}ct.value=selectedClient?.lookupType||'DNI';if(!ct.value)ct.selectedIndex=0;if(window.jQuery)window.jQuery(ct).trigger('change.select2');syncClientType();if(selectedClient){cd.value=selectedClient.lookupDocument||'';lookupPatient=selectedClient;cn[0].value=selectedClient.nombres||'';cn[1].value=selectedClient.apellido_paterno||'';cn[2].value=selectedClient.apellido_materno||'';clientConfirm.disabled=false;}cd.focus();});
ct.addEventListener('change',syncClientType);cd.addEventListener('input',()=>{if(fiscalOnly)return;clientGeneration++;if(ct.value==='DNI')cd.value=cd.value.replace(/\D/g,'').slice(0,8);clearLookup();});
cb.onclick=async()=>{
 if(clientBusy||fiscalOnly)return;
 clearLookup();
 const document=cd.value.trim();
 if(!document||(ct.value==='DNI'&&!/^\d{8}$/.test(document))){window.ClinicaValidation.show('Validación','Ingrese un documento válido.',cd);return;}
 const g=++clientGeneration;clientBusy=true;cb.disabled=true;
 try{
  const r=await api('client_lookup',{tipo:ct.value,documento:document},true);
  if(g!==clientGeneration)return;
  if(!r?.id_paciente)throw Error('No se encontró un paciente registrado con este documento.');
  lookupPatient={...r,lookupType:ct.value,lookupDocument:document};cn[0].value=r.nombres||'';cn[1].value=r.apellido_paterno||'';cn[2].value=r.apellido_materno||'';
  $('fp-client-confirm').disabled=false;
 }catch(e){if(g===clientGeneration)window.ClinicaValidation.show('Validación',e.message||'Error de conexión.',cd);}
 finally{clientBusy=false;cb.disabled=fiscalOnly;}
 if(g===clientGeneration&&lookupPatient)$('fp-client-confirm').focus();
};
cd.addEventListener('keydown',e=>{if(e.key==='Enter'){e.preventDefault();cb.click();}});
function openFiscalOnly(){
 if(busy||!fiscalDue()||(!recipe&&!selectedClient))return;
 fiscalOnly=true;clientGeneration++;clientReturn=clientOpen;
 const p=recipe||selectedClient;
 identitySections.forEach(x=>x.hidden=false);$('fp-client-current').hidden=true;
 $('fp-client-title').textContent='Datos del comprobante';clientConfirm.lastChild.textContent='Confirmar';
 cm.classList.remove('hidden');cm.classList.add('flex');
 if(window.jQuery?.fn.select2&&!window.jQuery(ct).data('select2')){window.jQuery(ct).select2({theme:'perfil-select',width:'100%',dropdownParent:window.jQuery(cm),allowClear:false});window.jQuery(ct).on('change',syncClientType);}
 ct.disabled=true;cd.readOnly=true;cb.disabled=true;
 setSelect(ct,p.tipo_documento||p.lookupType||'');cd.value=p.numero_documento||p.lookupDocument||'';
 cn[0].value=p.nombres||'';cn[1].value=p.apellido_paterno||'';cn[2].value=p.apellido_materno||'';
 clientConfirm.disabled=false;openFiscalDraft(true,fiscalCommitted);cm.querySelector('.fp-client-body').scrollTop=0;clientConfirm.focus({preventScroll:true});
}
$('fp-client-confirm').onclick=safe(()=>{if(busy)return;if(fiscalOnly){if(!fiscalDue()||!validateFiscalDraft())return;fiscalCommitted=fiscal.data()||{tipo:'03'};syncClientButton();closeClient();return;}if(recipe||clientBusy||!lookupPatient||!validateFiscalDraft())return;const particular=Array.from(field('payer').options).find(o=>o.dataset.particular==='1');if(!particular)throw Error('No se encontró el financiador Particular configurado para la clínica.');const sameClient=selectedClient&&String(selectedClient.id_paciente)===String(lookupPatient.id_paciente);fiscalCommitted=fiscal.data()||{tipo:'03'};selectedClient=lookupPatient;if(!sameClient){cart.clear();cartPage=1;requestToken=token();}field('cliente').value=[selectedClient.nombres,selectedClient.apellido_paterno,selectedClient.apellido_materno].filter(Boolean).join(' ');setSelect(field('payer'),particular.value);field('payer').disabled=true;renderCart();products();closeClient();});
$('fp-client-x').onclick=closeClient;$('fp-client-cancel').onclick=closeClient;
cm.addEventListener('keydown',e=>{if(e.key==='Escape'&&!window.jQuery?.(ct).data('select2')?.isOpen()){e.preventDefault();closeClient();}});
const picker=$('fp-product-search');
const jq=window.jQuery;
let pickerGeneration=0;
function products(){
 pickerGeneration++;
 if(jq?.fn.select2){const el=jq(picker);if(el.data('select2'))el.select2('close');el.val(null).trigger('change.select2');}
 picker.replaceChildren(new Option('',''));
 picker.disabled=!!recipe||!selectedClient;
}
function initProductPicker(){
 if(!jq?.fn.select2){picker.disabled=true;alertMsg('No se pudo cargar el buscador de medicamentos.');return;}
 const el=jq(picker);if(el.data('select2'))el.select2('destroy');
 el.select2({theme:'perfil-select',width:'100%',placeholder:'Buscar por código o nombre...',allowClear:false,minimumInputLength:0,
 ajax:{url,dataType:'json',delay:250,headers:{'X-Requested-With':'XMLHttpRequest'},data:params=>({action:'products',q:params.term||'',payer:field('payer').value,paciente_id:selectedClient?.id_paciente||0}),
 transport:(params,success,failure)=>{const generation=pickerGeneration;const payer=String(field('payer').value);const req=jq.ajax(params);req.done(r=>{if(generation===pickerGeneration&&payer===String(field('payer').value)&&!recipe&&selectedClient)success(r);});req.fail(failure);return req;},
 processResults:r=>({results:r.success&&Array.isArray(r.data)?r.data.map(p=>({...p,id:String(p.id),text:p.codigo+' - '+p.nombre,payer:String(field('payer').value)})):[]})},
 templateResult:p=>{if(!p.id)return p.text;const result=jq('<div>').addClass('fp-product-result');jq('<div>').text(p.text).appendTo(result);jq('<small>').text('Stock: '+Number(p.stock||0)+' · '+(p.precio===null?'Sin tarifa':money(p.precio))).appendTo(result);return result;},
 language:{noResults:()=> 'No se encontraron medicamentos.',searching:()=> 'Buscando medicamentos...',errorLoading:()=> 'No se pudieron cargar los medicamentos.'}});
 el.on('select2:select',safe(e=>{const p=e.params.data;el.val(null).trigger('change.select2');picker.replaceChildren(new Option('',''));if(!selectedClient)throw Error('Seleccione un paciente con historia clínica.');if(recipe)throw Error('La venta con receta solo admite los medicamentos prescritos.');if(p.payer!==String(field('payer').value))throw Error('El financiador cambió. Busque nuevamente el medicamento.');if(p.precio===null||p.precio===undefined)throw Error('El medicamento no tiene tarifa configurada. Consulte al administrador.');const available=Math.max(0,Math.floor(Number(p.stock)||0));if(available<1)throw Error('No hay unidades enteras disponibles.');const key=String(p.id),old=cart.get(key);if(old&&Number(old.qty)>=available)throw Error('No hay más stock vigente para este medicamento.');cart.set(key,{...p,qty:Math.min(available,(old?.qty||0)+1)});renderCart();}));
}
initProductPicker();
function totals(){const a=saleAmounts();$('fp-total').textContent=a.valid?money(a.total/100):'—';$('fp-insurance').textContent=a.valid?money(a.insurance/100):'—';$('fp-insurance-row').hidden=!insuredSale();$('fp-due').textContent=a.valid?money(a.due/100):'—';syncPaymentFields();}

function renderCart(){
 const body=$('fp-cart');cartSelection.clear();body.replaceChildren();
 const entries=Array.from(cart.entries()),pageSize=5,total=entries.length,pages=Math.max(1,Math.ceil(total/pageSize));
 cartPage=Math.min(Math.max(1,cartPage),pages);
 const start=(cartPage-1)*pageSize,visible=entries.slice(start,start+pageSize);
 visible.forEach(([key,p])=>{
  const q=document.createElement('input');q.type='number';q.className='fp-qty';q.min='0';q.step='1';q.inputMode='numeric';q.autocomplete='off';q.max=String(Math.max(0,Math.floor(Math.min(Number(p.stock),Number(p.pendiente??p.stock)))));q.value=String(p.qty);
  const amount=document.createElement('span');amount.textContent=money(Number(p.precio||0)*p.qty);
  q.addEventListener('keydown',e=>{if(['.',',','e','E','+','-'].includes(e.key)&&!e.ctrlKey&&!e.metaKey)e.preventDefault();});
   q.oninput=()=>{if(q.validity.badInput||(q.value!==''&&!/^\d+$/.test(q.value))){q.value=String(p.qty);return;}p.qty=Math.min(Number(q.max),Number(q.value)||0);if(q.value!==''&&Number(q.value)!==p.qty)q.value=String(p.qty);amount.textContent=money(Number(p.precio||0)*p.qty);totals();};
  q.onchange=()=>{q.value=p.qty;};
  const tr=row(body,[p.nombre,...(root.dataset.showSunat==='1'?[p.codigo_sunat||'—',p.afectacion_label||'Sin clasificar']:[]),p.pendiente==null?'—':Math.trunc(Number(p.pendiente)),window.CatalogStock.create(p.stock,p.stock_minimo,Math.trunc(Number(p.stock||0))),q,p.precio===null?'Sin tarifa':money(p.precio),p.precio===null||coverageFor(p)===null?'—':(coverageFor(p)/100).toFixed(2)+' %',amount]);
  cartSelection.bind(tr,()=>{if(!busy&&cart.get(key)===p){cart.delete(key);renderCart();}},()=>busy||cart.get(key)!==p,p.nombre);
 });
 if(!total)empty(body,root.dataset.showSunat==='1'?9:7,'No se agregaron medicamentos.');
 const info=$('fp-cart-info'),label=$('fp-cart-page'),prev=$('fp-cart-prev'),next=$('fp-cart-next');
 if(info)info.textContent=`Mostrando ${total?start+1:0} a ${Math.min(start+pageSize,total)} de ${total}`;
 if(label)label.textContent=String(cartPage);
 if(prev)prev.disabled=cartPage<=1;
 if(next)next.disabled=cartPage>=pages;
 totals();
}
$('fp-cart-prev')?.addEventListener('click',()=>{if(cartPage>1){cartPage--;renderCart();}});
$('fp-cart-next')?.addEventListener('click',()=>{const pages=Math.max(1,Math.ceil(cart.size/5));if(cartPage<pages){cartPage++;renderCart();}});
let recipeGeneration=0;
function reset(){resetFiscal();recipeGeneration++;recipe=null;cart.clear();cartPage=1;requestToken=token();field('recipe').value='';field('cliente').value='';field('cliente').readOnly=true;selectedClient=null;$('fp-client-open').disabled=false;field('payer').disabled=true;const part=Array.from(field('payer').options).find(o=>o.dataset.particular==='1');if(part)setSelect(field('payer'),part.value);field('operacion').value='';field('recibido').value='';setSelect(field('metodo'),'EFECTIVO');renderCart();}
for(const id of ['fp-reset','fp-cancel-sale'])$(id).onclick=()=>window.PosRemove.confirmReset(id==='fp-reset'?'new':'cancel',false,safe(async()=>{recipeGeneration++;clientGeneration++;reset();syncPaymentFields();await products();field('recipe').focus();}),()=>busy);$('fp-load').onclick=safe(async()=>{if(busy)return;const n=field('recipe').value.trim();if(!/^\d{1,18}$/.test(n))throw Error('Ingrese un número de receta válido.');const g=++recipeGeneration;const r=await api('recipe',{number:n});if(g!==recipeGeneration||busy)return;resetFiscal();recipe=r;field('recibido').value='';field('operacion').value='';cart=new Map(r.items.map(p=>[String(p.id),{...p,qty:Math.max(0,Math.floor(Math.min(Number(p.pendiente),Number(p.stock))))}]));field('cliente').value=r.cliente;field('cliente').readOnly=true;selectedClient=null;$('fp-client-open').disabled=true;setSelect(field('payer'),r.financiador_id);field('payer').disabled=true;renderCart();await products();});field('recipe').addEventListener('keydown',e=>{if(e.key==='Enter'){e.preventDefault();$('fp-load').click();}});
field('payer').addEventListener('change',safe(async()=>{if(recipe)return;cart.clear();renderCart();await products();}));if(window.jQuery)window.jQuery(field('payer')).on('select2:select',()=>field('payer').dispatchEvent(new Event('change')));
function showTicket(t){window.PosTicket.open('/Clinica_Saas/farmacia/ticket',t,'Ticket de Venta');}
function confirmPrescription(){
 const modal=$('fp-rx-modal'),content=$('fp-rx-content'),cancel=$('fp-rx-cancel'),confirm=$('fp-rx-confirm'),focus=document.activeElement;
 return new Promise(resolve=>{
  const close=accepted=>{modal.classList.add('hidden','opacity-0');modal.classList.remove('flex');content.classList.add('scale-95','opacity-0');content.classList.remove('scale-100','opacity-100');cancel.onclick=null;confirm.onclick=null;modal.onclick=null;modal.onkeydown=null;focus?.focus();resolve(accepted);};
  cancel.onclick=()=>close(false);confirm.onclick=()=>close(true);modal.onclick=e=>{if(e.target===modal)close(false);};modal.onkeydown=e=>{if(e.key==='Escape'){e.preventDefault();close(false);}if(e.key==='Tab'){e.preventDefault();(document.activeElement===cancel?confirm:cancel).focus();}};
  modal.classList.remove('hidden','opacity-0');modal.classList.add('flex');content.classList.remove('scale-95','opacity-0');content.classList.add('scale-100','opacity-100');cancel.focus();
 });
}
$('fp-sale').onclick=safe(async()=>{if(busy||(!noPatientPayment()&&!opened))return;syncPaymentFields();if($('fp-sale').disabled)return;if(!noPatientPayment()&&['YAPE','PLIN','TARJETA','TRANSFERENCIA'].includes(String(field('metodo').value).trim().toUpperCase())&&!field('operacion').value.trim())throw Error('Ingrese el N.º de operación para el medio de pago seleccionado.');const needsRx=!recipe&&Array.from(cart.values()).some(p=>Number(p.qty)>0&&String(p.requiere_receta)!=='0');busy=true;syncPaymentFields();try{if(needsRx&&!(await confirmPrescription()))return;const items=Array.from(cart.values()).filter(p=>p.qty>0).map(p=>({id:p.id,qty:String(p.qty)}));const r=await api('sale',{receptor:fiscalDue()?fiscalCommitted:null,token:requestToken,receta:recipe?.id_receta||0,payer:field('payer').value,paciente_id:selectedClient?.id_paciente||recipe?.paciente_id||0,metodo:noPatientPayment()?'':field('metodo').value,operacion:field('operacion').value,recibido:field('recibido').value,prescription_checked:needsRx,expected_total:$('fp-total').textContent.replace('S/ ',''),expected_patient:$('fp-due').textContent.replace('S/ ',''),items},true);reset();showTicket(r.token);cards((await api('status')).actual);await products();}finally{busy=false;syncPaymentFields();}});
field('metodo').addEventListener('change',syncPaymentFields);if(window.jQuery)window.jQuery(field('metodo')).on('change.fpPayment',syncPaymentFields);field('recibido').addEventListener('input',syncPaymentFields);field('operacion').addEventListener('input',syncPaymentFields);
products();renderCart();safe(async()=>{cards((await api('status')).actual);await products();const n=new URLSearchParams(location.search).get('receta');if(n&&/^\d{1,18}$/.test(n)){const clean=new URL(location.href);clean.searchParams.delete('receta');history.replaceState(null,'',clean);field('recipe').value=n;$('fp-load').click();}})();
}
})();
