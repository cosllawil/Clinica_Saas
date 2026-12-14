(()=>{
 'use strict';
 const root=document.getElementById('fi-root');
 if(!root)return;
 const $=id=>document.getElementById(id);
 const lots=root.dataset.mode==='lotes';
 const api='/Clinica_Saas/api/farmacia-inventario';
 let page=1,seq=0,timer=null,selected=null;
 const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
 async function request(action,params={},body){
  const url=api+'?'+new URLSearchParams({action,...params});
  const options=body===undefined?{credentials:'same-origin'}:{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json','X-CSRF-Token':root.dataset.csrf},body:JSON.stringify(body)};
  const response=await fetch(url,options);const json=await response.json();
  if(!response.ok||!json.success)throw Error(json.message||'No se pudo completar la operación.');
  return json.data;
 }
 function notify(message,type='success',updated=false){ return window.ClinicaValidation.notify(message,type,updated); }
 function cell(tr,value){const td=document.createElement('td');td.className='table-cell';td.textContent=value??'—';tr.append(td);return td;}
 function clearSelection(){
  selected=null;
  $('fi-rows')?.querySelectorAll('.paciente-item').forEach(row=>{row.classList.remove('selected');row.setAttribute('aria-selected','false');});
  const edit=$('fi-edit');if(edit){edit.disabled=true;edit.title=lots?'Seleccione un lote editable':'Seleccione un almacén sin movimientos para editarlo';}
 }
 function selectWarehouse(row){
  $('fi-rows').querySelectorAll('.paciente-item').forEach(item=>{item.classList.toggle('selected',item===row);item.setAttribute('aria-selected',item===row?'true':'false');});
  selected=lots?JSON.parse(row.dataset.lote):{id:row.dataset.id,codigo:row.dataset.codigo,nombre:row.dataset.nombre,canEdit:row.dataset.canEdit==='1'};
  const edit=$('fi-edit');if(edit){edit.disabled=!selected.canEdit;edit.title=lots?(selected.canEdit?'Editar el lote seleccionado':'Lote no editable: tiene movimientos posteriores al ingreso, dispensaciones o está bloqueado.'):(selected.canEdit?'Editar el almacén seleccionado':'Este almacén ya tiene movimientos de inventario y no puede editarse.');}
 }
 async function load(selectId=null){
  const version=++seq;
  try{
   const result=await request(root.dataset.mode,{q:$('fi-search').value,page});
   if(version!==seq)return;
   page=result.page;
   const rows=$('fi-rows');rows.replaceChildren();let rowToSelect=null;
   for(const item of result.rows){
    const tr=document.createElement('tr');tr.className='paciente-item';
    if(lots){tr.dataset.lote=JSON.stringify({...item,canEdit:Number(item.puede_editar)===1});[item.codigo,item.medicamento,item.almacen,item.numero_lote,item.vencimiento].forEach(value=>cell(tr,value));cell(tr,'').append(window.CatalogStock.create(item.stock,null,Number(item.stock).toLocaleString('en-US',{maximumFractionDigits:2})));const priceBadge=document.createElement('span');priceBadge.className='badge cb-price';priceBadge.textContent='S/\u00a0'+Number(item.precio_compra).toFixed(2);cell(tr,'').append(priceBadge);}
    else{
     tr.dataset.id=item.id_almacen;tr.dataset.codigo=item.codigo;tr.dataset.nombre=item.nombre;tr.dataset.canEdit=String(item.puede_editar??0);
     [item.codigo,item.nombre].forEach(value=>cell(tr,value));
    }
    const status=cell(tr,'');const badge=document.createElement('span');badge.className='fi-badge fi-'+(item.estado==='ACTIVO'?'active':item.estado==='AGOTADO'?'warning':item.estado==='VENCIDO'||item.estado==='BLOQUEADO'?'inactive':'inactive');badge.textContent=item.estado;status.append(badge);
    if(!lots&&selectId!==null&&String(item.id_almacen)===String(selectId))rowToSelect=tr;
    rows.append(tr);
   }
   if(!result.rows.length){const template=$('fi-empty-template');if(template?.content){rows.append(template.content.cloneNode(true));}else{const tr=document.createElement('tr'),td=cell(tr,lots?'No se encontraron lotes.':'No se encontraron almacenes.');td.colSpan=lots?8:3;td.className='empty-state-cell';rows.append(tr);}}
   $('fi-page').textContent=page;$('fi-count').textContent=`Mostrando ${result.total?(page-1)*10+1:0} a ${Math.min(page*10,result.total)} de ${result.total}`;
   for(const [id,disabled] of [['fi-prev',page<=1],['fi-next',page*10>=result.total]]){const b=$(id);b.disabled=disabled;b.classList.toggle('btn-page-disabled',disabled);b.classList.toggle('btn-page-link',!disabled);}
   if(rowToSelect)selectWarehouse(rowToSelect);else clearSelection();
  }catch(error){if(version===seq)notify(error.message,'error');}
 }
 $('fi-search').addEventListener('input',()=>{clearTimeout(timer);timer=setTimeout(()=>{page=1;clearSelection();load();},250);});
 $('fi-prev').onclick=()=>{if(page>1){page--;clearSelection();load();}};
 $('fi-next').onclick=()=>{page++;clearSelection();load();};
 $('fi-rows').addEventListener('click',event=>{const row=event.target.closest('tr.paciente-item');if(row)selectWarehouse(row);else clearSelection();});
 document.addEventListener('click',event=>{
  if(!selected)return;
  if(event.target.closest('#fi-rows')||event.target.closest('#fi-edit')||event.target.closest('#fi-editor'))return;
  clearSelection();
 });
 load();
 const dialog=$('fi-editor');if(!dialog)return;
 const form=$('fi-form'),error=$('fi-error');
 const field=id=>$(id)||form.querySelector(`[name="${id}"]`);
 const val=id=>field(id).value.trim();
 function initSelect(id,options){const element=field(id);if(!window.jQuery||!jQuery.fn.select2)return;const $element=jQuery(element);if($element.hasClass('select2-hidden-accessible'))$element.select2('destroy');$element.select2({theme:'perfil-select',width:'100%',dropdownParent:jQuery(dialog),allowClear:false,...options});}
 function setupSelects(){if(lots){initSelect('fi-med',{placeholder:'Buscar por código o nombre...',minimumInputLength:2,language:{inputTooShort:()=> 'Escriba al menos 2 caracteres',noResults:()=> 'No se encontraron medicamentos',searching:()=> 'Buscando...'},ajax:{url:api,dataType:'json',delay:250,data:params=>({action:'medicamentos',q:params.term||''}),processResults:json=>({results:json.success?json.data:[]})}});initSelect('fi-warehouse',{placeholder:'Seleccione almacén...',language:{noResults:()=> 'No se encontraron almacenes'}});}}
 function lotEditing(){return lots&&Boolean(val('fi-id-lote'));}
 function lockLotFields(lock){if(!lots)return;for(const id of ['fi-med','fi-warehouse','fi-qty']){field(id).disabled=lock;if(id!=='fi-qty'&&window.jQuery)jQuery(field(id)).trigger('change');}}
 function openCreate(){
  form.reset();error.hidden=true;error.textContent='';if(lots){field('fi-id-lote').value='';lockLotFields(false);$('fi-title').textContent='Registrar ingreso';$('fi-save').innerHTML='<i data-lucide="save"></i>Guardar Cambios';}
  if(!lots){field('fi-id-almacen').value='';$('fi-title').textContent='Nuevo almacén';$('fi-save').innerHTML='<i data-lucide="save"></i>Guardar Cambios';}
  if(lots&&window.jQuery){jQuery(field('fi-med')).empty().append(new Option('','')).trigger('change');jQuery(field('fi-warehouse')).val('').trigger('change');}
  dialog.showModal();setupSelects();
  if(!lots)setTimeout(()=>field('fi-code').focus({preventScroll:true}),30);else $('fi-title').focus({preventScroll:true});
  if(window.lucide)lucide.createIcons();
 }
 $('fi-new').onclick=openCreate;
 $('fi-edit')?.addEventListener('click',()=>{
  if(!selected||!selected.canEdit)return;
  if(lots){
   form.reset();error.hidden=true;field('fi-id-lote').value=selected.id_lote;
   const med=field('fi-med'),wh=field('fi-warehouse');med.replaceChildren(new Option(selected.medicamento,selected.medicamento_id,true,true));wh.value=selected.almacen_id;
   field('fi-lot').value=selected.numero_lote;field('fi-expiry').value=selected.fecha_vencimiento||'';field('fi-qty').value=selected.stock;field('fi-cost').value=selected.precio_compra;
   $('fi-title').textContent='Editar lote';$('fi-save').innerHTML='<i data-lucide="save"></i>Guardar Cambios';dialog.showModal();setupSelects();lockLotFields(true);$('fi-title').focus({preventScroll:true});if(window.lucide)lucide.createIcons();return;
  }
  form.reset();error.hidden=true;field('fi-id-almacen').value=selected.id;field('fi-code').value=selected.codigo;field('fi-name').value=selected.nombre;
  $('fi-title').textContent='Editar almacén';$('fi-save').innerHTML='<i data-lucide="save"></i>Guardar Cambios';
  dialog.showModal();setTimeout(()=>field('fi-code').focus({preventScroll:true}),30);if(window.lucide)lucide.createIcons();
 });
 $('fi-close').onclick=$('fi-cancel').onclick=()=>dialog.close();
 for(const id of lots?['fi-lot']:['fi-code','fi-name'])field(id).addEventListener('input',event=>{event.target.value=event.target.value.toUpperCase();});
 function focusField(id){
  const element=field(id);
  if(!element)return;
  if(window.jQuery&&jQuery.fn.select2&&jQuery(element).hasClass('select2-hidden-accessible')){
   jQuery(element).select2('open');
  }else element.focus({preventScroll:true});
 }
 function validate(){
  // El orden de esta lista es deliberado y coincide con el flujo solicitado.
  const checks=lots?[
   ['fi-med','Seleccione un medicamento.'],
   ['fi-warehouse','Seleccione un almacén.'],
   ['fi-lot','Ingrese el número de lote.'],
   ['fi-expiry','Ingrese la fecha de vencimiento.'],
   ['fi-qty','Ingrese una cantidad entera mayor que cero.'],
   ['fi-cost','Ingrese el costo unitario (S/).']
  ]:[['fi-code','Ingrese el código del almacén.'],['fi-name','Ingrese el nombre del almacén.']];
  for(const [id,message] of checks){
   if(lotEditing()&&['fi-med','fi-warehouse','fi-qty'].includes(id))continue;
   const element=field(id);
   if(!element||!String(element.value??'').trim()){
    notify(message,'warning').then(()=>focusField(id));
    return false;
   }
  }
  if(!lots&&!/^[A-Z0-9_-]{1,30}$/.test(val('fi-code'))){notify('El código solo puede contener letras mayúsculas, números, guion y guion bajo.','warning').then(()=>focusField('fi-code'));return false;}
  if(lots&&!lotEditing()&&(!/^\d+$/.test(val('fi-qty'))||Number(val('fi-qty'))<1)){notify('La cantidad debe ser un número entero mayor que cero.','warning').then(()=>focusField('fi-qty'));return false;}
  if(lots&&(!/^\d{1,8}(?:\.\d{1,4})?$/.test(val('fi-cost'))||Number(val('fi-cost'))<0)){notify('Ingrese un costo unitario válido.','warning').then(()=>focusField('fi-cost'));return false;}
  return true;
 }
 form.addEventListener('submit',async event=>{
  event.preventDefault();if(!validate())return;
  const button=$('fi-save');if(button.disabled)return;button.disabled=true;error.hidden=true;
  try{
   const editing=!lots&&Boolean(val('fi-id-almacen'));
   const data=lotEditing()?{id_lote:val('fi-id-lote'),lote:val('fi-lot'),vence:val('fi-expiry'),costo:val('fi-cost')}:lots?{medicamento:val('fi-med'),almacen:val('fi-warehouse'),lote:val('fi-lot'),vence:val('fi-expiry'),cantidad:val('fi-qty'),costo:val('fi-cost')}:{id_almacen:val('fi-id-almacen'),codigo:val('fi-code'),nombre:val('fi-name')};
   const result=await request(lotEditing()?'editar_lote':lots?'entrada':editing?'editar_almacen':'crear_almacen',{},data);
   const editedLot=lotEditing();dialog.close();await notify(editedLot?'Lote actualizado correctamente.':lots?'Ingreso registrado correctamente.':editing?'Almacén actualizado correctamente.':'Almacén registrado correctamente.','success',Boolean(editedLot||editing));
   if(!lots){$('fi-search').value='';page=1;await load(result?.id_almacen??null);}else{page=1;await load();}
  }catch(exception){notify(exception.message,'error');}
  finally{button.disabled=false;}
 });
})();
