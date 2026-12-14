(()=>{'use strict';
 const root=document.getElementById('smtp-root');if(!root)return;
 const flash=document.getElementById('smtp-flash');
 if(flash){const show=()=>window.ClinicaValidation?.show(flash.dataset.tone==='success'?'Operación completada':'Validación',flash.dataset.message,null,flash.dataset.tone);if(document.readyState==='complete')show();else window.addEventListener('load',show,{once:true});}
 const form=document.getElementById('smtp-form');if(!form)return;let busy=false;
 const syncChecks=()=>form.querySelectorAll('.smtp-check-card').forEach(card=>{const input=card.querySelector('.smtp-check-input');card.classList.toggle('is-checked',!!input?.checked);});
 syncChecks();
 form.addEventListener('change',event=>{if(event.target.matches('.smtp-check-input'))syncChecks();});
 form.addEventListener('submit',event=>{
  if(busy){event.preventDefault();return;}
  const action=event.submitter?.value||'save';
  const fail=(message,field)=>{event.preventDefault();window.ClinicaValidation?.show('Validación',message,field);};
  if(action==='save'){
   for(const field of form.querySelectorAll('input[required]'))if(!field.value.trim()||!field.checkValidity()){fail('Revise el campo '+field.getAttribute('aria-label')+'.',field);return;}
   const port=form.elements.puerto,security=form.elements.seguridad;
   if((port.value==='587'&&security.value!=='tls')||(port.value==='465'&&security.value!=='ssl')){fail('Seleccione puerto 587 con STARTTLS o puerto 465 con SSL/TLS.',security);return;}
   if(Boolean(form.elements.smtp_user.value.trim())!==Boolean(form.elements.smtp_pass.value)){fail('Ingrese usuario y contraseña SMTP o deje ambos vacíos para conservarlos.',form.elements.smtp_user);return;}
  }
  busy=true;
  const hidden=document.createElement('input');hidden.type='hidden';hidden.name='action';hidden.value=action;form.append(hidden);form.querySelectorAll('button[type="submit"]').forEach(b=>b.disabled=true);
 });
 window.addEventListener('pageshow',e=>{if(e.persisted)location.reload();});
})();
