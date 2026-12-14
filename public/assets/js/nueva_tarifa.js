document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('form-tarifa');
  if (!form) return;
  const type = form.elements.tipo, item = form.elements.item_id;
  const price = form.elements.precio, coverage = form.elements.cobertura, fixed = form.elements.copago_fijo;
  const jq = window.jQuery;
  const populate = () => {
    const tpl = document.getElementById('catalogo-' + type.value);
    item.replaceChildren(tpl.content.cloneNode(true));
    if (jq?.fn.select2 && jq(item).hasClass('select2-hidden-accessible')) jq(item).trigger('change.select2');
  };
  populate();
  if (jq?.fn.select2) {
    jq(form).find('.historia-select2').each(function () { if (!jq(this).hasClass('select2-hidden-accessible')) jq(this).select2({theme:'perfil-select',width:'100%'}); });
    jq(type).on('change', populate);
  } else type.addEventListener('change', populate);
  const summary = () => {
    const p = Math.round(Number(price.value)*100), c = Number(coverage.value);
    const patient = fixed.value !== '' ? Math.round(Number(fixed.value)*100) : p-Math.round(p*c/100);
    document.getElementById('tarifa-resumen').textContent = `Paciente: S/ ${(patient/100).toFixed(2)} · Financiador: S/ ${((p-patient)/100).toFixed(2)}`;
  };
  [price,coverage,fixed].forEach(el=>el.addEventListener('input',summary));summary();
  const show = (message, source = null) => window.ClinicaValidation.show('Validación', message, source);
  const btn=document.getElementById('btn-submit');
  let saved = false;
  const save=async()=>{
    if (btn.disabled || saved) return;
    if(!item.value){show('Seleccione una prestación.');return;}
    const messages = {
      precio: 'Ingrese un precio válido mayor o igual a cero, con hasta dos decimales.',
      cobertura: 'Ingrese una cobertura válida entre 0 y 100, con hasta dos decimales.',
      copago_fijo: 'Ingrese un copago fijo válido mayor o igual a cero.',
      vigencia_desde: 'Ingrese una fecha de inicio de vigencia válida.',
      vigencia_hasta: 'Ingrese una fecha de fin de vigencia válida.'
    };
    for (const field of Array.from(form.elements)) {
      if (field.willValidate && !field.validity.valid) {
        show(messages[field.name] || 'Complete correctamente los campos obligatorios.', field);
        return;
      }
    }
    if (form.elements.vigencia_hasta.value && form.elements.vigencia_hasta.value < form.elements.vigencia_desde.value) {
      show('La fecha de fin no puede ser anterior a la fecha de inicio.', form.elements.vigencia_hasta);
      return;
    }
    if(fixed.value!==''&&(Number(coverage.value)!==0||Number(fixed.value)>Number(price.value))){show('Copago fijo inválido o combinado con cobertura porcentual.');return;}
    btn.disabled=true;
    try {
      const res=await fetch('/Clinica_Saas/api/guardar-tarifa',{method:'POST',body:new FormData(form),headers:{'X-Requested-With':'XMLHttpRequest'}});
      const data=await res.json();if(!res.ok || !data.success){show(data.message||'No se pudo guardar.');return;}
      saved = true;
      if(typeof window.confirmarRegistroFormulario==='function')window.confirmarRegistroFormulario('/Clinica_Saas/tarifas','Tarifa','id_tarifa',form,Boolean(form.elements.id_tarifa.value));else location.href='/Clinica_Saas/tarifas';
    }catch(e){show('No se pudo completar la solicitud.');}finally{btn.disabled=saved;}
  };
  btn.addEventListener('click',save);form.addEventListener('submit',e=>{e.preventDefault();save();});
});
