/* Agenda de profesionales: filtros, calendario y reutilización del formulario existente. */
document.addEventListener('DOMContentLoaded',()=>{
  'use strict';
  const root=document.getElementById('pm-agenda'); if(!root)return;
  const $=id=>document.getElementById(id), jq=window.jQuery, s2=!!jq?.fn?.select2;
  const base='/Clinica_Saas/programacion-medica', nuevo='/Clinica_Saas/nueva-programacion-medica';
  const parse=v=>{try{return JSON.parse(v||'{}');}catch{return {};}};
  let cat=parse(root.dataset.catalogos), counts=parse(root.dataset.conteos), state=parse(root.dataset.estado);
  const today=root.dataset.hoy, dep=$('pm-departamento'), esp=$('pm-especialidad'), med=$('pm-medico'), month=$('pm-mes'), year=$('pm-anio');
  const dialog=$('pm-form-dialog'), body=$('pm-dialog-body'), add=$('pm-agregar');
  const icon=()=>{if(window.lucide)lucide.createIcons();};
  const show=(msg,tone='error',cb=null)=>window.ClinicaValidation?.show(tone==='success'?'Registro guardado':'Validación',msg,null,tone,cb);
  const sync=el=>{if(s2)jq(el).trigger('change.select2');};
  const bind=(el,fn)=>{if(s2)jq(el).on('change.pmAgenda',fn);else el.addEventListener('change',fn);};
  const str=v=>String(v||''), arr=v=>Array.isArray(v)?v:[], same=(a,b)=>String(a)===String(b);
  const mapId=(rows,id)=>arr(rows).find(r=>same(r.externo,id))?.interno;
  const readState=()=>({...state,dep:dep.value||0,esp:esp.value||0,med:med.value||0});
  const hasRelation=(p,e)=>arr(cat.rel).some(r=>same(r.profesional_id,p)&&same(r.especialidad_id,e));
  const localEsp=()=>dep.value?mapId(cat.mapEspecialidad,esp.value):esp.value;
  const localMed=()=>med.value;
  const formatDate=d=>d?d.split('-').reverse().join('/'):'—';
  const pad=n=>String(n).padStart(2,'0');
  const dateISO=(y,m,d)=>`${y}-${pad(m)}-${pad(d)}`;
  const monthParts=()=>state.mes.split('-').map(Number);
  const monthDays=()=>{const [y,m]=monthParts();return new Date(Date.UTC(y,m,0)).getUTCDate();};
  const daysBetween=(a,b)=>{
    if(!a)return [];
    const [y,m]=monthParts(), n=monthDays(), result=[];
    for(let d=1;d<=n;d++){const value=dateISO(y,m,d);if(value>=a&&value<=(b||a))result.push(value);}
    return result;
  };
  let selected=null, requestSeq=0, controller=null, formSeq=0, loadingForm=false, searchTimer=null;
  let selectedDates=state.dia?daysBetween(state.dia,state.hasta):[];
  
  function fill(el, rows, value, label, placeholder, prefix=false) {
    el.replaceChildren(new Option(placeholder,''));
    rows.forEach(r=>el.add(new Option((prefix?r.id+' = ':'')+label(r),String(r.id))));
    const v=str(value);el.value=[...el.options].some(o=>o.value===v)?v:'';
    sync(el);
  }
  function populateFilters(depValue,espValue,medValue) {
    fill(dep,arr(cat.departamentos),depValue,r=>r.nombre,'Todos los departamentos',true);
    dep.disabled=!arr(cat.departamentos).length;sync(dep);
    const external=!!dep.value;
    const specs=external?arr(cat.externas).filter(r=>same(r.id_departamento,dep.value)):arr(cat.internas);
    fill(esp,specs,espValue,r=>r.nombre+(external&&!mapId(cat.mapEspecialidad,r.id)?' · Sin vincular':''),'Todas las especialidades',external);
    const spec=esp.value;
    // Use the internal professional ID for every option, regardless of origin.
    const internalSpec=external?mapId(cat.mapEspecialidad,spec):spec;
    const docs=arr(cat.medicos).filter(r=>external
      ? Boolean(internalSpec)&&hasRelation(r.id,internalSpec)
      : !spec||hasRelation(r.id,spec));
    fill(med,docs,medValue,r=>r.nombre,'Todos los médicos');
    med.disabled=external&&!spec;sync(med);
    const warning=$('pm-vinculo-aviso');
    if(!cat.departamentos?.length) warning.textContent='';
    else if(external&&spec&&!localEsp()) warning.textContent='Esta especialidad SIGH aún no tiene una equivalencia interna.';
    else if(external&&med.value&&(!localMed()||!hasRelation(localMed(),localEsp()))) warning.textContent='El profesional no tiene asignada esta especialidad.';
    else warning.textContent='';
    warning.hidden=!warning.textContent;
    state=readState();
  }
  function renderAgendaSummary(total){
    const summary=$('pm-resumen-agenda');
    summary.dataset.total=String(total);
    const count=Number(total);
    const period=state.dia
      ? `${state.dia===today&&!state.hasta?'Hoy ':''}${formatDate(state.dia)}${state.hasta?' – '+formatDate(state.hasta):''}`
      : `${month.selectedOptions[0]?.textContent||''} ${year.value}`.trim();
    $('pm-resumen-fecha').textContent=`${period} · ${count} ${count===1?'programación':'programaciones'}`;
    $('pm-resumen-filtros').textContent=[dep,esp,med].filter(el=>el.value).map(el=>el.selectedOptions[0]?.textContent||'').filter(Boolean).join(' › ')||'Todos los médicos';
  }
  function renderCalendar(){
    const box=$('pm-calendario');box.replaceChildren();
    ['Lun','Mar','Mié','Jue','Vie','Sáb','Dom'].forEach(t=>{const el=document.createElement('div');el.className='pm-calendar-weekday';el.textContent=t;box.append(el);});
    const [y,m]=monthParts(), offset=(new Date(Date.UTC(y,m-1,1)).getUTCDay()+6)%7, n=monthDays();
    const cells=Math.ceil((offset+n)/7)*7;
    const previous=new Date(Date.UTC(y,m-1,0)).getUTCDate();
    for(let i=0;i<cells;i++){
      const d=i-offset+1, inMonth=d>=1&&d<=n, b=document.createElement('button'); b.type='button';b.className='pm-calendar-day';
      const label=document.createElement('span');label.textContent=inMonth?d:d<1?previous+d:d-n;b.append(label);
      if(!inMonth){b.classList.add('is-other');b.disabled=true;box.append(b);continue;}
      const date=dateISO(y,m,d), count=Number(counts[date]||0); b.dataset.fecha=date;
      b.setAttribute('aria-pressed',String(selectedDates.includes(date)));
      b.setAttribute('aria-label',`${formatDate(date)}, ${count} programaciones`);
      if(date===today)b.classList.add('is-today'); if(date<today)b.classList.add('is-past');
      if(count > 0)b.classList.add('is-occupied');
      box.append(b);
    }
    const future=selectedDates.filter(d=>d>=today);
    add.disabled=!future.length;
  }
  function resetSelection(){
    selected=null;
    $('programaciones-list')?.querySelectorAll('.paciente-item').forEach(r=>{r.classList.remove('selected');r.setAttribute('aria-selected','false');});
    const edit=$('btn-editar-programacion'), toggle=$('btn-cancelar-programacion')||$('btn-reactivar-programacion'), consult=$('btn-consultar-programacion');
    edit.disabled=true;toggle.disabled=true;consult.disabled=true;toggle.id='btn-cancelar-programacion';toggle.innerHTML='<i data-lucide="ban" class="w-[18px] h-[18px]"></i> Cancelar Programación';icon();
  }
  function selectRow(row){
    resetSelection();selected=row;row.classList.add('selected');row.setAttribute('aria-selected','true');
    const past=row.dataset.esPasada==='1', cancel=row.dataset.estado==='CANCELADO';
    $('btn-editar-programacion').disabled=past;
    $('btn-consultar-programacion').disabled=false;
    const btn=$('btn-cancelar-programacion');btn.disabled=past;btn.id=cancel?'btn-reactivar-programacion':'btn-cancelar-programacion';
    if(cancel)btn.innerHTML='<i data-lucide="check-circle" class="w-[18px] h-[18px]"></i> Reactivar Programación';icon();
  }
  async function refresh(page=1){
    clearTimeout(searchTimer); const seq=++requestSeq;
    controller?.abort(); controller=new AbortController();
    state=readState(); state.search=$('search-programaciones-input').value.trim(); const params=new URLSearchParams({...state,page:String(page),fragment:'1'});
    root.setAttribute('aria-busy','true'); $('pm-resultados').classList.add('pm-loading');
    resetSelection();add.disabled=true;
    try{
      const res=await fetch(base+'?'+params,{signal:controller.signal,cache:'no-store',headers:{'X-Requested-With':'XMLHttpRequest'}});
      if(!res.ok)throw new Error('No se pudo consultar la programación. Verifique su sesión y permisos.');
      const doc=new DOMParser().parseFromString(await res.text(),'text/html'); if(seq!==requestSeq)return;
      const next=doc.getElementById('pm-agenda');if(!next)throw new Error('No se recibió la agenda solicitada.');
      // Replace only the existing listing content, keeping search focus and filter Select2 instances.
      $('programaciones-list').replaceChildren(...doc.getElementById('programaciones-list').childNodes);
      const pag=$('pm-resultados').querySelector('.table-footer-pagination'), nextPag=doc.querySelector('.table-footer-pagination');if(pag&&nextPag)pag.replaceChildren(...nextPag.childNodes);
      counts=parse(next.dataset.conteos);cat=parse(next.dataset.catalogos);state=parse(next.dataset.estado);
      populateFilters(state.dep,state.esp,state.med);renderCalendar();
      renderAgendaSummary(doc.getElementById('pm-resumen-agenda').dataset.total);
      // Keep the browser URL unchanged; filter state lives in the agenda and AJAX request.
      icon();
    }catch(e){if(e.name!=='AbortError'&&seq===requestSeq){
      $('programaciones-list').replaceChildren();const row=$('programaciones-list').insertRow();const cell=row.insertCell();cell.colSpan=9;cell.className='empty-state-cell';cell.textContent='No se pudo cargar la programación. Intente nuevamente.';counts={};$('pm-resumen-fecha').textContent='No se pudo consultar';$('pm-resumen-filtros').textContent='';show(e.message||'Error al consultar la agenda.');renderCalendar();add.disabled=true;
    }}finally{if(seq===requestSeq){root.removeAttribute('aria-busy');$('pm-resultados').classList.remove('pm-loading');}}
  }
  function dateRange(a,b){state.dia=a||'';state.hasta=b&&b!==a?b:'';selectedDates=a?daysBetween(a,b):[];renderCalendar();refresh();}
  function changeMonth(){state.mes=`${year.value}-${pad(month.value)}`;state.dia='';state.hasta='';selectedDates=[];renderCalendar();refresh();}
  function changeFilters(level){
    populateFilters(dep.value,level==='dep'?'':esp.value,level==='med'?med.value:'');refresh();
  }
  // Initial population before the central Select2 scan; never initialize an instance twice.
  populateFilters(state.dep,state.esp,state.med);
  if(s2)[dep,esp,med,month,year].forEach(el=>{if(!jq(el).data('select2'))jq(el).select2({theme:'perfil-select',width:'100%',language:'es',minimumResultsForSearch:0});});
  bind(dep,()=>changeFilters('dep'));bind(esp,()=>changeFilters('esp'));bind(med,()=>changeFilters('med'));bind(month,changeMonth);bind(year,changeMonth);
  $('pm-limpiar-filtros').onclick=()=>{populateFilters('','','');state.search='';$('search-programaciones-input').value='';refresh();};
  $('pm-hoy').onclick=()=>{state.mes=today.slice(0,7);year.value=today.slice(0,4);month.value=String(Number(today.slice(5,7)));sync(year);sync(month);dateRange(today,today);};
  $('pm-calendario').addEventListener('click',e=>{const b=e.target.closest('[data-fecha]');if(!b)return;const d=b.dataset.fecha;dateRange(d,d);});
  $('search-programaciones-form').addEventListener('submit',e=>{e.preventDefault();state.search=$('search-programaciones-input').value.trim();refresh();});
  $('search-programaciones-input').addEventListener('input',e=>{state.search=e.target.value.trim();clearTimeout(searchTimer);searchTimer=setTimeout(()=>refresh(),250);});
  $('pm-resultados').addEventListener('click',e=>{
    const row=e.target.closest('#programaciones-list .paciente-item');if(row){selectRow(row);return;}
    const link=e.target.closest('.table-footer-pagination a');if(link){e.preventDefault();refresh(Number(new URL(link.href,location.href).searchParams.get('page')||1));return;}
    if(e.target.closest('#btn-editar-programacion')&&selected&&selected.dataset.esPasada!=='1'){openForm(selected);return;}
    if(e.target.closest('#btn-consultar-programacion')&&selected){openDetails(selected);return;}
    if(e.target.closest('#btn-cancelar-programacion,#btn-reactivar-programacion')&&selected&&selected.dataset.esPasada!=='1')openState(selected);
  });
  // Deseleccionar fuera de una fila, sin interferir con sus acciones ni los diálogos.
  document.addEventListener('click',e=>{
    if(!selected||dialog.open||!stateModal.classList.contains('hidden'))return;
    const target=e.target;
    if(!(target instanceof Element))return;
    if(target.closest('#programaciones-list .paciente-item,#pm-resultados .table-action-toolbar'))return;
    resetSelection();
  });
  $('programaciones-list').addEventListener('keydown',e=>{if(e.key==='Enter'||e.key===' '){const row=e.target.closest('.paciente-item');if(row){e.preventDefault();selectRow(row);}}});
  $('programaciones-list').addEventListener('dblclick',e=>{const row=e.target.closest('.paciente-item');if(row){selectRow(row);if(row.dataset.esPasada==='1')openDetails(row);else openForm(row);}});
  function closeDialog(){if(body.querySelector('form')?.dataset.pmBusy==='1')return;dialog.close();}
  dialog.addEventListener('cancel',e=>{if(body.querySelector('form')?.dataset.pmBusy==='1')e.preventDefault();});
  dialog.addEventListener('close',()=>{if(s2)body.querySelectorAll('select').forEach(el=>{if(jq(el).data('select2'))jq(el).select2('destroy');});body.replaceChildren();});
  $('pm-dialog-close').onclick=closeDialog;
  async function openForm(row=null, soloConsulta=false){
    if(loadingForm||dialog.open||root.getAttribute('aria-busy')==='true')return;
    const dates=row?[]:selectedDates.filter(d=>d>=today).sort();
    if(!row&&!dates.length){show('Seleccione una o más fechas a partir de hoy.');return;}
    let profesionalId=null, especialidadId=null;
    if(!row){
      if(dep.value&&(!esp.value||!med.value)){show('Seleccione una especialidad y un médico del departamento.');return;}
      if(dep.value&&(!localEsp()||!localMed()||!hasRelation(localMed(),localEsp()))){show('Seleccione un profesional activo con la especialidad interna correspondiente.');return;}
      profesionalId=localMed()||null;especialidadId=localEsp()||null;
      if(profesionalId&&especialidadId&&!hasRelation(profesionalId,especialidadId)){show('El profesional no tiene asignada esa especialidad.');return;}
    }
    const ticket=++formSeq;loadingForm=true;add.disabled=true;
    const q=new URLSearchParams({fragment:'1'});
    if(soloConsulta)q.set('consulta','1');
    if(row){if(row.dataset.uuid)q.set('uuid',row.dataset.uuid);else q.set('id',row.dataset.id);}
    try{
      const res=await fetch(nuevo+(row?'/editar':'')+'?'+q,{cache:'no-store',headers:{'X-Requested-With':'XMLHttpRequest'}});
      if(!res.ok){let msg='No se pudo abrir el formulario.';try{const json=await res.json();msg=json.message||msg;}catch{}throw new Error(msg);}
      const doc=new DOMParser().parseFromString(await res.text(),'text/html');const form=doc.getElementById('form-programacion-medica');if(!form||ticket!==formSeq)throw new Error('Formulario no disponible.');
      if(soloConsulta){
        const d=parse(row.dataset.detalle), field=name=>form.elements.namedItem(name);
        const servicio=field('servicio_id'), tipo=field('tipo_servicio_filtro');
        const codigo=servicio?.selectedOptions[0]?.dataset.tipo;
        if(tipo&&codigo){if(!Array.from(tipo.options).some(o=>o.value===codigo))tipo.add(new Option(codigo.replaceAll('_',' '),codigo));tipo.value=codigo;}
        const turno=field('turno_id');
        if(turno){const horario=`${String(d.hora_inicio||'').slice(0,5)} - ${String(d.hora_fin||'').slice(0,5)}`;const label=`${d.turno_nombre||'Sin turno registrado'} (${horario})`;const opt=turno.selectedOptions[0];if(opt)opt.textContent=label;}
        form.querySelectorAll('input,select,textarea').forEach(el=>{if(el.tagName==='SELECT')el.disabled=true;else el.readOnly=true;});
        form.querySelectorAll('button[type="submit"]').forEach(el=>el.remove());
        form.addEventListener('submit',e=>e.preventDefault());
        const close=form.querySelector('.historia-actions a');if(close){close.addEventListener('click',e=>{e.preventDefault();closeDialog();});}
        body.replaceChildren(form);$('pm-dialog-title').textContent='Consultar Programación Médica';dialog.showModal();
        if(s2)form.querySelectorAll('select').forEach(el=>jq(el).select2({theme:'perfil-select',width:'100%',language:'es',dropdownParent:jq(dialog)}));
        icon();return;
      }
      body.replaceChildren(form);$('pm-dialog-title').textContent=row?'Editar Programación Médica':'Nueva Programación Médica';dialog.showModal();
      form.querySelector('.historia-actions a')?.addEventListener('click',e=>{e.preventDefault();closeDialog();});
      window.iniciarFormularioProgramacionMedica(form,{dialog,dates,profesionalId,especialidadId,onSaved:(result,edited)=>{
        // Remove busy flag before closing the shared form; refresh agenda in place.
        delete form.dataset.pmBusy;dialog.close();refresh();
        show(edited?'Programación médica actualizada correctamente.':`${result.cantidad||1} programación(es) guardada(s) correctamente.`,'success');
      }});icon();
    }catch(e){if(ticket===formSeq){if(dialog.open)dialog.close();show(e.message||'No se pudo abrir el formulario.');}}finally{loadingForm=false;add.disabled=!selectedDates.some(d=>d>=today);}
  }
  add.onclick=()=>openForm();
  function openDetails(row){return openForm(row,true);}
  const stateModal=$('estado-programacion-modal'), stateContent=$('estado-programacion-modal-content'), stateConfirm=$('btn-confirm-estado-programacion');
  let stateBusy=false;
  function closeState(){if(stateBusy)return;stateModal.classList.add('opacity-0','hidden');stateModal.classList.remove('flex');stateContent.classList.add('scale-95','opacity-0');}
  $('btn-cancel-estado-programacion').onclick=closeState;
  function openState(row){
    const activate=row.dataset.estado==='CANCELADO',id=row.dataset.id;
    stateModal.classList.remove('hidden','opacity-0');stateModal.classList.add('flex');stateContent.classList.remove('scale-95','opacity-0');
    $('estado-programacion-titulo').textContent=activate?'¿Reactivar Programación?':'¿Cancelar Programación?';
    $('estado-programacion-mensaje').textContent=activate?'La programación volverá a estar disponible para nuevas citas.':'La programación no estará disponible para nuevas citas.';
    stateConfirm.style.backgroundColor=activate?'#059669':'#d1242f';stateConfirm.textContent=activate?'Reactivar':'Cancelar programación';
    stateConfirm.onclick=async()=>{
      if(stateBusy)return;stateBusy=true;stateConfirm.disabled=true;
      try{
        const res=await fetch(base+'/cambiar-estado',{method:'POST',headers:{'X-Requested-With':'XMLHttpRequest','Accept':'application/json'},body:new URLSearchParams({id_programacion:id,nuevo_estado:activate?'1':'4',_csrf:document.querySelector('meta[name="csrf-token"]')?.content||''})});
        const data=await res.json();if(!res.ok||!data.success)throw new Error(data.error||data.message||'No se pudo actualizar la programación.');
        stateBusy=false;closeState();refresh();show(activate?'Programación reactivada.':'Programación cancelada.','success');
      }catch(e){stateBusy=false;closeState();show(e.message||'Ocurrió un error de red.');}finally{stateBusy=false;stateConfirm.disabled=false;}
    };
  }
  renderCalendar();renderAgendaSummary($('pm-resumen-agenda').dataset.total);icon();
});
