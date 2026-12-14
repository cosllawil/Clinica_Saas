(()=>{'use strict';
 const form=document.getElementById('db-config-form');if(!form)return;
 const flash=document.getElementById('db-config-flash');
 if(flash){const show=()=>window.ClinicaValidation?.show(flash.dataset.tone==='success'?'Operación completada':'Validación',flash.dataset.message,null,flash.dataset.tone);if(document.readyState==='complete')show();else window.addEventListener('load',show,{once:true});}
 const keep=form.elements.keep_password,pass=form.elements.password;
 const sync=()=>{pass.disabled=keep.checked;pass.required=!keep.checked;if(keep.checked)pass.value='';};keep.addEventListener('change',sync);sync();
 const fields={host:'Servidor MySQL',port:'Puerto',database:'Base de datos',username:'Usuario MySQL'};
 const initial=Object.fromEntries(Object.keys(fields).map(key=>[key,form.elements[key].value.trim()]));
 let busy=false;
 form.addEventListener('submit',event=>{
  if(busy){event.preventDefault();return;}
  const fail=(message,field)=>{event.preventDefault();window.ClinicaValidation.show('Validación',message,field);};
  for(const [key,label] of Object.entries(fields)){const field=form.elements[key];if(!field.value.trim()){fail('Por favor, ingrese '+label+'.',field);return;}}
  const port=form.elements.port;
  if(!/^\d+$/.test(port.value.trim())||Number(port.value)<1||Number(port.value)>65535){fail('Ingrese un puerto MySQL válido (1 a 65535).',port);return;}
  if(keep.checked){for(const key of Object.keys(fields)){if(form.elements[key].value.trim()!==initial[key]){fail('Para una conexión diferente, desmarque conservar contraseña e ingrese su contraseña MySQL.',keep);return;}}}
  else if(!pass.value.trim()){fail('Por favor, ingrese la contraseña MySQL.',pass);return;}
  busy=true;
  const action=document.createElement('input');action.type='hidden';action.name='action';action.value=event.submitter?.value||'save';form.append(action);
  form.querySelectorAll('button[type="submit"]').forEach(button=>button.disabled=true);
 });
 window.addEventListener('pageshow',event=>{if(event.persisted)location.reload();});
})();
