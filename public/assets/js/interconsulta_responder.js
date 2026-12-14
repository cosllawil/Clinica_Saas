document.addEventListener('DOMContentLoaded',()=>{
 const root=document.getElementById('inter-response-page');if(!root)return;
 const row=JSON.parse(root.dataset.row),get=id=>document.getElementById(id),save=get('inter-page-save'),mode=root.dataset.mode;
 if(mode==='imprimir'){get('inter-page-print').addEventListener('click',()=>{const f=get('inter-ticket-frame');if(f.contentDocument?.querySelector('.ticket-container')){f.contentWindow.focus();f.contentWindow.print();}});return;}
 get('inter-patient').textContent=row.paciente;get('inter-doc').textContent=`${row.tipo_documento||'DNI'}: ${row.numero_documento||'—'}`;
 const birth=String(row.fecha_nacimiento||'');get('inter-birth').textContent='F. Nac: '+(/^\d{4}-\d{2}-\d{2}$/.test(birth)&&birth!=='0000-00-00'?birth.split('-').reverse().join('/'):'—');get('inter-sex').textContent='Sexo: '+({M:'Masculino',F:'Femenino',OTRO:'Otro'}[row.sexo]||'—');
 root.querySelectorAll('[data-field]').forEach(el=>{const value=row[el.dataset.field]||'—';if(el instanceof HTMLTextAreaElement || el instanceof HTMLInputElement)el.value=value;else el.textContent=value;});root.querySelectorAll('[data-field-wrap]').forEach(el=>{el.hidden=['especialista','respuesta'].includes(el.dataset.fieldWrap)&&!row[el.dataset.fieldWrap];});
 const photo=get('inter-photo'),fallback=get('inter-photo-fallback'),path=String(row.foto||'').replace(/^\/+/, '');photo.onload=()=>{photo.hidden=false;fallback.hidden=true;};photo.onerror=()=>{photo.hidden=true;fallback.hidden=false;};if(/^public\/uploads\/pacientes\/[a-zA-Z0-9_.-]+$/.test(path))photo.src='/Clinica_Saas/'+path;
 get('inter-editor')?.classList.remove('hidden');
 root.querySelectorAll('textarea[readonly]').forEach(el=>{el.style.height='auto';el.style.height=Math.max(80,el.scrollHeight+4)+'px';});
 if(mode==='responder'&&window.jQuery?.fn?.select2){const d=window.jQuery('#inter-diagnosis');if(d.hasClass('select2-hidden-accessible'))d.select2('destroy');const field=d.closest('div.flex.items-center').parents('div.flex.items-center').filter(function(){return /border/.test(this.className||'');}).first();field.addClass('historia-select-field');d.select2({theme:'perfil-select',language:'es',width:'100%',placeholder:'Seleccione diagnóstico...',allowClear:false,ajax:{url:'/Clinica_Saas/interconsultas/diagnosticos',dataType:'json',delay:250}});}
 const returnUrl='/Clinica_Saas/interconsultas';
 const notice=(msg,success=false,done=null)=>{
   const modal=get('validation-modal'),close=get('validation-modal-close');
   if(!modal||!close){window.alert(msg);done?.();return;}
   get('validation-modal-title').textContent=success?'Registro guardado':'Validación';
   get('validation-modal-message').textContent=msg;
   modal.classList.toggle('validation-modal--success',success);
   modal.classList.toggle('validation-modal--error',!success);
   const icon=modal.querySelector('.validation-modal__icon');
   if(icon)icon.innerHTML=success?'<svg viewBox="0 0 24 24" focusable="false" aria-hidden="true"><path d="M20 6 9 17l-5-5" /></svg>':'<svg viewBox="0 0 24 24" focusable="false" aria-hidden="true"><path d="M10.3 3.7 2.2 18a2 2 0 0 0 1.7 3h16.2a2 2 0 0 0 1.7-3L13.7 3.7a2 2 0 0 0-3.4 0Z" /><path class="validation-modal__icon-mark" d="M12 9v4.5M12 17h.01" /></svg>';
   modal.classList.add('is-visible');close.focus();
   close.onclick=()=>{modal.classList.remove('is-visible','validation-modal--success','validation-modal--error');close.onclick=null;done?.();};
 };
 root.querySelector('form').addEventListener('submit',e=>{e.preventDefault();save?.click();});
 if(!save)return;
 let busy=false,completed=false;
 const execute=async()=>{
   if(busy||completed||save.disabled||root.dataset.canRespond!=='1')return;
   const response=get('inter-response')?.value.trim()||'';
   if(mode==='responder'&&!response){notice('Por favor, ingresa el campo Evaluación médica.');return;}
   busy=true;save.disabled=true;
   try{
     const r=await fetch(returnUrl+'/accion',{method:'POST',body:new URLSearchParams({_csrf:root.dataset.csrf,token:row.token,op:mode,respuesta:response,diagnostico:get('inter-diagnosis')?.value||'',conclusion:get('inter-conclusion')?.value||'',recomendacion:get('inter-recommendation')?.value||''})});
     const data=await r.json();
     if(!r.ok||!data.success){notice(data.message||'No se pudo guardar.');return;}
     completed=true;
     if(mode==='responder'){window.confirmarRegistroFormulario(returnUrl,'Registro de respuesta de interconsulta',null,root.querySelector('form'),false);}
     else location.assign(mode==='tomar'?returnUrl+'?'+new URLSearchParams({vista:'responder',token:row.token}):returnUrl);
   }catch(e){notice('No se pudo completar la operación.');}
   finally{busy=false;if(!completed)save.disabled=false;}
 };
 if(mode==='anular'){
   const modal=get('inter-annul-modal'),content=get('inter-annul-modal-content'),cancel=get('inter-annul-cancel'),confirm=get('inter-annul-confirm');
   document.body.append(modal);
   const close=()=>{modal.classList.add('hidden','opacity-0');modal.classList.remove('flex');content.classList.add('scale-95','opacity-0');content.classList.remove('scale-100','opacity-100');save.focus();};
   save.addEventListener('click',()=>{if(busy||completed||save.disabled||root.dataset.canRespond!=='1')return;modal.classList.remove('hidden','opacity-0');modal.classList.add('flex');content.classList.remove('scale-95','opacity-0');content.classList.add('scale-100','opacity-100');cancel.focus();});
   cancel.addEventListener('click',close);
   confirm.addEventListener('click',()=>{close();execute();});
   modal.addEventListener('click',e=>{if(e.target===modal)close();});
   modal.addEventListener('keydown',e=>{if(e.key==='Escape'){e.preventDefault();close();}else if(e.key==='Tab'){e.preventDefault();(document.activeElement===cancel?confirm:cancel).focus();}});
 }else save.addEventListener('click',execute);
});
