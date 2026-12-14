/* Single form initializer for both the standalone page and the agenda modal. */
(function () {
  'use strict';
  window.iniciarFormularioProgramacionMedica = function (form, context = {}) {
    if (!form || form.dataset.pmReady === '1') return;
    form.dataset.pmReady = '1';
    const field = name => form.elements.namedItem(name);
    const profesional = field('profesional_id'), especialidad = field('especialidad_id');
    const servicio = field('servicio_id'), consultorio = field('consultorio_id'), turno = field('turno_id');
    const tipoServicio = field('tipo_servicio_filtro'), fecha = field('fecha');
    const horaInicio = field('hora_inicio'), horaFin = field('hora_fin'), duracion = field('duracion_cita'), cupos = field('cantidad_cupos');
    const editando = Number(field('id_programacion').value) > 0;
    const originalConsultorio = consultorio.value, originalServicio = servicio.value, originalEspecialidad = especialidad.value;
    const jq = window.jQuery;
    const useSelect2 = !!jq?.fn?.select2;
    const selects = form.querySelectorAll('select');
    if (useSelect2) selects.forEach(el => {
      if (!jq(el).data('select2')) jq(el).select2({theme:'perfil-select',width:'100%',language:'es',...(context.dialog ? {dropdownParent:jq(context.dialog)} : {})});
    });
    const parse = v => { try { return JSON.parse(v || '{}'); } catch { return {}; } };
    const especialidades = parse(profesional.dataset.especialidades);
    const anteriores = parse(profesional.dataset.serviciosConsultorios);
    const initial = el => Array.from(el.options).map(o=>o.cloneNode(true));
    const espOptions = initial(especialidad), srvOptions = initial(servicio), conOptions = initial(consultorio);
    const notifySelect = el => { if (useSelect2) jq(el).trigger('change.select2'); };
    const bind = (el, fn) => { if (useSelect2) jq(el).on('change.pmForm',fn); else el.addEventListener('change',fn); };
    const options = (el, all, filter, preferred) => {
      const value = String(preferred ?? el.value ?? '');
      el.replaceChildren(...all.filter(o=>!o.value || filter(o)).map(o=>o.cloneNode(true)));
      el.value = Array.from(el.options).some(o=>o.value===value) ? value : '';
      notifySelect(el);
    };
    const serviceType = value => srvOptions.find(o=>o.value===String(value))?.dataset.tipo || '';
    const setValue = (el, value) => { if (value != null && [...el.options].some(o=>o.value===String(value))) { el.value=String(value); notifySelect(el); } };
    const filterConsultorios = (preferred, keepLegacy = false) => {
      options(consultorio, conOptions, o=>String(o.dataset.servicio)===String(servicio.value) || (keepLegacy && o.value===originalConsultorio && servicio.value===originalServicio), preferred);
    };
    const filterServicios = preferred => {
      options(servicio, srvOptions, o=>{
        const tipoValido = !tipoServicio.value || o.dataset.tipo===tipoServicio.value;
        const especialidadValida = Boolean(especialidad.value) && o.dataset.especialidad===especialidad.value;
        const anteriorValido = editando && o.value===originalServicio && especialidad.value===originalEspecialidad;
        return tipoValido && (especialidadValida || anteriorValido);
      }, preferred);
      filterConsultorios(undefined,editando);
    };
    const filterEspecialidades = (preferred, chooseDefault = false) => {
      const assigned = especialidades[profesional.value] || [];
      const allowed = new Set(assigned.map(x=>String(x.id)));
      const fallback = chooseDefault ? (assigned.find(x=>x.principal)||assigned[0])?.id : '';
      options(especialidad, espOptions, o=>allowed.has(o.value), preferred ?? fallback);
      if (!especialidad.value && chooseDefault && fallback) setValue(especialidad,fallback);
      especialidad.disabled = !profesional.value || Boolean(context.especialidadId && context.profesionalId);
      notifySelect(especialidad);
    };
    const completarDatosProfesional = () => {
      filterEspecialidades(undefined,true);
      filterServicios('');
      const old = anteriores[profesional.value];
      if (old && Array.from(servicio.options).some(o=>o.value===String(old.servicio_id)) && (!tipoServicio.value || serviceType(old.servicio_id)===tipoServicio.value)) {
        setValue(tipoServicio,serviceType(old.servicio_id));
        filterServicios(old.servicio_id);
        filterConsultorios(old.consultorio_id);
      } else {
        if (servicio.options.length===2 && !servicio.value) { servicio.value=servicio.options[1].value; notifySelect(servicio); }
        filterConsultorios();
        if (consultorio.options.length===2 && !consultorio.value) setValue(consultorio,consultorio.options[1].value);
      }
    };
    // Existing records retain the saved service and assigned consultorio (including legacy combinations).
    if (editando) {
      setValue(tipoServicio,serviceType(servicio.value));
      filterServicios(originalServicio);
      filterConsultorios(originalConsultorio,true);
      filterEspecialidades(especialidad.value);
      filterServicios(originalServicio);
      filterConsultorios(originalConsultorio,true);
    } else {
      filterServicios(originalServicio);
      if (context.profesionalId) { setValue(profesional,context.profesionalId); completarDatosProfesional(); }
      else filterEspecialidades(especialidad.value);
      if (context.especialidadId) { setValue(especialidad,context.especialidadId); filterServicios(servicio.value); }
      if (context.profesionalId && profesional.value===String(context.profesionalId)) { profesional.disabled=true; notifySelect(profesional); }
      if (context.profesionalId && context.especialidadId && especialidad.value===String(context.especialidadId)) { especialidad.disabled=true; notifySelect(especialidad); }
      else { especialidad.disabled=!profesional.value; notifySelect(especialidad); }
      // If no history supplies a service, the operator chooses from the existing catalog.
      if (!servicio.value) filterConsultorios();
    }
    bind(profesional,completarDatosProfesional);
    bind(tipoServicio,()=>filterServicios(''));
    bind(especialidad,()=>filterServicios(''));
    bind(servicio,()=>{ if(servicio.value) setValue(tipoServicio,serviceType(servicio.value)); filterConsultorios('',editando); });
    let cuposEditados = editando;
    const recalcularCupos = () => {
      if (cuposEditados || !horaInicio.value || !horaFin.value || !duracion.value) return;
      const minutes = v=>{const [h,m]=v.split(':').map(Number);return h*60+m;};
      const total = Math.floor((minutes(horaFin.value)-minutes(horaInicio.value))/Number(duracion.value));
      if (total>0) cupos.value=total;
    };
    const sincronizarTurno = () => {
      const opt = turno.options[turno.selectedIndex];
      horaInicio.value = opt?.dataset.horaInicio || '';
      horaFin.value = opt?.dataset.horaFin || '';
      recalcularCupos();
    };
    bind(turno, sincronizarTurno);
    if (!editando) sincronizarTurno();
    cupos.addEventListener('input',()=>{cuposEditados=true;});
    horaInicio.addEventListener('change',recalcularCupos); horaFin.addEventListener('change',recalcularCupos); duracion.addEventListener('input',recalcularCupos);
    recalcularCupos();
    const dates = Array.isArray(context.dates) && !editando ? context.dates.slice() : [];
    if (dates.length) {
      fecha.value=dates[0]; fecha.readOnly=true;
      const note=form.querySelector('#pm-form-fechas');
      if (note) { note.hidden=false; note.textContent=dates.length===1 ? `Fecha seleccionada: ${dates[0].split('-').reverse().join('/')}` : `${dates.length} fechas seleccionadas (${dates[0].split('-').reverse().join('/')} a ${dates[dates.length-1].split('-').reverse().join('/')}). Se registrarán juntas.`; }
    }
    const show = (message, source=null) => window.ClinicaValidation?.show('Validación',message,source,'error');
    const submit = form.querySelector('button[type="submit"]');
    let busy=false, done=false;
    form.addEventListener('submit',async event=>{
      event.preventDefault(); if(busy||done)return;
      const extra=field('cupos_adicionales');
      if (!editando && !turno.value) {show('Selecciona un turno.',turno);return;}
      if (turno.value && (!horaInicio.value || !horaFin.value)) {show('El turno no tiene un horario válido.',turno);return;}
      for(const [el,msg] of [[profesional,'Selecciona un profesional.'],[especialidad,'Selecciona una especialidad.'],[servicio,'Selecciona un servicio.'],[fecha,'Selecciona la fecha.'],[horaInicio,'El turno no tiene hora de inicio.'],[horaFin,'El turno no tiene hora de fin.']]) if(!el.value){show(msg,el===horaInicio||el===horaFin?turno:el);return;}
      if(horaInicio.value>=horaFin.value){show('La hora de fin debe ser posterior a la hora de inicio.',turno);return;}
      if(!Number.isInteger(Number(duracion.value))||Number(duracion.value)<5||Number(duracion.value)>240){show('Ingresa una duración por cita entre 5 y 240 minutos.',duracion);return;}
      if(!Number.isInteger(Number(cupos.value))||Number(cupos.value)<1||Number(cupos.value)>1000){show('Ingresa una cantidad de cupos entre 1 y 1000.',cupos);return;}
      if(!Number.isInteger(Number(extra.value))||Number(extra.value)<0||Number(extra.value)>1000){show('Los cupos adicionales deben estar entre 0 y 1000.',extra);return;}
      const data=new FormData(form);
      // Disabled values are explicit internal IDs and still validated on the server.
      data.set('profesional_id',profesional.value);data.set('especialidad_id',especialidad.value);
      dates.forEach(d=>data.append('fechas[]',d));
      const csrf=document.querySelector('meta[name="csrf-token"]')?.content||''; data.set('_csrf',csrf);
      busy=true;submit.disabled=true;form.dataset.pmBusy='1';
      try {
        const res=await fetch('/Clinica_Saas/api/guardar-programacion-medica',{method:'POST',body:data,headers:{'X-Requested-With':'XMLHttpRequest','Accept':'application/json'}});
        const result=await res.json();
        if(!res.ok||!result.success){show(result.message||result.error||'No se pudo guardar la programación.');return;}
        done=true;
        if(context.onSaved) context.onSaved(result,editando);
        else window.confirmarRegistroFormulario('/Clinica_Saas/programacion-medica','Registro de programación médica','id_programacion',form,editando);
      } catch { show('Ocurrió un error de red al guardar la programación.'); }
      finally { busy=false; delete form.dataset.pmBusy; if(!done)submit.disabled=false; }
    });
    if(window.lucide)lucide.createIcons();
  };
  document.addEventListener('DOMContentLoaded',()=>window.iniciarFormularioProgramacionMedica(document.getElementById('form-programacion-medica')));
})();
