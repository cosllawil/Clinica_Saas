(() => {
  const root=document.getElementById('sv-module');if(!root)return;
  const modal=document.getElementById('validation-modal');
  function notice(message,focus,done,title='Validación',tone='error'){
    const close=document.getElementById('validation-modal-close');
    const icon=modal?.querySelector('.validation-modal__icon');
    if(!modal||!close){window.alert(message);focus?.focus();done?.();return;}
    document.getElementById('validation-modal-title').textContent=title;
    document.getElementById('validation-modal-message').textContent=message;
    modal.classList.toggle('validation-modal--success',tone==='success');
    modal.classList.toggle('validation-modal--error',tone!=='success');
    if(icon){
      icon.innerHTML=tone==='success'
        ? '<svg viewBox="0 0 24 24" focusable="false" aria-hidden="true"><path d="M20 6 9 17l-5-5" /></svg>'
        : '<svg viewBox="0 0 24 24" focusable="false" aria-hidden="true"><path d="M10.3 3.7 2.2 18a2 2 0 0 0 1.7 3h16.2a2 2 0 0 0 1.7-3L13.7 3.7a2 2 0 0 0-3.4 0Z" /><path class="validation-modal__icon-mark" d="M12 9v4.5M12 17h.01" /></svg>';
    }
    modal.classList.add('is-visible');close.focus();
    close.onclick=()=>{modal.classList.remove('is-visible');modal.classList.remove('validation-modal--success','validation-modal--error');close.onclick=null;focus?.focus();done?.();};
  }
  const list=root.querySelector('#sv-list'),actions=root.querySelector('#sv-list-actions');
  if(list&&actions){
    const search=root.querySelector('#sv-search'),input=search.elements.search,filters=root.querySelector('#sv-filters');
    const create=root.querySelector('#sv-new'),edit=root.querySelector('#sv-edit'),historyBtn=root.querySelector('#sv-history');
    let row=null,timer=null,request=null,quickReady=false;
    const reset=()=>{row=null;list.querySelectorAll('.paciente-item').forEach(r=>{r.classList.remove('selected');r.setAttribute('aria-selected','false');});[create,edit,historyBtn].forEach(b=>b.disabled=true);};
    const select=r=>{if(!r||request||timer)return;reset();row=r;r.classList.add('selected');r.setAttribute('aria-selected','true');const writable=root.dataset.canWrite==='1'&&r.dataset.active==='1';create.disabled=!(writable&&r.dataset.registered==='0');edit.disabled=!(writable&&r.dataset.registered==='1');historyBtn.disabled=false;};
    list.addEventListener('click',e=>{const r=e.target.closest('.paciente-item');if(r)select(r);});
    list.addEventListener('keydown',e=>{if(['Enter',' '].includes(e.key)&&e.target.matches('.paciente-item')){e.preventDefault();select(e.target);}});
    document.addEventListener('click',e=>{if(!e.target.closest('#sv-list .table-container')&&!actions.contains(e.target))reset();});
    let opening=false;
    const open=async()=>{
      if(!row||opening)return;
      const selected=row;
      opening=true;
      try{
        let uuid=selected.dataset.uuid;
        if(Number(selected.dataset.attentionId)===0){
          const body=new FormData();body.append('cita_uuid',uuid);body.append('_csrf',root.dataset.csrf);
          const res=await fetch('/Clinica_Saas/api/signos-vitales/preparar',{method:'POST',body,headers:{'X-Requested-With':'XMLHttpRequest'}});
          const data=await res.json();
          if(!res.ok||!data.success){notice(data.message||'No se pudo preparar el triaje.');return;}
          uuid=data.uuid;
        }
        const url=new URL(root.dataset.base,location.href);url.searchParams.set('atencion',uuid);location.assign(url);
      }catch{notice('No se pudo conectar con el servidor.');}finally{opening=false;}
    };
    create.addEventListener('click',open);edit.addEventListener('click',open);
    historyBtn.addEventListener('click',()=>{if(row)location.assign('/Clinica_Saas/historia-clinica?paciente='+encodeURIComponent(row.dataset.patient));});
    async function load(url, notifyEmpty = false) {
      request?.abort();
      const current = new AbortController(); request = current;
      reset(); list.setAttribute('aria-busy','true');
      const closeLoading = notifyEmpty ? window.ClinicaSearchLoading.begin('Buscando pacientes...', current.signal) : () => {};
      try {
        const response = await fetch(url,{signal:current.signal,cache:'no-store',headers:{'X-Requested-With':'XMLHttpRequest'}});
        if (!response.ok) throw Error();
        const doc = new DOMParser().parseFromString(await response.text(),'text/html');
        const fresh = doc.querySelector('#sv-list');
        if (!fresh) throw Error();
        if (request !== current || current.signal.aborted) return;
        list.querySelector('tbody').innerHTML = fresh.querySelector('tbody').innerHTML;
        list.querySelector('.table-footer-pagination').innerHTML = fresh.querySelector('.table-footer-pagination').innerHTML;
        window.lucide?.createIcons();
        closeLoading();
        if(notifyEmpty)quickReady=!!fresh.querySelector('.paciente-item');
        if (notifyEmpty && !quickReady) {
          window.ClinicaValidation.show('Validación','No se encontraron pacientes.',input,'error');
        }
      } catch(e) {
        closeLoading();
        if(e.name !== 'AbortError' && request === current) window.ClinicaValidation.show('Aviso','No se pudo actualizar el listado. Intenta nuevamente.',input,'error');
      } finally {
        closeLoading();
        if(request === current) {request=null;list.removeAttribute('aria-busy');}
      }
    }
    const urlForSearch=()=>{
      const u=new URL(search.action,location.href);
      u.search='';u.searchParams.set('filtrar','1');
      // Send the selected period and triaje status with every request.
      for(const [key,value] of new FormData(filters)) if(String(value).trim()!==''&&value!=='__select__') u.searchParams.set(key,value);
      if(input.value.trim()!=='') u.searchParams.set('search',input.value.trim());
      return u;
    };
    const applyFilters=()=>{clearTimeout(timer);timer=null;quickReady=false;input.value='';load(urlForSearch(), true);};
    search.addEventListener('submit',e=>{e.preventDefault();if(quickReady)load(urlForSearch());});input.addEventListener('input',()=>{if(!quickReady)return;clearTimeout(timer);request?.abort();reset();timer=setTimeout(()=>{timer=null;load(urlForSearch());},250);});
    list.addEventListener('click',e=>{const a=e.target.closest('.btn-page-link');if(!a)return;e.preventDefault();if(timer||request)return;const url=urlForSearch();url.searchParams.set('page',a.dataset.svPage);load(url);});
    filters.addEventListener('submit',e=>{e.preventDefault();applyFilters();});
    const periodField=filters.elements.periodo,statusField=filters.elements.triaje;
    // Select2 emits jQuery change events; register only one handler.
    if(window.jQuery){window.jQuery(periodField).on('change.svFilters',applyFilters);window.jQuery(statusField).on('change.svFilters',applyFilters);}
    else {periodField.addEventListener('change',applyFilters);statusField.addEventListener('change',applyFilters);}
    window.addEventListener('pageshow',reset);
    const initialUrl=new URL(location.href);
    if(['fecha','periodo','desde','hasta','triaje','search','page'].some(key=>initialUrl.searchParams.has(key))){
      for(const key of ['fecha','periodo','desde','hasta','triaje','search','page']) initialUrl.searchParams.delete(key);
      window.history.replaceState(window.history.state,'',initialUrl.pathname+initialUrl.search+initialUrl.hash);
    }
  }
  const form=root.querySelector('#sv-form');if(!form)return;
  const w=form.elements.peso,h=form.elements.talla,bmi=root.querySelector('#sv-imc');
  function calc(){const kg=Number(w.value),cm=Number(h.value);bmi.value=kg>0&&cm>0?(kg/(cm/100)**2).toFixed(2):'';}
  w.addEventListener('input',calc);h.addEventListener('input',calc);
  const submit=form.querySelector('[type=submit]');if(!submit)return;
  const ob=root.querySelector('#sv-ob-card');
  if(ob){
    const exception=root.querySelector('#sv-ob-exception'), fields=root.querySelector('#sv-ob-fields');
    const radios=[...ob.querySelectorAll('[name=gestante]')], weeks=form.elements.gestacion_semanas, days=form.elements.gestacion_dias, fpp=root.querySelector('#sv-ob-fpp');
    const format=v=>v?v.split('-').reverse().join('/'):'';
    const sync=()=>{
      const visible=!exception||exception.checked;
      ob.hidden=!visible;radios.forEach(r=>r.disabled=!visible);
      const yes=visible&&radios.some(r=>r.checked&&r.value==='SI');fields.hidden=!yes;
      for(const input of [weeks,days]){input.disabled=!yes;input.required=yes;}
      fpp.value='';if(!yes||!weeks.value||!days.value||!weeks.validity.valid||!days.validity.valid)return;
      if(ob.dataset.oldState==='SI'&&Number(weeks.value)===Number(ob.dataset.oldWeeks)&&Number(days.value)===Number(ob.dataset.oldDays)&&ob.dataset.oldFpp){fpp.value=format(ob.dataset.oldFpp);return;}
      const date=new Date(ob.dataset.today+'T00:00:00Z');date.setUTCDate(date.getUTCDate()+280-7*Number(weeks.value)-Number(days.value));fpp.value=format(date.toISOString().slice(0,10));
    };
    radios.forEach(r=>r.addEventListener('change',sync));exception?.addEventListener('change',sync);weeks.addEventListener('input',sync);days.addEventListener('input',sync);sync();
  }
  // Enter navigates the measurement fields; only the save button submits.
  const focusOrder=[w,h,bmi,...[
    'temperatura','presion_sistolica','presion_diastolica',
    'frecuencia_cardiaca','frecuencia_respiratoria','saturacion_oxigeno',
    'glucosa','dolor_escala'
  ].map(name=>form.elements.namedItem(name)),submit].filter(field=>field&&!field.disabled);
  form.addEventListener('keydown',event=>{
    if(event.key!=='Enter'||event.isComposing||event.target===submit)return;
    const index=focusOrder.indexOf(event.target);
    if(index<0)return;
    event.preventDefault();
    event.stopPropagation();
    if(!event.repeat)focusOrder[index+1]?.focus();
  },true);
  // Do not steal focus from the user or from a validation modal after loading.
  const initialFocus=()=>{
    if(!w.disabled&&(document.activeElement===document.body||document.activeElement===document.documentElement))w.focus();
  };
  initialFocus();
  if(document.readyState!=='complete')window.addEventListener('load',initialFocus,{once:true});
  form.addEventListener('submit',async e=>{e.preventDefault();if(submit.disabled)return;const fields=[...form.querySelectorAll('input[type=number]:not([disabled])')];for(const field of [w,h]){if(field.validity.badInput){notice('Verifica el campo '+field.dataset.label+'.',field);return;}if(field.value.trim()===''){notice('Por favor, ingresa el campo '+field.dataset.label+'.',field);return;}if(!field.validity.valid){notice('Verifica el campo '+field.dataset.label+'.',field);return;}}const invalid=fields.find(f=>!f.validity.valid);if(invalid){notice('Verifica el campo '+invalid.dataset.label+'.',invalid);return;}if(!fields.some(f=>f.value!=='')){notice('Registra al menos una medición.',fields[0]);return;}
    submit.disabled=true;try{const response=await fetch(form.action,{method:'POST',body:new FormData(form),headers:{'X-Requested-With':'XMLHttpRequest'},cache:'no-store'});const data=await response.json();if(!response.ok||!data.success){notice(data.message||'No se pudo guardar.');return;}window.confirmarRegistroFormulario(form.dataset.return,'Registro de signos vitales',null,form,Number(form.elements.registro_id.value)>0);}catch{notice('No se pudo conectar con el servidor.');}finally{submit.disabled=false;}});
})();
