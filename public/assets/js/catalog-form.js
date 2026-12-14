(() => {
  const init = () => {
    document.querySelectorAll('form[data-catalog-form]').forEach(form => {
      if (form.dataset.catalogReady) return;
      form.dataset.catalogReady = '1';
      const kind = form.dataset.catalogForm;
      const fields = form.dataset.requiredFields.split(',').map(pair => pair.split(':'));
      const button = form.querySelector('button[type="submit"], button:not([type])');
      // Enter advances through the visual input order; never submits from an input.
      const orders = {
        insumo: ['ins_CodIns','ins_Nombre','ins_Concen','ins_FormaFarmaceutica','ins_Presen','ins_Costo','stock_minimo'],
        medicamento: ['med_CodMed','med_Nombre','med_Concen','med_FormaFarmaceutica','med_Presen','med_Costo','stock_minimo']
      };
      const order = orders[kind];
      if (order) {
        form.addEventListener('keydown', event => {
          if (event.key !== 'Enter' || event.isComposing || !event.target.matches('input:not([type="hidden"])')) return;
          event.preventDefault();
          event.stopPropagation();
          if (event.repeat) return;
          const index = order.indexOf(event.target.name);
          if (index < 0) return;
          const next = order.slice(index + 1).map(name => form.elements[name]).find(field => field && !field.disabled && !field.readOnly) || button;
          next?.focus();
        }, true);
      }
      form.elements[fields[0][0]]?.focus();
      const nameField = form.elements[fields[1][0]];
      nameField?.addEventListener('input', () => { nameField.value = nameField.value.toUpperCase(); });
      const show = (message, field) => {
        const modal = document.getElementById('validation-modal');
        const close = document.getElementById('validation-modal-close');
        document.getElementById('validation-modal-title').textContent = 'Validación';
        document.getElementById('validation-modal-message').textContent = message;
        modal.classList.add('is-visible');
        close.onclick = () => { modal.classList.remove('is-visible'); field?.focus(); };
        close.focus();
      };
      form.addEventListener('submit', async event => {
        event.preventDefault();
        if (button.disabled) return;
        for (const [name, label] of fields) {
          const field = form.elements[name];
          if (!field || String(field.value ?? '').trim() === '') { show(`Por favor, ingresa el campo ${label}.`, field); return; }
          if (!field.checkValidity()) { show(`Revisa el valor del campo ${label}.`, field); return; }
        }
        if (!form.checkValidity()) { show('Revisa los valores ingresados en el formulario.'); return; }
        button.disabled = true;
        try {
          const response = await fetch(`/Clinica_Saas/api/guardar-${kind}`, {method:'POST', body:new FormData(form)});
          const data = await response.json();
          if (response.ok && data.success) window.confirmarRegistroFormulario(`/Clinica_Saas/${kind}s`, kind === "insumo" ? "Insumo" : "Medicamento", "uuid", form);
          else show(data.message || `No se pudo guardar el ${kind}.`, data.field ? form.elements[data.field] : undefined);
        } catch { show('No se pudo conectar con el servidor.'); }
        finally { button.disabled = false; }
      });
    });
  };
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
})();
