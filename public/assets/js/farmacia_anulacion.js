(()=>{'use strict';
 const $=id=>document.getElementById(id),dialog=$('farm-annul-dialog'),form=$('farm-annul-form');
 if(!dialog||!form)return;
 const confirm=$('farm-annul-confirm'),cancel=dialog.querySelector('[data-annul-close]');
 const reason=$('farm-annul-reason'),stock=$('farm-annul-stock'),payment=$('farm-annul-payment'),refund=$('farm-annul-refund'),insurance=$('farm-annul-insurance');
 let active=null,busy=false,eligible=false,trigger=null,alertOpen=false;
 const visible=()=>!dialog.classList.contains('hidden');
 const show=()=>{dialog.classList.remove('hidden');dialog.classList.add('flex');window.lucide?.createIcons();};
 const hide=()=>{dialog.classList.add('hidden');dialog.classList.remove('flex');};
 const setBusy=value=>{busy=value;confirm.disabled=value||!eligible;cancel.disabled=value;};
 const restoreFocus=()=>{if(trigger?.isConnected)trigger.focus();};
 const close=()=>{if(busy)return;hide();active=null;eligible=false;restoreFocus();};
 cancel.addEventListener('click',close);
 // Reutilizar la alerta de validación global del dashboard, igual que Venta POS.
 function notice(title,message,success=false,done=restoreFocus){
  const modal=$('validation-modal'),heading=$('validation-modal-title'),body=$('validation-modal-message'),button=$('validation-modal-close');
  if(!modal||!heading||!body||!button){window.ClinicaValidation?.show(title,message);done();return;}
  const icon=modal.querySelector('.validation-modal__icon svg');
  const original=icon?.innerHTML;
  const previous=button.onclick;
  alertOpen=true;
  heading.textContent=title;body.textContent=message;
  modal.classList.remove('validation-modal--error','validation-modal--success');
  if(success){modal.classList.add('validation-modal--success');if(icon)icon.innerHTML='<path d="m5 12 4 4L19 6"/>';}
  modal.classList.add('is-visible');
  button.onclick=()=>{modal.classList.remove('is-visible','validation-modal--success');if(icon)icon.innerHTML=original;button.onclick=previous;alertOpen=false;done();};
  button.focus();
 }
 async function request(data){
  const general=data.source==='caja';
  const payload=general?new URLSearchParams(Object.entries(data).map(([k,v])=>[k,typeof v==='boolean'?(v?'1':'0'):String(v??'')])):JSON.stringify(data);
  const res=await fetch(general?'/Clinica_Saas/caja/pagos':'/Clinica_Saas/api/farmacia-operaciones?mode=historial',{method:'POST',credentials:'same-origin',headers:{'Content-Type':general?'application/x-www-form-urlencoded;charset=UTF-8':'application/json','X-CSRF-Token':document.querySelector('meta[name="csrf-token"]')?.content||''},body:payload});
  let j;try{j=await res.json();}catch{throw Error('No se pudo verificar la respuesta del servidor. Actualice el listado.');}
  if(!res.ok||!j.success)throw Error(j.message||'No se pudo completar la operación.');return j.data;
 }
 function fieldGroup(field,group,required){field.required=required;field.disabled=!required;$(group).hidden=!required;}
 window.FarmaciaAnulacion={notice,async open(source,token,number,done,extra={}){
  if(busy||alertOpen||visible()||!token)return;
  trigger=document.activeElement;active={source,token,done,extra};eligible=false;form.reset();setBusy(true);
  try{
   // No abrir el formulario hasta que el servidor confirme que procede.
   const returning=source==='devoluciones',general=source==='caja';const v=await request({action:returning?'return_preview':'annul_preview',source,token,...extra});active.expected_patient=v.paciente;active.expected_insurance=v.seguro;
   const patient=Number(v.paciente),covered=Number(v.seguro);
   if(!Number.isFinite(patient)||!Number.isFinite(covered)||patient<0||covered<0)throw Error('No se pudieron verificar los importes de la operación.');
   $('farm-annul-reason-label').textContent=returning?'Motivo de devolución':'Motivo de anulación';$('farm-annul-confirm-text').textContent=returning?'Confirmar devolución':'Anular';$('farm-annul-title').textContent=returning?'¿Registrar devolución?':general?'¿Anular pago?':source==='historial'?'¿Anular venta?':'¿Anular dispensación?';
   $('farm-annul-description').textContent=returning?'Devolver '+v.cantidad+' unidades del lote '+v.lote+' de la venta '+v.numero+'.':general?'Estás a punto de anular el pago del recibo '+v.numero+'.':source==='historial'?'Estás a punto de anular la venta '+(v.numero||number)+'.':'Estás a punto de anular la dispensación seleccionada y su venta vinculada.';
   fieldGroup(stock,'farm-annul-stock-group',!general);
   $('farm-annul-note').textContent=general?'Nota: Se actualizarán los cargos, el saldo de Caja y el estado de la cita, si corresponde.':'Nota: Se actualizará el inventario, Kardex y la receta vinculada, si corresponde.';
   fieldGroup(payment,'farm-annul-payment-group',patient>0);
   fieldGroup(refund,'farm-annul-refund-group',patient>0&&Boolean(v.referencia_requerida));
   fieldGroup(insurance,'farm-annul-insurance-group',covered>0);
   $('farm-annul-payment-label').textContent='Confirmo el reintegro al paciente de S/ '+patient.toFixed(2)+'.';
   $('farm-annul-insurance-label').textContent='Confirmo que el cargo al seguro de S/ '+covered.toFixed(2)+' no fue liquidado o su reversión fue verificada.';
   eligible=true;show();reason.focus();
  }catch(e){active=null;notice(source==='devoluciones'?'No se puede devolver':'No se puede anular',e.message||'No se pudo verificar la operación.');}
  finally{setBusy(false);}
 }};
 function validate(message,field){hide();notice('Validación',message,false,()=>{show();field.focus();});}
 form.addEventListener('submit',async e=>{
  e.preventDefault();if(busy||!active||!eligible)return;
  const motive=reason.value.trim();
  if(!motive)return validate('Ingrese el motivo de la operación.',reason);
  if(stock.required&&!stock.checked)return validate('Confirme la verificación física de los medicamentos.',stock);
  if(payment.required&&!payment.checked)return validate('Confirme el reintegro al paciente.',payment);
  if(refund.required&&!refund.value.trim())return validate('Ingrese la referencia del reintegro.',refund);
  if(insurance.required&&!insurance.checked)return validate('Confirme la verificación del cargo al seguro.',insurance);
  const current=active;setBusy(true);
  try{
   await request({action:current.source==='devoluciones'?'return_commit':'annul',source:current.source,token:current.token,...current.extra,expected_patient:current.expected_patient,expected_insurance:current.expected_insurance,motivo:motive,stock_confirmado:stock.checked,pago_confirmado:!payment.disabled&&payment.checked,referencia_reembolso:refund.disabled?'':refund.value.trim(),seguro_confirmado:!insurance.disabled&&insurance.checked});
   hide();active=null;eligible=false;
   notice(current.source==='devoluciones'?'Devolución registrada':'Operación anulada',current.source==='devoluciones'?'Devolución registrada correctamente.':current.source==='caja'?'Pago anulado correctamente.':current.source==='historial'?'Venta anulada correctamente.':'Dispensación anulada correctamente.',true,()=>{current.done?.();restoreFocus();});
  }catch(e){hide();active=null;eligible=false;notice(current.source==='devoluciones'?'No se pudo devolver':'No se pudo anular',e.message||'No se pudo completar la anulación.');}
  finally{setBusy(false);}
 });
 dialog.addEventListener('keydown',e=>{
  if(e.key==='Escape'){e.preventDefault();close();}
  if(e.key==='Tab'){
   const fields=Array.from(dialog.querySelectorAll('button,input,textarea')).filter(el=>!el.disabled&&!el.closest('[hidden]'));
   const first=fields[0],last=fields[fields.length-1];if(e.shiftKey&&document.activeElement===first){e.preventDefault();last?.focus();}else if(!e.shiftKey&&document.activeElement===last){e.preventDefault();first?.focus();}
  }
 });
})();
