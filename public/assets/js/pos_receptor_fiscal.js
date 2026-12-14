'use strict';
window.PosReceptorFiscal=(()=>{
 const root=document.getElementById('pos-receptor-fiscal');
 if(!root)return {available:false,data:()=>null,reset:()=>{},sync:()=>{},load:()=>{},validate:()=>true};
 const scope=root.hasAttribute('data-client-modal')?root.closest('[role=dialog]'):root;
 const field=n=>scope.querySelector(`[name="fiscal_${n}"]`),type=field('tipo'),invoice=scope.querySelector('[data-fiscal-factura]'),boleta=root.querySelector('[data-fiscal-boleta]');
 const radios=Array.from(root.querySelectorAll('input[type=radio][name=fiscal_tipo]'));
 const getType=()=>radios.length?(radios.find(r=>r.checked)?.value||'03'):type.value;
 function setType(value){if(radios.length){radios.forEach(r=>r.checked=r.value===value);}else{type.value=value;if(window.jQuery)window.jQuery(type).trigger('change.select2');}}
 const fields=['ruc','razon','direccion'].map(field);
 let locked=false, visible=false;
 const search=scope.querySelector('[data-fiscal-ruc-search]');
 let request=null;
 function cancelLookup(){if(request){request.abort();request=null;}}
 function updateSearch(){if(search){search.disabled=locked||!visible||getType()!=='01'||!!request;search.querySelector('span').textContent=request?'Consultando...':'Buscar';}}
 const clean=v=>String(v??'').trim();
 const join=(values,separator)=>values.map(clean).filter(v=>v&&v!=='-').join(separator);
 if(search){
  fields[0].addEventListener('input',()=>{cancelLookup();fields[0].value=fields[0].value.replace(/\D/g,'').slice(0,11);fields[1].value='';fields[2].value='';updateSearch();});
  const notice=m=>window.ClinicaValidation?.show('Validación',m,fields[0]);
  async function lookup(){
   if(search.disabled)return;
   const ruc=fields[0].value.trim();
   if(!/^\d{11}$/.test(ruc)){notice('Ingrese un RUC de 11 dígitos.');return;}
   const current=new AbortController();request=current;updateSearch();
   const timer=setTimeout(()=>current.abort(),15000);
   try{
    const response=await fetch('/Clinica_Saas/api/consulta-ruc',{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json'},body:JSON.stringify({ruc}),signal:current.signal});
    if(!response.ok)throw Error('No se pudo consultar el RUC.');
    const result=await response.json(),d=result.data;
    if(request!==current||fields[0].value!==ruc||!visible||getType()!=='01')return;
    if(!result.success||!d||!clean(d.ddp_nombre))throw Error('No se encontraron datos para el RUC.');
    if(d.ddp_numruc&&clean(d.ddp_numruc)!==ruc)throw Error('La respuesta no corresponde al RUC consultado.');
    fields[1].value=clean(d.ddp_nombre);
    fields[2].value=join([join([d.desc_tipvia,d.ddp_nomvia,d.ddp_numer1],' '),join([d.desc_tipzon,d.ddp_nomzon],' '),d.desc_dist,d.desc_prov,d.desc_dep],', ');
    if(!fields[2].value)notice('La consulta no devolvió dirección fiscal. Complétela manualmente.');
   }catch(error){if(request===current)notice(error.name==='AbortError'?'La consulta superó el tiempo de espera.':error.message);}
   finally{clearTimeout(timer);if(request===current){request=null;updateSearch();}}
  }
  search.addEventListener('click',lookup);fields[0].addEventListener('keydown',e=>{if(e.key==='Enter'){e.preventDefault();lookup();}});
 }
 function sync(disabled=locked,patientCents=visible?1:0){locked=!!disabled;const next=Number.isSafeInteger(patientCents)&&patientCents>0;if(visible&&!next){setType('03');fields.forEach(f=>f.value='');}visible=next;root.hidden=!visible;root.classList.toggle('hidden',!visible);const isInvoice=getType()==='01';invoice.hidden=!visible||!isInvoice;invoice.classList.toggle('hidden',!visible||!isInvoice);if(boleta)boleta.hidden=isInvoice;(radios.length?radios:[type]).forEach(r=>r.disabled=locked||!visible);fields.forEach(f=>f.disabled=locked||!visible||!isInvoice);if(locked||!visible||!isInvoice)cancelLookup();updateSearch();}
 function reset(){cancelLookup();setType('03');fields.forEach(f=>f.value='');sync();}
 function load(value){cancelLookup();setType(value?.tipo==='01'?'01':'03');fields[0].value=value?.ruc||'';fields[1].value=value?.razon_social||'';fields[2].value=value?.direccion_fiscal||'';sync();}
 function data(){if(!visible)return null;return getType()==='01'?{tipo:'01',ruc:fields[0].value.trim(),razon_social:fields[1].value.trim(),direccion_fiscal:fields[2].value.trim()}:{tipo:getType()};}
 (radios.length?radios:[type]).forEach(r=>r.addEventListener('change',()=>sync()));
 if(!radios.length&&window.jQuery){const select=window.jQuery(type);if(window.jQuery.fn.select2&&!select.data('select2'))select.select2({theme:'perfil-select',width:'100%',minimumResultsForSearch:Infinity,allowClear:false,...(root.hasAttribute('data-client-modal')?{dropdownParent:window.jQuery(root.closest('[role=dialog]'))}:{})});select.on('change',()=>sync());}
 function validate(){const d=data();if(d?.tipo==='01'&&(!/^(10|15|16|17|20)\d{9}$/.test(d.ruc)||!d.razon_social||!d.direccion_fiscal)){window.ClinicaValidation.show('Validación','Ingrese RUC, razón social y dirección fiscal válidos.');return false;}return true;}
 sync();return {available:true,data,reset,sync,load,validate};
})();
